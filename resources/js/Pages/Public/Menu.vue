<script setup>
import { Link, router } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    profile: Object,
    categories: Array,
    menus: Object,
    filters: Object,
});

let searchTimeout;

function filterByCategory(slug) {
    router.get(route('menu'), { category: slug, search: props.filters?.search }, { preserveState: true });
}

function resetFilter() {
    router.get(route('menu'), {}, { preserveState: true });
}

function search(e) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(route('menu'), { search: e.target.value, category: props.filters?.category }, { preserveState: true });
    }, 300);
}
</script>

<template>
    <PublicLayout :profile="profile">
        <div class="bg-gradient-to-b from-amber-900 to-amber-800 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-3">Menu Kami</h1>
                <p class="text-amber-100/80 max-w-lg mx-auto">Temukan berbagai pilihan menu terbaik kami</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 -mt-7 mb-8">
            <div class="bg-white rounded-2xl shadow-lg border border-stone-100 p-4">
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            placeholder="Cari menu..."
                            :value="filters?.search"
                            @input="search"
                            class="w-full pl-10 pr-4 py-2.5 border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-stone-700"
                        />
                    </div>
                    <div class="flex gap-2 flex-wrap">
                        <button
                            @click="resetFilter"
                            :class="['px-5 py-2.5 rounded-xl text-sm font-medium transition-all', !filters?.category ? 'bg-amber-700 text-white shadow-md shadow-amber-200' : 'bg-stone-100 text-stone-600 hover:bg-stone-200']"
                        >
                            Semua
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            @click="filterByCategory(cat.slug)"
                            :class="['px-5 py-2.5 rounded-xl text-sm font-medium transition-all', filters?.category === cat.slug ? 'bg-amber-700 text-white shadow-md shadow-amber-200' : 'bg-stone-100 text-stone-600 hover:bg-stone-200']"
                        >
                            {{ cat.name }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 pb-20">
            <div v-if="menus.data.length === 0" class="text-center py-20">
                <svg class="w-16 h-16 text-stone-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <p class="text-stone-500 text-lg">Menu tidak ditemukan</p>
                <p class="text-stone-400 text-sm mt-1">Coba cari dengan kata kunci lain</p>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="menu in menus.data" :key="menu.id"
                    class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="relative h-52 overflow-hidden">
                        <img v-if="menu.image" :src="`/storage/${menu.image}`" :alt="menu.name"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        <div v-else class="w-full h-full bg-gradient-to-br from-amber-100 to-stone-200 flex items-center justify-center">
                            <svg class="w-14 h-14 text-amber-400/60" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                        </div>
                        <div class="absolute top-3 left-3">
                            <span class="text-xs font-bold text-amber-700 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-sm">
                                {{ menu.category?.name }}
                            </span>
                        </div>
                        <div v-if="menu.is_featured" class="absolute top-3 right-3">
                            <span class="text-xs font-bold text-white bg-amber-600 px-3 py-1 rounded-full shadow-sm">
                                Unggulan
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-stone-800 group-hover:text-amber-700 transition">{{ menu.name }}</h3>
                        <p class="text-stone-500 text-sm mt-1.5 line-clamp-2 leading-relaxed">{{ menu.description }}</p>
                        <div class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-between">
                            <p class="text-amber-700 font-bold text-xl">Rp {{ Number(menu.price).toLocaleString('id-ID') }}</p>
                            <span class="text-stone-400 text-sm group-hover:text-amber-600 transition font-medium">Pesan &rarr;</span>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="menus.last_page > 1" class="mt-12 flex justify-center gap-2">
                <Link
                    v-for="page in menus.last_page"
                    :key="page"
                    :href="menus.path + '?page=' + page + (filters?.category ? '&category=' + filters.category : '') + (filters?.search ? '&search=' + filters.search : '')"
                    :class="['w-10 h-10 flex items-center justify-center rounded-xl text-sm font-medium transition-all', page === menus.current_page ? 'bg-amber-700 text-white shadow-md shadow-amber-200' : 'bg-white text-stone-600 hover:bg-stone-100 shadow-sm border border-stone-200']"
                >
                    {{ page }}
                </Link>
            </div>
        </div>
    </PublicLayout>
</template>
