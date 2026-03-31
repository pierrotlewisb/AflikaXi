<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, watch, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import HeaderUser from '@/Components/HeaderUser.vue';
import FooterUser from '@/Components/FooterUser.vue';
import Cookies from '@/Components/Cookies.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import Header from '@/Components/Header.vue';

const props = defineProps({ store: Object, kyc: Object });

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

const STATUS_CONFIG = {
    under_review: {
        icon: '⏳',
        color: 'text-yellow-400',
        bg: 'bg-yellow-400/10 border-yellow-400/30',
    },
    rejected: {
        icon: '❌',
        color: 'text-red-400',
        bg: 'bg-red-400/10 border-red-400/30',
    },
};

const config = STATUS_CONFIG[props.kyc?.kyc_status] ?? STATUS_CONFIG['under_review'];
</script>

<template>
    <div class="appHtml flex-col">
        <Header />

        <section class="max-w-lg mx-auto px-5 py-16 min-h-screen flex flex-col items-center justify-center gap-6">

            <div :class="['w-full rounded-[16px] border p-8 flex flex-col items-center gap-4 text-center', config.bg]">
                <span class="text-5xl">{{ config.icon }}</span>
                <h1 :class="['text-xl font-bold', config.color]">
                    {{ t(`kyc_status_${kyc.kyc_status}_title`) }}
                </h1>
                <p class="text-gray-300 text-sm leading-relaxed">
                    {{ t(`kyc_status_${kyc.kyc_status}_desc`) }}
                </p>

                <!-- Motif de rejet -->
                <div v-if="kyc.kyc_status === 'rejected' && kyc.rejection_reason"
                    class="w-full bg-red-900/30 rounded-[10px] p-4 text-left">
                    <p class="text-xs text-red-300 font-semibold mb-1">{{ t('kyc_rejection_reason') }}</p>
                    <p class="text-sm text-red-200">{{ kyc.rejection_reason }}</p>
                </div>

                <!-- Date de soumission -->
                <p v-if="kyc.submitted_at" class="text-xs text-gray-500">
                    {{ t('kyc_submitted_on') }} {{ new Date(kyc.submitted_at).toLocaleDateString() }}
                </p>
            </div>

            <!-- Actions -->
            <div class="flex flex-col gap-3 w-full">
                <!-- Resoumission si rejeté -->
                <Link v-if="kyc.kyc_status === 'rejected'" :href="route('vendor.kyc')"
                    class="w-full py-2 rounded-[10px] bg-green0c7634 text-white text-sm font-semibold text-center hover:bg-opacity-90 transition">
                    {{ t('kyc_resubmit_btn') }}
                </Link>

                <Link :href="route('Home')"
                    class="w-full py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm text-center hover:bg-gray-600 transition">
                    {{ t('back_home') }}
                </Link>
            </div>
        </section>

        <FooterUser />
        <Cookies />
        <ScrollToTop />
    </div>
</template>
