<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    categories: Array,
});

const form = useForm({
    category_id: '',
    name: '',
    description: '',
    price: '',
    image: null,
    is_active: true,
    is_featured: false,
});

function submit() {
    form.post(route('admin.menus.store'), {
        forceFormData: true,
    });
}

function onImageChange(e) {
    form.image = e.target.files[0];
}
</script>

<template>
    <AdminLayout>
        <div class="mb-8">
            <Link :href="route('admin.menus.index')" class="inline-flex items-center gap-1 text-amber-700 hover:text-amber-900 font-medium transition mb-2 group">
                <span class="group-hover:-translate-x-1 transition">&larr;</span> Kembali
            </Link>
            <h1 class="text-3xl font-bold text-stone-800">Tambah Menu</h1>
            <p class="text-stone-500 mt-1">Tambahkan menu baru ke daftar cafe</p>
        </div>

        <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 md:p-8 max-w-2xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Kategori</label>
                    <select v-model="form.category_id" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none bg-white">
                        <option value="">Pilih kategori</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                    </select>
                    <p v-if="form.errors.category_id" class="text-red-500 text-sm mt-1">{{ form.errors.category_id }}</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Nama Menu</label>
                    <input type="text" v-model="form.name" placeholder="Masukkan nama menu" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Deskripsi</label>
                    <textarea v-model="form.description" rows="3" placeholder="Deskripsi menu..." class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Harga (Rp)</label>
                    <input type="number" v-model="form.price" min="0" step="500" placeholder="0" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    <p v-if="form.errors.price" class="text-red-500 text-sm mt-1">{{ form.errors.price }}</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Gambar</label>
                    <div class="border-2 border-dashed border-stone-300 rounded-xl p-6 text-center hover:border-amber-400 transition cursor-pointer" @click="$refs.fileInput.click()">
                        <svg class="w-8 h-8 text-stone-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-stone-500">Klik untuk upload gambar</p>
                        <p class="text-xs text-stone-400 mt-1">JPEG, PNG, WebP. Maks 5MB</p>
                    </div>
                    <input ref="fileInput" type="file" @change="onImageChange" accept="image/*" class="hidden" />
                    <p v-if="form.errors.image" class="text-red-500 text-sm mt-1">{{ form.errors.image }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-6 mt-6 pt-6 border-t border-stone-100">
                <label class="flex items-center gap-2.5 cursor-pointer group">
                    <input type="checkbox" v-model="form.is_active" class="w-4 h-4 rounded border-stone-300 text-amber-700 focus:ring-amber-500 cursor-pointer" />
                    <span class="text-sm text-stone-700 group-hover:text-stone-900 font-medium">Aktif</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer group">
                    <input type="checkbox" v-model="form.is_featured" class="w-4 h-4 rounded border-stone-300 text-amber-700 focus:ring-amber-500 cursor-pointer" />
                    <span class="text-sm text-stone-700 group-hover:text-stone-900 font-medium">Menu Unggulan</span>
                </label>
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
                <Link :href="route('admin.menus.index')"
                    class="inline-flex items-center px-6 py-2.5 border border-stone-300 rounded-xl text-stone-700 hover:bg-stone-50 font-medium transition">
                    Batal
                </Link>
            </div>
        </form>
    </AdminLayout>
</template>
