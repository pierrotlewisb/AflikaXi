<script setup>
import { ref, watch, onMounted, computed } from 'vue';
import { useForm, usePage, router, Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import HeaderUser from '@/Components/HeaderUser.vue';
import FooterUser from '@/Components/FooterUser.vue';
import Cookies from '@/Components/Cookies.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import InputError from '@/Components/InputError.vue';
import Header from '@/Components/Header.vue';

const props = defineProps({
    addresses: Array,
});

const { locale, t } = useI18n();
const page = usePage();
const user = computed(() => page.props.auth.user);

const langue = ref(localStorage.getItem('langue') || 'FR');
watch(langue, (val) => {
    localStorage.setItem('langue', val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent('langue-changed', { detail: val }));
});
onMounted(() => {
    window.addEventListener('langue-changed', (e) => { langue.value = e.detail; });
});

// ─── Onglets ────────────────────────────────────────────────────────────────
const activeTab = ref('info');
const TABS = [
    { key: 'info', icon: '👤' },
    { key: 'security', icon: '🔒' },
    { key: 'addresses', icon: '📍' },
    { key: 'vendor', icon: '🏪' },
];

// ─── Avatar ─────────────────────────────────────────────────────────────────
const avatarPreview = ref(null);
const avatarInput = ref(null);
const avatarForm = useForm({ avatar: null });

const isFullUrl = (str) => {
  try {
    new URL(str);
    return true;
  } catch {
    return false;
  }
};

const avatarUrl = computed(() => {
  if (avatarPreview.value) return avatarPreview.value;

  if (user.value?.avatar_url) {
    const url = user.value.avatar_url;

    return isFullUrl(url)
      ? url
      : '/storage/' + url;
  }

  return null;
});

const initials = computed(() => {
    const f = user.value?.first_name?.[0] ?? '';
    const l = user.value?.last_name?.[0] ?? '';
    return (f + l).toUpperCase() || '?';
});

function onAvatarChange(e) {
    const file = e.target.files[0];
    if (!file) return;
    avatarPreview.value = URL.createObjectURL(file);
    avatarForm.avatar = file;
    avatarForm.post(route('profil.avatar'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => { avatarPreview.value = null; },
    });
}

// ─── Infos personnelles ──────────────────────────────────────────────────────
const infoForm = useForm({
    first_name: user.value?.first_name ?? '',
    last_name: user.value?.last_name ?? '',
    email: user.value?.email ?? '',
    phone_number: user.value?.phone_number ?? '',
    preferred_language: user.value?.preferred_language ?? 'FR',
    preferred_currency: user.value?.preferred_currency ?? 'XOF',
});

const CURRENCIES = [
    { code: 'XOF', label: 'Franc CFA (BCEAO)' },
    { code: 'GHS', label: 'Cedi ghanéen' },
    { code: 'NGN', label: 'Naira nigérian' },
    { code: 'KES', label: 'Shilling kényan' },
    { code: 'MAD', label: 'Dirham marocain' },
    { code: 'DZD', label: 'Dinar algérien' },
    { code: 'TND', label: 'Dinar tunisien' },
    { code: 'USD', label: 'Dollar US' },
    { code: 'EUR', label: 'Euro' },
];

function submitInfo() {
    infoForm.patch(route('profil.update'), { preserveScroll: true });
}

// ─── Mot de passe ────────────────────────────────────────────────────────────
const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function submitPassword() {
    passwordForm.put(route('profil.password'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
}

// ─── Adresses ────────────────────────────────────────────────────────────────
const showAddressModal = ref(false);
const editingAddress = ref(null);

const addressForm = useForm({
    label: '',
    full_name: '',
    phone: '',
    street_line1: '',
    street_line2: '',
    city: '',
    state_province: '',
    postal_code: '',
    country_code: '',
    is_default: false,
});

const AFRICAN_COUNTRIES = [
    { code: 'BJ', name: 'Bénin' },
    { code: 'BF', name: 'Burkina Faso' },
    { code: 'CM', name: 'Cameroun' },
    { code: 'CF', name: 'Centrafrique' },
    { code: 'CG', name: 'Congo-Brazzaville' },
    { code: 'CD', name: 'Congo-Kinshasa' },
    { code: 'CI', name: "Côte d'Ivoire" },
    { code: 'GA', name: 'Gabon' },
    { code: 'GH', name: 'Ghana' },
    { code: 'GN', name: 'Guinée' },
    { code: 'GW', name: 'Guinée-Bissau' },
    { code: 'KE', name: 'Kenya' },
    { code: 'ML', name: 'Mali' },
    { code: 'MR', name: 'Mauritanie' },
    { code: 'MA', name: 'Maroc' },
    { code: 'NE', name: 'Niger' },
    { code: 'NG', name: 'Nigeria' },
    { code: 'RW', name: 'Rwanda' },
    { code: 'SN', name: 'Sénégal' },
    { code: 'SL', name: 'Sierra Leone' },
    { code: 'TD', name: 'Tchad' },
    { code: 'TG', name: 'Togo' },
    { code: 'TN', name: 'Tunisie' },
    { code: 'DZ', name: 'Algérie' },
    { code: 'ET', name: 'Éthiopie' },
    { code: 'TZ', name: 'Tanzanie' },
    { code: 'ZA', name: 'Afrique du Sud' },
    { code: 'FR', name: 'France' },
    { code: 'BE', name: 'Belgique' },
    { code: 'CH', name: 'Suisse' },
];

function openAddAddress() {
    editingAddress.value = null;
    addressForm.reset();
    showAddressModal.value = true;
}

function openEditAddress(addr) {
    editingAddress.value = addr;
    addressForm.label = addr.label ?? '';
    addressForm.full_name = addr.full_name ?? '';
    addressForm.phone = addr.phone ?? '';
    addressForm.street_line1 = addr.street_line1 ?? '';
    addressForm.street_line2 = addr.street_line2 ?? '';
    addressForm.city = addr.city ?? '';
    addressForm.state_province = addr.state_province ?? '';
    addressForm.postal_code = addr.postal_code ?? '';
    addressForm.country_code = addr.country_code ?? '';
    addressForm.is_default = addr.is_default ?? false;
    showAddressModal.value = true;
}

function submitAddress() {
    const opts = {
        preserveScroll: true,
        onSuccess: () => { showAddressModal.value = false; },
    };
    if (editingAddress.value) {
        addressForm.put(route('profil.addresses.update', editingAddress.value.id), opts);
    } else {
        addressForm.post(route('profil.addresses.store'), opts);
    }
}

function deleteAddress(id) {
    if (!confirm(t('confirm_delete_address'))) return;
    router.delete(route('profil.addresses.destroy', id), { preserveScroll: true });
}

function setDefault(id) {
    router.post(route('profil.addresses.default', id), {}, { preserveScroll: true });
}

// ─── 2FA ─────────────────────────────────────────────────────────────────
const showTfaEnableModal = ref(false);
const showTfaDisableModal = ref(false);
const tfaEnableStep = ref('send'); // 'send' | 'confirm'

const tfaSendForm = useForm({});
const tfaEnableForm = useForm({ code: '' });
const tfaDisableForm = useForm({ password: '' });

function openTfaEnable() {
    tfaEnableStep.value = 'send';
    tfaEnableForm.reset();
    showTfaEnableModal.value = true;
}

function sendTfaCode() {
    tfaSendForm.post(route('profil.2fa.enable'), {
        preserveScroll: true,
        onSuccess: () => { tfaEnableStep.value = 'confirm'; },
    });
}

function confirmTfaCode() {
    tfaEnableForm.post(route('profil.2fa.confirm'), {
        preserveScroll: true,
        onSuccess: () => { showTfaEnableModal.value = false; },
    });
}

function disableTfa() {
    tfaDisableForm.post(route('profil.2fa.disable'), {
        preserveScroll: true,
        onSuccess: () => {
            showTfaDisableModal.value = false;
            tfaDisableForm.reset();
        },
    });
}

// ─── Statut flash ─────────────────────────────────────────────────────────
const flash = computed(() => page.props.flash ?? {});
</script>

<template>

    <div class="appHtml flex-col">

        <Header />
        <section class="max-w-4xl mx-auto px-5 py-10 min-h-screen">

            <!-- En-tête profil -->
            <div class="flex flex-col sm:flex-row items-center gap-6 mb-8">
                <!-- Avatar -->
                <div class="relative flex-shrink-0">
                    <div
                        class="w-24 h-24 rounded-full overflow-hidden bg-green0c7634/20 border-2 border-green0c7634/40 flex items-center justify-center">
                        <img v-if="avatarUrl" :src="avatarUrl" class="w-full h-full object-cover" />
                        <span v-else class="text-3xl font-bold text-green0c7634">{{ initials }}</span>
                    </div>
                    <button @click="avatarInput.click()"
                        class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-green0c7634 flex items-center justify-center hover:opacity-90 transition"
                        :class="{ 'opacity-60': avatarForm.processing }">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                    <input ref="avatarInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"
                        @change="onAvatarChange" />
                </div>

                <!-- Infos rapides -->
                <div class="flex-1 text-center sm:text-left">
                    <h1 class="text-2xl font-bold text-whitef1f1f1">
                        {{ user.first_name }} {{ user.last_name }}
                    </h1>
                    <p class="text-gray-400 text-sm mt-0.5">{{ user.email }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-2 justify-center sm:justify-start">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium" :class="{
                            'bg-yellow-500/20 text-yellow-300': user.role === 'admin',
                            'bg-blue-500/20 text-blue-300': user.role === 'moderator',
                            'bg-green-500/20 text-green-300': user.role === 'vendor',
                            'bg-gray-600/60 text-gray-300': user.role === 'buyer',
                        }">
                            {{ t('role_' + user.role) }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium"
                            :class="user.status === 'active' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400'">
                            {{ t('status_' + user.status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Flash message -->
            <div v-if="flash.status"
                class="mb-5 px-4 py-3 rounded-[10px] bg-green-500/10 border border-green-500/30 text-green-300 text-sm">
                {{ t('flash_' + flash.status) }}
            </div>

            <!-- Navigation onglets -->
            <div class="flex gap-1 bg-black202020 rounded-[12px] p-1 mb-6 overflow-x-auto">
                <button v-for="tab in TABS" :key="tab.key" @click="activeTab = tab.key" :class="[
                    'flex-shrink-0 flex items-center gap-1.5 px-4 py-2 rounded-[8px] text-sm font-medium transition',
                    activeTab === tab.key ? 'bg-green0c7634 text-white' : 'text-gray-400 hover:text-white',
                ]">
                    {{ tab.icon }} {{ t('tab_' + tab.key) }}
                </button>
            </div>

            <!-- ─── ONGLET : Infos personnelles ────────────────────────────────── -->
            <div v-if="activeTab === 'info'" class="bg-black202020 rounded-[16px] p-6">
                <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide mb-5">{{ t('tab_info') }}</h2>

                <form @submit.prevent="submitInfo" class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('profil_prenom') }}
                                *</label>
                            <input v-model="infoForm.first_name" type="text" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="infoForm.errors.first_name" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('profil_nom') }}
                                *</label>
                            <input v-model="infoForm.last_name" type="text" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="infoForm.errors.last_name" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('email_text') }}
                                *</label>
                            <input v-model="infoForm.email" type="email" required
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="infoForm.errors.email" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('tel_text') }}</label>
                            <input v-model="infoForm.phone_number" type="tel" placeholder="+22901234567"
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                            <InputError :message="infoForm.errors.phone_number" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('compte_languague')
                                }}</label>
                            <select v-model="infoForm.preferred_language"
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2">
                                <option value="FR">Français</option>
                                <option value="EN">English</option>
                            </select>
                            <InputError :message="infoForm.errors.preferred_language" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('compte_devise')
                                }}</label>
                            <select v-model="infoForm.preferred_currency"
                                class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2">
                                <option v-for="c in CURRENCIES" :key="c.code" :value="c.code">{{ c.label }}</option>
                            </select>
                            <InputError :message="infoForm.errors.preferred_currency" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex justify-end mt-2">
                        <button type="submit" :disabled="infoForm.processing"
                            class="px-6 py-2 rounded-[10px] bg-green0c7634 text-white font-semibold text-sm hover:opacity-90 disabled:opacity-60 transition">
                            {{ infoForm.processing ? '...' : t('btn_save') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- ─── ONGLET : Sécurité ──────────────────────────────────────────── -->
            <div v-if="activeTab === 'security'" class="bg-black202020 rounded-[16px] p-6">
                <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide mb-5">{{ t('tab_security') }}</h2>

                <form @submit.prevent="submitPassword" class="flex flex-col gap-4 max-w-md">
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('profil_current_password')
                            }} *</label>
                        <input v-model="passwordForm.current_password" type="password" required
                            autocomplete="current-password"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="passwordForm.errors.current_password" class="mt-1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('profil_new_password') }}
                            *</label>
                        <input v-model="passwordForm.password" type="password" required autocomplete="new-password"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="passwordForm.errors.password" class="mt-1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">{{ t('profil_confirm_password')
                            }} *</label>
                        <input v-model="passwordForm.password_confirmation" type="password" required
                            autocomplete="new-password"
                            class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2" />
                        <InputError :message="passwordForm.errors.password_confirmation" class="mt-1" />
                    </div>

                    <div class="flex justify-start mt-1">
                        <button type="submit" :disabled="passwordForm.processing"
                            class="px-6 py-2 rounded-[10px] bg-green0c7634 text-white font-semibold text-sm hover:opacity-90 disabled:opacity-60 transition">
                            {{ passwordForm.processing ? '...' : t('profil_change_password_btn') }}
                        </button>
                    </div>
                </form>

                <!-- ─── 2FA ──────────────────────────────────────────────────── -->
                <div class="mt-6 pt-6 border-t border-gray-700">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-whitef1f1f1">{{ t('tfa_title') }}</h3>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium" :class="user.two_factor_enabled
                            ? 'bg-green-500/20 text-green-400'
                            : 'bg-gray-600/60 text-gray-400'">
                            {{ user.two_factor_enabled ? t('tfa_status_enabled') : t('tfa_status_disabled') }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mb-4">{{ t('tfa_desc') }}</p>

                    <!-- Pas de numéro de téléphone -->
                    <div v-if="!user.phone_number"
                        class="p-3 rounded-[10px] bg-yellow-500/10 border border-yellow-500/20 text-yellow-300 text-xs">
                        {{ t('tfa_no_phone') }}
                    </div>

                    <!-- Bouton activer -->
                    <button v-else-if="!user.two_factor_enabled" @click="openTfaEnable"
                        class="px-5 py-2 rounded-[10px] bg-green0c7634 text-white font-semibold text-sm hover:opacity-90 transition">
                        {{ t('tfa_enable_btn') }}
                    </button>

                    <!-- Bouton désactiver -->
                    <button v-else @click="showTfaDisableModal = true"
                        class="px-5 py-2 rounded-[10px] bg-red-700/80 text-white font-semibold text-sm hover:opacity-90 transition">
                        {{ t('tfa_disable_btn') }}
                    </button>
                </div>
            </div>

            <!-- ─── ONGLET : Adresses ─────────────────────────────────────────── -->
            <div v-if="activeTab === 'addresses'">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide">{{ t('tab_addresses') }}</h2>
                    <button @click="openAddAddress"
                        class="px-4 py-1.5 rounded-[8px] bg-green0c7634 text-white text-sm font-medium hover:opacity-90 transition">
                        + {{ t('profil_add_address') }}
                    </button>
                </div>

                <div v-if="addresses.length === 0"
                    class="bg-black202020 rounded-[16px] p-8 text-center text-gray-500 text-sm">
                    {{ t('profil_no_address') }}
                </div>

                <div class="flex flex-col gap-3">
                    <div v-for="addr in addresses" :key="addr.id"
                        class="bg-black202020 rounded-[16px] p-5 flex flex-col sm:flex-row sm:items-start gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span v-if="addr.label" class="text-xs font-semibold text-green0c7634 uppercase">{{
                                    addr.label }}</span>
                                <span v-if="addr.is_default"
                                    class="text-xs px-2 py-0.5 rounded-full bg-green-500/15 text-green-400 font-medium">
                                    {{ t('profil_default') }}
                                </span>
                            </div>
                            <p class="text-sm font-medium text-whitef1f1f1">{{ addr.full_name }}</p>
                            <p v-if="addr.phone" class="text-xs text-gray-400 mt-0.5">{{ addr.phone }}</p>
                            <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                                {{ addr.street_line1 }}<span v-if="addr.street_line2">, {{ addr.street_line2
                                    }}</span><br />
                                {{ addr.city }}<span v-if="addr.state_province">, {{ addr.state_province }}</span>
                                <span v-if="addr.postal_code"> {{ addr.postal_code }}</span> — {{ addr.country_code }}
                            </p>
                        </div>
                        <div class="flex gap-2 flex-shrink-0">
                            <button v-if="!addr.is_default" @click="setDefault(addr.id)"
                                class="text-xs px-3 py-1.5 rounded-[8px] bg-gray-700 text-gray-300 hover:bg-gray-600 transition">
                                {{ t('profil_set_default') }}
                            </button>
                            <button @click="openEditAddress(addr)"
                                class="text-xs px-3 py-1.5 rounded-[8px] bg-gray-700 text-gray-300 hover:bg-gray-600 transition">
                                ✏️
                            </button>
                            <button @click="deleteAddress(addr.id)"
                                class="text-xs px-3 py-1.5 rounded-[8px] bg-red-900/40 text-red-400 hover:bg-red-900/60 transition">
                                🗑️
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ─── ONGLET : Espace Vendeur ───────────────────────────────────── -->
            <div v-if="activeTab === 'vendor'" class="bg-black202020 rounded-[16px] p-6">
                <h2 class="text-xs font-bold text-green0c7634 uppercase tracking-wide mb-5">{{ t('tab_vendor') }}</h2>

                <!-- Pas encore vendeur -->
                <div v-if="user.role === 'buyer'" class="flex flex-col items-center gap-4 py-6 text-center">
                    <span class="text-5xl">🏪</span>
                    <h3 class="text-lg font-bold text-whitef1f1f1">{{ t('profil_become_vendor_title') }}</h3>
                    <p class="text-gray-400 text-sm max-w-sm leading-relaxed">{{ t('profil_become_vendor_desc') }}</p>
                    <Link :href="route('vendor.store.create')"
                        class="px-6 py-2 rounded-[10px] bg-green0c7634 text-white font-semibold text-sm hover:opacity-90 transition">
                        {{ t('btn_devenir_vendeur') }}
                    </Link>
                </div>

                <!-- Vendeur avec boutique -->
                <div v-else-if="user.role === 'vendor'" class="flex flex-col gap-4">
                    <div class="flex items-center gap-3 p-4 bg-gray-800/50 rounded-[12px]">
                        <span class="text-2xl">🏪</span>
                        <div>
                            <p class="text-sm font-semibold text-whitef1f1f1">{{ t('profil_vendor_account') }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ t('profil_vendor_account_desc') }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <Link :href="route('vendor.kyc')"
                            class="flex-1 py-2 rounded-[10px] border border-green0c7634 text-green0c7634 text-sm font-semibold text-center hover:bg-green0c7634 hover:text-white transition">
                            {{ t('profil_vendor_kyc_link') }}
                        </Link>
                        <Link :href="route('vendor.vendor.dashboard')"
                            class="flex-1 py-2 rounded-[10px] bg-green0c7634 text-white text-sm font-semibold text-center hover:opacity-90 transition">
                            {{ t('profil_vendor_dashboard_link') }}
                        </Link>
                    </div>
                </div>

                <!-- Admin / Modérateur -->
                <div v-else
                    class="flex items-center gap-3 p-4 bg-yellow-500/10 border border-yellow-500/20 rounded-[12px]">
                    <span class="text-2xl">⚙️</span>
                    <div>
                        <p class="text-sm font-semibold text-yellow-300">{{ t('profil_admin_account') }}</p>
                        <Link :href="route('admin.kyc.index')" class="text-xs text-gray-400 hover:text-white underline">
                            {{ t('profil_admin_panel_link') }}
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- ─── Modal Adresse ──────────────────────────────────────────────────── -->
        <div v-if="showAddressModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 px-5 py-8 overflow-y-auto">
            <div class="bg-gray-900 rounded-[16px] p-6 w-full max-w-lg my-auto">
                <h3 class="text-base font-bold text-whitef1f1f1 mb-4">
                    {{ editingAddress ? t('profil_edit_address') : t('profil_add_address') }}
                </h3>

                <form @submit.prevent="submitAddress" class="flex flex-col gap-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('addr_label') }}</label>
                            <input v-model="addressForm.label" type="text" :placeholder="t('addr_label_placeholder')"
                                class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('store_country') }}
                                *</label>
                            <select v-model="addressForm.country_code" required
                                class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634">
                                <option value="">—</option>
                                <option v-for="c in AFRICAN_COUNTRIES" :key="c.code" :value="c.code">{{ c.name }}
                                </option>
                            </select>
                            <InputError :message="addressForm.errors.country_code" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('addr_full_name') }}
                                *</label>
                            <input v-model="addressForm.full_name" type="text" required
                                class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634" />
                            <InputError :message="addressForm.errors.full_name" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('tel_text') }}</label>
                            <input v-model="addressForm.phone" type="tel"
                                class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('addr_street1') }} *</label>
                        <input v-model="addressForm.street_line1" type="text" required
                            class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634" />
                        <InputError :message="addressForm.errors.street_line1" class="mt-1" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('addr_street2') }}</label>
                        <input v-model="addressForm.street_line2" type="text"
                            class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('store_city') }} *</label>
                            <input v-model="addressForm.city" type="text" required
                                class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634" />
                            <InputError :message="addressForm.errors.city" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('addr_state') }}</label>
                            <input v-model="addressForm.state_province" type="text"
                                class="w-full rounded-[8px] bg-gray-800 border border-gray-600 px-3 py-2 text-sm text-whitef1f1f1 focus:outline-none focus:border-green0c7634" />
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mt-1">
                        <input type="checkbox" v-model="addressForm.is_default" id="addr-default"
                            class="w-4 h-4 accent-green-600" />
                        <label for="addr-default" class="text-sm text-gray-300">{{ t('profil_default_address')
                            }}</label>
                    </div>

                    <div class="flex gap-3 mt-2">
                        <button type="submit" :disabled="addressForm.processing"
                            class="flex-1 py-2 rounded-[10px] bg-green0c7634 text-white font-semibold text-sm hover:opacity-90 disabled:opacity-60 transition">
                            {{ addressForm.processing ? '...' : t('btn_save') }}
                        </button>
                        <button type="button" @click="showAddressModal = false"
                            class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">
                            {{ t('btn_cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ─── Modal Activer 2FA ──────────────────────────────────────────────── -->
        <div v-if="showTfaEnableModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 px-5">
            <div class="bg-gray-900 rounded-[16px] p-6 w-full max-w-sm">

                <!-- Étape 1 : envoyer le code -->
                <div v-if="tfaEnableStep === 'send'">
                    <h3 class="text-base font-bold text-whitef1f1f1 mb-2">{{ t('tfa_enable_title') }}</h3>
                    <p class="text-sm text-gray-400 mb-1">{{ t('tfa_enable_send_desc') }}</p>
                    <p class="text-sm font-semibold text-green0c7634 mb-5">{{ user.phone_number }}</p>
                    <div class="flex gap-3">
                        <button @click="sendTfaCode" :disabled="tfaSendForm.processing"
                            class="flex-1 py-2 rounded-[10px] bg-green0c7634 text-white font-semibold text-sm hover:opacity-90 disabled:opacity-60 transition">
                            {{ tfaSendForm.processing ? '...' : t('tfa_send_btn') }}
                        </button>
                        <button type="button" @click="showTfaEnableModal = false"
                            class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">
                            {{ t('btn_cancel') }}
                        </button>
                    </div>
                </div>

                <!-- Étape 2 : saisir le code -->
                <div v-else>
                    <h3 class="text-base font-bold text-whitef1f1f1 mb-2">{{ t('tfa_confirm_title') }}</h3>
                    <p class="text-sm text-gray-400 mb-4">{{ t('tfa_confirm_desc') }}</p>
                    <input v-model="tfaEnableForm.code" type="text" inputmode="numeric" maxlength="6"
                        :placeholder="t('two_factor_code_placeholder')"
                        class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 text-center text-xl tracking-widest font-bold outline-1 outline-gray-300 focus:outline-2 mb-1" />
                    <InputError :message="tfaEnableForm.errors['2fa_code']" class="mb-4" />
                    <div class="flex gap-3 mt-3">
                        <button @click="confirmTfaCode" :disabled="tfaEnableForm.processing"
                            class="flex-1 py-2 rounded-[10px] bg-green0c7634 text-white font-semibold text-sm hover:opacity-90 disabled:opacity-60 transition">
                            {{ tfaEnableForm.processing ? '...' : t('tfa_confirm_btn') }}
                        </button>
                        <button type="button" @click="showTfaEnableModal = false"
                            class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">
                            {{ t('btn_cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─── Modal Désactiver 2FA ────────────────────────────────────────────── -->
        <div v-if="showTfaDisableModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 px-5">
            <div class="bg-gray-900 rounded-[16px] p-6 w-full max-w-sm">
                <h3 class="text-base font-bold text-whitef1f1f1 mb-2">{{ t('tfa_disable_title') }}</h3>
                <p class="text-sm text-gray-400 mb-4">{{ t('tfa_disable_desc') }}</p>
                <label class="block text-xs font-medium text-gray-300 mb-1">{{ t('profil_current_password') }}</label>
                <input v-model="tfaDisableForm.password" type="password" autocomplete="current-password"
                    class="w-full rounded-[10px] bg-white px-3 py-2 text-black202020 outline-1 outline-gray-300 focus:outline-2 mb-1" />
                <InputError :message="tfaDisableForm.errors.password" class="mb-4" />
                <div class="flex gap-3 mt-3">
                    <button @click="disableTfa" :disabled="tfaDisableForm.processing"
                        class="flex-1 py-2 rounded-[10px] bg-red-700/80 text-white font-semibold text-sm hover:opacity-90 disabled:opacity-60 transition">
                        {{ tfaDisableForm.processing ? '...' : t('tfa_disable_confirm_btn') }}
                    </button>
                    <button type="button" @click="showTfaDisableModal = false"
                        class="px-4 py-2 rounded-[10px] bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">
                        {{ t('btn_cancel') }}
                    </button>
                </div>
            </div>
        </div>

        <FooterUser />
        <Cookies />
        <ScrollToTop />
    </div>


</template>
