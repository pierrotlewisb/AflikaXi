<script setup>
import { ref, onMounted, onBeforeUnmount, watch, computed } from "vue";
import { articles } from "../utils/articleItems.js";
import { useI18n } from "vue-i18n";

const { locale } = useI18n();
const langues = ["FR", "EN"];
const devises = ["XOF", "USD", "EUR"];
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const Menu = ref(false);
const barMenu = ref(false);
const barCloseMenu = ref(false);
const panier = ref(JSON.parse(localStorage.getItem("panier")) || []);

const articlesPanier = computed(() => {
    return panier.value
        .map((item) => {
            const article = articles.find((article) => article.id === item.id);
            return article
                ? { ...article, quantite: item.quantite || 1 }
                : null;
        })
        .filter((article) => article !== null);
});

const nombreArticlesPanier = computed(() => {
    return articlesPanier.value.reduce(
        (total, article) => total + article.quantite,
        0
    );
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

    const nav = document.querySelector("header nav");
    const barMenuBtn = document.querySelector(".barMenu");
    if (
        nav &&
        !nav.contains(event.target) &&
        barMenuBtn &&
        !barMenuBtn.contains(event.target)
    ) {
        Menu.value = false;
    }
}

function updatePanierCounter() {
    nombreArticlesPanier.value;
    panierEstVide.value;
}

watch(langue, (val) => {
    localStorage.setItem("langue", val);
    locale.value = val;
    window.dispatchEvent(new CustomEvent("langue-changed", { detail: val }));
});
watch(devise, (val) => {
    localStorage.setItem("devise", val);
    window.dispatchEvent(new CustomEvent("devise-changed", { detail: val }));
});

onMounted(() => {
    handleResize();
    window.addEventListener("resize", handleResize);
    document.addEventListener("mousedown", handleClickOutside);
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
    window.addEventListener("ajout-panier", updatePanierCounter);
    window.addEventListener("suppression-panier", updatePanierCounter);
    window.addEventListener("vider-panier", updatePanierCounter);
    window.addEventListener("quantite-panier-modifiee", updatePanierCounter);

    updatePanierCounter();
});

onBeforeUnmount(() => {
    window.removeEventListener("resize", handleResize);
    document.removeEventListener("mousedown", handleClickOutside);
    window.removeEventListener("ajout-panier", updatePanierCounter);
    window.removeEventListener("suppression-panier", updatePanierCounter);
    window.removeEventListener("vider-panier", updatePanierCounter);
    window.removeEventListener("quantite-panier-modifiee", updatePanierCounter);
});
</script>

<template>
    <header class="flex items-center justify-center p-5 w-full">
        <div
            class="frame flex items-center justify-between p-5 w-full max-w-[1300px] rounded-3xl border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px]"
        >
            <a href="./" class="flex items-center gap-3">
                <img
                    src="/images/logo_header.png"
                    alt="Logo Aflikaxi"
                    class="h-[35px] w-[75px]"
                />
            </a>
            <div class="hidden xl:flex items-center justify-center">
                <ul class="gap-[20px] flex items-center justify-center">
                    <li>
                        <a
                            href="./#home"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("accueil") }}</a
                        >
                    </li>
                    <li>
                        <a
                            href="./articles"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("articles") }}</a
                        >
                    </li>
                    <li>
                        <a
                            href="./#tarifs"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("tarifs") }}</a
                        >
                    </li>
                    <li>
                        <a
                            href="./#services"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("services") }}</a
                        >
                    </li>
                    <li>
                        <a
                            href="./#partenaires"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("partenaires_text") }}</a
                        >
                    </li>
                    <li>
                        <a
                            href="./blog"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("blog") }}</a
                        >
                    </li>
                    <li>
                        <a
                            href="./#about"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("apropos") }}</a
                        >
                    </li>
                    <li>
                        <a
                            href="./contact"
                            class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                            >{{ $t("contact") }}</a
                        >
                    </li>
                </ul>
            </div>
            <div class="buttons flex items-center justify-center gap-2">
                <div class="hidden sm:flex items-center gap-2 mr-3">
                    <select
                        v-model="langue"
                        class="rounded-[4px] p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer"
                    >
                        <option v-for="l in langues" :key="l" :value="l">
                            {{ l }}
                        </option>
                    </select>
                    <select
                        v-model="devise"
                        class="rounded-[4px] p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer"
                    >
                        <option v-for="d in devises" :key="d" :value="d">
                            {{ d }}
                        </option>
                    </select>
                </div>
                <a
                    href="./panier"
                    class="text-whitef1f1f1 transition-colors p-2 rounded-[4px] relative bg-green0c7634"
                >
                    🛒
                    <span v-show="nombreArticlesPanier">{{
                        nombreArticlesPanier
                    }}</span>
                </a>
                <a
                    href="./login"
                    class="barMenu text-whitef1f1f1 bg-blue6366f1 p-2 rounded-[4px]"
                    @click="goToLogin()"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                    >
                        <g fill="none" stroke="currentcolor" stroke-width="2">
                            <path
                                stroke-linecap="round"
                                d="M8 16c0 2.828 0 4.243.879 5.121C9.757 22 11.172 22 14 22h1c2.828 0 4.243 0 5.121-.879C21 20.243 21 18.828 21 16V8c0-2.828 0-4.243-.879-5.121C19.243 2 17.828 2 15 2h-1c-2.828 0-4.243 0-5.121.879C8 3.757 8 5.172 8 8"
                            />
                            <path
                                d="M8 19.5c-2.357 0-3.536 0-4.268-.732C3 18.035 3 16.857 3 14.5v-5c0-2.357 0-3.536.732-4.268S5.643 4.5 8 4.5"
                                opacity="0.5"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 12h9m0 0l-2.5 2.5M15 12l-2.5-2.5"
                            />
                        </g>
                    </svg>
                </a>
                <button
                    class="barMenu text-xl text-whitef1f1f1"
                    v-show="barMenu"
                    @click="showMenu"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                    >
                        <path
                            fill="currentcolor"
                            d="M3 8h18a1 1 0 0 0 0-2H3a1 1 0 0 0 0 2m18 8H3a1 1 0 0 0 0 2h18a1 1 0 0 0 0-2m0-5H3a1 1 0 0 0 0 2h18a1 1 0 0 0 0-2"
                        />
                    </svg>
                </button>
            </div>
        </div>
        <nav
            class="sidebar-nav max-xl:fixed max-xl:top-0 max-xl:right-0"
            v-show="Menu"
        >
            <button
                class="barCloseMenu bg-red-500 text-whitef1f1f1 text-[1.5rem] p-2 rounded-[5px] mb-[45px] mr-0 self-end"
                v-show="barCloseMenu"
                @click="showMenu"
            >
                x
            </button>
            <div class="flex sm:hidden items-center gap-2 mb-4">
                <select
                    v-model="langue"
                    class="rounded p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer"
                >
                    <option v-for="l in langues" :key="l" :value="l">
                        {{ l }}
                    </option>
                </select>
                <select
                    v-model="devise"
                    class="rounded p-2 text-xs bg-white/80 text-black border border-gray-300 focus:outline-none cursor-pointer"
                >
                    <option v-for="d in devises" :key="d" :value="d">
                        {{ d }}
                    </option>
                </select>
                <a
                    href="./panier"
                    class="text-whitef1f1f1 transition-colors p-2 rounded-[4px] relative bg-green0c7634"
                >
                    🛒
                    <span v-show="nombreArticlesPanier">{{
                        nombreArticlesPanier
                    }}</span>
                </a>
            </div>
            <ul class="gap-[20px] flex items-center justify-center">
                <li>
                    <a
                        href="./#home"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("accueil") }}</a
                    >
                </li>
                <li>
                    <a
                        href="./articles"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("articles") }}</a
                    >
                </li>
                <li>
                    <a
                        href="./#tarifs"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("tarifs") }}</a
                    >
                </li>
                <li>
                    <a
                        href="./#services"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("services") }}</a
                    >
                </li>
                <li>
                    <a
                        href="./#partenaires"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("partenaires_text") }}</a
                    >
                </li>
                <li>
                    <a
                        href="./blog"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("blog") }}</a
                    >
                </li>
                <li>
                    <a
                        href="./#about"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("apropos") }}</a
                    >
                </li>
                <li>
                    <a
                        href="./contact"
                        class="font-medium transition-colors text-whitef1f1f1 text-[.8rem] hover:text-primary"
                        >{{ $t("contact") }}</a
                    >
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
</style>
