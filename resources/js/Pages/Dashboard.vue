<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { useI18n } from '@/composables/useI18n';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import axios from 'axios';

const props = defineProps({
    files: Array,
});

const { t } = useI18n();

const isDragging = ref(false);
const uploadProgress = ref(0);
const isUploading = ref(false);
const selectedFile = ref(null);
const showShareModal = ref(false);
const showDeleteModal = ref(false);
const currentFile = ref(null);
const fileToDelete = ref(null);
const shareSettings = ref({
    is_public: false,
});

const getShareLink = (file) => {
    if (typeof window === 'undefined') return '';
    const fileToShare = file || currentFile.value;
    if (!fileToShare || !fileToShare.share_token) return '';
    return window.location.origin + '/shared/' + fileToShare.share_token;
};

const handleDragOver = (e) => {
    e.preventDefault();
    isDragging.value = true;
};

const handleDragLeave = () => {
    isDragging.value = false;
};

const handleDrop = async (e) => {
    e.preventDefault();
    isDragging.value = false;
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        await uploadFile(files[0]);
    }
};

const handleFileSelect = (e) => {
    const file = e.target.files[0];
    if (file) {
        uploadFile(file);
    }
};

const uploadFile = async (file) => {
    isUploading.value = true;
    uploadProgress.value = 0;
    selectedFile.value = file;

    const formData = new FormData();
    formData.append('file', file);

    try {
        await axios.post(route('files.upload'), formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
            onUploadProgress: (progressEvent) => {
                uploadProgress.value = Math.round(
                    (progressEvent.loaded * 100) / progressEvent.total
                );
            },
        });

        router.reload();
        selectedFile.value = null;
    } catch (error) {
        console.error('Upload error:', error);
        alert('Gagal mengunggah file');
    } finally {
        isUploading.value = false;
        uploadProgress.value = 0;
    }
};

const downloadFile = (fileId) => {
    window.location.href = route('files.download', fileId);
};

