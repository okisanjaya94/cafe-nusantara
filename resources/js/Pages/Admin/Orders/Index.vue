<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    orders: Object,
    stats: Object,
    filters: Object,
});

function formatPrice(val) {
    return 'Rp ' + Number(val).toLocaleString('id-ID');
}

function filterStatus(status) {
    router.get(route('admin.orders.index'), { status, date: props.filters?.date }, { preserveState: true });
}

function filterDate(e) {
    router.get(route('admin.orders.index'), { status: props.filters?.status, date: e.target.value }, { preserveState: true });
}

function clearFilter() {
    router.get(route('admin.orders.index'), {}, { preserveState: true });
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
            <h1 class="text-3xl font-bold text-stone-800">Pesanan</h1>
            <p class="text-stone-500 mt-1">Kelola dan pantau pesanan cafe</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <p class="text-stone-500 text-xs font-medium">Hari Ini</p>
                <p class="text-2xl font-bold text-stone-800 mt-1">{{ stats.today }}</p>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <p class="text-stone-500 text-xs font-medium">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ formatPrice(stats.todayRevenue) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <p class="text-stone-500 text-xs font-medium">Pendapatan Bulan Ini</p>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ formatPrice(stats.monthRevenue) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-stone-200 p-4">
                <p class="text-stone-500 text-xs font-medium">Total Pesanan</p>
                <p class="text-2xl font-bold text-stone-800 mt-1">{{ stats.totalOrders }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="p-4 border-b border-stone-100 flex flex-wrap gap-3 items-center">
                <div class="flex gap-2">
                    <button @click="clearFilter"
                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition', !filters?.status ? 'bg-amber-700 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200']">
                        Semua
                    </button>
                    <button @click="filterStatus('paid')"
                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition', filters?.status === 'paid' ? 'bg-emerald-600 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200']">
                        Lunas
                    </button>
                    <button @click="filterStatus('pending')"
                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition', filters?.status === 'pending' ? 'bg-amber-600 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200']">
                        Pending
                    </button>
                    <button @click="filterStatus('cancelled')"
                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition', filters?.status === 'cancelled' ? 'bg-red-600 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200']">
                        Dibatalkan
                    </button>
                </div>
                <input type="date" :value="filters?.date" @input="filterDate"
                    class="ml-auto px-3 py-1.5 border border-stone-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-amber-500" />
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-stone-50">
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Pesanan</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Item</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Total</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Kasir</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Waktu</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <tr v-for="order in orders.data" :key="order.id" class="hover:bg-stone-50/80 transition">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm font-bold text-stone-800">{{ order.order_number }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-stone-600">
                                {{ order.customer_name || order.table_number || '-' }}
                                <span v-if="order.customer_name && order.table_number" class="text-stone-400"> / Meja {{ order.table_number }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ order.items_count }} item</td>
                            <td class="px-6 py-4 font-bold text-amber-700">{{ formatPrice(order.total) }}</td>
                            <td class="px-6 py-4">
                                <span :class="statusColor[order.status] || 'text-stone-600 bg-stone-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs font-medium border capitalize">
                                    {{ order.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-stone-600">{{ order.cashier?.name }}</td>
                            <td class="px-6 py-4 text-sm text-stone-500 whitespace-nowrap">
                                {{ new Date(order.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <Link :href="route('admin.orders.show', order.id)"
                                    class="inline-flex items-center gap-1 text-sm font-medium text-amber-700 hover:text-amber-900 transition">
                                    Detail
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="orders.data.length === 0">
                            <td colspan="8" class="px-6 py-16 text-center text-stone-500">
                                <p class="font-medium">Belum ada pesanan</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="orders.last_page > 1" class="mt-6 flex justify-center gap-2">
            <Link v-for="page in orders.last_page" :key="page" :href="orders.path + '?page=' + page"
                :class="['w-9 h-9 flex items-center justify-center rounded-xl text-sm font-medium transition-all', page === orders.current_page ? 'bg-amber-700 text-white shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-100 shadow-sm border border-stone-200']">
                {{ page }}
            </Link>
        </div>
    </AdminLayout>
</template>
