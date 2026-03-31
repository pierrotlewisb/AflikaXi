<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import { ref, watch, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import HeaderUser from '@/Components/HeaderUser.vue';
import FooterUser from '@/Components/FooterUser.vue';
import InputError from '@/Components/InputError.vue';
import Cookies from '@/Components/Cookies.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import Header from '@/Components/Header.vue';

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

const COUNTRIES = [
    { code: 'BJ', name: 'Bénin' }, { code: 'BF', name: 'Burkina Faso' },
    { code: 'CI', name: "Côte d'Ivoire" }, { code: 'CM', name: 'Cameroun' },
    { code: 'GN', name: 'Guinée' }, { code: 'ML', name: 'Mali' },
    { code: 'MR', name: 'Mauritanie' }, { code: 'NE', name: 'Niger' },
    { code: 'NG', name: 'Nigeria' }, { code: 'SN', name: 'Sénégal' },
    { code: 'TG', name: 'Togo' }, { code: 'CD', name: 'RD Congo' },
    { code: 'CG', name: 'Congo' }, { code: 'GA', name: 'Gabon' },
    { code: 'GH', name: 'Ghana' }, { code: 'KE', name: 'Kenya' },
    { code: 'MA', name: 'Maroc' }, { code: 'TN', name: 'Tunisie' },
    { code: 'DZ', name: 'Algérie' }, { code: 'EG', name: 'Égypte' },
];

const form = useForm({
    name: '',
    description: '',
    country_code: '',
    city: '',
    phone_contact: '',
    email_contact: '',
    whatsapp_number: '',
});

const submit = () => form.post(route('vendor.store.store'));
</script>

<template>
    <div class="appHtml flex-col">
        <Header />

        <section class="max-w-2xl mx-auto px-5 py-10 min-h-screen">
            <div class="mb-8 text-center">
                <h1 class="text-2xl md:text-3xl font-bold text-whitef1f1f1">{{ t('store_create_title') }}</h1>
                <p class="text-gray-400 mt-2 text-sm">{{ t('store_create_subtitle') }}</p>
            </div>

            <!-- Étapes -->
            <div class="flex items-center justify-center gap-4 mb-8 text-xs text-gray-400">
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-green0c7634 text-white flex items-center justify-center font-bold">1</span>
                    <span class="text-white font-medium">{{ t('step_store') }}</span>
                </div>
                <div class="h-px w-10 bg-gray-600"></div>
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-full bg-gray-600 text-gray-400 flex items-center justify-center font-bold">2</span>
                    <span>{{ t('step_kyc') }}</span>
                </div>
            </div>

            <form @submit.prevent="submit" class="flex flex-col gap-5 bg-black202020 rounded-[16px] p-6">

                <!-- Nom de la boutique -->
                <div>
                    <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_name') }} *</label>
                    <input v-model="form.name" type="text" required
                        class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                    <InputError :message="form.errors.name" class="mt-1" />
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_description') }}</label>
                    <textarea v-model="form.description" rows="3"
                        class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2 resize-none"></textarea>
                    <InputError :message="form.errors.description" class="mt-1" />
                </div>

                <!-- Pays + Ville -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_country') }}
                            *</label>
                        <select v-model="form.country_code" required
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2">
                            <option value="">— {{ t('store_select_country') }} —</option>
                            <option v-for="c in COUNTRIES" :key="c.code" :value="c.code">{{ c.name }}</option>
                        </select>
                        <InputError :message="form.errors.country_code" class="mt-1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_city') }}*</label>
                        <input v-model="form.city" type="text"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="form.errors.city" class="mt-1" />
                    </div>
                </div>

                <!-- Contacts -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_phone') }}*</label>
                        <input v-model="form.phone_contact" type="tel" placeholder="+22901234567"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="form.errors.phone_contact" class="mt-1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">WhatsApp*</label>
                        <input v-model="form.whatsapp_number" type="tel" placeholder="+22901234567"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="form.errors.whatsapp_number" class="mt-1" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_email') }}</label>
                        <input v-model="form.email_contact" type="email"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="form.errors.email_contact" class="mt-1" />
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex gap-3 mt-2">
                    <button type="submit" :disabled="form.processing"
                        class="flex-1 py-2 rounded-[10px] bg-green0c7634 hover:bg-black202020 border border-green0c7634 text-white font-semibold text-sm transition disabled:opacity-60">
                        {{ form.processing ? '...' : t('store_create_btn') }}
                    </button>
                    <Link :href="route('Home')"
                        class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">
                        {{ t('btn_cancel') }}
                    </Link>
                </div>
            </form>
        </section>

        <FooterUser />
        <Cookies />
        <ScrollToTop />
    </div>
</template>
