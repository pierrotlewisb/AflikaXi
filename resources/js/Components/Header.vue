<script setup>
import { ref, onMounted, onBeforeUnmount, watch, computed } from 'vue';
import { articles } from '../utils/articleItems.js';
import { useI18n } from 'vue-i18n';
import { Link, router, usePage } from '@inertiajs/vue3';


const { locale } = useI18n();
const page = usePage()
const langues = ['FR', 'EN'];
const devises = ['XOF', 'USD', 'EUR'];
const langue = ref(localStorage.getItem('langue') || 'FR');
const devise = ref(localStorage.getItem('devise') || 'XOF');
const Menu = ref(false);
const barMenu = ref(false);
const barCloseMenu = ref(false);
const panier = ref(JSON.parse(localStorage.getItem('panier')) || []);

const nousSelect = ref('default');
if (page.url === route('tarifs', {}, false)) {
    nousSelect.value = '1'
} else if (page.url === route('services', {}, false)) {
    nousSelect.value = '2'
} else if (page.url === route('propos', {}, false)) {
    nousSelect.value = '3'
} else {
    nousSelect.value = 'default'
}

watch(
    () => page.url,
    (url) => {
        if (url === route('tarifs', {}, false)) {
            nousSelect.value = '1'
        } else if (url === route('services', {}, false)) {
            nousSelect.value = '2'
        } else if (url === route('propos', {}, false)) {
            nousSelect.value = '3'
        } else {
            nousSelect.value = 'default'
        }
    },
    { immediate: true }
)


const articlesPanier = computed(() => {
    return panier.value.map(item => {
        const article = articles.find(article => article.id === item.id);
        return article ? { ...article, quantite: item.quantite || 1 } : null;
    }).filter(article => article !== null);
});

const nombreArticlesPanier = computed(() => {
    return articlesPanier.value.reduce((total, article) => total + article.quantite, 0);
});

const panierEstVide = computed(() => {
    return nombreArticlesPanier.value === 0;
});

function handleResize() {
    if (window.innerWidth < 1280) {
        Menu.value = false;
        barMenu.value = true;
        barCloseMenu.value = true;
    } else {
        Menu.value = false;
        barMenu.value = false;
        barCloseMenu.value = false;
    }
}

function showMenu() {
    Menu.value = !Menu.value;
}

function handleClickOutside(event) {
    if (!Menu.value || window.innerWidth > 1280) return;

    const nav = document.querySelector('header nav');
    const barMenuBtn = document.querySelector('.barMenu');
    if (
        nav && !nav.contains(event.target) &&
        barMenuBtn && !barMenuBtn.contains(event.target)
    ) {
        Menu.value = false;
    }
}

function updatePanierCounter() {
    nombreArticlesPanier.value;
    panierEstVide.value;
}

watch(langue, (val) => {
    localStorage.setItem('langue', val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent('langue-changed', { detail: val }));
});
watch(devise, (val) => {
    localStorage.setItem('devise', val);
    window.dispatchEvent(new CustomEvent('devise-changed', { detail: val }));
});


const nousSelectChange = () => {

    if (nousSelect.value === '1') {
        router.get(route('tarifs'))
    } else if (nousSelect.value === '2') {
        router.get(route('services'));
    } else if (nousSelect.value === '3') {
        router.get(route('propos'));
    } else {
        router.get(route('Home'));
    }
}


onMounted(() => {
    handleResize();
    window.addEventListener('resize', handleResize);
    document.addEventListener('mousedown', handleClickOutside);
    window.addEventListener('langue-changed', e => { langue.value = e.detail; });
    window.addEventListener('devise-changed', e => { devise.value = e.detail; });
    window.addEventListener('ajout-panier', updatePanierCounter);
    window.addEventListener('suppression-panier', updatePanierCounter);
    window.addEventListener('vider-panier', updatePanierCounter);
    window.addEventListener('quantite-panier-modifiee', updatePanierCounter);

    updatePanierCounter();
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', handleResize);
    document.removeEventListener('mousedown', handleClickOutside);
    window.removeEventListener('ajout-panier', updatePanierCounter);
    window.removeEventListener('suppression-panier', updatePanierCounter);
    window.removeEventListener('vider-panier', updatePanierCounter);
    window.removeEventListener('quantite-panier-modifiee', updatePanierCounter);
});
</script>

