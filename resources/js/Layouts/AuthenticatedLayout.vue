<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useI18n } from '@/composables/useI18n';
import LanguageToggle from '@/Components/LanguageToggle.vue';

const { t } = useI18n();
const showingNavigationDropdown = ref(false);

const logout = () => {
    router.post(route('logout'));
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-blue-50 to-purple-50">
        <nav class="bg-white/80 backdrop-blur-lg border-b border-pink-100 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <Link :href="route('dashboard')" class="flex items-center space-x-3">
                            <img src="/MiniDrive.png" alt="MiniDrive" class="h-10 w-10" />
                            <span class="text-2xl font-bold bg-gradient-to-r from-pink-500 to-blue-600 bg-clip-text text-transparent">
                                MiniDrive
                            </span>
                        </Link>

                        <div class="hidden md:ml-10 md:flex md:space-x-8">
                            <Link
                                :href="route('dashboard')"
                                :class="[
                                    route().current('dashboard')
                                        ? 'border-pink-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                    'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors',
                                ]"
                            >
                                {{ t.nav.myFiles }}
                            </Link>
                        </div>
                    </div>

                    <div class="hidden md:flex md:items-center md:space-x-6">
                        <!-- Language Toggle -->
                        <LanguageToggle />

                        <div class="relative">
                            <button
                                @click="showingNavigationDropdown = !showingNavigationDropdown"
                                class="flex items-center space-x-3 px-4 py-2 rounded-lg hover:bg-pink-50 transition-colors"
                            >
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-500 to-blue-600 flex items-center justify-center text-white font-semibold">
                                    {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                                </div>
                                <span class="text-gray-700 font-medium">{{ $page.props.auth.user.name }}</span>
                                <svg
                                    class="w-4 h-4 text-gray-500 transition-transform"
                                    :class="{ 'rotate-180': showingNavigationDropdown }"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>

                            <div
                                v-show="showingNavigationDropdown"
                                class="absolute right-0 mt-2 w-48 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5"
                                @click="showingNavigationDropdown = false"
                            >
                                <div class="py-1">
                                    <Link
                                        :href="route('profile.edit')"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-pink-50 transition-colors"
                                    >
                                        {{ t.nav.profile }}
                                    </Link>
                                    <button
                                        @click="logout"
                                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"
                                    >
                                        {{ t.nav.logout }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center md:hidden space-x-2">
                        <LanguageToggle />
                        <button
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-pink-50 transition-colors"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    :class="{
                                        hidden: showingNavigationDropdown,
                                        'inline-flex': !showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    :class="{
                                        hidden: !showingNavigationDropdown,
                                        'inline-flex': showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div
                :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }"
                class="md:hidden"
            >
                <div class="pt-2 pb-3 space-y-1">
                    <Link
                        :href="route('dashboard')"
                        :class="[
                            route().current('dashboard')
                                ? 'bg-pink-50 border-pink-500 text-pink-700'
                                : 'border-transparent text-gray-600 hover:bg-pink-50 hover:border-pink-300 hover:text-gray-800',
                            'block pl-3 pr-4 py-2 border-l-4 text-base font-medium transition-colors',
                        ]"
                    >
                        {{ t.nav.myFiles }}
                    </Link>
                </div>

                <div class="pt-4 pb-1 border-t border-gray-200">
                    <div class="px-4">
                        <div class="font-medium text-base text-gray-800">
                            {{ $page.props.auth.user.name }}
                        </div>
                        <div class="font-medium text-sm text-gray-500">
                            {{ $page.props.auth.user.email }}
                        </div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <Link
                            :href="route('profile.edit')"
                            class="block px-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-pink-50 transition-colors"
                        >
                            {{ t.nav.profile }}
                        </Link>
                        <button
                            @click="logout"
                            class="block w-full text-left px-4 py-2 text-base font-medium text-red-600 hover:bg-red-50 transition-colors"
                        >
                            {{ t.nav.logout }}
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <slot />
        </main>
    </div>
</template>
