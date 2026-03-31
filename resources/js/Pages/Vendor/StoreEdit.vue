<script setup>
import { ref, watch, onMounted } from 'vue';
import { useForm, Link, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import HeaderUser from '@/Components/HeaderUser.vue';
import FooterUser from '@/Components/FooterUser.vue';
import InputError from '@/Components/InputError.vue';
import Cookies from '@/Components/Cookies.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import HeaderVendor from '@/Components/HeaderVendor.vue';

const props = defineProps({ store: Object });

const { locale, t } = useI18n();
const langue = ref(localStorage.getItem('langue') || 'FR');
const page   = usePage();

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

// Formulaire infos boutique
const infoForm = useForm({
    name:            props.store.name            ?? '',
    description:     props.store.description     ?? '',
    country_code:    props.store.country_code    ?? '',
    city:            props.store.city            ?? '',
    phone_contact:   props.store.phone_contact   ?? '',
    email_contact:   props.store.email_contact   ?? '',
    whatsapp_number: props.store.whatsapp_number ?? '',
});

const submitInfo = () => infoForm.patch(route('vendor.store.update'), { preserveScroll: true });

// Formulaire logo
const logoForm      = useForm({ logo: null });
const logoPreview   = ref(props.store.logo_url ? '/storage/' + props.store.logo_url : null);
const logoInput     = ref(null);

function onLogoChange(e) {
    const file = e.target.files[0];
    if (!file) return;
    logoForm.logo = file;
    logoPreview.value = URL.createObjectURL(file);
}

const submitLogo = () => logoForm.post(route('vendor.store.logo'), {
    preserveScroll: true,
    onSuccess: () => {
        if (props.store.logo_url) logoPreview.value = '/storage/' + props.store.logo_url;
    },
});

// Formulaire bannière
const bannerForm    = useForm({ banner: null });
const bannerPreview = ref(props.store.banner_url ? '/storage/' + props.store.banner_url : null);
const bannerInput   = ref(null);

function onBannerChange(e) {
    const file = e.target.files[0];
    if (!file) return;
    bannerForm.banner = file;
    bannerPreview.value = URL.createObjectURL(file);
}

const submitBanner = () => bannerForm.post(route('vendor.store.banner'), {
    preserveScroll: true,
    onSuccess: () => {
        if (props.store.banner_url) bannerPreview.value = '/storage/' + props.store.banner_url;
    },
});

// Flash
const flash = ref('');
watch(() => page.props.flash?.status, (val) => {
    if (val) { flash.value = val; setTimeout(() => { flash.value = ''; }, 4000); }
});
</script>

<template>
<div class="appHtml flex-col">
    <HeaderVendor />

    <section class="max-w-3xl mx-auto px-5 py-10 min-h-screen">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
            <Link :href="route('vendor.vendor.dashboard')" class="hover:text-white transition">
                {{ t('tbd_txt') }}
            </Link>
            <span>/</span>
            <span class="text-whitef1f1f1">{{ t('store_edit_title') }}</span>
        </div>

        <h1 class="text-2xl font-bold text-whitef1f1f1 mb-2">{{ t('store_edit_title') }}</h1>
        <p class="text-gray-400 text-sm mb-8">{{ t('store_edit_subtitle') }}</p>

        <!-- Flash message -->
        <div v-if="flash" class="mb-6 px-4 py-3 rounded-[10px] bg-green-900/50 border border-green-700 text-green-300 text-sm">
            {{ t('flash_' + flash.replace(/-/g, '_')) }}
        </div>

        <!-- ── Section Bannière ── -->
        <div class="bg-black202020 rounded-[16px] p-6 mb-5">
            <h2 class="font-semibold text-whitef1f1f1 mb-4">{{ t('store_banner') }}</h2>

            <!-- Preview bannière -->
            <div class="w-full h-40 rounded-[10px] bg-gray-800 overflow-hidden mb-4 flex items-center justify-center cursor-pointer"
                @click="bannerInput.click()">
                <img v-if="bannerPreview" :src="bannerPreview" alt="Bannière"
                    class="w-full h-full object-cover" />
                <div v-else class="flex flex-col items-center gap-2 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm">{{ t('store_banner_hint') }}</span>
                </div>
            </div>

            <input ref="bannerInput" type="file" class="hidden" accept="image/*" @change="onBannerChange" />
            <InputError :message="bannerForm.errors.banner" class="mb-2" />

            <div class="flex gap-3">
                <button type="button" @click="bannerInput.click()"
                    class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-200 text-sm hover:bg-gray-600 transition">
                    {{ t('store_choose_image') }}
                </button>
                <button v-if="bannerForm.banner" type="button" :disabled="bannerForm.processing"
                    @click="submitBanner"
                    class="px-4 py-2 rounded-[10px] bg-green0c7634 text-white text-sm hover:opacity-90 transition disabled:opacity-60">
                    {{ bannerForm.processing ? '...' : t('btn_save') }}
                </button>
            </div>
            <p class="text-xs text-gray-500 mt-2">{{ t('store_banner_format') }}</p>
        </div>

        <!-- ── Section Logo ── -->
        <div class="bg-black202020 rounded-[16px] p-6 mb-5">
            <h2 class="font-semibold text-whitef1f1f1 mb-4">{{ t('store_logo') }}</h2>

            <div class="flex items-center gap-5">
                <!-- Preview logo -->
                <div class="w-20 h-20 rounded-full bg-gray-800 overflow-hidden flex items-center justify-center cursor-pointer shrink-0"
                    @click="logoInput.click()">
                    <img v-if="logoPreview" :src="logoPreview" alt="Logo"
                        class="w-full h-full object-cover" />
                    <span v-else class="text-3xl font-bold text-gray-500">{{ store.name[0] }}</span>
                </div>

                <div class="flex-1">
                    <input ref="logoInput" type="file" class="hidden" accept="image/*" @change="onLogoChange" />
                    <InputError :message="logoForm.errors.logo" class="mb-2" />
                    <div class="flex gap-3 flex-wrap">
                        <button type="button" @click="logoInput.click()"
                            class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-200 text-sm hover:bg-gray-600 transition">
                            {{ t('store_choose_image') }}
                        </button>
                        <button v-if="logoForm.logo" type="button" :disabled="logoForm.processing"
                            @click="submitLogo"
                            class="px-4 py-2 rounded-[10px] bg-green0c7634 text-white text-sm hover:opacity-90 transition disabled:opacity-60">
                            {{ logoForm.processing ? '...' : t('btn_save') }}
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">{{ t('store_logo_format') }}</p>
                </div>
            </div>
        </div>

        <!-- ── Section Infos boutique ── -->
        <div class="bg-black202020 rounded-[16px] p-6">
            <h2 class="font-semibold text-whitef1f1f1 mb-5">{{ t('store_info_section') }}</h2>

            <form @submit.prevent="submitInfo" class="flex flex-col gap-4">

                <!-- Nom -->
                <div>
                    <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_name') }} *</label>
                    <input v-model="infoForm.name" type="text" required
                        class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                    <InputError :message="infoForm.errors.name" class="mt-1" />
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_description') }}</label>
                    <textarea v-model="infoForm.description" rows="3"
                        class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2 resize-none"></textarea>
                    <InputError :message="infoForm.errors.description" class="mt-1" />
                </div>

                <!-- Pays + Ville -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_country') }} *</label>
                        <select v-model="infoForm.country_code" required
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2">
                            <option value="">— {{ t('store_select_country') }} —</option>
                            <option v-for="c in COUNTRIES" :key="c.code" :value="c.code">{{ c.name }}</option>
                        </select>
                        <InputError :message="infoForm.errors.country_code" class="mt-1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_city') }} *</label>
                        <input v-model="infoForm.city" type="text"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="infoForm.errors.city" class="mt-1" />
                    </div>
                </div>

                <!-- Contacts -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_phone') }} *</label>
                        <input v-model="infoForm.phone_contact" type="tel" placeholder="+22901234567"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="infoForm.errors.phone_contact" class="mt-1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">WhatsApp *</label>
                        <input v-model="infoForm.whatsapp_number" type="tel" placeholder="+22901234567"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="infoForm.errors.whatsapp_number" class="mt-1" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('store_email') }}</label>
                        <input v-model="infoForm.email_contact" type="email"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="infoForm.errors.email_contact" class="mt-1" />
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex gap-3 mt-2">
                    <button type="submit" :disabled="infoForm.processing"
                        class="px-6 py-2 rounded-[10px] bg-green0c7634 hover:opacity-90 border border-green0c7634 text-white font-semibold text-sm transition disabled:opacity-60">
                        {{ infoForm.processing ? '...' : t('store_update_btn') }}
                    </button>
                    <Link :href="route('vendor.vendor.dashboard')"
                        class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">
                        {{ t('btn_cancel') }}
                    </Link>
                </div>

            </form>
        </div>

    </section>

    <FooterUser />
    <Cookies />
    <ScrollToTop />
</div>
</template>
