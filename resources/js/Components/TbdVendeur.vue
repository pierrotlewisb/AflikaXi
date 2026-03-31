<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { convertirPrix } from "../utils/currency.js";
import { buyers } from "../utils/articleItems.js";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");

const mesArticles = ref([
    {
        id: 0,
        name: "Smartphone Android",
        category: 1,
        price: 100000,
        reduc: 10,
        rating: 4.5,
        image: "https://images.unsplash.com/photo-1707438095940-1eee18e85400?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8U21hcnRwaG9uZSUyMGFuZHJvaWR8ZW58MHx8MHx8fDA%3D",
        details: "",
        stock_dispo: 34,
        dateAjout: "12/07/2025",
    },
    {
        id: 1,
        name: "Robe en Wax",
        category: 2,
        price: 12000,
        reduc: 0,
        rating: 4.2,
        image: "https://images.unsplash.com/photo-1583333001978-8c57d752ce5b?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Um9iZSUyMGVuJTIwd2F4fGVufDB8fDB8fHww",
        details: "",
        stock_dispo: 0,
        dateAjout: "12/07/2025",
    },
    {
        id: 2,
        name: "Canapé en rotin",
        category: 3,
        price: 25000,
        reduc: 0,
        rating: 4.7,
        image: "https://images.unsplash.com/photo-1600369672799-8d083faa375a?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Q2FuYXAlQzMlQTklMjBlbiUyMHJvdGlufGVufDB8fDB8fHww",
        details:
            "Canapé artisanal en rotin, confortable et élégant, idéal pour un salon chaleureux et naturel.",
        stock_dispo: 12,
        dateAjout: "12/07/2025",
    },
]);

const ventesRecentes = ref([
    {
        id: 0,
        articleId: 2,
        buyerId: 2,
        reference: "ORD-7812",
        dateVente: "20/09/2025",
        statut: "stat_pelivre",
        quantite: 1,
    },
    {
        id: 1,
        articleId: 1,
        buyerId: 1,
        reference: "ORD-7812",
        dateVente: "15/09/2025",
        statut: "stat_livre",
        quantite: 1,
    },
    {
        id: 2,
        articleId: 1,
        buyerId: 3,
        reference: "ORD-7812",
        dateVente: "10/08/2025",
        statut: "stat_ann",
        quantite: 2,
    },
]);

const statsVentes = ref([
    { mois: "Jan", ventes: 12 },
    { mois: "Feb", ventes: 18 },
    { mois: "Mar", ventes: 25 },
    { mois: "Apr", ventes: 32 },
    { mois: "May", ventes: 28 },
    { mois: "Jun", ventes: 35 },
    { mois: "Jul", ventes: 42 },
    { mois: "Aug", ventes: 38 },
    { mois: "Sep", ventes: 45 },
    { mois: "Oct", ventes: 40 },
    { mois: "Nov", ventes: 35 },
    { mois: "Dec", ventes: 30 },
]);

function getDataArticle(id) {
    const marticle = mesArticles.value.find((mart) => mart.id === id);
    if (!marticle) return null;

    const acheteur = buyers.find((buyer) => buyer.id === id);
    return {
        nom: marticle.name,
        prix: marticle.price,
        acheteur: acheteur ? acheteur.name : "🤷‍♂️",
        image: marticle.image,
    };
}

function getDataBuyer(vente) {
    const acheteur = buyers.find((buyer) => buyer.id === vente.buyerId);
    return acheteur ? acheteur.name : "🤷‍♂️";
}

function getStatutClass(statut) {
    return statut === "stat_livre"
        ? "bg-green-100 text-green-800"
        : statut === "stat_pelivre"
        ? "bg-orange-100 text-orange-800"
        : statut === "stat_ann"
        ? "bg-red-100 text-red-800"
        : "bg-blue-100 text-blue-800";
}

function getBarHeight(ventes) {
    const maxHeight = 375;
    const maxVentes = 45;
    return (ventes / maxVentes) * maxHeight;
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
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
        locale.value = e.detail;
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
});
</script>

