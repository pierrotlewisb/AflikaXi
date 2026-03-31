<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import { ref, watch, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';

import Footer from '../Components/Footer.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import Header from '../Components/Header.vue';
import LoadingPage from '@/Components/LoadingPage.vue';


const props = defineProps({
    kyc: Object,
    docUrl: String,
    selfieUrl: String,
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

const STATUS_BADGE = {
    pending: 'bg-gray-600 text-gray-200',
    under_review: 'bg-yellow-500/20 text-yellow-300',
    approved: 'bg-green-500/20 text-green-300',
    rejected: 'bg-red-500/20 text-red-300',
};

// Formulaire rejet
const rejectForm = useForm({ rejection_reason: '' });
const showRejectModal = ref(false);

function approve() {
    if (!confirm(t('kyc_confirm_approve'))) return;
    useForm({}).post(route('admin.kyc.approve', props.kyc.id));
}

function submitReject() {
    rejectForm.post(route('admin.kyc.reject', props.kyc.id), {
        onSuccess: () => { showRejectModal.value = false; },
    });
}

function fullName(person) {
    if (!person) return '—';
    return [person.first_name, person.last_name].filter(Boolean).join(' ');
}

const DOC_TYPE_LABELS = {
    national_id: 'Carte nationale d\'identité',
    passport: 'Passeport',
    driver_license: 'Permis de conduire',
};

const BIZ_TYPE_LABELS = {
    individual: 'Particulier',
    company: 'Entreprise',
    association: 'Association',
};
</script>

<template>
    <div class="appHtml flex-col">
        <LoadingPage />
        <Header />


        <section class="max-w-4xl mx-auto px-5 py-10 min-h-screen">

            <!-- Retour -->
            <Link :href="route('admin.kyc.index')"
                class="text-sm text-gray-400 hover:text-white mb-6 inline-flex items-center gap-1">
                ← {{ t('back_to_list') }}
            </Link>

            <div class="flex items-start justify-between mb-6 mt-2">
                <div>
                    <h1 class="text-2xl font-bold text-whitef1f1f1">{{ kyc.store?.name }}</h1>
                    <p class="text-gray-400 text-sm mt-1">{{ t('admin_kyc_review_subtitle') }}</p>
                </div>
                <span :class="['px-3 py-1 rounded-full text-sm font-medium', STATUS_BADGE[kyc.kyc_status]]">
                    {{ t(`kyc_status_label_${kyc.kyc_status}`) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Infos vendeur -->
                <div class="bg-black202020 rounded-[16px] p-5">
                    <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide mb-4">{{
                        t('kyc_section_vendor') }}</h2>
                    <dl class="flex flex-col gap-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_col_owner') }}</dt>
                            <dd class="text-whitef1f1f1 font-medium">{{ fullName(kyc.store?.owner) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">Email</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.store?.owner?.email ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('store_phone') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.store?.owner?.phone_number ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('store_country') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.store?.country_code ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('store_city') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.store?.city ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Infos légales -->
                <div class="bg-black202020 rounded-[16px] p-5">
                    <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide mb-4">{{
                        t('kyc_section_legal') }}</h2>
                    <dl class="flex flex-col gap-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_business_name') }}</dt>
                            <dd class="text-whitef1f1f1 font-medium">{{ kyc.business_name ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_business_type') }}</dt>
                            <dd class="text-whitef1f1f1">{{ BIZ_TYPE_LABELS[kyc.business_type] ?? kyc.business_type }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_registration_number') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.registration_number ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_doc_type') }}</dt>
                            <dd class="text-whitef1f1f1">{{ DOC_TYPE_LABELS[kyc.id_document_type] ??
                                kyc.id_document_type }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_submitted_on') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.submitted_at ? new
                                Date(kyc.submitted_at).toLocaleDateString() : '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Paiement -->
                <div class="bg-black202020 rounded-[16px] p-5">
                    <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide mb-4">{{
                        t('kyc_section_payment') }}</h2>
                    <!-- Mobile Money -->
                    <div v-if="kyc.mobile_money_info" class="flex flex-col gap-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_mm_provider') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.mobile_money_info.provider }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_mm_number') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.mobile_money_info.number }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_mm_name') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.mobile_money_info.name }}</dd>
                        </div>
                    </div>
                    <!-- Banque -->
                    <div v-else-if="kyc.bank_account_info" class="flex flex-col gap-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_bank_name') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.bank_account_info.bank_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_bank_account_name') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.bank_account_info.account_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-400">{{ t('kyc_bank_account_number') }}</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.bank_account_info.account_number }}</dd>
                        </div>
                        <div v-if="kyc.bank_account_info.iban" class="flex justify-between">
                            <dt class="text-gray-400">IBAN</dt>
                            <dd class="text-whitef1f1f1">{{ kyc.bank_account_info.iban }}</dd>
                        </div>
                    </div>
                    <p v-else class="text-gray-500 text-sm">—</p>
                </div>

                <!-- Documents -->
                <div class="bg-black202020 rounded-[16px] p-5">
                    <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide mb-4">{{
                        t('kyc_section_identity') }}</h2>
                    <div class="flex flex-col gap-4">
                        <div>
                            <p class="text-xs text-gray-400 mb-2">{{ t('kyc_doc_file') }}</p>
                            <a :href="docUrl" target="_blank"
                                class="inline-flex items-center gap-2 px-3 py-2 bg-gray-700 rounded-[8px] text-sm text-whitef1f1f1 hover:bg-gray-600 transition">
                                📄 {{ t('kyc_view_document') }}
                            </a>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-2">{{ t('kyc_selfie') }}</p>
                            <a :href="selfieUrl" target="_blank"
                                class="inline-flex items-center gap-2 px-3 py-2 bg-gray-700 rounded-[8px] text-sm text-whitef1f1f1 hover:bg-gray-600 transition">
                                🤳 {{ t('kyc_view_selfie') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Motif de rejet si déjà rejeté -->
            <div v-if="kyc.kyc_status === 'rejected' && kyc.rejection_reason"
                class="mt-5 bg-red-900/20 border border-red-500/30 rounded-[16px] p-5">
                <p class="text-xs text-red-400 font-bold uppercase mb-2">{{ t('kyc_rejection_reason') }}</p>
                <p class="text-sm text-red-200">{{ kyc.rejection_reason }}</p>
                <p v-if="kyc.reviewer" class="text-xs text-gray-500 mt-2">
                    {{ t('kyc_reviewed_by') }} {{ fullName(kyc.reviewer) }}
                    {{ kyc.reviewed_at ? '— ' + new Date(kyc.reviewed_at).toLocaleDateString() : '' }}
                </p>
            </div>

            <!-- Actions (uniquement si under_review) -->
            <div v-if="kyc.kyc_status === 'under_review'" class="flex gap-4 mt-8">
                <button @click="approve"
                    class="flex-1 py-3 rounded-[10px] bg-green0c7634 text-white font-semibold hover:bg-opacity-90 transition">
                    ✅ {{ t('kyc_approve_btn') }}
                </button>
                <button @click="showRejectModal = true"
                    class="flex-1 py-3 rounded-[10px] bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                    ❌ {{ t('kyc_reject_btn') }}
                </button>
            </div>
        </section>

        <!-- Modal de rejet -->
        <div v-if="showRejectModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 px-5">
            <div class="bg-gray-900 rounded-[16px] p-6 w-full max-w-md">
                <h3 class="text-lg font-bold text-whitef1f1f1 mb-2">{{ t('kyc_reject_modal_title') }}</h3>
                <p class="text-gray-400 text-sm mb-4">{{ t('kyc_reject_modal_desc') }}</p>

                <form @submit.prevent="submitReject">
                    <textarea v-model="rejectForm.rejection_reason" rows="4" required
                        :placeholder="t('kyc_rejection_reason_placeholder')"
                        class="w-full rounded-[10px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 resize-none focus:outline-none focus:border-red-500">
                </textarea>
                    <InputError :message="rejectForm.errors.rejection_reason" class="mt-1" />

                    <div class="flex gap-3 mt-4">
                        <button type="submit" :disabled="rejectForm.processing"
                            class="flex-1 py-2 rounded-[10px] bg-red-600 text-white font-semibold text-sm hover:bg-red-700 disabled:opacity-60 transition">
                            {{ rejectForm.processing ? '...' : t('kyc_reject_btn') }}
                        </button>
                        <button type="button" @click="showRejectModal = false"
                            class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">
                            {{ t('btn_cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <Footer />
        <ScrollToTop />
    </div>
</template>
