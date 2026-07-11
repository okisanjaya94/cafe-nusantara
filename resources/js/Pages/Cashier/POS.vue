<script setup>
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import CashierLayout from '@/Layouts/CashierLayout.vue';

const props = defineProps({
    profile: Object,
    categories: Array,
    menus: Array,
    recentOrders: Array,
    lastOrder: Object,
});

const search = ref('');
const activeCategory = ref(null);
const cart = ref([]);
const showPayment = ref(false);
const showReceipt = ref(false);
const lastOrder = ref(null);

const filteredMenus = computed(() => {
    let result = props.menus;
    if (activeCategory.value) {
        result = result.filter(m => m.category_id === activeCategory.value);
    }
    if (search.value) {
        const q = search.value.toLowerCase();
        result = result.filter(m => m.name.toLowerCase().includes(q));
    }
    return result;
});

const categoriesWithAll = computed(() => {
    return [{ id: null, name: 'Semua' }, ...props.categories];
});

const cartTotal = computed(() => {
    return cart.value.reduce((sum, item) => sum + item.price * item.qty, 0);
});

const cartCount = computed(() => {
    return cart.value.reduce((sum, item) => sum + item.qty, 0);
});

function addToCart(menu) {
    const existing = cart.value.find(i => i.menu_id === menu.id);
    if (existing) {
        existing.qty++;
    } else {
        cart.value.push({
            menu_id: menu.id,
            name: menu.name,
            price: parseFloat(menu.price),
            qty: 1,
        });
    }
}

function updateQty(index, delta) {
    const item = cart.value[index];
    item.qty = Math.max(1, item.qty + delta);
}

function removeItem(index) {
    cart.value.splice(index, 1);
}

function formatPrice(val) {
    return 'Rp ' + Number(val).toLocaleString('id-ID');
}

const payForm = useForm({
    customer_name: '',
    table_number: '',
    notes: '',
    payment_method: 'cash',
    paid_amount: '',
    items: [],
});

function openPayment() {
    if (cart.value.length === 0) return;
    payForm.items = cart.value.map(i => ({
        menu_id: i.menu_id,
        quantity: i.qty,
    }));
    payForm.paid_amount = cartTotal.value;
    showPayment.value = true;
}

function submitPayment() {
    payForm.post(route('cashier.orders.store'), {
        forceFormData: true,
        onSuccess: () => {
            cart.value = [];
            showPayment.value = false;
            showReceipt.value = true;
            payForm.reset();
        },
    });
}

const changeAmount = computed(() => {
    const paid = parseFloat(payForm.paid_amount) || 0;
    return Math.max(0, paid - cartTotal.value);
});

function printReceipt() {
    window.print();
}

function voidOrder(id) {
    if (confirm('Batalkan pesanan ini?')) {
        router.post(route('cashier.orders.void', id));
    }
}
</script>

