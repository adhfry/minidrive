<script setup>
import { Head } from '@inertiajs/vue3';
import { useI18n } from '@/composables/useI18n';
import LanguageToggle from '@/Components/LanguageToggle.vue';

const props = defineProps({
    file: Object,
});

const { t } = useI18n();

const downloadFile = () => {
    window.location.href = route('files.shared.download', route().params.token);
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
    <Head :title="`File Dibagikan - ${file.filename}`" />

    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-blue-50 to-purple-50 flex items-center justify-center p-4 relative overflow-hidden">
        <!-- Animated Background Blobs -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        </div>

        <!-- Language Toggle - Fixed Position -->
        <div class="fixed top-6 right-6 z-50">
            <LanguageToggle />
        </div>

        <div class="max-w-2xl w-full relative">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <img src="/MiniDrive.png" alt="MiniDrive" class="h-12 w-12" />
                    <span class="text-3xl font-bold bg-gradient-to-r from-pink-500 to-blue-600 bg-clip-text text-transparent">
                        MiniDrive
                    </span>
                </div>
                <p class="text-gray-600">{{ t.sharedFile.someoneShared }}</p>
            </div>

            <!-- File Card -->
            <div class="backdrop-blur-xl bg-white/60 border border-white/40 rounded-3xl p-8 shadow-2xl">
                <div class="text-center mb-8">
                    <div class="text-7xl mb-6">{{ getFileIcon(file.filename) }}</div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2 break-all">
                        {{ file.filename }}
                    </h1>
                    <p class="text-xl text-gray-600 mb-1">{{ file.formatted_size }}</p>
                    <p class="text-sm text-gray-400">{{ file.created_at }}</p>
                </div>

                <div class="bg-gradient-to-r from-pink-50 to-blue-50 rounded-2xl p-6 mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">{{ t.sharedFile.sharedBy }}</p>
                            <p class="font-semibold text-gray-900">{{ file.owner }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">{{ t.sharedFile.permission }}</p>
                            <div class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                                {{ file.permission }}
                            </div>
                        </div>
                    </div>
                </div>

                <button
                    @click="downloadFile"
                    class="w-full px-8 py-4 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-full hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-200 font-semibold text-lg flex items-center justify-center space-x-3"
                >
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ t.sharedFile.downloadFile }}</span>
                </button>

                <div class="mt-6 text-center">
                    <a href="/" class="text-pink-600 hover:text-pink-700 font-medium">
                        {{ t.sharedFile.wantOwn }}
                    </a>
                </div>
            </div>

            <!-- Security Info -->
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>{{ t.sharedFile.secureShare }}</p>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes blob {
    0%, 100% {
        transform: translate(0px, 0px) scale(1);
    }
    33% {
        transform: translate(30px, -50px) scale(1.1);
    }
    66% {
        transform: translate(-20px, 20px) scale(0.9);
    }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}
</style>
