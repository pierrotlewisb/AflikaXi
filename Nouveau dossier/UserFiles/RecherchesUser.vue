<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from "vue";
import { sellers, articles } from "../utils/articleItems.js";
import { convertirPrix } from "../utils/currency.js";
import { useI18n } from "vue-i18n";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import Search from "../Components/Search.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale } = useI18n();
const message_btn = ref(false);
const message_btn_text = ref();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const query = ref(getQueryParam("query"));
const sel = ref(getQueryParam("sel"));
const quantites = ref({});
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

const results = computed(() => {
    if (!query.value.trim() && !sel.value.trim()) return [];

    const q = query.value.toLowerCase();
    const se = sel.value.toLowerCase();

    return articles.filter((article) => {
        const nomCorrespond = q ? article.name.toLowerCase().includes(q) : true;
        const vendeurCorrespond = se
            ? getSellerName(article.sellerId).toLowerCase().includes(se)
            : true;

        return nomCorrespond && vendeurCorrespond;
    });
});

function quantiteTotaleApresAjout(articleId, quantiteAAjouter) {
    const panierActuel = JSON.parse(localStorage.getItem("panier")) || [];
    const articleDansPanier = panierActuel.find(
        (item) => item.id === articleId
    );
    const quantiteDansPanier = articleDansPanier
        ? articleDansPanier.quantite
        : 0;
    const article = articles.find((a) => a.id === articleId);

    if (!article) return 0;

    return quantiteDansPanier + quantiteAAjouter;
}

function getSellerName(id) {
    const sel = sellers.find((s) => s.id === id);
    return sel ? sel.name : "Inconnu";
}

function getQueryParam(name) {
    const params = new URLSearchParams(window.location.search);
    return params.get(name) || "";
}

function initialiserQuantite(articleId) {
    if (!quantites.value[articleId]) {
        quantites.value[articleId] = 1;
    }
}

function modifierQuantite(articleId, changement) {
    const article = articles.find((a) => a.id === articleId);
    if (!article) return;

    const nouvelleQuantite = (quantites.value[articleId] || 1) + changement;

    if (nouvelleQuantite >= 1 && nouvelleQuantite <= article.stock_dispo) {
        quantites.value[articleId] = nouvelleQuantite;
    }
}

function ajouterAuPanier(articleId) {
    const article = articles.find((a) => a.id === articleId);
    if (!article) return;

    const quantiteAAjouter = quantites.value[articleId] || 1;

    const quantiteTotale = quantiteTotaleApresAjout(
        articleId,
        quantiteAAjouter
    );

    if (quantiteTotale > article.stock_dispo) {
        message_btn.value = articleId;
        message_btn_text.value = "❌";
        setTimeout(() => {
            message_btn.value = false;
        }, 1000);
        return;
    }

    let panier = JSON.parse(localStorage.getItem("panier")) || [];
    const quantite = quantites.value[articleId] || 1;

    const index = panier.findIndex((item) => item.id === articleId);

    if (index === -1) {
        panier.push({ id: articleId, quantite: quantite });
    } else {
        panier[index].quantite += quantite;
    }

    localStorage.setItem("panier", JSON.stringify(panier));

    window.dispatchEvent(
        new CustomEvent("ajout-panier", { detail: articleId })
    );

    quantites.value[articleId] = 1;

    message_btn.value = articleId;
    message_btn_text.value = "👍";
    setTimeout(() => {
        message_btn.value = false;
    }, 500);
}

function updatePanierCounter() {
    nombreArticlesPanier.value;
    panierEstVide.value;
}

function updateSearchParams() {
    query.value = getQueryParam("query") || "";
    sel.value = getQueryParam("sel") || "";
}

