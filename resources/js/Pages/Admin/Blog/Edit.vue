<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    blog: Object,
});

const form = useForm({
    title: props.blog.title,
    excerpt: props.blog.excerpt || '',
    content: props.blog.content,
    image: null,
    is_published: props.blog.is_published,
});

function submit() {
    form.put(route('admin.blogs.update', props.blog.id), {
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
            <Link :href="route('admin.blogs.index')" class="inline-flex items-center gap-1 text-amber-700 hover:text-amber-900 font-medium transition mb-2 group">
                <span class="group-hover:-translate-x-1 transition">&larr;</span> Kembali
            </Link>
            <h1 class="text-3xl font-bold text-stone-800">Edit Artikel</h1>
            <p class="text-stone-500 mt-1">Perbarui artikel blog</p>
        </div>

        <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 md:p-8 max-w-3xl">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Judul</label>
                    <input type="text" v-model="form.title" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    <p v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Ringkasan</label>
                    <textarea v-model="form.excerpt" rows="3" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Konten</label>
                    <textarea v-model="form.content" rows="15" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none font-mono text-sm"></textarea>
                    <p v-if="form.errors.content" class="text-red-500 text-sm mt-1">{{ form.errors.content }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Gambar</label>
                    <div class="flex items-start gap-4">
                        <img v-if="blog.image" :src="`/storage/${blog.image}`" class="w-24 h-24 rounded-xl object-cover border border-stone-200" />
                        <div class="flex-1">
                            <div class="border-2 border-dashed border-stone-300 rounded-xl p-4 text-center hover:border-amber-400 transition cursor-pointer" @click="$refs.fileInput.click()">
                                <p class="text-sm text-stone-500">{{ form.image ? form.image.name : 'Klik untuk ganti gambar' }}</p>
                                <p class="text-xs text-stone-400 mt-1">JPEG, PNG, WebP. Maks 5MB</p>
                            </div>
                            <input ref="fileInput" type="file" @change="onImageChange" accept="image/*" class="hidden" />
                        </div>
                    </div>
                    <p v-if="form.errors.image" class="text-red-500 text-sm mt-1">{{ form.errors.image }}</p>
                </div>

                <div class="pt-4 border-t border-stone-100">
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <input type="checkbox" v-model="form.is_published" class="w-4 h-4 rounded border-stone-300 text-amber-700 focus:ring-amber-500 cursor-pointer" />
                        <span class="text-sm text-stone-700 group-hover:text-stone-900 font-medium">Publikasikan</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 mt-8 pt-6 border-t border-stone-100">
                <button type="submit" :disabled="form.processing"
                    class="inline-flex items-center gap-2 bg-amber-700 hover:bg-amber-800 text-white px-6 py-2.5 rounded-xl font-medium transition disabled:opacity-50 shadow-md shadow-amber-200">
                    <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    {{ form.processing ? 'Menyimpan...' : 'Update' }}
                </button>
                <Link :href="route('admin.blogs.index')"
                    class="inline-flex items-center px-6 py-2.5 border border-stone-300 rounded-xl text-stone-700 hover:bg-stone-50 font-medium transition">
                    Batal
                </Link>
            </div>
        </form>
    </AdminLayout>
</template>
