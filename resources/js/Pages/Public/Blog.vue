<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    profile: Object,
    blogs: Object,
});
</script>

<template>
    <PublicLayout :profile="profile">
        <div class="bg-gradient-to-b from-amber-900 to-amber-800 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-3">Blog</h1>
                <p class="text-amber-100/80 max-w-lg mx-auto">Cerita, tips, dan informasi terbaru dari cafe kami</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 py-12 pb-20">
            <div v-if="blogs.data.length === 0" class="text-center py-20">
                <svg class="w-16 h-16 text-stone-300 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4 4H20V6H4V4ZM4 8H20V10H4V8ZM4 12H14V14H4V12ZM4 16H18V18H4V16Z"/>
                </svg>
                <p class="text-stone-500 text-lg">Belum ada artikel</p>
                <p class="text-stone-400 text-sm mt-1">Nantikan artikel menarik dari kami</p>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="blog in blogs.data" :key="blog.id"
                    class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="relative h-48 overflow-hidden">
                        <img v-if="blog.image" :src="`/storage/${blog.image}`" :alt="blog.title"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        <div v-else class="w-full h-full bg-gradient-to-br from-amber-100 to-stone-200 flex items-center justify-center">
                            <svg class="w-12 h-12 text-amber-400/60" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4H20V6H4V4ZM4 8H20V10H4V8ZM4 12H14V14H4V12ZM4 16H18V18H4V16Z"/></svg>
                        </div>
                        <div class="absolute top-3 left-3">
                            <span class="text-xs font-medium text-stone-600 bg-white/90 backdrop-blur-sm px-3 py-1.5 rounded-full shadow-sm">
                                {{ new Date(blog.published_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }) }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h2 class="text-lg font-bold text-stone-800 group-hover:text-amber-700 transition line-clamp-2">{{ blog.title }}</h2>
                        <p class="text-stone-500 text-sm mt-2 line-clamp-3 leading-relaxed">{{ blog.excerpt }}</p>
                        <Link :href="route('blog.detail', blog.slug)"
                            class="inline-flex items-center gap-1 mt-4 text-amber-700 text-sm font-semibold hover:text-amber-900 transition group/link">
                            Baca Selengkapnya
                            <span class="group-hover/link:translate-x-1 transition">&rarr;</span>
                        </Link>
                    </div>
                </div>
            </div>

            <div v-if="blogs.last_page > 1" class="mt-12 flex justify-center gap-2">
                <Link
                    v-for="page in blogs.last_page"
                    :key="page"
                    :href="blogs.path + '?page=' + page"
                    :class="['w-10 h-10 flex items-center justify-center rounded-xl text-sm font-medium transition-all', page === blogs.current_page ? 'bg-amber-700 text-white shadow-md shadow-amber-200' : 'bg-white text-stone-600 hover:bg-stone-100 shadow-sm border border-stone-200']"
                >
                    {{ page }}
                </Link>
            </div>
        </div>
    </PublicLayout>
</template>
