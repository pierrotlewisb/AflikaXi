<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import { ref, watch, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import HeaderUser from '@/Components/HeaderUser.vue';
import FooterUser from '@/Components/FooterUser.vue';
import InputError from '@/Components/InputError.vue';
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

const MM_PROVIDERS = ['Wave', 'Orange Money', 'MTN Mobile Money', 'Moov Money', 'Free Money', 'Airtel Money', 'Autre'];

const form = useForm({
    business_name: props.kyc?.business_name ?? '',
    business_type: props.kyc?.business_type ?? 'individual',
    registration_number: props.kyc?.registration_number ?? '',
    id_document_type: props.kyc?.id_document_type ?? 'national_id',
    id_document: null,
    selfie: null,
    payment_type: 'mobile_money',
    mm_provider: '',
    mm_number: '',
    mm_name: '',
    bank_name: '',
    bank_account_number: '',
    bank_account_name: '',
    bank_iban: '',
});

const needsRegistration = computed(() => form.business_type !== 'individual');

// Prévisualisation fichiers
const idDocPreview = ref(null);
const selfiePreview = ref(null);

function onIdDoc(e) {
    const file = e.target.files[0];
    if (!file) return;
    form.id_document = file;
    if (file.type.startsWith('image/')) {
        idDocPreview.value = URL.createObjectURL(file);
    } else {
        idDocPreview.value = null;
    }
}

function onSelfie(e) {
    const file = e.target.files[0];
    if (!file) return;
    form.selfie = file;
    selfiePreview.value = URL.createObjectURL(file);
}

const submit = () => {
    form.post(route('vendor.kyc.submit'), { forceFormData: true });
};
</script>

<template>
    <div class="appHtml flex-col">
        <Header />

        <section class="max-w-2xl mx-auto px-5 py-10 min-h-screen">
            <div class="mb-8 text-center">
                <h1 class="text-2xl md:text-3xl font-bold text-whitef1f1f1">{{ t('kyc_form_title') }}</h1>
                <p class="text-gray-400 mt-2 text-sm">{{ t('kyc_form_subtitle', { store: store.name }) }}</p>
            </div>

            <!-- Étapes -->
            <div class="flex items-center justify-center gap-4 mb-8 text-xs text-gray-400">
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-gray-600 text-gray-300 flex items-center justify-center">✓</span>
                    <span>{{ t('step_store') }}</span>
                </div>
                <div class="h-px w-10 bg-gray-600"></div>
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-green0c7634 text-white flex items-center justify-center font-bold">2</span>
                    <span class="text-white font-medium">{{ t('step_kyc') }}</span>
                </div>
            </div>

            <form @submit.prevent="submit" class="flex flex-col gap-6 bg-black202020 rounded-[16px] p-6">

                <!-- Section 1 : Informations légales -->
                <div>
                    <h2 class="text-sm font-bold text-green0c7634 uppercase tracking-wide mb-4">{{
                        t('kyc_section_legal') }}</h2>

                    <div class="flex flex-col gap-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_business_name') }}
                                *</label>
                            <input v-model="form.business_name" type="text" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="form.errors.business_name" class="mt-1" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_business_type') }}
                                *</label>
                            <select v-model="form.business_type" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2">
                                <option value="individual">{{ t('kyc_type_individual') }}</option>
                                <option value="company">{{ t('kyc_type_company') }}</option>
                                <option value="association">{{ t('kyc_type_association') }}</option>
                            </select>
                            <InputError :message="form.errors.business_type" class="mt-1" />
                        </div>

                        <div v-if="needsRegistration">
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">
                                {{ t('kyc_registration_number') }}
                                <span class="text-gray-400 font-normal text-xs ml-1">({{ t('optional') }})</span>
                            </label>
                            <input v-model="form.registration_number" type="text"
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="form.errors.registration_number" class="mt-1" />
                        </div>
                    </div>
                </div>

                <div class="h-px bg-gray-700"></div>

                <!-- Section 2 : Documents d'identité -->
                <div>
                    <h2 class="text-sm font-bold text-green0c7634 uppercase tracking-wide mb-4">{{
                        t('kyc_section_identity') }}</h2>

                    <div class="flex flex-col gap-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_doc_type') }}
                                *</label>
                            <select v-model="form.id_document_type" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2">
                                <option value="national_id">{{ t('kyc_doc_national_id') }}</option>
                                <option value="passport">{{ t('kyc_doc_passport') }}</option>
                                <option value="driver_license">{{ t('kyc_doc_driver') }}</option>
                            </select>
                            <InputError :message="form.errors.id_document_type" class="mt-1" />
                        </div>

                        <!-- Upload pièce d'identité -->
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_doc_file') }} *
                                <span class="text-gray-400 font-normal text-xs">(JPG, PNG, PDF — max 5
                                    Mo)</span></label>
                            <input type="file" accept=".jpg,.jpeg,.png,.pdf" required @change="onIdDoc"
                                class="w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-[8px] file:border-0 file:bg-green0c7634 file:text-white file:cursor-pointer" />
                            <img v-if="idDocPreview" :src="idDocPreview" class="mt-2 max-h-32 rounded object-contain" />
                            <InputError :message="form.errors.id_document" class="mt-1" />
                        </div>

                        <!-- Selfie -->
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_selfie') }} * <span
                                    class="text-gray-400 font-normal text-xs">(JPG, PNG — max 3 Mo)</span></label>
                            <p class="text-xs text-gray-400 mb-2">{{ t('kyc_selfie_hint') }}</p>
                            <input type="file" accept=".jpg,.jpeg,.png" required @change="onSelfie"
                                class="w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-[8px] file:border-0 file:bg-green0c7634 file:text-white file:cursor-pointer" />
                            <img v-if="selfiePreview" :src="selfiePreview"
                                class="mt-2 max-h-32 rounded object-contain" />
                            <InputError :message="form.errors.selfie" class="mt-1" />
                        </div>
                    </div>
                </div>

                <div class="h-px bg-gray-700"></div>

                <!-- Section 3 : Paiement -->
                <div>
                    <h2 class="text-sm font-bold text-green0c7634 uppercase tracking-wide mb-4">{{
                        t('kyc_section_payment') }}</h2>

                    <!-- Toggle Mobile Money / Banque -->
                    <div class="flex rounded-[10px] overflow-hidden border border-gray-600 mb-4">
                        <button type="button" @click="form.payment_type = 'mobile_money'"
                            :class="form.payment_type === 'mobile_money' ? 'bg-green0c7634 text-white' : 'bg-transparent text-gray-400'"
                            class="flex-1 py-2 text-sm font-medium transition">
                            📱 {{ t('kyc_pay_mobile_money') }}
                        </button>
                        <button type="button" @click="form.payment_type = 'bank_account'"
                            :class="form.payment_type === 'bank_account' ? 'bg-green0c7634 text-white' : 'bg-transparent text-gray-400'"
                            class="flex-1 py-2 text-sm font-medium transition">
                            🏦 {{ t('kyc_pay_bank') }}
                        </button>
                    </div>

                    <!-- Mobile Money -->
                    <div v-if="form.payment_type === 'mobile_money'" class="flex flex-col gap-3">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_mm_provider') }}
                                *</label>
                            <select v-model="form.mm_provider" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2">
                                <option value="">— {{ t('kyc_select_provider') }} —</option>
                                <option v-for="p in MM_PROVIDERS" :key="p" :value="p">{{ p }}</option>
                            </select>
                            <InputError :message="form.errors.mm_provider" class="mt-1" />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_mm_number') }}
                                    *</label>
                                <input v-model="form.mm_number" type="tel" placeholder="+22901234567" required
                                    class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                                <InputError :message="form.errors.mm_number" class="mt-1" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_mm_name') }}
                                    *</label>
                                <input v-model="form.mm_name" type="text" required
                                    class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                                <InputError :message="form.errors.mm_name" class="mt-1" />
                            </div>
                        </div>
                    </div>

                    <!-- Compte bancaire -->
                    <div v-else class="flex flex-col gap-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('kyc_bank_name') }}
                                    *</label>
                                <input v-model="form.bank_name" type="text" required
                                    class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                                <InputError :message="form.errors.bank_name" class="mt-1" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{
                                    t('kyc_bank_account_name') }} *</label>
                                <input v-model="form.bank_account_name" type="text" required
                                    class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                                <InputError :message="form.errors.bank_account_name" class="mt-1" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{
                                t('kyc_bank_account_number') }} *</label>
                            <input v-model="form.bank_account_number" type="text" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="form.errors.bank_account_number" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">
                                IBAN <span class="text-gray-400 font-normal text-xs">({{ t('optional') }})</span>
                            </label>
                            <input v-model="form.bank_iban" type="text"
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="form.errors.bank_iban" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex gap-3 mt-2">
                    <button type="submit" :disabled="form.processing"
                        class="flex-1 py-2 rounded-[10px] bg-green0c7634 hover:bg-black202020 border border-green0c7634 text-white font-semibold text-sm transition disabled:opacity-60">
                        {{ form.processing ? '...' : t('kyc_submit_btn') }}
                    </button>
                </div>

                <p class="text-xs text-gray-500 text-center">{{ t('kyc_privacy_notice') }}</p>
            </form>
        </section>

        <FooterUser />
        <Cookies />
        <ScrollToTop />
    </div>
</template>
