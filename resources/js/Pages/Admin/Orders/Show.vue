<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    order: Object,
});

function formatPrice(val) {
    return 'Rp ' + Number(val).toLocaleString('id-ID');
}

const statusColor = {
    paid: 'text-emerald-700 bg-emerald-50 border-emerald-200',
    pending: 'text-amber-700 bg-amber-50 border-amber-200',
    cancelled: 'text-red-700 bg-red-50 border-red-200',
};
</script>

<template>
    <AdminLayout>
        <div class="mb-8">
            <Link :href="route('admin.orders.index')"
                class="inline-flex items-center gap-1 text-amber-700 hover:text-amber-900 font-medium transition mb-2 group">
                <span class="group-hover:-translate-x-1 transition">&larr;</span> Kembali
            </Link>
            <h1 class="text-3xl font-bold text-stone-800">Pesanan {{ order.order_number }}</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-stone-100">
                        <h2 class="font-bold text-stone-800">Item Pesanan</h2>
                    </div>
                    <table class="w-full">
                        <thead>
                            <tr class="bg-stone-50">
                                <th class="text-left px-6 py-3 text-xs font-semibold text-stone-500 uppercase">Menu</th>
                                <th class="text-center px-6 py-3 text-xs font-semibold text-stone-500 uppercase">Qty</th>
                                <th class="text-right px-6 py-3 text-xs font-semibold text-stone-500 uppercase">Harga</th>
                                <th class="text-right px-6 py-3 text-xs font-semibold text-stone-500 uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <tr v-for="item in order.items" :key="item.id">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-stone-100 overflow-hidden flex-shrink-0">
                                            <img v-if="item.menu?.image" :src="`/storage/${item.menu.image}`" class="w-full h-full object-cover" />
                                            <div v-else class="w-full h-full flex items-center justify-center text-stone-300">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                                            </div>
                                        </div>
                                        <span class="font-medium text-stone-800">{{ item.menu_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center text-stone-600">{{ item.quantity }}x</td>
                                <td class="px-6 py-4 text-right text-stone-600">{{ formatPrice(item.price) }}</td>
                                <td class="px-6 py-4 text-right font-medium text-stone-800">{{ formatPrice(item.subtotal) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-white rounded-2xl border border-stone-200 p-6">
                    <h3 class="font-bold text-stone-800 mb-4">Ringkasan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-500">Status</span>
                            <span :class="statusColor[order.status] || 'text-stone-600 bg-stone-100'"
                                class="px-2.5 py-1 rounded-lg text-xs font-medium border capitalize">
                                {{ order.status }}
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-500">Total</span>
                            <span class="font-bold text-lg text-amber-700">{{ formatPrice(order.total) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-500">Pembayaran</span>
                            <span class="font-medium text-stone-800 capitalize">{{ order.payment_method || '-' }}</span>
                        </div>
                        <div v-if="order.payment_method === 'cash'" class="flex justify-between text-sm">
                            <span class="text-stone-500">Tunai</span>
                            <span class="font-medium text-stone-800">{{ formatPrice(order.paid_amount) }}</span>
                        </div>
                        <div v-if="order.payment_method === 'cash'" class="flex justify-between text-sm">
                            <span class="text-stone-500">Kembali</span>
                            <span class="font-medium text-emerald-600">{{ formatPrice(order.change_amount) }}</span>
                        </div>
                        <div class="border-t border-stone-100 pt-3 flex justify-between text-sm">
                            <span class="text-stone-500">Kasir</span>
                            <span class="font-medium text-stone-800">{{ order.cashier?.name }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-500">Waktu</span>
                            <span class="text-stone-600 text-xs">{{ new Date(order.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }) }}</span>
                        </div>
                    </div>
                </div>

                <div v-if="order.customer_name || order.table_number || order.notes" class="bg-white rounded-2xl border border-stone-200 p-6">
                    <h3 class="font-bold text-stone-800 mb-4">Detail Lain</h3>
                    <div class="space-y-2 text-sm">
                        <p v-if="order.customer_name"><span class="text-stone-500">Pelanggan:</span> <span class="font-medium text-stone-800">{{ order.customer_name }}</span></p>
                        <p v-if="order.table_number"><span class="text-stone-500">Meja:</span> <span class="font-medium text-stone-800">{{ order.table_number }}</span></p>
                        <p v-if="order.notes"><span class="text-stone-500">Catatan:</span> {{ order.notes }}</p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
