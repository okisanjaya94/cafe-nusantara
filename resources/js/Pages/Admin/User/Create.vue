<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'cashier',
});

function submit() {
    form.post(route('admin.users.store'));
}
</script>

<template>
    <AdminLayout>
        <div class="mb-8">
            <Link :href="route('admin.users.index')" class="inline-flex items-center gap-1 text-amber-700 hover:text-amber-900 font-medium transition mb-2 group">
                <span class="group-hover:-translate-x-1 transition">&larr;</span> Kembali
            </Link>
            <h1 class="text-3xl font-bold text-stone-800">Tambah User</h1>
            <p class="text-stone-500 mt-1">Tambahkan pengguna baru untuk admin atau kasir</p>
        </div>

        <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 md:p-8 max-w-2xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Nama</label>
                    <input type="text" v-model="form.name" placeholder="Nama lengkap" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Email</label>
                    <input type="email" v-model="form.email" placeholder="email@example.com" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Password</label>
                    <input type="password" v-model="form.password" placeholder="Min 8 karakter" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    <p v-if="form.errors.password" class="text-red-500 text-sm mt-1">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Konfirmasi Password</label>
                    <input type="password" v-model="form.password_confirmation" placeholder="Ulangi password" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Role</label>
                    <select v-model="form.role" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none bg-white">
                        <option value="cashier">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                    <p v-if="form.errors.role" class="text-red-500 text-sm mt-1">{{ form.errors.role }}</p>
                </div>
            </div>

            <div class="flex gap-3 mt-8 pt-6 border-t border-stone-100">
                <button type="submit" :disabled="form.processing"
                    class="inline-flex items-center gap-2 bg-amber-700 hover:bg-amber-800 text-white px-6 py-2.5 rounded-xl font-medium transition disabled:opacity-50 shadow-md shadow-amber-200">
                    <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                </button>
                <Link :href="route('admin.users.index')"
                    class="inline-flex items-center px-6 py-2.5 border border-stone-300 rounded-xl text-stone-700 hover:bg-stone-50 font-medium transition">
                    Batal
                </Link>
            </div>
        </form>
    </AdminLayout>
</template>
