<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    profile: Object,
});

const form = useForm({
    cafe_name: props.profile?.cafe_name || '',
    description: props.profile?.description || '',
    address: props.profile?.address || '',
    phone: props.profile?.phone || '',
    whatsapp_number: props.profile?.whatsapp_number || '',
    email: props.profile?.email || '',
    opening_hours: props.profile?.opening_hours || '',
    lat: props.profile?.lat || '',
    lng: props.profile?.lng || '',
    logo: null,
});

function submit() {
    form.post(route('admin.profile.update'), {
        forceFormData: true,
    });
}

function onLogoChange(e) {
    form.logo = e.target.files[0];
}
</script>

<template>
    <AdminLayout>
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-stone-800">Profil Cafe</h1>
            <p class="text-stone-500 mt-1">Informasi lengkap cafe kamu</p>
        </div>

        <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-stone-200 p-6 md:p-8 max-w-3xl">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Nama Cafe</label>
                    <input type="text" v-model="form.cafe_name" placeholder="Nama cafe kamu" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    <p v-if="form.errors.cafe_name" class="text-red-500 text-sm mt-1">{{ form.errors.cafe_name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Deskripsi</label>
                    <textarea v-model="form.description" rows="4" placeholder="Ceritakan tentang cafe kamu..." class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Alamat</label>
                    <textarea v-model="form.address" rows="2" placeholder="Alamat lengkap cafe" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">Telepon</label>
                        <input type="text" v-model="form.phone" placeholder="021-12345678" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">Nomor WhatsApp</label>
                        <input type="text" v-model="form.whatsapp_number" placeholder="6281234567890" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">Email</label>
                        <input type="email" v-model="form.email" placeholder="cafe@email.com" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">Jam Operasional</label>
                        <input type="text" v-model="form.opening_hours" placeholder="Sen-Jum 08:00-22:00" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">Latitude</label>
                        <input type="text" v-model="form.lat" placeholder="-6.2088" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">Longitude</label>
                        <input type="text" v-model="form.lng" placeholder="106.8456" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1.5">Logo Cafe</label>
                    <div class="flex items-start gap-4">
                        <img v-if="profile?.logo" :src="`/storage/${profile.logo}`" class="w-20 h-20 rounded-xl object-contain border border-stone-200 bg-white" />
                        <div class="flex-1">
                            <div class="border-2 border-dashed border-stone-300 rounded-xl p-4 text-center hover:border-amber-400 transition cursor-pointer" @click="$refs.logoInput.click()">
                                <p class="text-sm text-stone-500">{{ form.logo ? form.logo.name : 'Klik untuk upload logo' }}</p>
                                <p class="text-xs text-stone-400 mt-1">JPEG, PNG, WebP. Maks 5MB</p>
                            </div>
                            <input ref="logoInput" type="file" @change="onLogoChange" accept="image/*" class="hidden" />
                        </div>
                    </div>
                    <p v-if="form.errors.logo" class="text-red-500 text-sm mt-1">{{ form.errors.logo }}</p>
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
            </div>
        </form>
    </AdminLayout>
</template>
