<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useI18n } from '@/composables/useI18n';
import LanguageToggle from '@/Components/LanguageToggle.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const { t } = useI18n();
const showAbout = ref(false);
</script>

<template>
    <Head title="MiniDrive - Cloud Storage Revolution" />
    
    <div class="min-h-screen relative overflow-hidden bg-gradient-to-br from-pink-100 via-blue-100 to-purple-100">
        <!-- Animated Background Blobs -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
        </div>

        <!-- Glass Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="backdrop-blur-xl bg-white/30 border border-white/20 rounded-2xl shadow-2xl px-6 py-4">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <img src="/MiniDrive.png" alt="MiniDrive" class="h-10 w-10" />
                            <span class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-blue-600 bg-clip-text text-transparent">
                                MiniDrive
                            </span>
                        </div>
                        
                        <div class="hidden md:flex items-center space-x-6">
                            <button @click="showAbout = true" class="text-gray-700 hover:text-pink-600 font-medium transition-colors">
                                {{ t.nav.about }}
                            </button>
                            <a href="#features" class="text-gray-700 hover:text-pink-600 font-medium transition-colors">
                                {{ t.nav.features }}
                            </a>
                            
                            <!-- Language Toggle -->
                            <LanguageToggle />
                            
                            <div v-if="canLogin" class="flex items-center space-x-4">
                                <Link
                                    :href="route('login')"
                                    class="text-gray-700 hover:text-pink-600 font-medium transition-colors"
                                >
                                    {{ t.nav.login }}
                                </Link>
                                <Link
                                    v-if="canRegister"
                                    :href="route('register')"
                                    class="px-6 py-2.5 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-xl hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold"
                                >
                                    {{ t.nav.getStarted }}
                                </Link>
                            </div>
                        </div>

                        <!-- Mobile Menu -->
                        <div class="md:hidden flex items-center space-x-2">
                            <LanguageToggle />
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="px-4 py-2 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-xl text-sm font-semibold"
                            >
                                Start
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="relative pt-32 pb-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <div class="inline-block mb-6">
                        <div class="backdrop-blur-xl bg-white/30 border border-white/20 rounded-full px-6 py-2 shadow-lg">
                            <span class="text-pink-600 font-semibold">{{ t.hero.badge }}</span>
                        </div>
                    </div>
                    
                    <h1 class="text-6xl sm:text-7xl lg:text-8xl font-bold mb-8 leading-tight">
                        <span class="bg-gradient-to-r from-pink-600 via-purple-600 to-blue-600 bg-clip-text text-transparent">
                            {{ t.hero.title1 }}
                        </span>
                        <br />
                        <span class="text-gray-800">{{ t.hero.title2 }}</span>
                    </h1>
                    
                    <p class="text-xl sm:text-2xl text-gray-600 max-w-3xl mx-auto mb-12 leading-relaxed">
                        {{ t.hero.subtitle }}
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <Link
                            :href="route('register')"
                            class="group relative px-10 py-4 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-2xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 font-bold text-lg flex items-center space-x-3"
                        >
                            <span>{{ t.hero.startFree }}</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </Link>
                        <button
                            @click="showAbout = true"
                            class="px-10 py-4 backdrop-blur-xl bg-white/40 border border-white/30 text-gray-700 rounded-2xl hover:bg-white/60 transition-all duration-300 font-bold text-lg shadow-lg"
                        >
                            {{ t.hero.learnMore }}
                        </button>
                    </div>
                </div>

                <!-- Hero Illustration (same as before) -->
                <div class="relative max-w-5xl mx-auto">
                    <div class="backdrop-blur-2xl bg-white/40 border border-white/30 rounded-3xl p-8 shadow-2xl">
                        <div class="aspect-video bg-gradient-to-br from-pink-200 via-purple-200 to-blue-200 rounded-2xl flex items-center justify-center relative overflow-hidden">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="relative w-full h-full max-w-3xl">
                                    <div class="absolute top-10 left-10 backdrop-blur-xl bg-white/60 border border-white/40 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-transform duration-300 animate-float">
                                        <div class="flex items-center space-x-4">
                                            <div class="text-5xl">📄</div>
                                            <div>
                                                <p class="font-bold text-gray-800">Project.pdf</p>
                                                <p class="text-sm text-gray-600">2.4 MB</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="absolute top-10 right-10 backdrop-blur-xl bg-white/60 border border-white/40 rounded-2xl p-6 shadow-xl transform hover:scale-105 transition-transform duration-300 animate-float animation-delay-1000">
                                        <div class="flex items-center space-x-4">
                                            <div class="text-5xl">🖼️</div>
                                            <div>
                                                <p class="font-bold text-gray-800">Design.png</p>
                                                <p class="text-sm text-gray-600">1.8 MB</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 backdrop-blur-xl bg-white/60 border border-white/40 rounded-2xl p-6 shadow-xl hover:scale-105 transition-transform duration-300 animate-float animation-delay-2000">
                                        <div class="flex items-center space-x-4">
                                            <div class="text-5xl">📊</div>
                                            <div>
                                                <p class="font-bold text-gray-800">Report.xlsx</p>
                                                <p class="text-sm text-gray-600">856 KB</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                        <div class="backdrop-blur-2xl bg-white/70 border border-white/50 rounded-full p-8 shadow-2xl">
                                            <svg class="w-16 h-16 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="relative py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-5xl font-bold text-gray-900 mb-4">{{ t.features.title }}</h2>
                    <p class="text-xl text-gray-600">{{ t.features.subtitle }}</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="group">
                        <div class="backdrop-blur-xl bg-white/40 border border-white/30 rounded-3xl p-8 hover:bg-white/60 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z"/>
                                    <path d="M9 13h2v5a1 1 0 11-2 0v-5z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ t.features.dragDrop.title }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ t.features.dragDrop.desc }}</p>
                        </div>
                    </div>

                    <div class="group">
                        <div class="backdrop-blur-xl bg-white/40 border border-white/30 rounded-3xl p-8 hover:bg-white/60 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ t.features.sharing.title }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ t.features.sharing.desc }}</p>
                        </div>
                    </div>

                    <div class="group">
                        <div class="backdrop-blur-xl bg-white/40 border border-white/30 rounded-3xl p-8 hover:bg-white/60 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ t.features.security.title }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ t.features.security.desc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="relative py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="backdrop-blur-xl bg-white/40 border border-white/30 rounded-3xl p-12 shadow-2xl">
                    <div class="grid md:grid-cols-3 gap-8 text-center">
                        <div>
                            <div class="text-5xl font-bold bg-gradient-to-r from-pink-600 to-pink-700 bg-clip-text text-transparent mb-2">100MB</div>
                            <p class="text-gray-600 font-medium">{{ t.stats.maxFileSize }}</p>
                        </div>
                        <div>
                            <div class="text-5xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent mb-2">∞</div>
                            <p class="text-gray-600 font-medium">{{ t.stats.filesStorage }}</p>
                        </div>
                        <div>
                            <div class="text-5xl font-bold bg-gradient-to-r from-purple-600 to-purple-700 bg-clip-text text-transparent mb-2">100%</div>
                            <p class="text-gray-600 font-medium">{{ t.stats.secureFast }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="relative py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <div class="backdrop-blur-xl bg-gradient-to-r from-pink-500/30 to-blue-600/30 border border-white/30 rounded-3xl p-12 shadow-2xl">
                    <h2 class="text-5xl font-bold text-gray-900 mb-6">{{ t.cta.title }}</h2>
                    <p class="text-xl text-gray-700 mb-8">{{ t.cta.subtitle }}</p>
                    <Link
                        :href="route('register')"
                        class="inline-block px-12 py-4 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-2xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 font-bold text-xl"
                    >
                        {{ t.cta.createAccount }}
                    </Link>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="relative py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="backdrop-blur-xl bg-white/30 border border-white/20 rounded-2xl p-8 shadow-xl">
                    <div class="text-center">
                        <div class="flex items-center justify-center space-x-3 mb-4">
                            <img src="/MiniDrive.png" alt="MiniDrive" class="h-8 w-8" />
                            <span class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-blue-600 bg-clip-text text-transparent">
                                MiniDrive
                            </span>
                        </div>
                        <p class="text-gray-600 mb-4">{{ t.footer.tagline }}</p>
                        <button
                            @click="showAbout = true"
                            class="text-pink-600 hover:text-pink-700 font-semibold hover:underline"
                        >
                            {{ t.footer.viewDetails }}
                        </button>
                        <div class="mt-6 pt-6 border-t border-gray-300">
                            <p class="text-sm text-gray-500">{{ t.footer.copyright }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- About Modal -->
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showAbout"
                class="fixed inset-0 z-50 overflow-y-auto"
                @click.self="showAbout = false"
            >
                <div class="min-h-screen px-4 flex items-center justify-center">
                    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>
                    
                    <div class="relative backdrop-blur-2xl bg-white/90 border border-white/40 rounded-3xl max-w-4xl w-full shadow-2xl overflow-hidden">
                        <button
                            @click="showAbout = false"
                            class="absolute top-6 right-6 w-10 h-10 rounded-full backdrop-blur-xl bg-white/60 hover:bg-white/80 flex items-center justify-center transition-colors z-10"
                        >
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>

                        <div class="p-12">
                            <div class="text-center mb-12">
                                <div class="inline-block backdrop-blur-xl bg-gradient-to-r from-pink-500/20 to-blue-600/20 border border-white/30 rounded-2xl px-6 py-3 mb-6">
                                    <span class="text-pink-600 font-bold text-lg">{{ t.about.badge }}</span>
                                </div>
                                <h2 class="text-5xl font-bold bg-gradient-to-r from-pink-600 to-blue-600 bg-clip-text text-transparent mb-4">
                                    {{ t.about.title }}
                                </h2>
                                <p class="text-xl text-gray-600">{{ t.about.subtitle }}</p>
                            </div>

                            <div class="mb-12">
                                <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">{{ t.about.teamTitle }}</h3>
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div class="backdrop-blur-xl bg-white/60 border border-white/40 rounded-2xl p-6 hover:shadow-xl transition-all duration-300">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-pink-500 to-pink-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                                                A
                                            </div>
                                            <div>
                                                <h4 class="text-xl font-bold text-gray-900">Ahda Firly Barori</h4>
                                                <p class="text-pink-600 font-semibold">NIM: 2302310186</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="backdrop-blur-xl bg-white/60 border border-white/40 rounded-2xl p-6 hover:shadow-xl transition-all duration-300">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                                                S
                                            </div>
                                            <div>
                                                <h4 class="text-xl font-bold text-gray-900">RA. Shofia Tasmin Maulida</h4>
                                                <p class="text-blue-600 font-semibold">NIM: 2302310162</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="backdrop-blur-xl bg-gradient-to-r from-purple-500/10 to-pink-500/10 border border-white/40 rounded-2xl p-8 mb-8">
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">{{ t.about.courseInfo.course }}</p>
                                        <p class="text-lg font-bold text-gray-900">{{ t.about.courseInfo.courseName }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">{{ t.about.courseInfo.lecturer }}</p>
                                        <p class="text-lg font-bold text-gray-900">{{ t.about.courseInfo.lecturerName }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">{{ t.about.courseInfo.class }}</p>
                                        <p class="text-lg font-bold text-gray-900">{{ t.about.courseInfo.className }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">{{ t.about.courseInfo.faculty }}</p>
                                        <p class="text-lg font-bold text-gray-900">{{ t.about.courseInfo.facultyName }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center backdrop-blur-xl bg-white/60 border border-white/40 rounded-2xl p-6">
                                <div class="inline-block w-16 h-16 rounded-full bg-gradient-to-br from-pink-600 to-blue-600 flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ t.about.university }}</h3>
                                <p class="text-gray-600">{{ t.about.facultyShort }}</p>
                            </div>

                            <div class="mt-8 pt-8 border-t border-gray-300">
                                <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">{{ t.about.techStack }}</h3>
                                <div class="flex flex-wrap justify-center gap-3">
                                    <span class="px-4 py-2 backdrop-blur-xl bg-white/60 border border-white/40 rounded-full text-sm font-semibold text-gray-700">Laravel</span>
                                    <span class="px-4 py-2 backdrop-blur-xl bg-white/60 border border-white/40 rounded-full text-sm font-semibold text-gray-700">Vue.js</span>
                                    <span class="px-4 py-2 backdrop-blur-xl bg-white/60 border border-white/40 rounded-full text-sm font-semibold text-gray-700">Inertia.js</span>
                                    <span class="px-4 py-2 backdrop-blur-xl bg-white/60 border border-white/40 rounded-full text-sm font-semibold text-gray-700">Tailwind CSS</span>
                                    <span class="px-4 py-2 backdrop-blur-xl bg-white/60 border border-white/40 rounded-full text-sm font-semibold text-gray-700">MySQL</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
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

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-20px);
    }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animation-delay-1000 {
    animation-delay: 1s;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

.backdrop-blur-xl {
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.backdrop-blur-2xl {
    backdrop-filter: blur(40px);
    -webkit-backdrop-filter: blur(40px);
}
</style>
