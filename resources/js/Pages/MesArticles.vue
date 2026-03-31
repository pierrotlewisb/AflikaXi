<script setup>
import { ref, onMounted, watch, computed } from "vue";
import { useI18n } from "vue-i18n";
import { convertirPrix } from "../utils/currency.js";
import { categories } from "../utils/articleItems.js";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const searchMyArticles = ref("");
const formAddArticle = ref(false);
const formModifyArticle = ref(false);
const articleToModify = ref(null);
const formDeleteArticle = ref(false);
const articleToDelete = ref(null);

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
        stock_dispo: 10,
        dateAjout: "12/07/2025",
    },
]);

const mesArticlesFiltrees = computed(() => {
    if (!searchMyArticles.value.trim()) {
        return mesArticles.value;
    }

    const searchTerm = searchMyArticles.value.toLowerCase().trim();

    return mesArticles.value.filter((article) => {
        // Recherche dans le nom de l'article
        if (article.name.toLowerCase().includes(searchTerm)) {
            return true;
        }

        // Recherche dans le prix (converti en string)
        const prixString = article.price.toString();
        if (prixString.includes(searchTerm)) {
            return true;
        }

        // Recherche dans la date d'ajout
        if (article.dateAjout.toLowerCase().includes(searchTerm)) {
            return true;
        }

        // Recherche dans la catégorie
        const categoryName = getCategoryName(article.category);
        if (categoryName.toLowerCase().includes(searchTerm)) {
            return true;
        }

        // Recherche dans le statut du stock
        const stockStatus = article.stock_dispo <= 0 ? "rupture" : "stock";
        if (stockStatus.includes(searchTerm)) {
            return true;
        }

        // Recherche dans la quantité de stock
        const stockString = article.stock_dispo.toString();
        if (stockString.includes(searchTerm)) {
            return true;
        }

        return false;
    });
});

function getCategoryName(id) {
    const category = categories.find((cat) => cat.id === id);
    return category ? category.name : "🤷‍♂️";
}

function goToTbd(tbdval) {
    tbd.value = tbdval;
    window.location.href = "./index";
}

