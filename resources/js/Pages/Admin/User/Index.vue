<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    users: Object,
});

function destroy(id) {
    if (confirm('Hapus user ini?')) {
        router.delete(route('admin.users.destroy', id));
    }
}
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-stone-800">User</h1>
                <p class="text-stone-500 mt-1">Kelola pengguna aplikasi</p>
            </div>
            <Link :href="route('admin.users.create')"
                class="inline-flex items-center gap-2 bg-amber-700 hover:bg-amber-800 text-white px-5 py-2.5 rounded-xl font-medium transition shadow-md shadow-amber-200">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Tambah User
            </Link>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-200">
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">User</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Email</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Role</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Terdaftar</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-stone-50/80 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center text-amber-700 font-bold text-sm">
                                        {{ user.name?.charAt(0)?.toUpperCase() || '?' }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-stone-800">{{ user.name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-600">{{ user.email }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="user.role === 'admin' ? 'text-violet-700 bg-violet-50 border-violet-200' : 'text-emerald-700 bg-emerald-50 border-emerald-200'"
                                    class="px-2.5 py-1 rounded-lg text-xs font-medium border">
                                    {{ user.role === 'admin' ? 'Admin' : 'Kasir' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-500">{{ new Date(user.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }) }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button v-if="user.id !== $page.props.auth.user.id" @click="destroy(user.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-red-600 hover:text-white hover:bg-red-600 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                        Hapus
                                    </button>
                                    <span v-else class="text-xs text-stone-400 italic">Akun sendiri</span>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="users.data.length === 0">
                            <td colspan="5" class="px-6 py-16 text-center">
                                <svg class="w-12 h-12 text-stone-300 mx-auto mb-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                <p class="text-stone-500 font-medium">Belum ada user</p>
                                <p class="text-stone-400 text-sm mt-1">Tambah user baru untuk mulai</p>
                                <Link :href="route('admin.users.create')"
                                    class="inline-flex items-center gap-1 mt-4 text-amber-700 font-medium hover:text-amber-900 transition">
                                    + Tambah User
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="users.last_page > 1" class="mt-6 flex justify-center gap-2">
            <Link v-for="page in users.last_page" :key="page" :href="users.path + '?page=' + page"
                :class="['w-9 h-9 flex items-center justify-center rounded-xl text-sm font-medium transition-all', page === users.current_page ? 'bg-amber-700 text-white shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-100 shadow-sm border border-stone-200']">
                {{ page }}
            </Link>
        </div>
    </AdminLayout>
</template>
