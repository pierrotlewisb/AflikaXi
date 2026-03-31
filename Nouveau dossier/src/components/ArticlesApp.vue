<script setup>
import { ref, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { sellers, articles } from "../utils/articleItems.js";
import { convertirPrix } from "../utils/currency.js";

const { locale } = useI18n();
const langue = ref(localStorage.getItem("langue") || "FR");
const devise = ref(localStorage.getItem("devise") || "XOF");
const randomArticles = ref([]);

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
    });
    window.addEventListener("devise-changed", (e) => {
        devise.value = e.detail;
    });
});
</script>

<template>
    <section class="articles max-w-[1300px] mx-auto flex flex-col items-center p-5 md:p-20" data-aos="fade-up"
        data-aos-delay="300">
        <div class="big-prods flex flex-col md:flex-row items-center gap-5 md:gap-10 w-full">
            <div class="prods w-full md:w-3/4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <a class="prod group article-card rounded-3xl flex flex-col items-start justify-start hover:scale-95 relative"
                    v-for="article in randomArticles" :key="article.id" :href="`./recherches?query=${encodeURIComponent(
                        article.name
                    )}&sel=${encodeURIComponent(
                        getSellerName(article.sellerId)
                    )}`">
                    <template v-if="article.stock_dispo <= 0">
                        <div class="aspect-square w-full rounded-3xl relative">
                            <img class="aspect-square w-full rounded-3xl object-cover" :src="article.image"
                                :alt="article.name" />
                            <div
                                class="absolute inset-0 bg-black202020/75 rounded-3xl flex items-center justify-center font-semibold p-2">
                                <span class="bg-redd4183d text-whitef1f1f1 p-2 rounded text-center">{{
                                    $t("rupture_stock") }}</span>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <img class="w-full aspect-square rounded-3xl object-cover" :src="article.image"
                            :alt="article.name" />
                    </template>
                    <div class="w-full mt-3">
                        <h3 class="text-sm text-whitef1f1f1 font-medium mb-1">
                            {{ article.name }} <br />
                            <span class="text-xs text-whitef1f1f1/75 italic">({{ $t("vds") }},
                                {{ getSellerName(article.sellerId) }})</span>
                        </h3>

                        <p class="mt-2 text-lg font-bold text-whitef1f1f1 flex flex-wrap items-center">
                            <template v-if="article.reduc > 0">
                                <span>{{
                                    convertirPrix(
                                        article.price -
                                        article.price *
                                        (article.reduc / 100),
                                        devise,
                                        langue
                                    )
                                }}</span>
                                <span class="line-through text-sm text-whitef1f1f1/75 ml-2">{{
                                    convertirPrix(
                                        article.price,
                                        devise,
                                        langue
                                    )
                                }}</span>
                                <span class="text-sm text-green0c7634 ml-2">-{{ article.reduc }}%</span>
                            </template>
                            <template v-else>
                                {{
                                    convertirPrix(article.price, devise, langue)
                                }}
                            </template>
                        </p>
                    </div>
                    <div
                        class="stars absolute top-3 right-3 rounded-[12px] bg-primary p-2 font-medium text-sm text-whitef1f1f1">
                        <span>{{ article.rating }} ⭐</span>
                    </div>
                </a>
            </div>
            <a href="./articles"
                class="button w-full h-full md:w-1/4 bg-primary rounded-3xl text-whitef1f1f1 text-center font-semibold text-sm md:text-lg flex items-center justify-center min-h-[150px]">{{
                    $t("vp_text") }} <br />
                →</a>
        </div>
    </section>
</template>