function showFormAddArticle() {
    formAddArticle.value = true;
}
function closeFormAddArticle() {
    formAddArticle.value = false;
}
function showFormModifyArticle(id) {
    formModifyArticle.value = true;
    articleToModify.value = mesArticles.value.find(
        (article) => article.id === id
    );
}
function closeFormModifyArticle() {
    formModifyArticle.value = false;
    articleToModify.value = null;
}
function showFormDeleteArticle(id) {
    formDeleteArticle.value = true;
    articleToDelete.value = mesArticles.value.find(
        (article) => article.id === id
    );
}
function closeFormDeleteArticle() {
    formDeleteArticle.value = false;
    articleToDelete.value = null;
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
            {{ $t("mes_art") }}
        </h2>

        <div
            class="w-full max-[1000px] flex flex-col sm:flex-row items-center justify-center gap-4"
        >
            <button
                class="bg-green0c7634 text-whitef1f1f1 p-3 rounded-3xl max-sm:text-xs"
                @click="showFormAddArticle()"
            >
                {{ $t("btn_ajouterArt") }}
            </button>
            <form
                class="input w-full max-w-[700px] flex items-center justify-between rounded-3xl bg-whitef1f1f1 border-[3px] border-solid border-primary"
                @submit.prevent
            >
                <input
                    type="text"
                    class="w-full text-sm text-black202020 p-3 rounded-s-3xl"
                    :placeholder="$t('rech_comm')"
                    v-model="searchMyArticles"
                />
                <button
                    type="button"
                    class="p-3 text-black202020 bg-transparent"
                >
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
        </div>

        <div
            class="border border-white/25 bg-white/10 backdrop-filter backdrop-blur-[25px] rounded-3xl shadow-lg p-6 w-full"
        >
            <div class="space-y-4 w-full" id="ventesListe">
                <div
                    v-if="mesArticlesFiltrees.length === 0"
                    class="text-center py-8 text-whitef1f1f1"
                >
                    {{ $t("aucun_article_trouve") || "Aucun article trouvé" }}
                </div>

                <div
                    v-for="mesartL in mesArticlesFiltrees"
                    :key="mesartL.id"
                    class="flex items-center gap-4 justify-between w-full p-4 bg-gray-50 rounded hover:bg-gray-100 transition-colors overflow-auto"
                >
                    <div
                        class="hidden w-16 h-16 aspect-square rounded sm:flex items-center justify-center text-2xl flex-shrink-0"
                    >
                        <img
                            class="w-full aspect-square rounded object-cover"
                            :src="mesartL.image"
                            :alt="mesartL.name"
                        />
                    </div>
                    <div class="sm:flex-1">
                        <h4 class="font-semibold text-black202020">
                            {{ mesartL.name }} (<span
                                >{{ mesartL.rating }} ⭐</span
                            >)
                        </h4>
                        <p class="text-xs italic text-black202020/75">
                            {{ $t("ajt_d") }} {{ mesartL.dateAjout }}
                        </p>
                        <p class="text-xs text-black202020/75">
                            Catégorie: {{ getCategoryName(mesartL.category) }}
                        </p>
                        <p class="text-lg font-bold text-black202020 mt-1">
                            <template v-if="mesartL.reduc > 0">
                                <span class="break-word">{{
                                    convertirPrix(
                                        mesartL.price -
                                            mesartL.price *
                                                (mesartL.reduc / 100),
                                        devise,
                                        langue
                                    )
                                }}</span>
                                <span
                                    class="text-sm text-black202020/75 ml-2"
                                    >{{
                                        convertirPrix(
                                            mesartL.price,
                                            devise,
                                            langue
                                        )
                                    }}</span
                                >
                                <span class="text-sm text-green0c7634 ml-2"
                                    >-{{ mesartL.reduc }}%</span
                                >
                            </template>
                            <template v-else>
                                {{
                                    convertirPrix(mesartL.price, devise, langue)
                                }}
                            </template>
                        </p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <button
                            @click="showFormModifyArticle(mesartL.id)"
                            class="bg-orange-500 text-whitef1f1f1 px-3 py-2 rounded hover:bg-orange-600 transition-colors"
                        >
                            Modifier
                        </button>
                        <button
                            @click="showFormDeleteArticle(mesartL.id)"
                            class="bg-redd4183d text-whitef1f1f1 px-3 py-2 rounded hover:bg-red-600 transition-colors"
                        >
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div
        v-show="formAddArticle"
        class="flex items-start justify-center p-3 fixed inset-0 min-h-screen w-screen bg-black/20 backdrop-filter backdrop-blur-[25px] overflow-y-auto z-50"
    >
        <div
            class="relative bg-white rounded-3xl p-5 w-full max-w-[550px] h-auto shadow-2xl"
        >
            <button
                @click="closeFormAddArticle()"
                class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-full transition-colors"
            >
                ❌
            </button>
            <form class="h-auto w-full grid grid-cols-1 sm:grid-cols-2 gap-4">
                <h3 class="text-2xl font-semibold col-span-2">
                    {{ $t("btn_ajouterArt") }}
                </h3>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="name"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_art_name") }}</label
                    >
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="category"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("categorie") }}</label
                    >
                    <select
                        id="category"
                        name="category"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all cursor-pointer"
                    >
                        <template v-for="category in categories">
                            <option :value="category.id">
                                {{ $t(category.name) }}
                            </option>
                        </template>
                    </select>
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="price"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_p_art") }}</label
                    >
                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        step="0.01"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="reduc"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_reduc") }}</label
                    >
                    <input
                        type="number"
                        id="reduc"
                        name="reduc"
                        min="0"
                        max="100"
                        value="0"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2">
                    <label
                        for="qte"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_qte_stock") }}</label
                    >
                    <input
                        type="number"
                        id="qte"
                        name="qte"
                        min="0"
                        value="1"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2">
                    <label
                        for="image"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_img") }}</label
                    >
                    <input
                        type="file"
                        id="image"
                        name="image"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        accept=".png, .jpg, .jpeg"
                        required
                    />
                </div>

                <div class="col-span-2">
                    <label
                        for="description"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_des_falc") }}</label
                    >
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                    ></textarea>
                </div>

                <div
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 col-span-2"
                >
                    <button
                        type="submit"
                        class="text-xs flex-1 bg-green-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-green-700 transition-colors"
                    >
                        {{ $t("btn_enregistrer") }}
                    </button>
                    <button
                        type="reset"
                        class="text-xs flex-1 bg-gray-500 text-white py-3 px-6 rounded-lg font-medium hover:bg-gray-600 transition-colors"
                    >
                        {{ $t("btn_recomm") }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div
        v-show="formModifyArticle"
        class="flex items-start justify-center p-3 fixed inset-0 min-h-screen w-screen bg-black/20 backdrop-filter backdrop-blur-[25px] overflow-y-auto z-50"
    >
        <div
            class="relative bg-white rounded-3xl p-5 w-full max-w-[550px] h-auto shadow-2xl"
        >
            <button
                @click="closeFormModifyArticle()"
                class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-full transition-colors"
            >
                ❌
            </button>

            <form
                class="h-auto w-full grid grid-cols-1 sm:grid-cols-2 gap-4"
                v-if="articleToModify"
            >
                <h3 class="text-xl font-semibold col-span-2">
                    {{ $t("btn_modifier_art") }} - {{ articleToModify.name }}
                </h3>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="modify_name"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_art_name") }}</label
                    >
                    <input
                        type="text"
                        id="modify_name"
                        name="name"
                        v-model="articleToModify.name"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="modify_category"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("categorie") }}</label
                    >
                    <select
                        id="modify_category"
                        name="category"
                        v-model="articleToModify.category"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all cursor-pointer"
                    >
                        <template
                            v-for="category in categories"
                            :key="category.id"
                        >
                            <option :value="category.id">
                                {{ $t(category.name) }}
                            </option>
                        </template>
                    </select>
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="modify_price"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_p_art") }}</label
                    >
                    <input
                        type="number"
                        id="modify_price"
                        name="price"
                        v-model.number="articleToModify.price"
                        min="0"
                        step="0.01"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label
                        for="modify_reduc"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_reduc") }}</label
                    >
                    <input
                        type="number"
                        id="modify_reduc"
                        name="reduc"
                        v-model.number="articleToModify.reduc"
                        min="0"
                        max="100"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2">
                    <label
                        for="modify_qte"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_qte_stock") }}</label
                    >
                    <input
                        type="number"
                        id="modify_qte"
                        name="qte"
                        v-model.number="articleToModify.stock_dispo"
                        min="0"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required
                    />
                </div>

                <div class="col-span-2">
                    <label
                        for="modify_image"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_input_img") }}</label
                    >
                    <div class="flex items-center gap-2 mt-2">
                        <img
                            :src="articleToModify.image"
                            :alt="articleToModify.name"
                            class="w-[60px] h-[60px] object-cover rounded"
                        />
                        <input
                            type="file"
                            id="modify_image"
                            name="image"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                            accept=".png, .jpg, .jpeg"
                        />
                    </div>
                </div>

                <div class="col-span-2">
                    <label
                        for="modify_description"
                        class="block text-xs font-medium text-gray-900 mb-2"
                        >{{ $t("form_des_falc") }}</label
                    >
                    <textarea
                        id="modify_description"
                        name="description"
                        v-model="articleToModify.details"
                        rows="5"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                    ></textarea>
                </div>

                <div
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 col-span-2"
                >
                    <button
                        type="submit"
                        class="text-xs flex-1 bg-green-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-green-700 transition-colors"
                    >
                        {{ $t("btn_enregistrer") }}
                    </button>
                    <button
                        type="button"
                        @click="closeFormModifyArticle"
                        class="text-xs flex-1 bg-gray-500 text-white py-3 px-6 rounded-lg font-medium hover:bg-gray-600 transition-colors"
                    >
                        {{ $t("btn_ann") }}
                    </button>
                </div>
            </form>

            <div v-else class="text-center py-8">
                <p>...</p>
            </div>
        </div>
    </div>
    <div
        v-show="formDeleteArticle"
        class="flex items-center justify-center p-3 fixed inset-0 min-h-screen w-screen bg-black/20 backdrop-filter backdrop-blur-[25px] overflow-y-auto z-50"
    >
        <form
            class="bg-white rounded-3xl p-5 w-full max-w-[550px] h-auto shadow-2xl"
            v-if="articleToDelete"
        >
            <h3 class="text-lg font-semibold col-span-2">
                {{ $t("vraiment_supp_art") }} - {{ articleToDelete.name }} ?
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 col-span-2">
                <button
                    type="submit"
                    class="text-xs flex-1 bg-green-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-green-700 transition-colors"
                >
                    {{ $t("btn_oui") }}
                </button>
                <button
                    type="button"
                    @click="closeFormDeleteArticle"
                    class="text-xs flex-1 bg-gray-500 text-white py-3 px-6 rounded-lg font-medium hover:bg-gray-600 transition-colors"
                >
                    {{ $t("btn_non") }}
                </button>
            </div>
        </form>
        <div v-else class="text-center py-8">
            <p>...</p>
        </div>
    </div>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
</div>
</template>
