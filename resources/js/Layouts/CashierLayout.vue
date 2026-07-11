<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const user = usePage().props.auth.user;
</script>

<template>
    <div class="min-h-screen bg-stone-50">
        <header class="bg-white border-b border-stone-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-3">
                        <svg class="w-7 h-7 text-amber-700" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                        <h1 class="text-lg font-bold text-stone-800">POS - Point of Sale</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-stone-500">Kasir: <strong class="text-stone-700">{{ user?.name }}</strong></span>
                        <div class="w-px h-6 bg-stone-200"></div>
                        <Link :href="route('home')" class="text-sm text-stone-500 hover:text-amber-700 transition">Website</Link>
                        <Link :href="route('logout')" method="post" as="button"
                            class="text-sm text-red-500 hover:text-red-700 transition font-medium">Logout</Link>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div v-if="$page.props.flash?.success"
                class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                {{ $page.props.flash.success }}
            </div>
            <slot />
        </main>
    </div>
</template>
