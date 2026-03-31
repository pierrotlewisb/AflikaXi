<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, watch, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import Footer from '../Components/Footer.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import Header from '../Components/Header.vue';
import LoadingPage from '@/Components/LoadingPage.vue';

const props = defineProps({
    kycs: Object,
    currentStatus: String,
    counts: Object,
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

const TABS = [
    { key: 'under_review', label: t('kyc_tab_under_review'), color: 'text-yellow-400' },
    { key: 'pending', label: t('kyc_tab_pending'), color: 'text-gray-400' },
    { key: 'approved', label: t('kyc_tab_approved'), color: 'text-green-400' },
    { key: 'rejected', label: t('kyc_tab_rejected'), color: 'text-red-400' },
    { key: 'all', label: t('kyc_tab_all'), color: 'text-white' },
];

const STATUS_BADGE = {
    pending: 'bg-gray-600 text-gray-200',
    under_review: 'bg-yellow-500/20 text-yellow-300',
    approved: 'bg-green-500/20 text-green-300',
    rejected: 'bg-red-500/20 text-red-300',
};

function goTab(key) {
    router.get(route('admin.kyc.index'), { status: key }, { preserveState: true });
}

function fullName(owner) {
    if (!owner) return '—';
    return [owner.first_name, owner.last_name].filter(Boolean).join(' ');
}
</script>

<template>
    <div class="appHtml flex-col">
        <LoadingPage />
        <Header />

        <!-- <main class="flex-1 max-w-[1300px] mx-auto w-full px-5 py-8 space-y-8"> -->

        <section class="max-w-5xl mx-auto px-5 py-10 min-h-screen">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-whitef1f1f1">{{ t('admin_kyc_title') }}</h1>
            </div>

            <!-- Onglets -->
            <div class="flex gap-1 mb-6 bg-black202020 rounded-[12px] p-1 overflow-x-auto">
                <button v-for="tab in TABS" :key="tab.key" @click="goTab(tab.key)" :class="[
                    'flex-shrink-0 px-4 py-2 rounded-[8px] text-sm font-medium transition',
                    currentStatus === tab.key
                        ? 'bg-green0c7634 text-white'
                        : 'text-gray-400 hover:text-white',
                ]">
                    {{ tab.label }}
                    <span class="ml-1 text-xs opacity-70">({{ counts[tab.key] ?? '—' }})</span>
                </button>
            </div>

            <!-- Table -->
            <div class="bg-black202020 rounded-[16px] overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-700 text-gray-400 text-xs uppercase">
                            <th class="text-left px-5 py-3">{{ t('kyc_col_store') }}</th>
                            <th class="text-left px-5 py-3">{{ t('kyc_col_owner') }}</th>
                            <th class="text-left px-5 py-3">{{ t('kyc_col_type') }}</th>
                            <th class="text-left px-5 py-3">{{ t('kyc_col_submitted') }}</th>
                            <th class="text-left px-5 py-3">{{ t('kyc_col_status') }}</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="kycs.data.length === 0">
                            <td colspan="6" class="text-center text-gray-500 py-12">
                                {{ t('kyc_empty') }}
                            </td>
                        </tr>
                        <tr v-for="kyc in kycs.data" :key="kyc.id"
                            class="border-b border-gray-800 hover:bg-gray-800/40 transition">
                            <td class="px-5 py-4 text-whitef1f1f1 font-medium">
                                {{ kyc.store?.name ?? '—' }}
                            </td>
                            <td class="px-5 py-4 text-gray-300">
                                <div>{{ fullName(kyc.store?.owner) }}</div>
                                <div class="text-xs text-gray-500">{{ kyc.store?.owner?.email }}</div>
                            </td>
                            <td class="px-5 py-4 text-gray-400 capitalize">
                                {{ t(`kyc_type_${kyc.business_type}`) }}
                            </td>
                            <td class="px-5 py-4 text-gray-400 text-xs">
                                {{ kyc.submitted_at ? new Date(kyc.submitted_at).toLocaleDateString() : '—' }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    :class="['px-2 py-1 rounded-full text-xs font-medium', STATUS_BADGE[kyc.kyc_status]]">
                                    {{ t(`kyc_status_label_${kyc.kyc_status}`) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <Link :href="route('admin.kyc.show', kyc.id)"
                                    class="text-xs text-green0c7634 hover:underline font-medium">
                                    {{ t('kyc_review_btn') }} →
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div v-if="kycs.last_page > 1"
                    class="flex items-center justify-between px-5 py-4 border-t border-gray-700">
                    <span class="text-xs text-gray-500">
                        {{ t('kyc_pagination', { from: kycs.from, to: kycs.to, total: kycs.total }) }}
                    </span>
                    <div class="flex gap-2">
                        <Link v-if="kycs.prev_page_url" :href="kycs.prev_page_url"
                            class="px-3 py-1 text-xs rounded bg-gray-700 text-gray-300 hover:bg-gray-600">
                            ← {{ t('prev') }}
                        </Link>
                        <Link v-if="kycs.next_page_url" :href="kycs.next_page_url"
                            class="px-3 py-1 text-xs rounded bg-gray-700 text-gray-300 hover:bg-gray-600">
                            {{ t('next') }} →
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <Footer />
        <ScrollToTop />
    </div>
</template>
