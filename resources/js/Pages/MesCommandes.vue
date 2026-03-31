<script setup>
import { ref, onMounted, watch, computed } from "vue";
import { sellers, articles } from "../utils/articleItems.js";
import { useI18n } from "vue-i18n";
import { convertirPrix } from "../utils/currency.js";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const searchMyCommandes = ref("");

const commandesRecentes = ref([
    {
        id: 0,
        articleId: 2,
        reference: "ORD-7812",
        dateCommande: "20/09/2025",
        statut: "stat_perecu",
        quantite: 1,
    },
    {
        id: 1,
        articleId: 4,
        reference: "ORD-7812",
        dateCommande: "15/09/2025",
        statut: "stat_recu",
        quantite: 1,
    },
    {
        id: 2,
        articleId: 8,
        reference: "ORD-7812",
        dateCommande: "10/08/2025",
        statut: "stat_ann",
        quantite: 2,
    },
    {
        id: 3,
        articleId: 10,
        reference: "ORD-7812",
        dateCommande: "02/07/2025",
        statut: "stat_recu",
        quantite: 1,
    },
]);

const commandesFiltrees = computed(() => {
    if (!searchMyCommandes.value) {
        return commandesRecentes.value;
    }

    const searchTerm = searchMyCommandes.value.toLowerCase();

    return commandesRecentes.value.filter((commande) => {
        const articleData = getDataArticle(commande.articleId);
        if (!articleData) return false;

        if (articleData.nom.toLowerCase().includes(searchTerm)) {
            return true;
        }

        if (articleData.vendeur.toLowerCase().includes(searchTerm)) {
            return true;
        }

        if (commande.reference.toLowerCase().includes(searchTerm)) {
            return true;
        }

        if (commande.dateCommande.toLowerCase().includes(searchTerm)) {
            return true;
        }

        const statutText = getStatutText(commande.statut);
        if (statutText.toLowerCase().includes(searchTerm)) {
            return true;
        }

        return false;
    });
});

function getDataArticle(id) {
    const article = articles.find((art) => art.id === id);
    if (!article) return null;

    const vendeur = sellers.find((seller) => seller.id === article.sellerId);
    return {
        nom: article.name,
        prix: article.price,
        vendeur: vendeur ? vendeur.name : "🤷‍♂️",
        image: article.image,
    };
}

function getStatutText(statut) {
    switch (statut) {
        case "stat_livre":
            return locale.value === "FR" ? "livré" : "delivered";
        case "stat_pelivre":
            return locale.value === "FR"
                ? "en cours de livraison"
                : "in delivery";
        case "stat_ann":
            return locale.value === "FR" ? "annulé" : "cancelled";
        case "stat_rem":
            return locale.value === "FR" ? "remboursé" : "refunded";
        default:
            return locale.value === "FR" ? "en cours" : "in progress";
    }
}

function getStatutClass(statut) {
    return statut === "stat_recu"
        ? "bg-green-100 text-green-800"
        : statut === "stat_perecu"
        ? "bg-orange-100 text-orange-800"
        : statut === "stat_ann"
        ? "bg-red-100 text-red-800"
        : "bg-blue-100 text-blue-800";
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
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
        locale.value = e.detail;
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
    window.addEventListener("tbd-changed", () => {
        goToTbd(tbd.value);
    });
});
</script>

<template>
    <div class="appHtml flex-col">
    <HeaderUser />
    <section
        class="flex flex-col gap-10 p-10 items-center max-w-[1300px] min-h-screen"
    >
        <h2
            class="text-xl md:text-3xl text-center font-bold text-whitef1f1f1 sm:mt-5"
        >
            {{ $t("com_txt") }}
        </h2>

        <form
            class="input w-full max-w-[700px] flex items-center justify-between rounded-3xl bg-whitef1f1f1 border-[3px] border-solid border-primary"
            @submit.prevent
        >
            <input
                type="text"
                class="w-full text-sm text-black202020 p-3 rounded-s-3xl"
                :placeholder="$t('rech_comm')"
                v-model="searchMyCommandes"
            />
            <button type="button" class="p-3 text-black202020 bg-transparent">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                >
                    <path
                        fill="currentcolor"
                        d="m19.6 21l-6.3-6.3q-.75.6-1.725.95T9.5 16q-2.725 0-4.612-1.888T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3l6.3 6.3zM9.5 14q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14"
                    />
                </svg>
            </button>
        </form>

        <div
            class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6 w-full"
        >
            <div class="space-y-4 w-full" id="commandesListe">
                <div
                    v-if="commandesFiltrees.length === 0"
                    class="text-center py-8 text-whitef1f1f1"
                >
                    ❌
                </div>

                <div
                    v-for="commande in commandesFiltrees"
                    :key="commande.id"
                    class="flex flex-col sm:flex-row items-center justify-between w-full p-4 bg-gray-50 rounded hover:bg-gray-100 transition-colors"
                >
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 aspect-square rounded flex items-center justify-center text-2xl"
                        >
                            <img
                                class="w-full aspect-square rounded object-cover"
                                :src="getDataArticle(commande.articleId)?.image"
                                :alt="getDataArticle(commande.articleId)?.nom"
                            />
                        </div>
                        <div>
                            <div class="">
                                <span class="font-semibold text-black202020"
                                    >({{ commande.quantite }})
                                    {{
                                        getDataArticle(commande.articleId)?.nom
                                    }}</span
                                ><br />
                                <span class="text-xs italic text-black202020/75"
                                    >{{ $t("vds") }}
                                    {{
                                        getDataArticle(commande.articleId)
                                            ?.vendeur
                                    }}</span
                                >
                            </div>
                            <p class="text-sm text-black202020/75">
                                #{{ commande.reference }} -
                                {{ commande.dateCommande }}
                            </p>
                        </div>
                    </div>

                    <div class="text-right">
                        <p class="text-lg font-bold text-black202020">
                            {{
                                convertirPrix(
                                    commande.quantite *
                                        getDataArticle(commande.articleId)
                                            ?.prix,
                                    devise,
                                    langue
                                )
                            }}
                        </p>
                        <span
                            class="inline-block px-3 py-1 rounded-full font-medium text-xs"
                            :class="getStatutClass(commande.statut)"
                            >{{ $t(commande.statut) }}</span
                        >
                        <template v-if="commande.statut === 'stat_perecu'">
                            <br />
                            <button
                                class="bg-blue6366f1 text-whitef1f1f1 p-2 rounded-full flex items-center gap-1 text-xs"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="12"
                                    height="12"
                                    viewBox="0 0 24 24"
                                >
                                    <g
                                        fill="none"
                                        stroke="currentcolor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M3.275 15.296C2.425 14.192 2 13.639 2 12c0-1.64.425-2.191 1.275-3.296C4.972 6.5 7.818 4 12 4s7.028 2.5 8.725 4.704C21.575 9.81 22 10.361 22 12c0 1.64-.425 2.191-1.275 3.296C19.028 17.5 16.182 20 12 20s-7.028-2.5-8.725-4.704Z"
                                        />
                                        <path
                                            d="M15 12a3 3 0 1 1-6 0a3 3 0 0 1 6 0Z"
                                        />
                                    </g>
                                </svg>
                                {{ $t("show_course") }}
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
</div>
</template>
