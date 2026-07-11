<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    profile: Object,
    blog: Object,
    recentBlogs: Array,
});
</script>

<template>
    <PublicLayout :profile="profile">
        <div class="max-w-4xl mx-auto px-4 py-12">
            <Link :href="route('blog')"
                class="inline-flex items-center gap-1 text-amber-700 hover:text-amber-900 font-medium transition mb-8 group">
                <span class="group-hover:-translate-x-1 transition">&larr;</span> Kembali ke Blog
            </Link>

            <article>
                <div v-if="blog.image" class="h-64 md:h-96 rounded-2xl overflow-hidden mb-8 shadow-lg">
                    <img :src="`/storage/${blog.image}`" :alt="blog.title" class="w-full h-full object-cover" />
                </div>

                <div class="max-w-3xl mx-auto">
                    <span class="text-amber-700 font-semibold text-sm tracking-widest uppercase">Artikel</span>
                    <h1 class="text-3xl md:text-4xl font-bold text-stone-800 mt-2 mb-4 leading-tight">{{ blog.title }}</h1>
                    <div class="flex items-center gap-3 text-stone-400 text-sm mb-10 pb-6 border-b border-stone-200">
                        <span>Oleh {{ blog.author?.name || 'Admin' }}</span>
                        <span class="w-1 h-1 rounded-full bg-stone-300"></span>
                        <span>{{ new Date(blog.published_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
                    </div>

                    <div class="prose prose-stone prose-lg max-w-none leading-relaxed" v-html="blog.content"></div>
                </div>
            </article>

            <div v-if="recentBlogs.length" class="mt-20 border-t border-stone-200 pt-14">
                <h2 class="text-2xl font-bold text-stone-800 mb-8 text-center">Artikel Terkait</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="item in recentBlogs" :key="item.id"
                        class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="relative h-40 overflow-hidden">
                            <img v-if="item.image" :src="`/storage/${item.image}`" :alt="item.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div v-else class="w-full h-full bg-gradient-to-br from-amber-100 to-stone-200 flex items-center justify-center">
                                <svg class="w-8 h-8 text-amber-400/60" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4H20V6H4V4ZM4 8H20V10H4V8ZM4 12H14V14H4V12ZM4 16H18V18H4V16Z"/></svg>
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="text-stone-400 text-xs font-medium">{{ new Date(item.published_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }) }}</p>
                            <h3 class="font-bold text-stone-800 mt-1 text-sm group-hover:text-amber-700 transition line-clamp-2">{{ item.title }}</h3>
                            <Link :href="route('blog.detail', item.slug)"
                                class="inline-flex items-center gap-1 mt-3 text-amber-700 text-xs font-semibold hover:text-amber-900 transition group/link">
                                Baca
                                <span class="group-hover/link:translate-x-1 transition">&rarr;</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