function goToTbd(tbdval) {
    tbd.value = tbdval;
    window.location.href = "./index";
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
watch(tbd, (val) => {
    localStorage.setItem("tbd", val);
    window.dispatchEvent(new CustomEvent("tbd-changed", { detail: val }));
});

onMounted(() => {
    window.addEventListener("popstate", updateSearchParams);
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
    window.addEventListener("tbd-changed", () => {
        goToTbd(tbd.value);
    });

    window.addEventListener("ajout-panier", updatePanierCounter);
    window.addEventListener("suppression-panier", updatePanierCounter);
    window.addEventListener("vider-panier", updatePanierCounter);
    window.addEventListener("quantite-panier-modifiee", updatePanierCounter);

    updatePanierCounter();
});
onBeforeUnmount(() => {
    window.removeEventListener("ajout-panier", updatePanierCounter);
    window.removeEventListener("suppression-panier", updatePanierCounter);
    window.removeEventListener("vider-panier", updatePanierCounter);
    window.removeEventListener("quantite-panier-modifiee", updatePanierCounter);
});
</script>

<template>
    <div class="appHtml flex-col">
    <HeaderUser />
    <section
        class="flex flex-col gap-10 items-center justify-center p-5 md:p-10 max-w-[1300px]"
    >
        <Search />
        <h2
            v-if="query || sel"
            class="text-xl md:text-3xl text-center font-bold text-white"
        >
            {{ $t("resultats_pour") }}
            <span v-if="query && sel" class="text-blue6366f1">
                "{{ query }}"
                <span class="text-whitef1f1f1">- {{ $t("vds") }}</span>
                "{{ sel }}"
            </span>
            <span v-else-if="query" class="text-blue6366f1">"{{ query }}"</span>
            <span v-else class="text-blue6366f1"
                >{{ $t("vds") }}: "{{ sel }}"</span
            >
        </h2>
        <div
            :class="
                results.length > 1
                    ? 'container w-full grid grid-cols-1 min-[500px]:grid-cols-2 gap-5'
                    : 'container w-full grid grid-cols-1 max-w-[800px]'
            "
            v-if="results.length"
        >
            <div
                class="li w-full flex flex-col lg:flex-row gap-4 items-center justify-between rounded-3xl border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] p-3"
                v-for="article in results"
                :key="article.id"
            >
                <template v-if="article.stock_dispo <= 0">
                    <div
                        class="relative w-full md:w-1/2 aspect-square rounded-3xl"
                    >
                        <img
                            class="w-full h-full rounded-[12px] aspect-square"
                            :alt="article.name"
                            :src="article.image"
                        />
                        <div
                            class="stars absolute top-3 right-3 rounded bg-primary p-2 font-medium text-sm text-whitef1f1f1"
                        >
                            <span>{{ article.rating }} ⭐</span>
                        </div>
                        <div
                            class="absolute inset-0 bg-black202020/75 rounded-[12px] flex items-center justify-center font-semibold p-2"
                        >
                            <span
                                class="bg-redd4183d text-whitef1f1f1 p-2 rounded text-center"
                                >{{ $t("rupture_stock") }}</span
                            >
                        </div>
                    </div>
                </template>
                <template v-else>
                    <div
                        class="relative w-full md:w-1/2 aspect-square rounded-3xl"
                    >
                        <img
                            class="w-full h-full rounded-[12px] aspect-square"
                            :alt="article.name"
                            :src="article.image"
                        />
                        <div class="flex gap-2 absolute top-3 right-3">
                            <div
                                class="stars rounded-[12px] bg-primary p-2 font-medium text-sm text-whitef1f1f1 flex items-center justify-center"
                            >
                                <span>{{ article.rating }} ⭐</span>
                            </div>
                            <button
                                class="stars rounded-[12px] bg-primary p-2 font-medium text-sm text-yellow-300"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        fill="currentcolor"
                                        d="m8.85 16.825l3.15-1.9l3.15 1.925l-.825-3.6l2.775-2.4l-3.65-.325l-1.45-3.4l-1.45 3.375l-3.65.325l2.775 2.425zm3.15.45l-4.15 2.5q-.275.175-.575.15t-.525-.2t-.35-.437t-.05-.588l1.1-4.725L3.775 10.8q-.25-.225-.312-.513t.037-.562t.3-.45t.55-.225l4.85-.425l1.875-4.45q.125-.3.388-.45t.537-.15t.537.15t.388.45l1.875 4.45l4.85.425q.35.05.55.225t.3.45t.038.563t-.313.512l-3.675 3.175l1.1 4.725q.075.325-.05.588t-.35.437t-.525.2t-.575-.15zm0-5.025"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>
                <div
                    class="flex flex-col items-start justify-start gap-2 md:gap-4 overflow-auto w-full lg:w-1/2"
                    :class="
                        results.length > 1
                            ? 'max-h-[350px]'
                            : 'md:max-h-[400px]'
                    "
                >
                    <h2 class="text-xl font-semibold text-primary">
                        {{ article.name }} <br />
                        <span
                            class="text-xs font-semibold text-whitef1f1f1/75 italic"
                            >({{ $t("vds") }}
                            {{ getSellerName(article.sellerId) }})</span
                        >
                    </h2>

                    <div
                        v-if="article.stock_dispo > 0"
                        class="flex items-center gap-2"
                    >
                        <div
                            class="flex items-center border border-white/25 rounded-[12px]"
                        >
                            <button
                                @click="modifierQuantite(article.id, -1)"
                                :disabled="(quantites[article.id] || 1) <= 1"
                                class="px-3 py-1 text-whitef1f1f1 hover:bg-white/10 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                @mousedown="initialiserQuantite(article.id)"
                            >
                                -
                            </button>
                            <span
                                class="px-3 py-1 text-whitef1f1f1 min-w-[40px] text-center"
                            >
                                {{ quantites[article.id] || 1 }}
                            </span>
                            <button
                                @click="modifierQuantite(article.id, 1)"
                                :disabled="
                                    (quantites[article.id] || 1) >=
                                    article.stock_dispo
                                "
                                class="px-3 py-1 text-whitef1f1f1 hover:bg-white/10 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                @mousedown="initialiserQuantite(article.id)"
                            >
                                +
                            </button>
                        </div>
                        <span class="text-xs text-gray-400"
                            >Max: {{ article.stock_dispo }}</span
                        >
                    </div>

                    <span
                        class="font-bold text-whitef1f1f1 text-xl flex flex-wrap items-center"
                    >
                        <template v-if="article.reduc > 0">
                            <span>{{
                                convertirPrix(
                                    article.price -
                                        article.price * (article.reduc / 100),
                                    devise,
                                    langue
                                )
                            }}</span>
                            <span
                                class="line-through text-sm text-whitef1f1f1/75 ml-2"
                                >{{
                                    convertirPrix(article.price, devise, langue)
                                }}</span
                            >
                            <span class="text-sm text-green-400 ml-2"
                                >-{{ article.reduc }}%</span
                            >
                        </template>
                        <template v-else>
                            {{ convertirPrix(article.price, devise, langue) }}
                        </template>
                    </span>
                    <template v-if="article.stock_dispo > 0">
                        <button
                            id="addpanier"
                            @click="ajouterAuPanier(article.id)"
                            class="bg-green0c7634 text-whitef1f1f1 font-bold p-3 rounded-[12px] text-xs hover:bg-green0a8a3e transition-colors focus:scale-95 valid:scale-95 hover:scale-95"
                        >
                            <template v-if="message_btn === article.id">
                                {{ message_btn_text }}
                            </template>
                            <template v-else>
                                {{ $t("btn_add_panier") }}
                            </template>
                        </button>
                    </template>

                    <template v-if="article.details">
                        <p class="text-whitef1f1f1 text-xs max-md:line-clamp-2">
                            <b class="font-semibold underline text-blue6366f1"
                                >{{ $t("title_describe") }}:</b
                            >
                            {{ article.details }}
                        </p>
                    </template>
                </div>
            </div>
        </div>
        <div
            class="container vide w-full flex flex-col items-center justify-center"
            v-else-if="query || sel"
        >
            <h1 class="text-5xl">🤷‍♂️</h1>
            <p class="text-whitef1f1f1 text-[1.1em]">
                {{ $t("aucun_resultat") }}
            </p>
        </div>
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
</div>
</template>