const openDeleteModal = (file) => {
    fileToDelete.value = file;
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    if (fileToDelete.value) {
        router.delete(route('files.destroy', fileToDelete.value.id));
        showDeleteModal.value = false;
        fileToDelete.value = null;
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    fileToDelete.value = null;
};

const openShareModal = (file) => {
    console.log('Opening share modal for file:', file.filename, 'is_public:', file.is_public);
    currentFile.value = { ...file }; // Clone object to avoid reference issues
    shareSettings.value = {
        is_public: file.is_public || false,
    };
    showShareModal.value = true;
};

const updateSharing = async () => {
    try {
        const response = await axios.patch(
            route('files.sharing', currentFile.value.id), 
            shareSettings.value
        );
        
        // Update currentFile dengan data terbaru dari response
        if (response.data.file) {
            currentFile.value.is_public = response.data.file.is_public;
            currentFile.value.share_token = response.data.file.share_token;
            currentFile.value.permission = response.data.file.permission;
            
            // Update shareSettings juga agar tetap sinkron
            shareSettings.value.is_public = response.data.file.is_public;
        }
        
        // Show success message
        if (shareSettings.value.is_public && response.data.share_url) {
            alert(t.share.linkGenerated + '\n\n' + response.data.share_url);
        } else if (!shareSettings.value.is_public) {
            alert('File berhasil diubah menjadi Private');
        }
        
        // Reload untuk update data
        router.reload({ only: ['files'] });
        
        // Jangan tutup modal, biarkan user copy link atau ubah lagi
        // showShareModal.value = false;
        
    } catch (error) {
        console.error('Share error:', error);
        alert('Gagal memperbarui pengaturan berbagi');
    }
};

const copyShareLink = async (file = null) => {
    const fileToShare = file || currentFile.value;
    
    if (!fileToShare || !fileToShare.share_token) {
        alert('Link belum tersedia. Pilih mode Publik terlebih dahulu.');
        return;
    }
    
    if (typeof window === 'undefined') {
        console.error('Window is not available');
        return;
    }
    
    const link = window.location.origin + '/shared/' + fileToShare.share_token;
    
    try {
        // Coba gunakan Clipboard API modern
        await navigator.clipboard.writeText(link);
        alert(t.share.linkCopied);
    } catch (err) {
        console.error('Clipboard API failed:', err);
        
        // Fallback method menggunakan textarea
        try {
            const textarea = document.createElement('textarea');
            textarea.value = link;
            textarea.style.position = 'fixed';
            textarea.style.left = '-999999px';
            textarea.style.top = '-999999px';
            document.body.appendChild(textarea);
            textarea.focus();
            textarea.select();
            
            const successful = document.execCommand('copy');
            document.body.removeChild(textarea);
            
            if (successful) {
                alert(t.share.linkCopied);
            } else {
                throw new Error('execCommand copy failed');
            }
        } catch (err2) {
            console.error('Fallback copy failed:', err2);
            // Tampilkan prompt untuk copy manual
            prompt('Copy link ini:', link);
        }
    }
};

const getFileIcon = (filename) => {
    const ext = filename.split('.').pop().toLowerCase();
    if (['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'].includes(ext)) return '🖼️';
    if (['pdf'].includes(ext)) return '📄';
    if (['doc', 'docx'].includes(ext)) return '📝';
    if (['xls', 'xlsx'].includes(ext)) return '📊';
    if (['zip', 'rar', '7z'].includes(ext)) return '🗜️';
    if (['mp4', 'avi', 'mkv'].includes(ext)) return '🎥';
    if (['mp3', 'wav', 'flac'].includes(ext)) return '🎵';
    return '📁';
};
</script>

<template>
    <Head title="Dashboard - MiniDrive" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-br from-pink-50 via-blue-50 to-purple-50 py-6 sm:py-12">
            <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
                <!-- Header -->
                <div class="mb-6 sm:mb-8">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-pink-600 to-blue-600 bg-clip-text text-transparent">
                        {{ t.dashboard.title }}
                    </h1>
                    <p class="text-sm sm:text-base text-gray-600 mt-2">{{ t.dashboard.subtitle }}</p>
                </div>

                <!-- Upload Area -->
                <div
                    @dragover="handleDragOver"
                    @dragleave="handleDragLeave"
                    @drop="handleDrop"
                    :class="[
                        'relative border-4 border-dashed rounded-2xl sm:rounded-3xl p-6 sm:p-8 lg:p-12 mb-6 sm:mb-8 transition-all duration-300 backdrop-blur-xl bg-white/40 border-white/30',
                        isDragging
                            ? 'border-pink-500 bg-pink-50/50 scale-105'
                            : 'border-gray-300 hover:border-blue-400',
                    ]"
                >
                    <div class="text-center">
                        <div class="mb-4 sm:mb-6">
                            <svg
                                class="mx-auto h-12 w-12 sm:h-16 sm:w-16 lg:h-20 lg:w-20 text-gray-400"
                                :class="isDragging ? 'text-pink-500 animate-bounce' : ''"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                />
                            </svg>
                        </div>

                        <div v-if="isUploading">
                            <div class="mb-4">
                                <p class="text-sm sm:text-base lg:text-lg font-semibold text-gray-700 mb-2 truncate px-4">
                                    {{ t.dashboard.uploading }} {{ selectedFile?.name }}...
                                </p>
                                <div class="w-full bg-gray-200 rounded-full h-3 sm:h-4 overflow-hidden">
                                    <div
                                        class="bg-gradient-to-r from-pink-500 to-blue-600 h-3 sm:h-4 rounded-full transition-all duration-300"
                                        :style="{ width: uploadProgress + '%' }"
                                    ></div>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-600 mt-2">{{ uploadProgress }}%</p>
                            </div>
                        </div>

                        <div v-else>
                            <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 mb-2 sm:mb-3 px-2">
                                <span v-if="isDragging" class="text-pink-600">{{ t.dashboard.dropFile }}</span>
                                <span v-else>{{ t.dashboard.dragDrop }}</span>
                            </h3>
                            <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6">{{ t.dashboard.orBrowse }}</p>
                            <label
                                class="inline-block px-6 py-3 sm:px-8 sm:py-4 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-full hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-200 font-semibold cursor-pointer text-sm sm:text-base"
                            >
                                {{ t.dashboard.chooseFile }}
                                <input
                                    type="file"
                                    @change="handleFileSelect"
                                    class="hidden"
                                />
                            </label>
                            <p class="text-xs sm:text-sm text-gray-500 mt-3 sm:mt-4 px-2">{{ t.dashboard.maxSize }}</p>
                        </div>
                    </div>
                </div>

                <!-- Files Grid -->
                <div v-if="files && files.length > 0">
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4 sm:mb-6">{{ t.dashboard.yourFiles }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        <div
                            v-for="file in files"
                            :key="file.id"
                            class="backdrop-blur-xl bg-white/60 border border-white/40 rounded-2xl p-4 sm:p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 relative"
                        >
                            <div class="flex items-start justify-between mb-3 sm:mb-4">
                                <div class="flex-1 min-w-0">
                                    <div class="text-3xl sm:text-4xl mb-2 sm:mb-3">{{ getFileIcon(file.filename) }}</div>
                                    <h3 class="font-semibold text-gray-900 truncate mb-1 text-sm sm:text-base" :title="file.filename">
                                        {{ file.filename }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-gray-500">{{ file.formatted_size }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ file.created_at }}</p>
                                </div>
                            </div>

                            <div v-if="file.is_public" class="mb-3 sm:mb-4 px-2 sm:px-3 py-2 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center space-x-1 sm:space-x-2 min-w-0 flex-1">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"/>
                                        </svg>
                                        <span class="text-xs text-green-700 font-medium truncate">{{ t.dashboard.shared }}</span>
                                    </div>
                                    <button
                                        v-if="file.share_token"
                                        @click.stop="copyShareLink(file)"
                                        type="button"
                                        class="text-xs text-blue-600 hover:text-blue-700 font-medium flex items-center space-x-1 relative z-10 flex-shrink-0"
                                        title="Copy link"
                                    >
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"/>
                                            <path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z"/>
                                        </svg>
                                        <span class="hidden sm:inline text-xs">Copy</span>
                                    </button>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <button
                                    @click.stop="downloadFile(file.id)"
                                    type="button"
                                    class="flex-1 px-3 sm:px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:shadow-lg transition-all duration-200 text-xs sm:text-sm font-medium relative z-10"
                                >
                                    <span class="hidden sm:inline">{{ t.dashboard.download }}</span>
                                    <span class="sm:hidden">Download</span>
                                </button>
                                <button
                                    @click.prevent.stop="openShareModal(file)"
                                    type="button"
                                    class="px-3 sm:px-4 py-2 bg-gradient-to-r from-pink-500 to-pink-600 text-white rounded-lg hover:shadow-lg transition-all duration-200 relative z-10 flex-shrink-0"
                                    :style="{ cursor: 'pointer', pointerEvents: 'auto' }"
                                    title="Bagikan file"
                                >
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" style="pointer-events: none;" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"/>
                                    </svg>
                                </button>
                                <button
                                    @click.prevent.stop="openDeleteModal(file)"
                                    type="button"
                                    class="px-3 sm:px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all duration-200 relative z-10 flex-shrink-0"
                                    :style="{ cursor: 'pointer', pointerEvents: 'auto' }"
                                    title="Hapus file"
                                >
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" style="pointer-events: none;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-12 sm:py-20 backdrop-blur-xl bg-white/40 border border-white/30 rounded-2xl sm:rounded-3xl">
                    <div class="text-5xl sm:text-6xl mb-4 sm:mb-6">📁</div>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2 sm:mb-3 px-4">{{ t.dashboard.noFiles }}</h3>
                    <p class="text-sm sm:text-base text-gray-600 px-4">{{ t.dashboard.uploadFirst }}</p>
                </div>
            </div>
        </div>

        <!-- Share Modal -->
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showShareModal"
                class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4 backdrop-blur-sm"
                @click.self="showShareModal = false"
            >
                <div class="backdrop-blur-2xl bg-white/95 border border-white/40 rounded-2xl sm:rounded-3xl p-5 sm:p-8 max-w-lg w-full shadow-2xl max-h-[90vh] overflow-y-auto">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-4 sm:mb-6">
                        <h3 class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-pink-600 to-blue-600 bg-clip-text text-transparent">
                            {{ t.share.title }}
                        </h3>
                        <button
                            @click="showShareModal = false"
                            class="text-gray-400 hover:text-gray-600 transition-colors p-1"
                        >
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>

                    <!-- File Info -->
                    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-gradient-to-r from-pink-50 to-blue-50 rounded-xl">
                        <div class="flex items-center space-x-2 sm:space-x-3">
                            <div class="text-2xl sm:text-3xl flex-shrink-0">{{ getFileIcon(currentFile?.filename || '') }}</div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm sm:text-base text-gray-700 font-semibold truncate">{{ currentFile?.filename }}</p>
                                <p class="text-xs sm:text-sm text-gray-500">{{ currentFile?.formatted_size }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sharing Modes -->
                    <div class="space-y-3 sm:space-y-4 mb-4 sm:mb-6">
                        <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2 sm:mb-3">
                            {{ t.share.mode }}
                        </label>

                        <!-- Private Mode -->
                        <div
                            @click="shareSettings.is_public = false"
                            :class="[
                                'p-3 sm:p-4 border-2 rounded-lg sm:rounded-xl cursor-pointer transition-all duration-200',
                                !shareSettings.is_public
                                    ? 'border-pink-500 bg-pink-50/50 shadow-md'
                                    : 'border-gray-200 hover:border-gray-300 bg-white'
                            ]"
                        >
                            <div class="flex items-start space-x-2 sm:space-x-3">
                                <div class="flex-shrink-0 mt-0.5 sm:mt-1">
                                    <div :class="[
                                        'w-4 h-4 sm:w-5 sm:h-5 rounded-full border-2 flex items-center justify-center',
                                        !shareSettings.is_public
                                            ? 'border-pink-500 bg-pink-500'
                                            : 'border-gray-300'
                                    ]">
                                        <svg v-if="!shareSettings.is_public" class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <p class="text-sm sm:text-base font-semibold text-gray-900">{{ t.share.private }}</p>
                                    </div>
                                    <p class="text-xs sm:text-sm text-gray-600 mt-1">{{ t.share.privateDesc }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Public Mode -->
                        <div
                            @click="shareSettings.is_public = true"
                            :class="[
                                'p-3 sm:p-4 border-2 rounded-lg sm:rounded-xl cursor-pointer transition-all duration-200',
                                shareSettings.is_public
                                    ? 'border-blue-500 bg-blue-50/50 shadow-md'
                                    : 'border-gray-200 hover:border-gray-300 bg-white'
                            ]"
                        >
                            <div class="flex items-start space-x-2 sm:space-x-3">
                                <div class="flex-shrink-0 mt-0.5 sm:mt-1">
                                    <div :class="[
                                        'w-4 h-4 sm:w-5 sm:h-5 rounded-full border-2 flex items-center justify-center',
                                        shareSettings.is_public
                                            ? 'border-blue-500 bg-blue-500'
                                            : 'border-gray-300'
                                    ]">
                                        <svg v-if="shareSettings.is_public" class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 015.905-.75 1 1 0 001.937-.5A5.002 5.002 0 0010 2z"/>
                                        </svg>
                                        <p class="text-sm sm:text-base font-semibold text-gray-900">{{ t.share.public }}</p>
                                    </div>
                                    <p class="text-xs sm:text-sm text-gray-600 mt-1">{{ t.share.publicDesc }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Share Link Preview (shown if public and has token) -->
                    <div v-if="shareSettings.is_public && currentFile?.share_token" class="mb-4 sm:mb-6 p-3 sm:p-4 bg-gray-50 rounded-lg sm:rounded-xl border border-gray-200">
                        <p class="text-xs sm:text-sm font-medium text-gray-700 mb-2">{{ t.share.shareLink }}</p>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input
                                :value="getShareLink(currentFile)"
                                readonly
                                class="flex-1 px-2 sm:px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs sm:text-sm font-mono text-gray-600"
                            />
                            <button
                                @click="copyShareLink"
                                class="px-3 sm:px-4 py-2 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-lg hover:shadow-lg transition-all duration-200 text-xs sm:text-sm font-medium whitespace-nowrap"
                            >
                                {{ t.share.copy }}
                            </button>
                        </div>
                    </div>

                    <!-- Info message for public mode -->
                    <div v-if="shareSettings.is_public" class="mb-4 sm:mb-6 p-2.5 sm:p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-start space-x-1.5 sm:space-x-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-xs sm:text-sm text-blue-800">
                                Mode publik memberikan akses penuh (lihat, edit, hapus) kepada siapa saja yang memiliki link.
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                        <button
                            @click="showShareModal = false"
                            class="w-full sm:flex-1 px-4 sm:px-6 py-2.5 sm:py-3 border-2 border-gray-300 text-gray-700 rounded-lg sm:rounded-xl hover:bg-gray-50 transition-colors font-semibold text-sm sm:text-base"
                        >
                            {{ t.share.cancel }}
                        </button>
                        <button
                            @click="updateSharing"
                            :disabled="currentFile?.is_public === shareSettings.is_public"
                            :class="[
                                'w-full sm:flex-1 px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg sm:rounded-xl font-semibold transition-all duration-200 text-sm sm:text-base',
                                currentFile?.is_public === shareSettings.is_public
                                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                    : 'bg-gradient-to-r from-pink-500 to-blue-600 text-white hover:shadow-xl'
                            ]"
                        >
                            {{ t.share.save }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Delete Confirmation Modal -->
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showDeleteModal"
                class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4 backdrop-blur-sm"
                @click.self="cancelDelete"
            >
                <div class="backdrop-blur-2xl bg-white/95 border border-white/40 rounded-2xl sm:rounded-3xl p-5 sm:p-8 max-w-md w-full shadow-2xl">
                    <!-- Icon -->
                    <div class="flex justify-center mb-4 sm:mb-6">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 sm:w-10 sm:h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Header -->
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 text-center mb-2 sm:mb-3">
                        Hapus File?
                    </h3>
                    
                    <!-- File Info -->
                    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-gray-50 rounded-lg sm:rounded-xl">
                        <div class="flex items-center space-x-2 sm:space-x-3">
                            <div class="text-xl sm:text-2xl flex-shrink-0">{{ getFileIcon(fileToDelete?.filename || '') }}</div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm sm:text-base text-gray-700 font-semibold truncate">{{ fileToDelete?.filename }}</p>
                                <p class="text-xs sm:text-sm text-gray-500">{{ fileToDelete?.formatted_size }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Warning Message -->
                    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-red-50 border border-red-200 rounded-lg sm:rounded-xl">
                        <div class="flex items-start space-x-1.5 sm:space-x-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-xs sm:text-sm text-red-800">
                                File yang dihapus tidak dapat dikembalikan. Tindakan ini bersifat permanen.
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                        <button
                            @click="cancelDelete"
                            class="w-full sm:flex-1 px-4 sm:px-6 py-2.5 sm:py-3 border-2 border-gray-300 text-gray-700 rounded-lg sm:rounded-xl hover:bg-gray-50 transition-colors font-semibold text-sm sm:text-base"
                        >
                            Batal
                        </button>
                        <button
                            @click="confirmDelete"
                            class="w-full sm:flex-1 px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg sm:rounded-xl hover:shadow-xl transition-all duration-200 font-semibold text-sm sm:text-base"
                        >
                            Hapus File
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </AuthenticatedLayout>
</template>
