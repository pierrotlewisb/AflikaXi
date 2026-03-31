<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import Header      from './Components/Header.vue';
import Footer      from './Components/Footer.vue';
import LoadingPage from '@/Components/LoadingPage.vue';
import Cookies     from '@/Components/Cookies.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';

const props = defineProps({
    stats:       Object,
    recentKycs:  Array,
    recentUsers: Array,
});

const page = usePage();
const user = page.props.auth?.user;

const STATUS_BADGE = {
    pending:      'bg-gray-500/20 text-gray-300',
    under_review: 'bg-yellow-500/20 text-yellow-300',
    approved:     'bg-green-500/20 text-green-300',
    rejected:     'bg-red-500/20 text-red-300',
};

const STATUS_LABEL = {
    pending:      'En attente',
    under_review: 'En révision',
    approved:     'Approuvé',
    rejected:     'Rejeté',
};

const ROLE_BADGE = {
    admin:     'bg-purple-500/20 text-purple-300',
    moderator: 'bg-blue-500/20 text-blue-300',
    vendor:    'bg-yellow-500/20 text-yellow-300',
    buyer:     'bg-gray-500/20 text-gray-300',
};
</script>

<template>
    <div class="appHtml flex-col">
        <LoadingPage />
        <Header />

        <main class="flex-1 max-w-[1300px] mx-auto w-full px-5 py-8 space-y-8">

            <!-- Welcome -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-white">
                        Bonjour, {{ user?.first_name ?? 'Admin' }} 👋
                    </h1>
                    <p class="text-sm text-gray-400 mt-1">Vue d'ensemble de la plateforme AflikaXi</p>
                </div>
                <span class="hidden sm:block text-xs text-gray-500">
                    {{ new Date().toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                </span>
            </div>

            <!-- Stats cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Users -->
                <div class="bg-[#1a1a1a] rounded-2xl p-5 border border-white/5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400 uppercase tracking-wide">Utilisateurs</span>
                        <div class="w-9 h-9 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3m-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3m0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5m8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ stats?.total_users ?? 0 }}</p>
                    <p class="text-xs text-gray-500">Total inscrits</p>
                </div>

                <!-- Vendors -->
                <div class="bg-[#1a1a1a] rounded-2xl p-5 border border-white/5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400 uppercase tracking-wide">Boutiques</span>
                        <div class="w-9 h-9 rounded-xl bg-yellow-500/10 flex items-center justify-center text-yellow-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M20 4H4v2l8 5 8-5zm0 14H4V8l8 5 8-5z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ stats?.total_vendors ?? 0 }}</p>
                    <p class="text-xs text-gray-500">Boutiques créées</p>
                </div>

                <!-- Products -->
                <div class="bg-[#1a1a1a] rounded-2xl p-5 border border-white/5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400 uppercase tracking-wide">Produits</span>
                        <div class="w-9 h-9 rounded-xl bg-green-500/10 flex items-center justify-center text-green-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M21 16.5c0 .38-.21.71-.53.88l-7.9 4.44c-.16.12-.36.18-.57.18s-.41-.06-.57-.18l-7.9-4.44A1.01 1.01 0 0 1 3 16.5v-9c0-.38.21-.71.53-.88l7.9-4.44c.16-.12.36-.18.57-.18s.41.06.57.18l7.9 4.44c.32.17.53.5.53.88z" opacity=".3"/><path fill="currentColor" d="M12 2.08L4.03 6.5 12 10.92 19.97 6.5zm-9 5.34v8.16l8 4.5v-8.16zm10 12.66 8-4.5V7.42L13 11.92z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ stats?.total_products ?? 0 }}</p>
                    <p class="text-xs text-gray-500">Produits listés</p>
                </div>

                <!-- KYC pending -->
                <div class="bg-[#1a1a1a] rounded-2xl p-5 border border-white/5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400 uppercase tracking-wide">KYC en attente</span>
                        <div class="w-9 h-9 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5zm-2 16-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ (stats?.kyc_pending ?? 0) + (stats?.kyc_review ?? 0) }}</p>
                    <Link :href="route('admin.kyc.index')" class="text-xs text-orange-400 hover:underline">Voir les demandes →</Link>
                </div>
            </div>

            <!-- KYC status breakdown + quick actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- KYC breakdown -->
                <div class="bg-[#1a1a1a] rounded-2xl p-5 border border-white/5">
                    <h2 class="text-sm font-semibold text-white mb-4">Statuts KYC</h2>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">En attente</span>
                            <span class="px-2 py-0.5 rounded-full text-xs bg-gray-500/20 text-gray-300">{{ stats?.kyc_pending ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">En révision</span>
                            <span class="px-2 py-0.5 rounded-full text-xs bg-yellow-500/20 text-yellow-300">{{ stats?.kyc_review ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Approuvés</span>
                            <span class="px-2 py-0.5 rounded-full text-xs bg-green-500/20 text-green-300">{{ stats?.kyc_approved ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Rejetés</span>
                            <span class="px-2 py-0.5 rounded-full text-xs bg-red-500/20 text-red-300">{{ stats?.kyc_rejected ?? 0 }}</span>
                        </div>
                    </div>
                    <Link :href="route('admin.kyc.index')"
                        class="mt-5 flex items-center justify-center w-full py-2 rounded-xl bg-primary/10 text-primary text-sm hover:bg-primary/20 transition">
                        Gérer les KYC
                    </Link>
                </div>

                <!-- Quick actions -->
                <div class="lg:col-span-2 bg-[#1a1a1a] rounded-2xl p-5 border border-white/5">
                    <h2 class="text-sm font-semibold text-white mb-4">Accès rapides</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <Link :href="route('admin.kyc.index', { status: 'under_review' })"
                            class="flex flex-col items-center gap-2 p-4 rounded-xl bg-yellow-500/5 border border-yellow-500/20 hover:bg-yellow-500/10 transition text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" class="text-yellow-400">
                                <path fill="currentColor" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5z"/>
                            </svg>
                            <span class="text-xs text-yellow-300 font-medium">KYC à réviser</span>
                            <span class="text-lg font-bold text-white">{{ stats?.kyc_review ?? 0 }}</span>
                        </Link>

                        <Link :href="route('admin.kyc.index', { status: 'pending' })"
                            class="flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-500/5 border border-gray-500/20 hover:bg-gray-500/10 transition text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" class="text-gray-400">
                                <path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2m0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8m.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                            </svg>
                            <span class="text-xs text-gray-300 font-medium">KYC en attente</span>
                            <span class="text-lg font-bold text-white">{{ stats?.kyc_pending ?? 0 }}</span>
                        </Link>

                        <Link :href="route('admin.categories.index')"
                            class="flex flex-col items-center gap-2 p-4 rounded-xl bg-green-500/5 border border-green-500/20 hover:bg-green-500/10 transition text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" class="text-green-400">
                                <path fill="currentColor" d="M12 2l-5.5 9h11zm0 3.84L14.6 10h-5.2zM17.5 13c-2.49 0-4.5 2.01-4.5 4.5S15.01 22 17.5 22s4.5-2.01 4.5-4.5-2.01-4.5-4.5-4.5m0 7a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5M3 13.5h8v8H3z"/>
                            </svg>
                            <span class="text-xs text-green-300 font-medium">Catégories</span>
                            <span class="text-xs text-gray-500">Gérer</span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Recent KYC + Recent Users -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Recent KYC -->
                <div class="bg-[#1a1a1a] rounded-2xl border border-white/5 overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-white/5">
                        <h2 class="text-sm font-semibold text-white">Dernières demandes KYC</h2>
                        <Link :href="route('admin.kyc.index')" class="text-xs text-primary hover:underline">Voir tout →</Link>
                    </div>
                    <div class="divide-y divide-white/5">
                        <div v-if="!recentKycs?.length" class="px-5 py-8 text-center text-gray-500 text-sm">
                            Aucune demande KYC
                        </div>
                        <Link
                            v-for="kyc in recentKycs"
                            :key="kyc.id"
                            :href="route('admin.kyc.show', kyc.id)"
                            class="flex items-center gap-3 px-5 py-3 hover:bg-white/5 transition"
                        >
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-bold shrink-0">
                                {{ (kyc.owner_name?.[0] ?? kyc.owner_email?.[0] ?? '?').toUpperCase() }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-white font-medium truncate">{{ kyc.store_name ?? '—' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ kyc.owner_email }}</p>
                            </div>
                            <span :class="['px-2 py-0.5 rounded-full text-xs shrink-0', STATUS_BADGE[kyc.kyc_status]]">
                                {{ STATUS_LABEL[kyc.kyc_status] ?? kyc.kyc_status }}
                            </span>
                        </Link>
                    </div>
                </div>

                <!-- Recent users -->
                <div class="bg-[#1a1a1a] rounded-2xl border border-white/5 overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-white/5">
                        <h2 class="text-sm font-semibold text-white">Derniers inscrits</h2>
                    </div>
                    <div class="divide-y divide-white/5">
                        <div v-if="!recentUsers?.length" class="px-5 py-8 text-center text-gray-500 text-sm">
                            Aucun utilisateur
                        </div>
                        <div
                            v-for="u in recentUsers"
                            :key="u.id"
                            class="flex items-center gap-3 px-5 py-3"
                        >
                            <div class="w-8 h-8 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 text-xs font-bold shrink-0">
                                {{ (u.name?.[0] ?? u.email?.[0] ?? '?').toUpperCase() }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-white font-medium truncate">{{ u.name?.trim() || u.email }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ u.email }}</p>
                            </div>
                            <span :class="['px-2 py-0.5 rounded-full text-xs shrink-0', ROLE_BADGE[u.role] ?? 'bg-gray-500/20 text-gray-300']">
                                {{ u.role }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </main>

        <Footer />
        <Cookies />
        <ScrollToTop />
    </div>
</template>
