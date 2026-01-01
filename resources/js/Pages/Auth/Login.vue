<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useI18n } from '@/composables/useI18n';
import LanguageToggle from '@/Components/LanguageToggle.vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const { t } = useI18n();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Masuk - MiniDrive" />

    <div class="min-h-screen bg-gradient-to-br from-pink-100 via-blue-100 to-purple-100 flex items-center justify-center p-4 relative overflow-hidden">
        <!-- Animated Background Blobs -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        </div>

        <!-- Language Toggle - Fixed Position -->
        <div class="fixed top-6 right-6 z-50">
            <LanguageToggle />
        </div>

        <div class="max-w-md w-full relative">
            <!-- Logo -->
            <div class="text-center mb-8">
                <Link href="/" class="flex items-center justify-center space-x-3 mb-4">
                    <img src="/MiniDrive.png" alt="MiniDrive" class="h-14 w-14" />
                    <span class="text-4xl font-bold bg-gradient-to-r from-pink-500 to-blue-600 bg-clip-text text-transparent">
                        MiniDrive
                    </span>
                </Link>
                <h2 class="text-2xl font-bold text-gray-800">{{ t.auth.welcomeBack }}</h2>
                <p class="text-gray-600 mt-2">{{ t.auth.signInAccess }}</p>
            </div>

            <!-- Status Message -->
            <div v-if="status" class="mb-4 font-medium text-sm text-green-600 backdrop-blur-xl bg-green-50/80 border border-green-200/50 p-4 rounded-2xl">
                {{ status }}
            </div>

            <!-- Login Form -->
            <div class="backdrop-blur-xl bg-white/60 border border-white/40 rounded-3xl shadow-2xl p-8">
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ t.auth.email }}
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all backdrop-blur-xl bg-white/80"
                            placeholder="nama@email.com"
                        />
                        <div v-if="form.errors.email" class="mt-2 text-sm text-red-600">
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ t.auth.password }}
                        </label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all backdrop-blur-xl bg-white/80"
                            placeholder="••••••••"
                        />
                        <div v-if="form.errors.password" class="mt-2 text-sm text-red-600">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="rounded border-gray-300 text-pink-600 shadow-sm focus:ring-pink-500"
                            />
                            <span class="ml-2 text-sm text-gray-600">{{ t.auth.rememberMe }}</span>
                        </label>

                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-sm text-pink-600 hover:text-pink-700 font-medium"
                        >
                            {{ t.auth.forgotPassword }}
                        </Link>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full px-6 py-3 bg-gradient-to-r from-pink-500 to-blue-600 text-white rounded-xl hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="!form.processing">{{ t.auth.signIn }}</span>
                        <span v-else>{{ t.auth.signingIn }}</span>
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        {{ t.auth.noAccount }}
                        <Link
                            :href="route('register')"
                            class="text-pink-600 hover:text-pink-700 font-semibold"
                        >
                            {{ t.auth.signUp }}
                        </Link>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>{{ t.auth.footer }}</p>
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
