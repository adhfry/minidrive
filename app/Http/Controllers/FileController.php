<?php
namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class FileController extends Controller
{
    public function index()
    {
        $files = auth()->user()->files()
            ->latest()
            ->get()
            ->map(function ($file) {
                return [
                    'id'             => $file->id,
                    'filename'       => $file->filename,
                    'size'           => $file->size,
                    'formatted_size' => $file->formatted_size,
                    'is_public'      => $file->is_public,
                    'permission'     => $file->permission,
                    'share_token'    => $file->share_token,
                    'created_at'     => $file->created_at->format('d M Y H:i'),
                ];
            });

        return Inertia::render('Dashboard', [
            'files' => $files,
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:102400',
        ]);

        $uploadedFile = $request->file('file');
        $filename     = time() . '_' . $uploadedFile->getClientOriginalName();
        $path         = $uploadedFile->storeAs('minidrive', $filename, 'local');

        $file = File::create([
            'user_id'  => auth()->id(),
            'filename' => $uploadedFile->getClientOriginalName(),
            'path'     => $path,
            'size'     => $uploadedFile->getSize(),
        ]);

        return response()->json([
            'message' => 'File uploaded successfully',
            'file'    => [
                'id'             => $file->id,
                'filename'       => $file->filename,
                'size'           => $file->size,
                'formatted_size' => $file->formatted_size,
                'is_public'      => $file->is_public,
                'permission'     => $file->permission,
                'created_at'     => $file->created_at->format('d M Y H:i'),
            ],
        ]);
    }

    public function download(File $file)
    {
        if ($file->user_id !== auth()->id() && ! $file->is_public) {
            abort(403, 'Unauthorized');
        }

        return Storage::download($file->path, $file->filename);
    }

    public function destroy(File $file)
    {
        if ($file->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        Storage::delete($file->path);
        $file->delete();

        return redirect()->back()->with('success', 'File deleted successfully');
    }

    public function updateSharing(Request $request, File $file)
    {
        if ($file->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'is_public' => 'required|boolean',
        ]);

        $file->is_public = $request->is_public;

        // Mode public otomatis full access (delete permission)
        // Mode private tidak ada permission
        if ($request->is_public) {
            $file->permission = 'delete'; // Full access

            // Generate share token jika belum ada
            if (! $file->share_token) {
                $file->generateShareToken();
            }
        } else {
            // Private mode - hapus token
            $file->permission  = null;
            $file->share_token = null;
        }

        $file->save();

        return response()->json([
            'message'   => 'Sharing settings updated',
            'file'      => [
                'id'          => $file->id,
                'is_public'   => $file->is_public,
                'permission'  => $file->permission,
                'share_token' => $file->share_token,
            ],
            'share_url' => $file->share_token
                ? url('/shared/' . $file->share_token)
                : null,
        ]);
    }

    public function sharedFile($token)
    {
        $file = File::where('share_token', $token)
            ->where('is_public', true)
            ->firstOrFail();

        return Inertia::render('SharedFile', [
            'file' => [
                'id'             => $file->id,
                'filename'       => $file->filename,
                'size'           => $file->size,
                'formatted_size' => $file->formatted_size,
                'permission'     => $file->permission,
                'created_at'     => $file->created_at->format('d M Y H:i'),
                'owner'          => $file->user->name,
            ],
        ]);
    }

    public function downloadShared($token)
    {
        $file = File::where('share_token', $token)
            ->where('is_public', true)
            ->firstOrFail();

        if (! in_array($file->permission, ['view', 'edit', 'delete'])) {
            abort(403, 'No download permission');
        }

        return Storage::download($file->path, $file->filename);
    }
}
