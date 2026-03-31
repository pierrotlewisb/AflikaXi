<script setup>
import { ref, computed, onMounted, watch } from "vue";
// import { sellers, articles, categories } from "../utils/articleItems.js";
import { convertirPrix } from "../utils/currency.js";
import { useI18n } from "vue-i18n";
import HeaderUser from "../Components/HeaderUser.vue";
import FooterUser from "../Components/FooterUser.vue";
import SearchUser from "../Components/SearchUser.vue";
import Cookies from "../Components/Cookies.vue";
import ScrollToTop from "../Components/ScrollToTop.vue";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const tbd = ref(localStorage.getItem("tbd") || "TbdA");
const selectedCategory = ref(0);
const categoriesContainer = ref(null);
const canPrev = ref(false);
const canNext = ref(false);
const filteredArticles = computed(() => {
    let filtered = articles;
    if (selectedCategory.value !== 0) {
        filtered = filtered.filter(
            (article) => article.category === selectedCategory.value
        );
    }
    return filtered;
});

function updateCategoryButtons() {
    const el = categoriesContainer.value;
    if (!el) return;
    canPrev.value = el.scrollLeft > 0;
    canNext.value = el.scrollWidth - el.clientWidth - el.scrollLeft > 1;
}

function scrollPrev() {
    const el = categoriesContainer.value;
    if (!el) return;
    el.scrollBy({ left: -250, behavior: "smooth" });
    setTimeout(updateCategoryButtons, 300);
}

function scrollNext() {
    const el = categoriesContainer.value;
    if (!el) return;
    el.scrollBy({ left: 250, behavior: "smooth" });
    setTimeout(updateCategoryButtons, 300);
}

// function getSellerName(id) {
//     const sel = sellers.find((s) => s.id === id);
//     return sel ? sel.name : "Inconnu";
// }

function selectCategory(id) {
    selectedCategory.value = id;
    currentPage.value = 1;
}

function goToPage(page) {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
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
    updateCategoryButtons();
    const el = categoriesContainer.value;
    if (el) {
        el.addEventListener("scroll", updateCategoryButtons);
        window.addEventListener("resize", updateCategoryButtons);
    }
    window.addEventListener("langue-changed", (e) => {
        langue.value = e.detail;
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
        id="articles"
        class="p-5 flex items-center justify-center flex-col gap-10"
    >
        <h2 class="text-xl md:text-3xl text-white font-semibold text-center">
            {{ $t("articles") }}
        </h2>
        <div class="categories flex items-center w-full max-w-[700px]">
            <button
                class="hidden md:flex items-center justify-center px-3 py-2 mr-2 bg-whitef1f1f1 rounded-3xl text-black202020"
                @click="scrollPrev"
                :disabled="!canPrev"
                aria-label="Prev categories"
            >
                <
            </button>
            <div
                ref="categoriesContainer"
                class="flex gap-4 justify-start items-center overflow-auto w-full no-scrollbar rounded-3xl border-2 border-primary"
            >
                <button
                    v-for="cat in categories"
                    :key="cat.id"
                    :class="[
                        'bg-white p-4 rounded-3xl cursor-pointer font-medium text-sm inline-block whitespace-nowrap',
                        { active: selectedCategory === cat.id },
                    ]"
                    @click="selectCategory(cat.id)"
                >
                    {{ $t(cat.name) }}
                </button>
            </div>
            <button
                class="hidden md:flex items-center justify-center px-3 py-2 ml-2 bg-whitef1f1f1 rounded-3xl text-black202020"
                @click="scrollNext"
                :disabled="!canNext"
                aria-label="Next categories"
            >
                >
            </button>
        </div>
        <SearchUser />
        <transition-group
            name="fade"
            tag="div"
            class="articles-grid max-w-[1300px] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6"
        >
            <a
                class="group article-card bg-transparent rounded-3xl hover:scale-95 transition-transform duration-200 relative"
                v-for="article in paginatedArticles"
                :key="article.id"
                :href="`./recherches?query=${encodeURIComponent(
                    article.name
                )}&sel=${encodeURIComponent(article.store.name)}`"
            >
                <template v-if="article.stock_dispo <= 0">
                    <div class="aspect-square w-full rounded-3xl relative">
                        <img
                            :src="article.image"
                            :alt="article.name"
                            class="aspect-square w-full rounded-3xl object-cover opacity-50"
                        />
                        <div
                            class="absolute inset-0 bg-black202020/75 rounded-3xl flex items-center justify-center font-semibold p-2"
                        >
                            <span
                                class="bg-redd4183d text-whitef1f1f1 p-2 rounded text-center"
                                >{{ $t("rupture_stock") }}</span
                            >
                        </div>
                    </div>
                </template>
                <template v-else>
                    <img
                        :src="article.image"
                        :alt="article.name"
                        class="aspect-square w-full rounded-3xl object-cover"
                    />
                </template>
                <h3
                    class="mt-4 text-sm md:text-lg font-semibold text-whitef1f1f1"
                >
                    {{ article.name }} <br />
                    <span class="italic text-whitef1f1f1/85 text-xs"
                        >({{ $t("vds") }},
                        {{ getSellerName(article.sellerId) }})</span
                    >
                </h3>
                <p
                    class="mt-1 text-lg md:text-2xl font-semibold text-whitef1f1f1 flex flex-wrap items-center"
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
                </p>
                <template v-if="article.stock_dispo <= 0">
                    <div
                        class="stars absolute top-3 right-3 rounded-[12px] bg-primary p-2 font-medium text-sm text-whitef1f1f1"
                    >
                        <span>{{ article.rating }} ⭐</span>
                    </div>
                </template>
                <template v-else>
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
                </template>
            </a>
        </transition-group>

        <div class="pagination flex justify-center gap-2 flex-wrap">
        <a
            v-for="link in products.links"
            :key="link.label"
            :href="link.url || '#'"
            v-html="link.label"
            class="px-3 py-2 rounded-xl border border-white/20 text-white"
            :class="{
            'bg-primary text-white': link.active,
            'opacity-50 pointer-events-none': !link.url
            }"
        ></a>
        </div>
        <!-- <div class="pagination flex justify-center gap-2">
            <button
                @click="goToPage(currentPage - 1)"
                :disabled="currentPage === 1"
                class="bg-white border-[1px] border-solid border-whitef1f1f1/50 py-[6px] px-[14px] cursor-pointer font-medium rounded-xl"
            >
                <
            </button>
            <button
                v-for="page in totalPages"
                :key="page"
                :class="[
                    'bg-white border-[1px] border-solid border-whitef1f1f1/50 py-[6px] px-[14px] cursor-pointer font-medium rounded-xl',
                    { active: currentPage === page },
                ]"
                @click="goToPage(page)"
            >
                {{ page }}
            </button>
            <button
                @click="goToPage(currentPage + 1)"
                :disabled="currentPage === totalPages"
                class="bg-white border-[1px] border-solid border-whitef1f1f1/50 py-[6px] px-[14px] cursor-pointer font-medium rounded-xl"
            >
                >
            </button>
        </div> -->
    </section>
    <FooterUser />
    <Cookies />
    <ScrollToTop />
    </div>
</template>

<style scoped>
.active {
    background: #a58a6d !important;
    color: #f1f1f1 !important;
    border-color: #a58a6d !important;
}
.no-scrollbar {
    scrollbar-width: none;
    -ms-overflow-style: none;
}
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
</style>
