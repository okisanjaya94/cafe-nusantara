<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    profile: Object,
    featuredMenus: Array,
    latestBlogs: Array,
    googleMapsApiKey: String,
});

function openWA() {
    const num = props.profile?.whatsapp_number?.replace(/[^0-9]/g, '');
    if (num) {
        const msg = encodeURIComponent('Halo, saya ingin bertanya!');
        window.open(`https://wa.me/${num}?text=${msg}`, '_blank');
    }
}
</script>

<template>
    <PublicLayout :profile="profile">
        <section class="relative min-h-[85vh] flex items-center overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-amber-900 via-amber-800 to-stone-900"></div>
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 40px 40px;"></div>
            <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-stone-50 to-transparent"></div>

            <div class="relative max-w-7xl mx-auto px-4 py-24 text-center">
                <div class="animate-[fadeInUp_0.8s_ease-out]">
                    <span class="inline-block text-amber-300 text-sm font-semibold tracking-widest uppercase mb-4 bg-amber-900/50 px-4 py-1.5 rounded-full border border-amber-700/50">
                        Selamat Datang
                    </span>
                    <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                        {{ profile?.cafe_name || 'Selamat Datang di Cafe Kami' }}
                    </h1>
                    <p class="text-xl text-amber-100/80 max-w-2xl mx-auto mb-10 leading-relaxed">
                        {{ profile?.description || 'Nikmati kopi terbaik dan suasana yang nyaman' }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <Link :href="route('menu')"
                            class="bg-amber-600 hover:bg-amber-500 text-white px-8 py-3.5 rounded-full font-semibold transition shadow-xl shadow-amber-900/30 hover:shadow-amber-700/40 hover:-translate-y-0.5 active:translate-y-0">
                            Lihat Menu
                        </Link>
                        <Link :href="route('blog')"
                            class="border border-white/30 hover:border-white/50 text-white hover:bg-white/10 px-8 py-3.5 rounded-full font-semibold transition backdrop-blur-sm">
                            Baca Blog
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="featuredMenus.length" class="max-w-7xl mx-auto px-4 py-20">
            <div class="text-center mb-14">
                <span class="text-amber-700 font-semibold text-sm tracking-widest uppercase">Pilihan Terbaik</span>
                <h2 class="text-4xl font-bold text-stone-800 mt-2">Menu Unggulan</h2>
                <p class="text-stone-500 mt-3 max-w-lg mx-auto">Rekomendasi menu terbaik dari kami untuk kamu</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="menu in featuredMenus" :key="menu.id"
                    class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="relative h-52 overflow-hidden">
                        <img v-if="menu.image" :src="`/storage/${menu.image}`" :alt="menu.name"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        <div v-else class="w-full h-full bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center">
                            <svg class="w-14 h-14 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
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
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-stone-100">
                            <p class="text-amber-700 font-bold text-xl">Rp {{ Number(menu.price).toLocaleString('id-ID') }}</p>
                            <span class="text-stone-400 text-sm group-hover:text-amber-600 transition font-medium">Pesan &rarr;</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <Link :href="route('menu')"
                    class="inline-flex items-center gap-2 text-amber-700 font-semibold hover:text-amber-900 transition group">
                    Lihat Semua Menu
                    <span class="group-hover:translate-x-1 transition">&rarr;</span>
                </Link>
            </div>
        </section>

        <section v-if="profile?.address" class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-14">
                    <span class="text-amber-700 font-semibold text-sm tracking-widest uppercase">Kunjungi Kami</span>
                    <h2 class="text-4xl font-bold text-stone-800 mt-2">Lokasi Kami</h2>
                </div>
                <div class="text-center mb-8">
                    <div class="inline-flex items-center gap-2 bg-amber-50 text-amber-800 px-5 py-2.5 rounded-full text-sm font-medium">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        {{ profile.address }}
                    </div>
                    <p v-if="profile.opening_hours" class="text-stone-500 mt-3">{{ profile.opening_hours }}</p>
                </div>
                <div v-if="profile.lat && profile.lng" class="aspect-video rounded-2xl overflow-hidden shadow-lg border border-stone-200">
                    <iframe
                        :src="`https://www.google.com/maps/embed/v1/place?key=${googleMapsApiKey}&q=${profile.lat},${profile.lng}&zoom=15`"
                        class="w-full h-full"
                        loading="lazy"
                    ></iframe>
                </div>
            </div>
        </section>

        <section class="bg-gradient-to-b from-stone-50 to-white py-20">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-14">
                    <span class="text-amber-700 font-semibold text-sm tracking-widest uppercase">Hubungi Kami</span>
                    <h2 class="text-4xl font-bold text-stone-800 mt-2">Kontak</h2>
                    <p class="text-stone-500 mt-3 max-w-lg mx-auto">Pesan, reservasi, atau sekedar bertanya — kami siap membantu</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-3xl mx-auto">
                    <div v-if="profile?.phone" class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 text-center hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-xl bg-amber-100 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <h3 class="font-semibold text-stone-800">Telepon</h3>
                        <p class="text-stone-500 text-sm mt-1">{{ profile.phone }}</p>
                    </div>
                    <div v-if="profile?.whatsapp_number"
                        class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 text-center hover:shadow-md transition cursor-pointer group"
                        @click="openWA">
                        <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                            <svg class="w-7 h-7 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <h3 class="font-semibold text-stone-800 group-hover:text-green-600 transition">WhatsApp</h3>
                        <p class="text-stone-500 text-sm mt-1">Klik untuk chat</p>
                    </div>
                    <div v-if="profile?.email" class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 text-center hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-xl bg-sky-100 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="font-semibold text-stone-800">Email</h3>
                        <p class="text-stone-500 text-sm mt-1">{{ profile.email }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="latestBlogs.length" class="max-w-7xl mx-auto px-4 py-20">
            <div class="text-center mb-14">
                <span class="text-amber-700 font-semibold text-sm tracking-widest uppercase">Artikel & Berita</span>
                <h2 class="text-4xl font-bold text-stone-800 mt-2">Artikel Terbaru</h2>
                <p class="text-stone-500 mt-3 max-w-lg mx-auto">Cerita dan informasi terbaru seputar cafe kami</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div v-for="blog in latestBlogs" :key="blog.id"
                    class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="relative h-48 overflow-hidden">
                        <img v-if="blog.image" :src="`/storage/${blog.image}`" :alt="blog.title"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        <div v-else class="w-full h-full bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center">
                            <svg class="w-12 h-12 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4H20V6H4V4ZM4 8H20V10H4V8ZM4 12H14V14H4V12ZM4 16H18V18H4V16Z"/></svg>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-stone-400 text-xs font-medium">{{ new Date(blog.published_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
                        <h3 class="font-bold text-stone-800 mt-1.5 group-hover:text-amber-700 transition line-clamp-2">{{ blog.title }}</h3>
                        <p class="text-stone-500 text-sm mt-2 line-clamp-2 leading-relaxed">{{ blog.excerpt }}</p>
                        <Link :href="route('blog.detail', blog.slug)"
                            class="inline-flex items-center gap-1 mt-4 text-amber-700 text-sm font-semibold hover:text-amber-900 transition group/link">
                            Baca Selengkapnya
                            <span class="group-hover/link:translate-x-1 transition">&rarr;</span>
                        </Link>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <Link :href="route('blog')"
                    class="inline-flex items-center gap-2 text-amber-700 font-semibold hover:text-amber-900 transition group">
                    Semua Artikel
                    <span class="group-hover:translate-x-1 transition">&rarr;</span>
                </Link>
            </div>
        </section>
    </PublicLayout>
</template>
