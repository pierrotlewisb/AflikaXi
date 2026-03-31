<script setup>
import { ref, onMounted, watch } from "vue";
import { sellers, articles } from "../utils/articleItems.js";
import { useI18n } from "vue-i18n";
import { convertirPrix } from "../utils/currency.js";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const randomArticles = ref([]);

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
]);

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

function getStatutClass(statut) {
    return statut === "stat_recu"
        ? "bg-green-100 text-green-800"
        : statut === "stat_perecu"
        ? "bg-orange-100 text-orange-800"
        : statut === "stat_ann"
        ? "bg-red-100 text-red-800"
        : "bg-blue-100 text-blue-800";
}

function getSellerName(id) {
    const seller = sellers.find((s) => s.id === id);
    return seller ? seller.name : "🤷‍♂️";
}

function shuffle(array) {
    const arr = array.slice();
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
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
    randomArticles.value = shuffle(articles).slice(0, 3);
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
        class="max-w-[1300px] mx-auto flex flex-col items-center gap-10 p-5 md:p-10"
    >
        <h2
            class="text-xl md:text-3xl text-whitef1f1f1 font-semibold text-center"
        >
            {{ $t("tbd_txt") }} {{ $t("ach_txt") }}
        </h2>

        <div class="w-full grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
                    >
                        <h3
                            class="text-sm text-whitef1f1f1/75 font-medium mb-2"
                        >
                            {{ $t("stat_ach_one") }}
                        </h3>
                        <p
                            class="text-2xl font-bold text-whitef1f1f1 break-words"
                        >
                            {{ convertirPrix(10000, devise, langue) }}
                        </p>
                    </div>

                    <div
                        class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
                    >
                        <h3
                            class="text-sm text-whitef1f1f1/75 font-medium mb-2"
                        >
                            {{ $t("stat_ach_two") }}
                        </h3>
                        <p
                            class="text-2xl font-bold text-whitef1f1f1 break-words"
                        >
                            4
                        </p>
                    </div>

                    <div
                        class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
                    >
                        <h3
                            class="text-sm text-whitef1f1f1/75 font-medium mb-2"
                        >
                            {{ $t("stat_ach_three") }}
                        </h3>
                        <p
                            class="text-2xl font-bold text-whitef1f1f1 break-words"
                        >
                            1
                        </p>
                    </div>
                </div>

                <div class="border-t border-gray-200 my-6"></div>

                <div
                    class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
                >
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-whitef1f1f1">
                            {{ $t("com_rec") }}
                        </h3>
                        <a
                            href="./mes-commandes"
                            class="text-blue6366f1 hover:text-blue-600 text-xs underline font-medium flex items-center gap-2 transition-colors"
                            >{{ $t("btn_voirplus") }} -></a
                        >
                    </div>

                    <div class="space-y-4 w-full">
                        <div
                            v-for="commande in commandesRecentes"
                            :key="commande.id"
                            class="flex flex-col sm:flex-row items-center justify-between w-full p-4 bg-gray-50 rounded hover:bg-gray-100 transition-colors"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 aspect-square rounded flex items-center justify-center text-2xl"
                                >
                                    <img
                                        class="w-full aspect-square rounded object-cover"
                                        :src="
                                            getDataArticle(commande.articleId)
                                                ?.image
                                        "
                                        :alt="
                                            getDataArticle(commande.articleId)
                                                ?.nom
                                        "
                                    />
                                </div>
                                <div>
                                    <div class="">
                                        <span
                                            class="font-semibold text-black202020"
                                            >({{ commande.quantite }})
                                            {{
                                                getDataArticle(
                                                    commande.articleId
                                                )?.nom
                                            }}</span
                                        ><br />
                                        <span
                                            class="text-xs italic text-black202020/75"
                                            >{{ $t("vds") }}
                                            {{
                                                getDataArticle(
                                                    commande.articleId
                                                )?.vendeur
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
                                                getDataArticle(
                                                    commande.articleId
                                                )?.prix,
                                            devise,
                                            langue
                                        )
                                    }}
                                </p>
                                <span
                                    class="inline-block px-3 py-1 text-xs rounded-full font-medium"
                                    :class="getStatutClass(commande.statut)"
                                    >{{ $t(commande.statut) }}</span
                                >
                                <template
                                    v-if="commande.statut === 'stat_perecu'"
                                >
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
            </div>

            <div class="space-y-8">
                <div
                    class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6"
                >
                    <div class="flex justify-between items-center mb-6">
                        <h3
                            class="text-sm sm:text-lg font-semibold text-whitef1f1f1"
                        >
                            {{ $t("sugpv") }}
                        </h3>
                        <a
                            href="./articles"
                            class="text-blue6366f1 hover:text-blue-600 font-medium text-xs flex items-center gap-2 transition-colors underline"
                            >{{ $t("btn_voirplus") }} -></a
                        >
                    </div>

                    <div class="space-y-4">
                        <a
                            v-for="article in randomArticles"
                            :key="article.id"
                            :href="`./recherches?query=${encodeURIComponent(
                                article.name
                            )}&sel=${encodeURIComponent(
                                getSellerName(article.sellerId)
                            )}`"
                            class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-gray-50 rounded hover:bg-gray-100 transition-colors cursor-pointer"
                        >
                            <div
                                class="w-20 sm:w-16 aspect-square rounded flex items-center justify-center text-2xl"
                            >
                                <img
                                    class="w-full aspect-square rounded object-cover"
                                    :src="article.image"
                                    :alt="article.name"
                                />
                            </div>
                            <div class="sm:flex-1">
                                <h4 class="font-semibold text-black202020">
                                    {{ article.name }}
                                </h4>
                                <p class="text-xs italic text-black202020/75">
                                    {{ $t("vds") }},
                                    {{ getSellerName(article.sellerId) }}
                                </p>
                                <p
                                    class="text-lg font-bold text-black202020 mt-1"
                                >
                                    <template v-if="article.reduc > 0">
                                        <span class="break-word break-all">{{
                                            convertirPrix(
                                                article.price -
                                                    article.price *
                                                        (article.reduc / 100),
                                                devise,
                                                langue
                                            )
                                        }}</span>
                                        <span
                                            class="line-through text-sm text-black202020/75 ml-2"
                                            >{{
                                                convertirPrix(
                                                    article.price,
                                                    devise,
                                                    langue
                                                )
                                            }}</span
                                        >
                                        <span
                                            class="text-sm text-green0c7634 ml-2"
                                            >-{{ article.reduc }}%</span
                                        >
                                    </template>
                                    <template v-else>
                                        {{
                                            convertirPrix(
                                                article.price,
                                                devise,
                                                langue
                                            )
                                        }}
                                    </template>
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
