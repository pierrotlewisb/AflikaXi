<script setup>
import { ref, onMounted, watch, computed } from "vue";
import { sellers, articles } from "../utils/articleItems.js";
import { convertirPrix } from "../utils/currency.js";
import { useI18n } from "vue-i18n";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale } = useI18n();
const langues = ["FR", "EN"];
const devises = ["XOF", "USD", "EUR"];
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const panier = ref(JSON.parse(localStorage.getItem("panier")) || []);
const modePaiement = ref("");
const error = ref("");
const success = ref("");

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

const totalPanier = computed(() => {
    return articlesPanier.value.reduce((total, article) => {
        const prixReduit =
            article.reduc > 0
                ? article.price - article.price * (article.reduc / 100)
                : article.price;
        return total + prixReduit * article.quantite;
    }, 0);
});

const nombreTotalArticles = computed(() => {
    return articlesPanier.value.reduce(
        (total, article) => total + article.quantite,
        0
    );
});

const methodesPaiement = [
    { id: "mtnmomo", nom: "Mtn Mobile Money", image: "../images/mtnmomo.png" },
    { id: "moov", nom: "Moov", image: "../images/moov.png" },
    { id: "celtiis", nom: "Celtiis", image: "../images/celtiis.png" },
    { id: "visa", nom: "Visa", image: "../images/visa.jpg" },
    { id: "mastercard", nom: "Mastercard", image: "../images/mastercard.png" },
    { id: "paypal", nom: "Paypal", image: "../images/paypal.png" },
];

function getSellerName(id) {
    const sel = sellers.find((s) => s.id === id);
    return sel ? sel.name : "Inconnu";
}

function modifierQuantitePanier(articleId, changement) {
    const index = panier.value.findIndex((item) => item.id === articleId);
    if (index === -1) return;

    const article = articles.find((a) => a.id === articleId);
    if (!article) return;

    const nouvelleQuantite = panier.value[index].quantite + changement;

    if (nouvelleQuantite >= 1 && nouvelleQuantite <= article.stock_dispo) {
        panier.value[index].quantite = nouvelleQuantite;
        localStorage.setItem("panier", JSON.stringify(panier.value));
        window.dispatchEvent(new CustomEvent("quantite-panier-modifiee"));
    } else if (nouvelleQuantite < 1) {
        supprimerDuPanier(articleId);
    }
}

function supprimerDuPanier(id) {
    panier.value = panier.value.filter((item) => item.id !== id);
    localStorage.setItem("panier", JSON.stringify(panier.value));

    window.dispatchEvent(new CustomEvent("suppression-panier"));
}

function viderPanier() {
    panier.value = [];
    localStorage.setItem("panier", JSON.stringify(panier.value));

    window.dispatchEvent(new CustomEvent("vider-panier"));
}

function procederPaiement() {
    if (!modePaiement.value) {
        error.value = "force_mp";
    }

    // error.value = 'avoir_un_compte';
    success.value = "👍";
    return;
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
    window.addEventListener("popstate", () => {
        query.value = getQueryParam("query");
    });
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
    window.addEventListener("tbd-changed", () => {
        goToTbd(tbd.value);
    });

    window.addEventListener("ajout-panier", (e) => {
        const articleId = e.detail;
        const panierActuel = JSON.parse(localStorage.getItem("panier")) || [];
        if (!panierActuel.find((item) => item.id === articleId)) {
            panier.value = panierActuel;
        }
    });

    window.addEventListener("quantite-panier-modifiee", () => {
        panier.value = [...panier.value];
    });
});
</script>

