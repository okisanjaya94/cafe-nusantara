<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-stone-100 via-amber-50 to-stone-100 px-4 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <Link href="/" class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-600 to-amber-800 flex items-center justify-center shadow-lg shadow-amber-200">
                        <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-stone-800 tracking-tight">Kopi <span class="text-amber-700">Nusantara</span></span>
                </Link>
            </div>

            <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-stone-200 p-8">
                <slot />
            </div>

            <p class="text-center text-xs text-stone-400 mt-6">&copy; {{ new Date().getFullYear() }} Kopi Nusantara. All rights reserved.</p>
        </div>
    </div>
</template>