<template>
    <header class="flex items-center justify-center p-5 w-full">
        <div
            class="frame flex items-center justify-between p-5 w-full max-w-[1300px] rounded-3xl border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]">
            <a href="./" class="flex items-center gap-3">
                <img src="/images/logo_header.png" alt="Logo Aflikaxi" class="h-[35px] w-[75px]" />
            </a>
            <div class="hidden xl:flex items-center justify-center">
                <ul class="gap-[20px] flex items-center justify-center">
                    <li>
                        <Link :href="route('Home') + '#home'"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                                $t('accueil') }}</Link>
                    </li>
                    <li>
                        <Link :href="route('Articles')"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                                $t('articles') }}</Link>
                    </li>
                    <!-- <li><Link :href="route('Home') + '#tarifs'"       class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{ $t('tarifs') }}</Link></li>
          <li><Link :href="route('Home') + '#services'"     class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{ $t('services') }}</Link></li>
          <li><Link :href="route('Home') + '#partenaires'"  class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{ $t('partenaires_text') }}</Link></li> -->
                    <li>
                        <Link :href="route('Blog')"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                                $t('blog') }}</Link>
                    </li>
                    <!-- <li><Link :href="route('Home') + '#about'"        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{ $t('apropos') }}</Link></li> -->

                    <li>
                        <select @change="nousSelectChange" v-model="nousSelect"
                            class="bg-transparent font-medium text-whitef1f1f1 text-[.8rem] hover:text-primary cursor-pointer flex items-center gap-1 selectInNavBar">
                            <option value="default">&ensp;{{ $t('selectNous') }}</option>
                            <option value="1">&ensp;{{ $t('tarifs') }}&ensp;</option>
                            <option value="2">&ensp;{{ $t('services') }}</option>
                            <option value="3">&ensp;{{ $t('apropos') }}</option>
                        </select>
                    </li>


                    <li>
                        <Link :href="route('Contact')"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                                $t('contact') }}</Link>
                    </li>



                </ul>
            </div>
            <div class="buttons flex items-center justify-center gap-2">
                <div class="hidden sm:flex items-center gap-2 mr-3">
                    <select v-model="langue"
                        class="rounded-[4px] p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer selectSansBackground">
                        <option v-for="l in langues" :key="l" :value="l">{{ l }}</option>
                    </select>
                    <select v-model="devise"
                        class="rounded-[4px] p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer selectSansBackground">
                        <option v-for="d in devises" :key="d" :value="d">{{ d }}</option>
                    </select>
                </div>

                <Link v-if="$page.props.auth.user" :href="route('Profil')" :title="$t('profil_txt')"
                    class="text-whitef1f1f1 transition-colors p-2.5 rounded-[4px] relative bg-green-800">
                    <!-- Profil icon not svg -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="20" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentcolor" stroke-width="2">
                            <path stroke-linecap="round"
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </g>
                    </svg>
                </Link>
                <Link :href="route('vendor.store.create')" title="Devenir vender" v-if="$page.props.auth.user"
                    class="text-whitef1f1f1 transition-colors p-2 rounded-[4px] relative bg-green-800">
                    💵
                </Link>

                <Link :href="route('Panier')" title="Panier"
                    class="text-whitef1f1f1 transition-colors p-2 rounded-[4px] relative bg-green0c7634">
                    🛒 <span v-show="nombreArticlesPanier">{{ nombreArticlesPanier }}</span>
                </Link>

                <Link v-if="$page.props.auth.user" :href="route('logout')" method="post" as="button"
                    title="Se déconnecter" class="barMenu text-whitef1f1f1 bg-redd4183d p-2 rounded-[4px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentcolor" stroke-width="2">
                            <path stroke-linecap="round"
                                d="M8.002 7c.012-2.175.108-3.353.877-4.121C9.757 2 11.172 2 14 2h1c2.828 0 4.243 0 5.121.879C21 3.757 21 5.172 21 8v8c0 2.828 0 4.243-.879 5.121C19.243 22 17.828 22 15 22h-1c-2.828 0-4.243 0-5.121-.879c-.769-.768-.865-1.946-.877-4.121" />
                            <path
                                d="M8 19.5c-2.357 0-3.536 0-4.268-.732C3 18.035 3 16.857 3 14.5v-5c0-2.357 0-3.536.732-4.268S5.643 4.5 8 4.5"
                                opacity="0.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H6m0 0l2 2m-2-2l2-2" />
                        </g>
                    </svg>
                </Link>

                <Link v-else :href="route('login')" class="barMenu text-whitef1f1f1 bg-blue6366f1 p-2 rounded-[4px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentcolor" stroke-width="2">
                            <path stroke-linecap="round"
                                d="M8 16c0 2.828 0 4.243.879 5.121C9.757 22 11.172 22 14 22h1c2.828 0 4.243 0 5.121-.879C21 20.243 21 18.828 21 16V8c0-2.828 0-4.243-.879-5.121C19.243 2 17.828 2 15 2h-1c-2.828 0-4.243 0-5.121.879C8 3.757 8 5.172 8 8" />
                            <path
                                d="M8 19.5c-2.357 0-3.536 0-4.268-.732C3 18.035 3 16.857 3 14.5v-5c0-2.357 0-3.536.732-4.268S5.643 4.5 8 4.5"
                                opacity="0.5" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 12h9m0 0l-2.5 2.5M15 12l-2.5-2.5" />
                        </g>
                    </svg>
                </Link>

                <button class="barMenu text-xl text-whitef1f1f1" v-show="barMenu" @click="showMenu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentcolor"
                            d="M3 8h18a1 1 0 0 0 0-2H3a1 1 0 0 0 0 2m18 8H3a1 1 0 0 0 0 2h18a1 1 0 0 0 0-2m0-5H3a1 1 0 0 0 0 2h18a1 1 0 0 0 0-2" />
                    </svg>
                </button>
            </div>
        </div>
        <nav class="sidebar-nav max-xl:fixed max-xl:top-0 max-xl:right-0" v-show="Menu">
            <button
                class="barCloseMenu bg-red-500 text-whitef1f1f1 text-[1.5rem] p-2 rounded-[5px] mb-[45px] mr-0 self-end"
                v-show="barCloseMenu" @click="showMenu">x</button>
            <div class=" flex sm:hidden items-center gap-2 mb-4">
                <select v-model="langue"
                    class="rounded p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer">
                    <option v-for="l in langues" :key="l" :value="l">{{ l }}</option>
                </select>
                <select v-model="devise"
                    class="rounded p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer">
                    <option v-for="d in devises" :key="d" :value="d">{{ d }}</option>
                </select>
                <Link :href="route('Panier')"
                    class="text-whitef1f1f1 transition-colors p-2 rounded-[4px] relative bg-green0c7634">
                    🛒 <span v-show="nombreArticlesPanier">{{ nombreArticlesPanier }}</span>
                </Link>
            </div>
            <ul class="gap-[20px] flex items-center justify-center">
                <li>
                    <Link href="./#home"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('accueil') }}</Link>
                </li>
                <li>
                    <Link :href="route('Articles')"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('articles') }}</Link>
                </li>
                <li>
                    <Link href="./#tarifs"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('tarifs') }}</Link>
                </li>
                <li>
                    <Link href="./#services"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('services') }}</Link>
                </li>
                <li>
                    <Link href="./#partenaires"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('partenaires_text') }}</Link>
                </li>
                <li>
                    <Link :href="route('Blog')"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('blog') }}</Link>
                </li>
                <li>
                    <Link href="./#about"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('apropos') }}</Link>
                </li>
                <li>
                    <Link :href="route('Contact')"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary">{{
                            $t('contact') }}</Link>
                </li>
            </ul>
        </nav>
    </header>
</template>

<style scoped>
@media screen and (max-width: 1280px) {
    .sidebar-nav {
        height: 100%;
        overflow: auto;
        width: 80vw;
        max-width: 300px;
        z-index: 200;
        background-color: #202020;
        box-shadow: -2px 0 20px rgba(0, 0, 0, 0.5);
        animation: SlideSidebar 0.25s ease-out;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        padding: 40px 24px 24px 24px;
        transition: transform 0.2s;
    }

    @keyframes SlideSidebar {
        0% {
            opacity: 0;
            transform: translateX(100%);
        }

        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .sidebar-nav ul {
        flex-direction: column;
        align-items: flex-end;
        gap: 24px;
        width: 100%;
    }
}

.selectInNavBar {
    border: none;
    outline: none;
    background-image: none;
    padding: 0;
    margin: 0;
    /* line-height: 2.5rem; */
    margin-top: 3.5px;
}

.selectSansBackground {
    background-image: none;
}

.selectInNavBar:focus {
    outline: none;
    border: none;
    box-shadow: none;
    outline-offset: 0;
}

.selectInNavBar option {
    color: black !important;
    padding: 0px 4px;
    background-color: rgb(255 255 255 / 0.1);
}
</style>
