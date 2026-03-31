<script setup>
import { ref, watch, onMounted, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import HeaderUser from '@/Components/HeaderUser.vue';
import FooterUser from '@/Components/FooterUser.vue';
import Cookies from '@/Components/Cookies.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import HeaderVendor from '@/Components/HeaderVendor.vue';

const props = defineProps({
    store: Object,
    stats: Object,
    recent_orders: Array,
    top_products: Array,
});

const { locale, t } = useI18n();
const langue = ref(localStorage.getItem('langue') || 'FR');

watch(langue, (val) => {
    localStorage.setItem('langue', val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent('langue-changed', { detail: val }));
});
onMounted(() => {
    window.addEventListener('langue-changed', (e) => { langue.value = e.detail; });
});

const currency = computed(() => props.store?.kyc?.payment_currency ?? 'XOF');

function formatPrice(amount) {
    return new Intl.NumberFormat(langue.value === 'FR' ? 'fr-FR' : 'en-US', {
        style: 'currency', currency: currency.value, maximumFractionDigits: 0,
    }).format(amount);
}

function orderStatusClass(status) {
    return {
        pending: 'bg-yellow-100 text-yellow-800',
        confirmed: 'bg-blue-100 text-blue-800',
        shipped: 'bg-indigo-100 text-indigo-800',
        delivered: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800',
        refunded: 'bg-gray-200 text-gray-700',
    }[status] ?? 'bg-gray-100 text-gray-600';
}

function orderStatusLabel(status) {
    const map = {
        FR: {
            pending: 'En attente', confirmed: 'Confirmé', shipped: 'Expédié',
            delivered: 'Livré', cancelled: 'Annulé', refunded: 'Remboursé'
        },
        EN: {
            pending: 'Pending', confirmed: 'Confirmed', shipped: 'Shipped',
            delivered: 'Delivered', cancelled: 'Cancelled', refunded: 'Refunded'
        },
    };
    return map[langue.value]?.[status] ?? status;
}

function productStatusClass(status) {
    return {
        active: 'bg-green-100 text-green-800',
        draft: 'bg-gray-200 text-gray-700',
        archived: 'bg-orange-100 text-orange-800',
        out_of_stock: 'bg-red-100 text-red-800',
    }[status] ?? 'bg-gray-100 text-gray-600';
}

function coverUrl(product) {
    if (product.cover_image?.url) return '/storage/' + product.cover_image.url;
    return null;
}
</script>

<template>
    <div class="appHtml flex-col">
        <HeaderVendor />

        <section class="max-w-6xl mx-auto px-5 py-10 min-h-screen">

            <!-- En-tête boutique -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-full bg-gray-700 flex items-center justify-center overflow-hidden shrink-0">
                        <img v-if="store.logo_url" :src="'/storage/' + store.logo_url" :alt="store.name"
                            class="w-full h-full object-cover" />
                        <span v-else class="text-2xl font-bold text-white">{{ store.name[0] }}</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-whitef1f1f1">{{ store.name }}</h1>
                        <div class="flex items-center gap-2 mt-1 flex-wrap">
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium" :class="store.status === 'active' ? 'bg-green-100 text-green-800'
                                : store.status === 'suspended' ? 'bg-red-100 text-red-800'
                                    : 'bg-yellow-100 text-yellow-800'">
                                {{ store.status === 'active' ? t('store_status_active')
                                    : store.status === 'suspended' ? t('store_status_suspended')
                                        : t('store_status_pending') }}
                            </span>
                            <span v-if="store.kyc" class="text-xs px-2 py-0.5 rounded-full font-medium" :class="store.kyc.status === 'approved' ? 'bg-green-100 text-green-800'
                                : store.kyc.status === 'rejected' ? 'bg-red-100 text-red-800'
                                    : 'bg-blue-100 text-blue-800'">
                                KYC {{ t('kyc_status_label_' + store.kyc.kyc_status) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <Link :href="route('vendor.store.edit')"
                        class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-200 text-sm hover:bg-gray-600 transition">
                        {{ t('store_edit_btn') }}
                    </Link>
                    <Link :href="route('vendor.products.create')"
                        class="px-4 py-2 rounded-[10px] bg-green0c7634 text-white text-sm hover:opacity-90 transition">
                        + {{ t('product_new') }}
                    </Link>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-black202020 rounded-[16px] p-5">
                    <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">{{ t('vendor_stats_revenue') }}</p>
                    <p class="text-2xl font-bold text-whitef1f1f1">{{ formatPrice(stats.total_revenue) }}</p>
                </div>
                <div class="bg-black202020 rounded-[16px] p-5">
                    <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">{{ t('vendor_stats_orders') }}</p>
                    <p class="text-2xl font-bold text-whitef1f1f1">{{ stats.total_orders }}</p>
                    <p v-if="stats.pending_orders > 0" class="text-xs text-yellow-400 mt-1">
                        {{ stats.pending_orders }} {{ t('vendor_stats_pending') }}
                    </p>
                </div>
                <div class="bg-black202020 rounded-[16px] p-5">
                    <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">{{ t('vendor_stats_products') }}</p>
                    <p class="text-2xl font-bold text-whitef1f1f1">{{ stats.total_products }}</p>
                    <p class="text-xs text-green-400 mt-1">{{ stats.active_products }} {{ t('product_status_active') }}
                    </p>
                </div>
                <div class="bg-black202020 rounded-[16px] p-5">
                    <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">{{ t('vendor_stats_commission') }}</p>
                    <p class="text-2xl font-bold text-whitef1f1f1">{{ formatPrice(stats.total_revenue * 0.1) }}</p>
                    <p class="text-xs text-gray-500 mt-1">10%</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Commandes récentes -->
                <div class="lg:col-span-2 bg-black202020 rounded-[16px] p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-whitef1f1f1">{{ t('vendor_recent_orders') }}</h2>
                        <Link :href="route('vendor.products.index')"
                            class="text-xs text-gray-400 hover:text-white transition">
                            {{ t('vendor_view_products_btn') }} →
                        </Link>
                    </div>

                    <div v-if="recent_orders.length === 0" class="text-center py-10 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <p class="text-sm">{{ t('vendor_no_orders') }}</p>
                    </div>

                    <div v-else class="space-y-3">
                        <div v-for="order in recent_orders" :key="order.id"
                            class="flex items-center justify-between p-3 bg-white/5 rounded-[10px]">
                            <div>
                                <p class="text-sm font-medium text-whitef1f1f1">{{ order.product_name }}</p>
                                <p class="text-xs text-gray-400">#{{ order.order_number }} · {{ order.buyer_name }} · {{
                                    order.created_at }}</p>
                            </div>
                            <div class="text-right ml-4">
                                <p class="text-sm font-bold text-whitef1f1f1">{{ formatPrice(order.subtotal) }}</p>
                                <span class="text-xs px-2 py-0.5 rounded-full" :class="orderStatusClass(order.status)">
                                    {{ orderStatusLabel(order.status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top produits -->
                <div class="bg-black202020 rounded-[16px] p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-whitef1f1f1">{{ t('vendor_top_products') }}</h2>
                        <Link :href="route('vendor.products.index')"
                            class="text-xs text-gray-400 hover:text-white transition">
                            {{ t('vendor_view_all') }} →
                        </Link>
                    </div>

                    <div v-if="top_products.length === 0" class="text-center py-10 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <p class="text-sm">{{ t('vendor_no_products') }}</p>
                        <Link :href="route('vendor.products.create')"
                            class="inline-block mt-3 text-xs text-green-400 hover:underline">
                            + {{ t('product_new') }}
                        </Link>
                    </div>

                    <div v-else class="space-y-3">
                        <div v-for="product in top_products" :key="product.id"
                            class="flex items-center gap-3 p-2 hover:bg-white/5 rounded-[10px] transition">
                            <div class="w-10 h-10 rounded-lg bg-gray-700 shrink-0 overflow-hidden">
                                <img v-if="coverUrl(product)" :src="coverUrl(product)" :alt="product.name"
                                    class="w-full h-full object-cover" />
                                <span v-else
                                    class="w-full h-full flex items-center justify-center text-gray-500 text-xs">📦</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-whitef1f1f1 truncate">{{ product.name }}</p>
                                <p class="text-xs text-gray-400">{{ product.view_count }} vues</p>
                            </div>
                            <span class="text-xs px-1.5 py-0.5 rounded shrink-0"
                                :class="productStatusClass(product.status)">
                                {{ t('product_status_' + product.status.replace('_', '_')) }}
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Raccourcis actions -->
            <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-3">
                <Link :href="route('vendor.products.index')"
                    class="flex flex-col items-center gap-2 p-4 bg-black202020 rounded-[12px] hover:bg-white/10 transition text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span class="text-xs text-gray-300">{{ t('mes_art') }}</span>
                </Link>
                <Link :href="route('vendor.products.create')"
                    class="flex flex-col items-center gap-2 p-4 bg-black202020 rounded-[12px] hover:bg-white/10 transition text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="text-xs text-gray-300">{{ t('product_new') }}</span>
                </Link>
                <Link :href="route('vendor.store.edit')"
                    class="flex flex-col items-center gap-2 p-4 bg-black202020 rounded-[12px] hover:bg-white/10 transition text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-xs text-gray-300">{{ t('store_edit_btn') }}</span>
                </Link>
                <Link :href="route('vendor.kyc')"
                    class="flex flex-col items-center gap-2 p-4 bg-black202020 rounded-[12px] hover:bg-white/10 transition text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-purple-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="text-xs text-gray-300">KYC</span>
                </Link>
            </div>

        </section>

        <FooterUser />
        <Cookies />
        <ScrollToTop />
    </div>
</template>