<template>
    <section
        class="max-w-[1300px] w-full flex flex-col items-center gap-10 p-5 md:p-10"
    >
        <h2
            class="text-xl md:text-3xl text-whitef1f1f1 font-semibold text-center"
        >
            {{ $t("tbd_txt") }} {{ $t("ven_txt") }}
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
            <div
                class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
            >
                <h3 class="text-sm text-whitef1f1f1/75 font-medium mb-2">
                    {{ $t("ven_total") }}
                </h3>
                <p class="text-2xl font-bold text-whitef1f1f1 break-words">
                    {{ convertirPrix(10000, devise, langue) }}
                </p>
            </div>

            <div
                class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
            >
                <h3 class="text-sm text-whitef1f1f1/75 font-medium mb-2">
                    {{ $t("total_ven") }}
                </h3>
                <p class="text-2xl font-bold text-whitef1f1f1 break-words">1</p>
            </div>

            <div
                class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
            >
                <h3 class="text-sm text-whitef1f1f1/75 font-medium mb-2">
                    {{ $t("nb_art") }}
                </h3>
                <p class="text-2xl font-bold text-whitef1f1f1 break-words">3</p>
            </div>
        </div>

        <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div
                class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
            >
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-whitef1f1f1">
                        {{ $t("ven_rec") }}
                    </h3>
                    <a
                        href="./mes-ventes"
                        class="text-blue6366f1 hover:text-blue-600 text-xs underline font-medium flex items-center gap-2 transition-colors"
                        >{{ $t("btn_voirplus") }} -></a
                    >
                </div>

                <div class="space-y-4 w-full">
                    <div
                        v-for="vente in ventesRecentes"
                        :key="vente.id"
                        class="flex flex-col sm:flex-row items-center justify-between w-full p-4 bg-gray-50 rounded hover:bg-gray-100 transition-colors"
                    >
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 aspect-square rounded flex items-center justify-center text-2xl"
                            >
                                <img
                                    class="w-full aspect-square rounded object-cover"
                                    :src="
                                        getDataArticle(vente.articleId)?.image
                                    "
                                    :alt="getDataArticle(vente.articleId)?.nom"
                                />
                            </div>
                            <div>
                                <div class="">
                                    <span class="font-semibold text-black202020"
                                        >({{ vente.quantite }})
                                        {{
                                            getDataArticle(vente.articleId)?.nom
                                        }}</span
                                    ><br />
                                    <span
                                        class="text-xs italic text-black202020/75"
                                        >{{ $t("apr") }}
                                        {{ getDataBuyer(vente) }}</span
                                    >
                                </div>
                                <p class="text-sm text-black202020/75">
                                    #{{ vente.reference }} -
                                    {{ vente.dateVente }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-lg font-bold text-black202020">
                                {{
                                    convertirPrix(
                                        vente.quantite *
                                            getDataArticle(vente.articleId)
                                                ?.prix,
                                        devise,
                                        langue
                                    )
                                }}
                            </p>
                            <span
                                class="inline-block px-3 py-1 text-xs rounded-full font-medium"
                                :class="getStatutClass(vente.statut)"
                                >{{ $t(vente.statut) }}</span
                            >
                            <template v-if="vente.statut === 'stat_pelivre'">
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
            <div
                class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
            >
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-whitef1f1f1">
                        {{ $t("mes_art") }}
                    </h3>
                    <a
                        href="./mes-articles"
                        class="text-blue6366f1 hover:text-blue-600 text-xs underline font-medium flex items-center gap-2 transition-colors"
                        >{{ $t("btn_voirplus") }} -></a
                    >
                </div>

                <div class="space-y-4 w-full">
                    <div
                        v-for="mart in mesArticles"
                        :key="mart.id"
                        class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-gray-50 rounded hover:bg-gray-100 transition-colors cursor-pointer"
                    >
                        <div
                            class="w-20 sm:w-16 aspect-square rounded flex items-center justify-center text-2xl"
                        >
                            <img
                                class="w-full aspect-square rounded object-cover"
                                :src="mart.image"
                                :alt="mart.name"
                            />
                        </div>
                        <div class="sm:flex-1">
                            <h4 class="font-semibold text-black202020">
                                {{ mart.name }} (<span
                                    >{{ mart.rating }} ⭐</span
                                >)
                            </h4>
                            <p class="text-xs italic text-black202020/75">
                                {{ $t("ajt_d") }} {{ mart.dateAjout }}
                            </p>
                            <p class="text-lg font-bold text-black202020 mt-1">
                                <template v-if="mart.reduc > 0">
                                    <span class="break-word break-all">{{
                                        convertirPrix(
                                            mart.price -
                                                mart.price * (mart.reduc / 100),
                                            devise,
                                            langue
                                        )
                                    }}</span>
                                    <span
                                        class="line-through text-sm text-black202020/75 ml-2"
                                        >{{
                                            convertirPrix(
                                                mart.price,
                                                devise,
                                                langue
                                            )
                                        }}</span
                                    >
                                    <span class="text-sm text-green0c7634 ml-2"
                                        >-{{ mart.reduc }}%</span
                                    >
                                </template>
                                <template v-else>
                                    {{
                                        convertirPrix(
                                            mart.price,
                                            devise,
                                            langue
                                        )
                                    }}
                                </template>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6 w-full"
        >
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-whitef1f1f1">
                    {{ $t("stats_ventes") || "Statistiques des ventes" }}
                </h3>
                <span class="text-sm text-whitef1f1f1/75">2025</span>
            </div>

            <div class="bg-white/5 rounded p-3 overflow-auto">
                <div
                    class="flex justify-between items-end mb-4 h-[400px] relative"
                >
                    <div
                        class="flex flex-col justify-between h-full text-xs text-whitef1f1f1/60 mr-4"
                    >
                        <span>45</span>
                        <span>40</span>
                        <span>35</span>
                        <span>30</span>
                        <span>25</span>
                        <span>20</span>
                        <span>15</span>
                        <span>10</span>
                        <span>05</span>
                        <span>00</span>
                    </div>

                    <div class="flex-1 flex items-end justify-between h-full">
                        <div
                            v-for="(stat, index) in statsVentes"
                            :key="index"
                            class="flex flex-col items-center flex-1 mx-1"
                        >
                            <div class="relative group">
                                <div
                                    class="w-6 bg-gradient-to-t from-blue6366f1 to-blue6366f1/70 rounded-t transition-all duration-300 hover:from-blue6366f1/90 hover:to-blue6366f1/60"
                                    :style="{
                                        height:
                                            getBarHeight(stat.ventes) + 'px',
                                    }"
                                ></div>
                                <div
                                    class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap z-10"
                                >
                                    {{ stat.ventes }} ventes
                                </div>
                            </div>
                            <span class="text-xs text-whitef1f1f1/75 mt-2">{{
                                stat.mois
                            }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
