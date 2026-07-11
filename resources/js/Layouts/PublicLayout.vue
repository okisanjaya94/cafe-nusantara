<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import WhatsAppButton from '@/Components/WhatsAppButton.vue';

const props = defineProps({
    profile: Object,
});

const mobileOpen = ref(false);
const scrolled = ref(false);

function handleScroll() {
    scrolled.value = window.scrollY > 20;
}

onMounted(() => window.addEventListener('scroll', handleScroll));
onUnmounted(() => window.removeEventListener('scroll', handleScroll));
</script>

<template>
    <div class="min-h-screen bg-stone-50">
        <nav :class="[
            'fixed top-0 left-0 right-0 z-50 transition-all duration-300',
            scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm' : 'bg-white'
        ]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 md:h-20 items-center">
                    <Link :href="route('home')" class="flex items-center gap-2 text-amber-900 font-bold text-xl hover:text-amber-700 transition">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                        <span class="hidden sm:inline">{{ profile?.cafe_name || 'Cafe' }}</span>
                    </Link>

                    <div class="hidden md:flex items-center gap-8">
                        <Link :href="route('home')" class="text-stone-600 hover:text-amber-800 font-medium transition relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-amber-600 after:transition-all">
                            Home
                        </Link>
                        <Link :href="route('menu')" class="text-stone-600 hover:text-amber-800 font-medium transition relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-amber-600 after:transition-all">
                            Menu
                        </Link>
                        <Link :href="route('blog')" class="text-stone-600 hover:text-amber-800 font-medium transition relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-amber-600 after:transition-all">
                            Blog
                        </Link>
                        <Link v-if="$page.props.auth.user" :href="route('admin.dashboard')"
                            class="bg-amber-700 hover:bg-amber-800 text-white px-5 py-2 rounded-full text-sm font-medium transition shadow-lg shadow-amber-200">
                            Admin
                        </Link>
                        <Link v-else :href="route('login')"
                            class="text-amber-700 hover:text-white border border-amber-700 hover:bg-amber-700 px-5 py-2 rounded-full text-sm font-medium transition">
                            Login
                        </Link>
                    </div>

                    <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-stone-600 hover:bg-stone-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path v-if="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div :class="['md:hidden overflow-hidden transition-all duration-300', mobileOpen ? 'max-h-80' : 'max-h-0']">
                <div class="px-4 pb-4 space-y-1 border-t border-stone-100">
                    <Link :href="route('home')" class="block px-4 py-3 text-stone-600 hover:text-amber-800 hover:bg-amber-50 rounded-lg font-medium transition" @click="mobileOpen = false">Home</Link>
                    <Link :href="route('menu')" class="block px-4 py-3 text-stone-600 hover:text-amber-800 hover:bg-amber-50 rounded-lg font-medium transition" @click="mobileOpen = false">Menu</Link>
                    <Link :href="route('blog')" class="block px-4 py-3 text-stone-600 hover:text-amber-800 hover:bg-amber-50 rounded-lg font-medium transition" @click="mobileOpen = false">Blog</Link>
                    <Link v-if="$page.props.auth.user" :href="route('admin.dashboard')" class="block px-4 py-3 text-amber-700 font-medium hover:bg-amber-50 rounded-lg transition" @click="mobileOpen = false">Admin Panel</Link>
                    <Link v-else :href="route('login')" class="block px-4 py-3 text-amber-700 font-medium hover:bg-amber-50 rounded-lg transition" @click="mobileOpen = false">Login</Link>
                </div>
            </div>
        </nav>

        <main class="pt-16 md:pt-20">
            <slot />
        </main>

        <footer class="bg-stone-900 text-stone-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-white font-bold text-lg mb-3">{{ profile?.cafe_name || 'Cafe' }}</h3>
                        <p class="text-stone-400 text-sm leading-relaxed">{{ profile?.description || 'Nikmati kopi terbaik dan suasana yang nyaman.' }}</p>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg mb-3">Jam Operasional</h3>
                        <p class="text-stone-400 text-sm">{{ profile?.opening_hours || 'Setiap hari: 08.00 - 22.00' }}</p>
                        <p v-if="profile?.address" class="text-stone-400 text-sm mt-2">{{ profile.address }}</p>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg mb-3">Kontak</h3>
                        <p v-if="profile?.phone" class="text-stone-400 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ profile.phone }}
                        </p>
                        <p v-if="profile?.whatsapp_number" class="text-stone-400 text-sm mt-2 flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0 text-green-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <a :href="`https://wa.me/${profile.whatsapp_number.replace(/[^0-9]/g, '')}`" target="_blank" class="hover:text-white transition">
                                {{ profile.whatsapp_number }}
                            </a>
                        </p>
                        <p v-if="profile?.email" class="text-stone-400 text-sm mt-2 flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ profile.email }}
                        </p>
                        <Link :href="route('menu')" class="inline-block mt-4 text-amber-400 hover:text-amber-300 text-sm font-medium transition">
                            Lihat Menu &rarr;
                        </Link>
                    </div>
                </div>
                <div class="border-t border-stone-700 mt-8 pt-8 text-center text-stone-500 text-sm">
                    &copy; {{ new Date().getFullYear() }} {{ profile?.cafe_name || 'Cafe' }}. All rights reserved.
                </div>
            </div>
        </footer>

        <WhatsAppButton v-if="profile?.whatsapp_number" :number="profile.whatsapp_number" />
    </div>
</template>
