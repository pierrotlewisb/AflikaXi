<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page  = usePage();
const user  = page.props.auth?.user;
const Menu  = ref(false);
const showBar = ref(false);

function handleResize() {
    showBar.value = window.innerWidth < 1024;
    if (window.innerWidth >= 1024) Menu.value = false;
}

function handleClickOutside(event) {
    if (!Menu.value) return;
    const nav = document.querySelector('.admin-sidebar');
    const btn = document.querySelector('.admin-menu-btn');
    if (nav && !nav.contains(event.target) && btn && !btn.contains(event.target)) {
        Menu.value = false;
    }
}

onMounted(() => {
    handleResize();
    window.addEventListener('resize', handleResize);
    document.addEventListener('mousedown', handleClickOutside);
});
onBeforeUnmount(() => {
    window.removeEventListener('resize', handleResize);
    document.removeEventListener('mousedown', handleClickOutside);
});

const NAV_LINKS = [
    { label: 'Dashboard',   routeName: 'admin.dashboard'        },
    { label: 'KYC',         routeName: 'admin.kyc.index'        },
    { label: 'Catégories',  routeName: 'admin.categories.index' },
];

function isActive(routeName) {
    try { return page.url.startsWith(route(routeName, {}, false)); } catch { return false; }
}
</script>

<template>
    <header class="w-full sticky top-0 z-50 bg-[#111] border-b border-white/10 shadow-lg">
        <div class="max-w-[1400px] mx-auto px-5 h-[60px] flex items-center justify-between gap-4">

            <!-- Logo -->
            <Link :href="route('admin.dashboard')" class="flex items-center gap-2 shrink-0">
                <img src="/images/logo_header.png" alt="AflikaXi Admin" class="h-[30px] w-auto" />
                <!-- <span class="text-[.7rem] font-semibold tracking-widest uppercase text-white/80 hidden sm:block">Admin</span> -->
            </Link>

            <!-- Nav desktop -->
            <nav class=" lg:flex items-center gap-1">
                <Link
                    v-for="link in NAV_LINKS"
                    :key="link.routeName"
                    :href="route(link.routeName)"
                    :class="[
                        'px-4 py-1.5 rounded-lg text-sm font-medium transition',
                        isActive(link.routeName)
                            ? 'bg-primary text-white'
                            : 'text-gray-400 hover:text-white hover:bg-white/10'
                    ]"
                >
                    {{ link.label }}
                </Link>
            </nav>

            <!-- Right actions -->
            <div class="flex items-center gap-2">
                <!-- User badge -->
                <div v-if="user" class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10">
                    <div class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center text-primary text-xs font-bold">
                        {{ (user.first_name?.[0] ?? user.email?.[0] ?? 'A').toUpperCase() }}
                    </div>
                    <span class="text-xs text-gray-300 max-w-[120px] truncate">
                        {{ user.first_name ? `${user.first_name} ${user.last_name ?? ''}`.trim() : user.email }}
                    </span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-primary/20 text-primary font-medium capitalize">
                        {{ user.role }}
                    </span>
                </div>

                <!-- Profil -->
                <Link :href="route('Profil')" title="Mon profil"
                    class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10m0 2c-5.33 0-8 2.67-8 4v2h16v-2c0-1.33-2.67-4-8-4"/>
                    </svg>
                </Link>

                <!-- Logout -->
                <Link :href="route('logout')" method="post" as="button" title="Se déconnecter"
                    class="p-2 rounded-lg text-red-400 hover:text-red-300 hover:bg-red-500/10 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4m7 14 5-5-5-5m5 5H9"/>
                    </svg>
                </Link>

                <!-- Burger mobile -->
                <button v-show="showBar" @click="Menu = !Menu"
                    class="admin-menu-btn p-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition lg:hidden">
                    <svg v-if="!Menu" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M3 18h18v-2H3zm0-5h18v-2H3zm0-7v2h18V6z"/>
                    </svg>
                    <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile sidebar -->
        <transition name="slide">
            <div v-show="Menu" class="admin-sidebar lg:hidden fixed top-[60px] right-0 h-[calc(100vh-60px)] w-64 bg-[#111] border-l border-white/10 shadow-2xl z-50 flex flex-col p-5 gap-3 overflow-y-auto">
                <!-- User info mobile -->
                <div v-if="user" class="flex items-center gap-3 p-3 rounded-xl bg-white/5 mb-2">
                    <div class="w-9 h-9 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold">
                        {{ (user.first_name?.[0] ?? user.email?.[0] ?? 'A').toUpperCase() }}
                    </div>
                    <div>
                        <p class="text-sm text-white font-medium">{{ user.first_name ? `${user.first_name} ${user.last_name ?? ''}`.trim() : user.email }}</p>
                        <p class="text-xs text-primary capitalize">{{ user.role }}</p>
                    </div>
                </div>

                <Link
                    v-for="link in NAV_LINKS"
                    :key="link.routeName"
                    :href="route(link.routeName)"
                    @click="Menu = false"
                    :class="[
                        'px-4 py-2.5 rounded-xl text-sm font-medium transition',
                        isActive(link.routeName)
                            ? 'bg-primary text-white'
                            : 'text-gray-400 hover:text-white hover:bg-white/10'
                    ]"
                >
                    {{ link.label }}
                </Link>
            </div>
        </transition>
    </header>
</template>

<style scoped>
.slide-enter-active, .slide-leave-active { transition: transform .22s ease, opacity .22s ease; }
.slide-enter-from, .slide-leave-to       { transform: translateX(100%); opacity: 0; }
</style>
