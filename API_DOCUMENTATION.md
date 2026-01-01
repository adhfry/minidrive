# 📡 MiniDrive API Documentation

Dokumentasi lengkap API endpoints MiniDrive untuk developer.

## 🔐 Authentication

MiniDrive menggunakan Laravel Sanctum untuk autentikasi. Semua protected routes memerlukan user yang sudah login.

## 📍 Base URL

```
Local: http://localhost:8000
Production: https://your-domain.com
```

## 🌐 Public Endpoints

### 1. Landing Page
```
GET /
```
**Response:** Halaman landing page MiniDrive

---

### 2. Login Page
```
GET /login
```
**Response:** Halaman login

---

### 3. Register Page
```
GET /register
```
**Response:** Halaman registrasi

---

### 4. Login Process
```
POST /login
Content-Type: application/json
```

**Request Body:**
```json
{
    "email": "user@example.com",
    "password": "password123",
    "remember": true
}
```

**Response Success (302):**
```
Redirect to: /dashboard
```

**Response Error (422):**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["These credentials do not match our records."]
    }
}
```

---

### 5. Register Process
```
POST /register
Content-Type: application/json
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response Success (302):**
```
Redirect to: /dashboard
```

---

### 6. Logout
```
POST /logout
```
**Response (302):** Redirect to `/`

---

### 7. View Shared File
```
GET /shared/{token}
```

**Parameters:**
- `token` (string, required): Share token unik

**Response Success (200):**
```
Halaman detail file yang dishare
```

**Response Error (404):**
```
File not found atau tidak public
```

---

### 8. Download Shared File
```
GET /shared/{token}/download
```

**Parameters:**
- `token` (string, required): Share token unik

**Response Success (200):**
```
File download stream
```

**Response Error:**
- `403`: No download permission
- `404`: File not found

---

## 🔒 Protected Endpoints

**Catatan:** Semua endpoint berikut memerlukan autentikasi (user harus login)

### 1. Dashboard
```
GET /dashboard
```

**Response Success (200):**
```
Halaman dashboard dengan list files user
```

**Data Props:**
```javascript
{
    files: [
        {
            id: 1,
            filename: "document.pdf",
            size: 1048576,
            formatted_size: "1.00 MB",
            is_public: false,
            permission: "view",
            share_token: null,
            created_at: "01 Jan 2024 10:00"
        }
    ]
}
```

---

### 2. Upload File
```
POST /files/upload
Content-Type: multipart/form-data
```

**Request Body:**
```
file: (binary)
```

**Response Success (200):**
```json
{
    "message": "File uploaded successfully",
    "file": {
        "id": 1,
        "filename": "document.pdf",
        "size": 1048576,
        "formatted_size": "1.00 MB",
        "is_public": false,
        "permission": "view",
        "created_at": "01 Jan 2024 10:00"
    }
}
```

**Response Error:**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "file": ["The file field is required."]
    }
}
```

**Validation Rules:**
- File required
- Max size: 102400 KB (100 MB)

---

### 3. Download File
```
GET /files/{file}/download
```

**Parameters:**
- `file` (integer, required): File ID

**Response Success (200):**
```
File download stream
```

**Response Error:**
- `403`: Unauthorized (bukan owner dan file tidak public)
- `404`: File not found

---

### 4. Delete File
```
DELETE /files/{file}
```

**Parameters:**
- `file` (integer, required): File ID

**Response Success (302):**
```
Redirect back dengan message: "File deleted successfully"
```

**Response Error:**
- `403`: Unauthorized (bukan owner)
- `404`: File not found

---

### 5. Update File Sharing
```
PATCH /files/{file}/sharing
Content-Type: application/json
```

**Parameters:**
- `file` (integer, required): File ID

**Request Body:**
```json
{
    "is_public": true,
    "permission": "view"
}
```

**Permission Options:**
- `view`: Hanya bisa lihat dan download
- `edit`: Bisa edit (untuk future feature)
- `delete`: Bisa delete (untuk future feature)

**Response Success (200):**
```json
{
    "message": "Sharing settings updated",
    "file": {
        "id": 1,
        "is_public": true,
        "permission": "view",
        "share_token": "abc123def456"
    }
}
```

**Response Error:**
- `403`: Unauthorized
- `404`: File not found
- `422`: Validation error

---

### 6. Profile Settings
```
GET /profile
```
**Response:** Halaman edit profile

```
PATCH /profile
```
**Request Body:**
```json
{
    "name": "New Name",
    "email": "newemail@example.com"
}
```

```
DELETE /profile
```
**Response:** Hapus akun dan semua data

---

## 📊 Response Codes

| Code | Status | Description |
|------|--------|-------------|
| 200 | OK | Request berhasil |
| 302 | Found | Redirect |
| 401 | Unauthorized | Belum login |
| 403 | Forbidden | Tidak punya akses |
| 404 | Not Found | Resource tidak ditemukan |
| 422 | Unprocessable Entity | Validation error |
| 500 | Internal Server Error | Server error |

---

## 🔄 File Upload Flow

```
User → Drag & Drop File
  ↓
Frontend (Vue.js)
  ↓
Axios POST /files/upload
  ↓
Laravel FileController
  ↓
Validation
  ↓
Store to storage/app/minidrive
  ↓
Save metadata to database
  ↓
Return JSON response
  ↓
Frontend reload data
  ↓
Display in file list
```

---

## 🔗 File Sharing Flow

```
Owner → Click Share Button
  ↓
Set Public & Permission
  ↓
PATCH /files/{id}/sharing
  ↓
Generate unique token
  ↓
Save to database
  ↓
Return share_token
  ↓
Copy link to clipboard
  ↓
Share link to others
  ↓
Others → Open /shared/{token}
  ↓
View & Download file
```

---

## 🧪 Testing dengan cURL

### Upload File
```bash
curl -X POST http://localhost:8000/files/upload \
  -H "Cookie: laravel_session=YOUR_SESSION" \
  -F "file=@/path/to/file.pdf"
```

### Update Sharing
```bash
curl -X PATCH http://localhost:8000/files/1/sharing \
  -H "Cookie: laravel_session=YOUR_SESSION" \
  -H "Content-Type: application/json" \
  -d '{"is_public":true,"permission":"view"}'
```

---

## 📝 Catatan Developer

### CSRF Protection
Semua POST/PATCH/DELETE request memerlukan CSRF token. Inertia.js otomatis handle ini.

### File Storage
Files disimpan di `storage/app/minidrive/` dengan format:
```
{timestamp}_{original_filename}
```

### Share Token
Generate menggunakan:
```php
bin2hex(random_bytes(16))
```

### File Size Formatting
Otomatis diformat oleh accessor `formatted_size` di File model.

---

## 🎯 Future Improvements

Fitur yang bisa ditambahkan:
- [ ] Folder management
- [ ] File versioning
- [ ] Real-time collaboration
- [ ] File preview
- [ ] Search functionality
- [ ] Trash/Recycle bin
- [ ] File compression
- [ ] Batch upload
- [ ] API rate limiting
- [ ] WebSocket untuk real-time updates

---

## 📞 Support

Untuk bantuan atau bug report:
- Ahda Firly Barori - 2302310186
- RA. Shofia Tasmin Maulida - 2302310162

---

**Happy Coding! 🚀**