<template>
    <div class="appHtml flex-col">
    <section
        class="flex flex-col gap-5 md:gap-10 items-center justify-center p-5 md:p-10 max-w-[1300px] min-h-screen mx-auto"
    >
        <div
            v-if="articlesPanier.length"
            class="w-full flex flex-col lg:flex-row gap-8"
        >
            <div class="flex-1">
                <div class="flex items-center justify-between gap-4 mb-6">
                    <a
                        href="./articles"
                        class="text-center text-xl md:text-2xl text-blue6366f1 font-semibold underline"
                        ><- {{ $t("articles") }}</a
                    >

                    <div class="flex items-center gap-2">
                        <select
                            v-model="langue"
                            class="rounded p-2 text-xs bg-whitef1f1f1 text-black20202 border border-gray-300 focus:outline-none cursor-pointer"
                        >
                            <option v-for="l in langues" :key="l" :value="l">
                                {{ l }}
                            </option>
                        </select>
                        <select
                            v-model="devise"
                            class="rounded p-2 text-xs bg-whitef1f1f1 text-black20202 border border-gray-300 focus:outline-none cursor-pointer"
                        >
                            <option v-for="d in devises" :key="d" :value="d">
                                {{ d }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-sm sm:text-xl font-semibold text-white">
                        {{
                            $t("panier_articles", {
                                count: nombreTotalArticles,
                            })
                        }}
                    </h2>
                    <button
                        @click="viderPanier"
                        class="bg-redd4183d text-whitef1f1f1 p-2 rounded text-sm font-medium"
                    >
                        {{ $t("vider_panier") }}
                    </button>
                </div>

                <div class="space-y-4">
                    <div
                        v-for="article in articlesPanier"
                        :key="article.id"
                        class="bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-xl sm:rounded-3xl p-4 border border-white/25"
                    >
                        <div class="flex flex-col md:flex-row gap-4">
                            <div
                                class="w-1/3 sm:w-1/5 aspect-square rounded-xl overflow-hidden"
                            >
                                <img
                                    :src="article.image"
                                    :alt="article.name"
                                    class="w-full h-full object-cover aspect-square"
                                />
                            </div>

                            <div class="flex-1 flex flex-col justify-between">
                                <div>
                                    <h3
                                        class="text-lg font-semibold text-primary mb-2"
                                    >
                                        {{ article.name }} <br />
                                        <span
                                            class="text-sm text-whitef1f1f1/75 mb-2 italic"
                                            >({{ $t("vds") }}
                                            {{
                                                getSellerName(article.sellerId)
                                            }})</span
                                        >
                                    </h3>
                                    <p
                                        class="text-sm text-whitef1f1f1/75 mb-4 line-clamp-2"
                                    >
                                        {{ article.details }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3 mb-3">
                                    <div
                                        class="flex items-center border border-white/25 rounded-lg"
                                    >
                                        <button
                                            @click="
                                                modifierQuantitePanier(
                                                    article.id,
                                                    -1
                                                )
                                            "
                                            :disabled="article.quantite <= 1"
                                            class="px-3 py-1 text-whitef1f1f1 hover:bg-white/10 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                        >
                                            -
                                        </button>
                                        <span
                                            class="px-3 py-1 text-whitef1f1f1 min-w-[40px] text-center"
                                        >
                                            {{ article.quantite }}
                                        </span>
                                        <button
                                            @click="
                                                modifierQuantitePanier(
                                                    article.id,
                                                    1
                                                )
                                            "
                                            :disabled="
                                                article.quantite >=
                                                article.stock_dispo
                                            "
                                            class="px-3 py-1 text-whitef1f1f1 hover:bg-white/10 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                        >
                                            +
                                        </button>
                                    </div>
                                    <span class="text-xs text-gray-400"
                                        >Max: {{ article.stock_dispo }}</span
                                    >
                                </div>

                                <div
                                    class="flex flex-wrap justify-between items-center gap-4"
                                >
                                    <div
                                        class="flex flex-wrap items-center gap-2"
                                    >
                                        <span
                                            class="font-bold text-white text-lg"
                                        >
                                            <template v-if="article.reduc > 0">
                                                {{
                                                    convertirPrix(
                                                        (article.price -
                                                            article.price *
                                                                (article.reduc /
                                                                    100)) *
                                                            article.quantite,
                                                        devise,
                                                        langue
                                                    )
                                                }}
                                                <span
                                                    class="line-through text-sm text-whitef1f1f1/75 ml-2"
                                                    >{{
                                                        convertirPrix(
                                                            article.price,
                                                            devise,
                                                            langue
                                                        )
                                                    }}</span
                                                >
                                            </template>
                                            <template v-else>
                                                {{
                                                    convertirPrix(
                                                        article.price *
                                                            article.quantite,
                                                        devise,
                                                        langue
                                                    )
                                                }}
                                            </template>
                                        </span>
                                        <span
                                            v-if="article.reduc > 0"
                                            class="text-sm text-green-400 bg-green-900/30 px-2 py-1 rounded"
                                            >-{{ article.reduc }}%</span
                                        >
                                    </div>

                                    <button
                                        @click="supprimerDuPanier(article.id)"
                                        class="text-red-400 hover:text-red-300 text-sm font-medium flex flex-row items-center gap-1"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                fill="none"
                                                stroke="currentcolor"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M4 7h16m-10 4v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"
                                            />
                                        </svg>
                                        <span class="hidden sm:block">{{
                                            $t("supprimer")
                                        }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:w-1/3 flex flex-col gap-4">
                <div
                    class="bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl p-6 border border-white/25 sticky top-6"
                >
                    <h3 class="text-xl font-semibold text-white mb-4">
                        {{ $t("resume_commande") }}
                    </h3>

                    <div class="mb-6">
                        <div class="border-t border-white/25 pt-3 mt-3">
                            <div
                                class="flex flex-col sm:flex-row justify-between text-white font-bold text-lg"
                            >
                                <span class="break-words break-all">{{
                                    $t("total_global")
                                }}</span>
                                <span class="break-words break-all">{{
                                    convertirPrix(totalPanier, devise, langue)
                                }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-300 mb-3">
                            {{ $t("methodes_paiement") }}
                        </h4>
                        <div class="grid grid-cols-3 gap-3">
                            <label
                                v-for="methode in methodesPaiement"
                                :key="methode.id"
                                :for="methode.id"
                                class="relative cursor-pointer"
                            >
                                <input
                                    type="radio"
                                    :id="methode.id"
                                    :value="methode.id"
                                    v-model="modePaiement"
                                    class="absolute opacity-0 w-0 h-0"
                                />
                                <div
                                    class="rounded-lg h-[60px] border-2 transition-all duration-200"
                                    :class="
                                        modePaiement === methode.id
                                            ? 'border-blue6366f1 bg-blue6366f1/20'
                                            : 'border-white/25 hover:border-white/50'
                                    "
                                >
                                    <img
                                        :src="methode.image"
                                        :alt="methode.nom"
                                        class="w-full h-full rounded-lg object-cover"
                                    />
                                </div>
                                <div
                                    v-if="modePaiement === methode.id"
                                    class="absolute -top-2 -right-2 w-5 h-5 bg-blue6366f1 rounded-full flex items-center justify-center"
                                >
                                    <svg
                                        class="w-3 h-3 text-white"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button
                        @click="procederPaiement"
                        class="w-full bg-green0c7634 hover:bg-green0a8a3e text-white font-bold py-3 px-4 rounded transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="!modePaiement"
                    >
                        {{ $t("proceder_paiement") }}
                    </button>
                    <div
                        v-if="error"
                        class="bg-redd4183d text-whitef1f1f1 p-2 rounded text-xs text-center mt-4"
                    >
                        {{ $t(error) }}
                    </div>
                    <div
                        v-if="success"
                        class="bg-green0c7634 text-whitef1f1f1 p-2 rounded text-xs text-center mt-4"
                    >
                        {{ success }}
                    </div>
                </div>

                <div
                    class="bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl p-6 border border-white/25 sticky top-6"
                >
                    <h2 class="text-xs text-yellow-400">
                        {{ $t("nb_text_rb") }}
                    </h2>
                </div>
            </div>
        </div>

        <div
            v-else
            class="w-full flex flex-col gap-3 items-center justify-center text-center"
        >
            <h1 class="text-[4rem]">🛒</h1>
            <p class="text-whitef1f1f1 text-xl">{{ $t("panier_vide") }}</p>
            <a
                href="./articles"
                class="bg-blue6366f1 hover:bg-blue5a5cf3 text-white font-bold py-3 px-6 rounded-lg transition-colors"
                >{{ $t("continuer_achats") }}</a
            >
        </div>
    </section>
    </div>
    <Cookies />
    <ScrollToTop />
</template>
