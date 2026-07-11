<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    menus: Object,
});

function destroy(id) {
    if (confirm('Hapus menu ini?')) {
        router.delete(route('admin.menus.destroy', id));
    }
}
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-stone-800">Menu</h1>
                <p class="text-stone-500 mt-1">Kelola daftar menu cafe</p>
            </div>
            <Link :href="route('admin.menus.create')"
                class="inline-flex items-center gap-2 bg-amber-700 hover:bg-amber-800 text-white px-5 py-2.5 rounded-xl font-medium transition shadow-md shadow-amber-200">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Tambah Menu
            </Link>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-200">
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Menu</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Kategori</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Harga</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <tr v-for="menu in menus.data" :key="menu.id" class="hover:bg-stone-50/80 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-stone-100 overflow-hidden flex-shrink-0">
                                        <img v-if="menu.image" :src="`/storage/${menu.image}`" :alt="menu.name" class="w-full h-full object-cover" />
                                        <div v-else class="w-full h-full flex items-center justify-center text-stone-300">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="font-medium text-stone-800">{{ menu.name }}</p>
                                        <p v-if="menu.description" class="text-stone-400 text-xs line-clamp-1 mt-0.5">{{ menu.description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-600">{{ menu.category?.name || '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-amber-700">Rp {{ Number(menu.price).toLocaleString('id-ID') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-1.5">
                                    <span :class="menu.is_active ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-stone-500 bg-stone-100 border-stone-200'"
                                        class="px-2.5 py-1 rounded-lg text-xs font-medium border">
                                        {{ menu.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                    <span v-if="menu.is_featured"
                                        class="text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg text-xs font-medium">
                                        Unggulan
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="route('admin.menus.edit', menu.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-amber-700 hover:text-white hover:bg-amber-700 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                        Edit
                                    </Link>
                                    <button @click="destroy(menu.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-red-600 hover:text-white hover:bg-red-600 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="menus.data.length === 0">
                            <td colspan="5" class="px-6 py-16 text-center">
                                <svg class="w-12 h-12 text-stone-300 mx-auto mb-3" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                                <p class="text-stone-500 font-medium">Belum ada menu</p>
                                <p class="text-stone-400 text-sm mt-1">Mulai tambah menu baru</p>
                                <Link :href="route('admin.menus.create')"
                                    class="inline-flex items-center gap-1 mt-4 text-amber-700 font-medium hover:text-amber-900 transition">
                                    + Tambah Menu
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="menus.last_page > 1" class="mt-6 flex justify-center gap-2">
            <Link v-for="page in menus.last_page" :key="page" :href="menus.path + '?page=' + page"
                :class="['w-9 h-9 flex items-center justify-center rounded-xl text-sm font-medium transition-all', page === menus.current_page ? 'bg-amber-700 text-white shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-100 shadow-sm border border-stone-200']">
                {{ page }}
            </Link>
        </div>
    </AdminLayout>
</template>
