<script setup>
import { useI18n } from '@/composables/useI18n'

const { locale, toggleLocale } = useI18n()
</script>

<template>
    <button
        @click="toggleLocale"
        class="flex items-center space-x-2 px-3 py-2 backdrop-blur-xl bg-white/40 border border-white/30 rounded-xl hover:bg-white/60 transition-all duration-200 shadow-lg group"
        :title="locale === 'id' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia'"
    >
        <!-- Indonesia Flag -->
        <div v-if="locale === 'id'" class="flex items-center space-x-2">
            <svg class="w-6 h-4" viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">
                <rect fill="#FF0000" width="900" height="300"/>
                <rect fill="#FFFFFF" y="300" width="900" height="300"/>
            </svg>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-pink-600 transition-colors">ID</span>
        </div>

        <!-- English Flag (UK) -->
        <div v-else class="flex items-center space-x-2">
            <svg class="w-6 h-4" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg">
                <clipPath id="s">
                    <path d="M0,0 v30 h60 v-30 z"/>
                </clipPath>
                <clipPath id="t">
                    <path d="M30,15 h30 v15 z v-15 h-30 z h-30 v15 z v-15 h30 z"/>
                </clipPath>
                <g clip-path="url(#s)">
                    <path d="M0,0 v30 h60 v-30 z" fill="#012169"/>
                    <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/>
                    <path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t)" stroke="#C8102E" stroke-width="4"/>
                    <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/>
                    <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/>
                </g>
            </svg>
            <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-600 transition-colors">EN</span>
        </div>

        <!-- Arrow Icon -->
        <svg class="w-4 h-4 text-gray-500 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
        </svg>
    </button>
</template>