<template>
    <CashierLayout>
        <div class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 min-w-0">
                <div class="flex flex-col sm:flex-row gap-3 mb-6">
                    <div class="relative flex-1">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input v-model="search" type="text" placeholder="Cari menu..."
                            class="w-full pl-10 pr-4 py-2.5 bg-white border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                </div>

                <div class="flex gap-2 flex-wrap mb-6">
                    <button v-for="cat in categoriesWithAll" :key="cat.id"
                        @click="activeCategory = cat.id"
                        :class="['px-4 py-2 rounded-xl text-sm font-medium transition-all', activeCategory === cat.id ? 'bg-amber-700 text-white shadow-md' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200']">
                        {{ cat.name }}
                    </button>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <div v-for="menu in filteredMenus" :key="menu.id"
                        @click="addToCart(menu)"
                        class="bg-white rounded-2xl border border-stone-200 overflow-hidden cursor-pointer hover:shadow-md hover:border-amber-300 transition-all active:scale-[0.98] group">
                        <div class="h-28 bg-stone-100 overflow-hidden">
                            <img v-if="menu.image" :src="`/storage/${menu.image}`" :alt="menu.name"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div v-else class="w-full h-full flex items-center justify-center text-stone-300">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M2 21V19H4V8H2V6H7V4H9V6H11V4H13V6H15V4H17V6H22V8H20V19H22V21H2ZM18 8H6V19H8V13H10V19H12V13H14V19H16V8Z"/></svg>
                            </div>
                        </div>
                        <div class="p-3">
                            <p class="font-semibold text-stone-800 text-sm line-clamp-1">{{ menu.name }}</p>
                            <p class="text-amber-700 font-bold text-sm mt-1">{{ formatPrice(menu.price) }}</p>
                        </div>
                    </div>
                </div>

                <div v-if="filteredMenus.length === 0" class="text-center py-16 text-stone-400">
                    <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <p class="font-medium">Menu tidak ditemukan</p>
                </div>
            </div>

            <div class="w-full lg:w-96 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200 sticky top-24 flex flex-col max-h-[calc(100vh-8rem)]">
                    <div class="p-4 border-b border-stone-100">
                        <div class="flex items-center justify-between">
                            <h2 class="font-bold text-stone-800 text-lg">Pesanan</h2>
                            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-full">{{ cartCount }} item</span>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4 space-y-3 min-h-0">
                        <div v-if="cart.length === 0" class="text-center py-12 text-stone-400">
                            <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                            </svg>
                            <p class="text-sm font-medium">Belum ada item</p>
                            <p class="text-xs mt-1">Klik menu untuk menambah</p>
                        </div>

                        <div v-for="(item, index) in cart" :key="item.menu_id"
                            class="flex items-center gap-3 bg-stone-50 rounded-xl p-3 group">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-stone-800 text-sm line-clamp-1">{{ item.name }}</p>
                                <p class="text-amber-700 text-sm font-semibold mt-0.5">{{ formatPrice(item.price) }}</p>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button @click="updateQty(index, -1)"
                                    class="w-7 h-7 rounded-lg bg-white border border-stone-200 flex items-center justify-center text-stone-600 hover:bg-stone-100 transition text-sm font-bold">&minus;</button>
                                <span class="w-8 text-center font-bold text-stone-800 text-sm">{{ item.qty }}</span>
                                <button @click="updateQty(index, 1)"
                                    class="w-7 h-7 rounded-lg bg-white border border-stone-200 flex items-center justify-center text-stone-600 hover:bg-stone-100 transition text-sm font-bold">+</button>
                            </div>
                            <button @click="removeItem(index)"
                                class="text-stone-300 hover:text-red-500 transition opacity-0 group-hover:opacity-100">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="border-t border-stone-100 p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-stone-500 text-sm">Total</span>
                            <span class="text-xl font-bold text-amber-700">{{ formatPrice(cartTotal) }}</span>
                        </div>
                        <button @click="openPayment"
                            :disabled="cart.length === 0"
                            class="w-full bg-amber-700 hover:bg-amber-800 disabled:bg-stone-300 disabled:cursor-not-allowed text-white py-3 rounded-xl font-semibold transition shadow-lg shadow-amber-200">
                            Bayar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="recentOrders && recentOrders.length > 0" class="mt-6">
            <div class="bg-white rounded-2xl shadow-sm border border-stone-200">
                <div class="p-4 border-b border-stone-100">
                    <h3 class="font-bold text-stone-800">Pesanan Hari Ini</h3>
                </div>
                <div class="divide-y divide-stone-100 max-h-80 overflow-y-auto">
                    <div v-for="order in recentOrders" :key="order.id"
                        class="flex items-center justify-between px-4 py-3 hover:bg-stone-50 transition">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-stone-800">{{ order.order_number }}</p>
                            <p class="text-xs text-stone-400">{{ order.created_at }}</p>
                        </div>
                        <div class="text-right mr-3 flex-shrink-0">
                            <p class="text-sm font-bold text-stone-800">{{ formatPrice(order.total) }}</p>
                            <span :class="order.status === 'paid' ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50'"
                                class="text-xs font-medium px-2 py-0.5 rounded-full inline-block mt-0.5">
                                {{ order.status === 'paid' ? 'Lunas' : 'Batal' }}
                            </span>
                        </div>
                        <button v-if="order.status === 'paid'" @click="voidOrder(order.id)"
                            class="text-xs text-red-500 hover:text-red-700 hover:bg-red-50 px-2 py-1 rounded-lg transition font-medium flex-shrink-0">
                            Void
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="showPayment"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @click.self="showPayment = false">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                <h2 class="text-xl font-bold text-stone-800 mb-6">Pembayaran</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Nama Pelanggan</label>
                        <input v-model="payForm.customer_name" type="text" placeholder="(opsional)"
                            class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">No. Meja</label>
                        <input v-model="payForm.table_number" type="text" placeholder="(opsional)"
                            class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-2">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="payForm.payment_method = 'cash'"
                                :class="['px-4 py-3 rounded-xl border-2 font-medium text-sm transition', payForm.payment_method === 'cash' ? 'border-amber-700 bg-amber-50 text-amber-700' : 'border-stone-200 text-stone-600 hover:border-stone-300']">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4H20V6H4V4ZM4 8H20V10H4V8ZM4 12H20V14H4V12ZM4 16H20V18H4V16Z"/></svg>
                                Tunai
                            </button>
                            <button @click="payForm.payment_method = 'qris'"
                                :class="['px-4 py-3 rounded-xl border-2 font-medium text-sm transition', payForm.payment_method === 'qris' ? 'border-amber-700 bg-amber-50 text-amber-700' : 'border-stone-200 text-stone-600 hover:border-stone-300']">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h4v4H4V4zm6 0h4v4h-4V4zm6 0h4v4h-4V4zM4 10h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4zM4 16h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/></svg>
                                QRIS
                            </button>
                        </div>
                    </div>

                    <div class="bg-stone-50 rounded-xl p-4 space-y-2">
                        <div class="flex justify-between text-sm text-stone-600">
                            <span>Total Pesanan</span>
                            <span class="font-bold text-stone-800">{{ formatPrice(cartTotal) }}</span>
                        </div>
                        <div v-if="payForm.payment_method === 'cash'">
                            <label class="block text-sm font-medium text-stone-700 mb-1 mt-3">Jumlah Tunai</label>
                            <input v-model="payForm.paid_amount" type="number" min="0"
                                class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none text-lg font-bold" />
                        </div>
                        <div v-if="payForm.payment_method === 'cash'" class="flex justify-between text-sm pt-2 border-t border-stone-200">
                            <span class="text-stone-600">Kembali</span>
                            <span class="font-bold" :class="changeAmount >= 0 ? 'text-emerald-600' : 'text-red-600'">
                                {{ formatPrice(changeAmount) }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Catatan</label>
                        <input v-model="payForm.notes" type="text" placeholder="(opsional)"
                            class="w-full px-4 py-2.5 border border-stone-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
                    </div>
                </div>

                <div class="flex gap-3 mt-6 pt-4 border-t border-stone-100">
                    <button @click="showPayment = false"
                        class="flex-1 px-4 py-2.5 border border-stone-300 rounded-xl text-stone-700 hover:bg-stone-50 font-medium transition">
                        Batal
                    </button>
                    <button @click="submitPayment" :disabled="payForm.processing"
                        class="flex-1 bg-amber-700 hover:bg-amber-800 disabled:bg-stone-300 text-white px-4 py-2.5 rounded-xl font-medium transition shadow-md">
                        {{ payForm.processing ? 'Memproses...' : 'Bayar' }}
                    </button>
                </div>
            </div>
        </div>

        <div v-if="showReceipt && lastOrder"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @click.self="showReceipt = false">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-stone-800">Pembayaran Berhasil!</h2>
                <p class="text-amber-700 font-bold text-lg mt-1">{{ lastOrder.order_number }}</p>
                <p class="text-stone-400 text-xs">{{ lastOrder.created_at }}</p>

                <div class="bg-stone-50 rounded-xl p-4 mt-4 text-left space-y-2">
                    <div v-for="item in lastOrder.items" :key="item.menu_name"
                        class="flex justify-between text-sm">
                        <span class="text-stone-700">{{ item.menu_name }} <span class="text-stone-400">x{{ item.quantity }}</span></span>
                        <span class="font-medium text-stone-800">{{ formatPrice(item.subtotal) }}</span>
                    </div>
                    <div class="border-t border-stone-200 pt-2 flex justify-between text-sm font-bold">
                        <span class="text-stone-700">Total</span>
                        <span class="text-amber-700">{{ formatPrice(lastOrder.total) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-stone-500">Metode</span>
                        <span class="font-medium text-stone-800 capitalize">{{ lastOrder.payment_method }}</span>
                    </div>
                    <div v-if="lastOrder.payment_method === 'cash'" class="flex justify-between text-sm">
                        <span class="text-stone-500">Tunai</span>
                        <span class="font-medium text-stone-800">{{ formatPrice(lastOrder.paid_amount) }}</span>
                    </div>
                    <div v-if="lastOrder.payment_method === 'cash' && lastOrder.change_amount > 0" class="flex justify-between text-sm">
                        <span class="text-stone-500">Kembali</span>
                        <span class="font-medium text-emerald-600">{{ formatPrice(lastOrder.change_amount) }}</span>
                    </div>
                </div>

                <div class="flex flex-col gap-2 mt-6">
                    <button @click="showReceipt = false"
                        class="w-full bg-amber-700 hover:bg-amber-800 text-white py-2.5 rounded-xl font-medium transition">
                        Pesanan Baru
                    </button>
                </div>
            </div>
        </div>
    </CashierLayout>
</template>
