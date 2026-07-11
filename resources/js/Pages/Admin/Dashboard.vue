<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    stats: Object,
});

function formatPrice(value) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(value || 0);
}
</script>

<template>
    <AdminLayout>
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-stone-800">Dashboard</h1>
            <p class="text-stone-500 mt-1">Selamat datang kembali! Berikut ringkasan data cafe.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-700" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V6h16v12z"/><path d="M6 8h12v2H6zm0 4h8v2H6z" fill="currentColor"/></svg>
                    </div>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Hari Ini</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Pesanan Hari Ini</p>
                <p class="text-3xl font-bold text-stone-800 mt-1">{{ stats.todayOrders }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-700" fill="currentColor" viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Pendapatan</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold text-stone-800 mt-1">{{ formatPrice(stats.todayRevenue) }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-700" fill="currentColor" viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Bulan Ini</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Pendapatan Bulan Ini</p>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ formatPrice(stats.monthRevenue) }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-violet-700" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V6h16v12z"/><path d="M6 8h12v2H6zm0 4h8v2H6z" fill="currentColor"/></svg>
                    </div>
                    <span class="text-xs font-medium text-violet-600 bg-violet-50 px-2 py-1 rounded-full">Total</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Total Pesanan</p>
                <p class="text-3xl font-bold text-stone-800 mt-1">{{ stats.totalOrders }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-700" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Menu</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Total Menu</p>
                <p class="text-3xl font-bold text-stone-800 mt-1">{{ stats.totalMenus }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-sky-700" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4H20V6H4V4ZM4 8H20V10H4V8ZM4 12H14V14H4V12ZM4 16H18V18H4V16Z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-sky-600 bg-sky-50 px-2 py-1 rounded-full">Blog</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Total Artikel</p>
                <p class="text-3xl font-bold text-stone-800 mt-1">{{ stats.totalBlogs }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Published</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Artikel Dipublikasi</p>
                <p class="text-3xl font-bold text-stone-800 mt-1">{{ stats.publishedBlogs }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-violet-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-violet-600 bg-violet-50 px-2 py-1 rounded-full">Profil</span>
                </div>
                <p class="text-stone-500 text-sm font-medium">Profil Cafe</p>
                <p class="text-3xl font-bold mt-1" :class="stats.profileComplete ? 'text-emerald-600' : 'text-red-500'">
                    {{ stats.profileComplete ? 'Lengkap' : 'Belum' }}
                </p>
            </div>
        </div>
    </AdminLayout>
</template>
