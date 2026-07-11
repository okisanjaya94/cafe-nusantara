<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const user = usePage().props.auth.user;
const sidebarOpen = ref(false);
</script>

<template>
    <div class="min-h-screen bg-stone-100 flex">
        <div :class="['fixed inset-0 bg-black/50 z-40 md:hidden transition-opacity', sidebarOpen ? 'opacity-100' : 'opacity-0 pointer-events-none']" @click="sidebarOpen = false"></div>

        <aside :class="['fixed md:sticky top-0 left-0 z-50 h-screen w-64 bg-gradient-to-b from-amber-900 to-amber-950 text-amber-100 flex-shrink-0 transition-transform duration-300 md:translate-x-0', sidebarOpen ? 'translate-x-0' : '-translate-x-full']">
            <div class="p-6 border-b border-amber-800/50">
                <div class="flex items-center justify-between">
                    <Link :href="route('admin.dashboard')" class="text-xl font-bold text-white tracking-tight">
                        <span class="text-amber-400">&#9679;</span> Panel Admin
                    </Link>
                    <button @click="sidebarOpen = false" class="md:hidden text-amber-300 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <nav class="px-3 py-4 space-y-1">
                <Link :href="route('admin.dashboard')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-800/60 transition"
                    :class="{ 'bg-amber-800/80 text-white shadow-sm': $page.url === '/admin/dashboard' }">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                    <span class="font-medium">Dashboard</span>
                </Link>
                <Link :href="route('admin.menus.index')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-800/60 transition"
                    :class="{ 'bg-amber-800/80 text-white shadow-sm': $page.url.startsWith('/admin/menus') }">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                    <span class="font-medium">Menu</span>
                </Link>
                <Link :href="route('admin.orders.index')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-800/60 transition"
                    :class="{ 'bg-amber-800/80 text-white shadow-sm': $page.url.startsWith('/admin/orders') }">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V6h16v12z"/><path d="M6 8h12v2H6zm0 4h8v2H6z"/></svg>
                    <span class="font-medium">Pesanan</span>
                </Link>
                <Link :href="route('admin.blogs.index')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-800/60 transition"
                    :class="{ 'bg-amber-800/80 text-white shadow-sm': $page.url.startsWith('/admin/blogs') }">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4H20V6H4V4ZM4 8H20V10H4V8ZM4 12H14V14H4V12ZM4 16H18V18H4V16Z"/></svg>
                    <span class="font-medium">Blog</span>
                </Link>
                <Link :href="route('admin.profile.edit')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-800/60 transition"
                    :class="{ 'bg-amber-800/80 text-white shadow-sm': $page.url.startsWith('/admin/profile') }">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    <span class="font-medium">Profil Cafe</span>
                </Link>
                <Link :href="route('admin.users.index')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-800/60 transition"
                    :class="{ 'bg-amber-800/80 text-white shadow-sm': $page.url.startsWith('/admin/users') }">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    <span class="font-medium">User</span>
                </Link>
            </nav>

            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-amber-800/50">
                <div class="flex items-center gap-3 px-4 py-2 text-amber-200/80 text-sm">
                    <div class="w-8 h-8 rounded-full bg-amber-700 flex items-center justify-center text-white font-bold text-sm">
                        {{ user?.name?.charAt(0)?.toUpperCase() || 'A' }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-white truncate">{{ user?.name }}</p>
                    </div>
                </div>
                <div class="mt-2 space-y-0.5">
                    <Link :href="route('home')" class="flex items-center gap-2 px-4 py-2 text-sm text-amber-200/70 hover:text-white hover:bg-amber-800/40 rounded-lg transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                        Ke Website
                    </Link>
                    <Link :href="route('profile.edit')" class="flex items-center gap-2 px-4 py-2 text-sm text-amber-200/70 hover:text-white hover:bg-amber-800/40 rounded-lg transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        Akun Saya
                    </Link>
                    <Link :href="route('logout')" method="post" as="button"
                        class="flex items-center gap-2 w-full px-4 py-2 text-sm text-amber-200/70 hover:text-red-300 hover:bg-amber-800/40 rounded-lg transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                        Logout
                    </Link>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-h-screen">
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md shadow-sm border-b border-stone-200">
                <div class="flex items-center justify-between px-4 md:px-8 h-16">
                    <button @click="sidebarOpen = true" class="md:hidden p-2 text-stone-600 hover:bg-stone-100 rounded-lg transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="flex-1"></div>
                    <div class="flex items-center gap-4">
                        <Link :href="route('home')"
                            class="hidden sm:inline-flex items-center gap-1.5 text-sm text-stone-500 hover:text-amber-700 transition font-medium">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                            Website
                        </Link>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 md:p-8">
                <div v-if="$page.props.flash?.success"
                    class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm font-medium shadow-sm">
                    <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error"
                    class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm font-medium shadow-sm">
                    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    {{ $page.props.flash.error }}
                </div>
                <slot />
            </main>
        </div>
    </div>
</template>
