<script setup>
import { reactive } from 'vue'
import { ref, computed, onMounted, watch } from 'vue';
import { router } from '@inertiajs/vue3';
//   import { sellers, articles, categories }   from '../utils/articleItems.js';
import { convertirPrix } from '../utils/currency.js';
import { useI18n } from 'vue-i18n';
import Header from '../Components/Header.vue';
import Footer from '../Components/Footer.vue';
import Cookies from '../Components/Cookies.vue';
import ScrollToTop from '../Components/ScrollToTop.vue';
import { usePage } from '@inertiajs/vue3';

const { locale } = useI18n();
const langue = ref(localStorage.getItem('langue') || 'FR');
const devise = ref(localStorage.getItem('devise') || 'XOF');
const categoriesContainer = ref(null);
const categoriesList = computed(() => usePage().props.categoriesList || [])
const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
})
const selectedCategory = ref(props.filters?.category ?? null);
const canPrev = ref(false);
const canNext = ref(false);


function updateCategoryButtons() {
    const el = categoriesContainer.value;
    if (!el) return;
    canPrev.value = el.scrollLeft > 0;
    canNext.value = el.scrollWidth - el.clientWidth - el.scrollLeft > 1;
}

function scrollPrev() {
    const el = categoriesContainer.value;
    if (!el) return;
    el.scrollBy({ left: -250, behavior: 'smooth' });
    setTimeout(updateCategoryButtons, 300);
}

function scrollNext() {
    const el = categoriesContainer.value;
    if (!el) return;
    el.scrollBy({ left: 250, behavior: 'smooth' });
    setTimeout(updateCategoryButtons, 300);
}

//   function getSellerName(id) {
//     const sel = sellers.find(s => s.id === id);
//     return sel ? sel.name : 'Inconnu';
//   }

function selectCategory(cat) {
    selectedCategory.value = cat.slug ?? null;

    router.get('/articles', {
        category: cat.slug ?? undefined
    }, {
        preserveState: true,
        replace: true
    });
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

onMounted(() => {
    updateCategoryButtons();
    const el = categoriesContainer.value;
    if (el) {
        el.addEventListener('scroll', updateCategoryButtons);
        window.addEventListener('resize', updateCategoryButtons);
    }
    window.addEventListener('langue-changed', e => { langue.value = e.detail; });
    window.addEventListener('devise-changed', e => { devise.value = e.detail; });
});


const localFilters = reactive({
    q: props.filters?.q ?? '',
    category: props.filters?.category ?? '',
    min_price: props.filters?.min_price ?? '',
    max_price: props.filters?.max_price ?? '',
    handmade: props.filters?.handmade ?? false,
    sort: props.filters?.sort ?? '',
})

function applyFilters() {
    const params = {}
    if (localFilters.q) params.q = localFilters.q
    if (localFilters.category) params.category = localFilters.category
    if (localFilters.min_price) params.min_price = localFilters.min_price
    if (localFilters.max_price) params.max_price = localFilters.max_price
    if (localFilters.handmade) params.handmade = true
    if (localFilters.sort) params.sort = localFilters.sort

    router.get(route('Articles'), params, { preserveState: true, replace: true })
}

function setCategory(slug) {
    localFilters.category = slug
    applyFilters()
}

function resetFilters() {
    localFilters.q = ''
    localFilters.category = ''
    localFilters.min_price = ''
    localFilters.max_price = ''
    localFilters.handmade = false
    localFilters.sort = ''
    router.get(route('Articles'), {}, { preserveState: false, replace: true })
}

</script>

<template>
    <div class="appHtml flex-col">
        <Header />
        <section id="articles" class="p-5 flex items-center justify-center flex-col gap-10">
            <h2 class="text-xl md:text-3xl text-white font-semibold text-center">{{ $t('articles') }}</h2>
            <div class="categories flex items-center w-full max-w-[700px]">
                <button
                    class="hidden md:flex items-center justify-center px-3 py-2 mr-2 bg-whitef1f1f1 rounded-3xl text-black202020"
                    @click="scrollPrev" :disabled="!canPrev" aria-label="Prev categories">
                    {{ '<' }}</button>
                        <div ref="categoriesContainer"
                            class="flex gap-4 justify-start items-center overflow-auto w-full no-scrollbar rounded-3xl border-2 border-primary">
                            <button @click="selectCategory({ slug: null })" :class="[
                                'bg-white p-4 rounded-3xl cursor-pointer font-medium text-sm inline-block whitespace-nowrap',
                                { active: !selectedCategory }
                            ]">
                                Tous
                            </button>
                            <button v-for="cat in categoriesList" :key="cat.id" :class="[
                                'bg-white p-4 rounded-3xl cursor-pointer font-medium text-sm inline-block whitespace-nowrap',
                                { active: selectedCategory === cat.slug }
                            ]" @click="selectCategory(cat)">
                                {{ $t(cat.name) }}
                            </button>
                        </div>
                        <button
                            class="hidden md:flex items-center justify-center px-3 py-2 ml-2 bg-whitef1f1f1 rounded-3xl text-black202020"
                            @click="scrollNext" :disabled="!canNext" aria-label="Next categories">></button>
            </div>
            <div class="contain relative w-full max-w-[600px]">
                <div class="input w-full flex items-center justify-between rounded-3xl">
                    <input type="text"
                        class="w-full text-sm text-black202020 rounded-s-3xl p-3 bg-whitef1f1f1 border-[3px] border-solid border-primary"
                        :placeholder="$t('si_text')" v-model="localFilters.q" @input="applyFilters" />
                    <div
                        class="buttons flex items-center justify-center gap-2 p-3 bg-primary rounded-e-3xl text-whitef1f1f1">
                        <button id="search" @click="applyFilters">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <path fill="currentcolor"
                                    d="m19.6 21l-6.3-6.3q-.75.6-1.725.95T9.5 16q-2.725 0-4.612-1.888T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3l6.3 6.3zM9.5 14q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14" />
                            </svg>
                        </button>
                        <button id="searchWithImage">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <path fill="currentcolor"
                                    d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h14q.825 0 1.413.588T21 5v14q0 .825-.587 1.413T19 21zm0-2h14V5H5zm0 0V5zm2-2h10q.3 0 .45-.275t-.05-.525l-2.75-3.675q-.15-.2-.4-.2t-.4.2L11.25 16L9.4 13.525q-.15-.2-.4-.2t-.4.2l-2 2.675q-.2.25-.05.525T7 17" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 👇 Nouveau wrapper flex pour aside + grille -->
            <div class="flex gap-6 w-full max-w-[1300px] items-start">

                <!-- Sidebar filtres -->
                <aside class="hidden sm:block w-64 flex-shrink-0">
                    <div
                        class="bg-gray-900 text-gray-200 rounded-2xl shadow-lg border border-gray-800 p-5 sticky top-4 space-y-6">

                        <!-- Title -->
                        <h3 class="font-semibold text-lg text-white tracking-wide">
                            Filtres
                        </h3>

                        <!-- Catégories -->
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase mb-3 tracking-wider">
                                Catégorie
                            </p>

                            <div
                                class="space-y-1 max-h-48 overflow-y-auto pr-1 scrollbar-thin scrollbar-thumb-gray-700">

                                <button @click="setCategory('')" :class="!localFilters.category
                                    ? 'bg-green-600/20 text-green-400 font-medium'
                                    : 'text-gray-400'"
                                    class="block w-full text-left text-sm px-2 py-1.5 rounded-md hover:bg-gray-800 transition">
                                    Toutes
                                </button>

                                <template v-for="cat in categoriesList" :key="cat.id">

                                    <button @click="setCategory(cat.slug)" :class="localFilters.category === cat.slug
                                        ? 'bg-green-600/20 text-green-400 font-medium'
                                        : 'text-gray-300'"
                                        class="block w-full text-left text-sm px-2 py-1.5 rounded-md hover:bg-gray-800 transition">
                                        {{ cat.name }}
                                    </button>

                                    <button v-for="child in cat.children ?? []" :key="child.id"
                                        @click="setCategory(child.slug)" :class="localFilters.category === child.slug
                                            ? 'bg-green-600/20 text-green-400 font-medium'
                                            : 'text-gray-500'"
                                        class="block w-full text-left text-sm px-2 py-1.5 pl-6 rounded-md hover:bg-gray-800 transition">
                                        ↳ {{ child.name }}
                                    </button>

                                </template>
                            </div>
                        </div>

                        <!-- Prix -->
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase mb-3 tracking-wider">
                                Prix
                            </p>

                            <div class="flex gap-2">
                                <input v-model="localFilters.min_price" @change="applyFilters" type="number" min="0"
                                    placeholder="Min"
                                    class="w-1/2 bg-gray-800 border border-gray-700 rounded-md px-2 py-1.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-green-500" />

                                <input v-model="localFilters.max_price" @change="applyFilters" type="number" min="0"
                                    placeholder="Max"
                                    class="w-1/2 bg-gray-800 border border-gray-700 rounded-md px-2 py-1.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-green-500" />
                            </div>
                        </div>

                        <!-- Fait main -->
                        <div>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input v-model="localFilters.handmade" @change="applyFilters" type="checkbox"
                                    class="w-4 h-4 accent-green-500 bg-gray-800 border-gray-600 rounded focus:ring-green-500" />
                                <span class="text-sm text-gray-300 group-hover:text-white transition">
                                    Fait main uniquement
                                </span>
                            </label>
                        </div>

                        <!-- Sort -->
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase mb-3 tracking-wider">
                                Trier par
                            </p>

                            <select v-model="localFilters.sort" @change="applyFilters"
                                class="w-full bg-gray-800 border border-gray-700 rounded-md px-2 py-1.5 text-sm text-white focus:outline-none focus:ring-1 focus:ring-green-500">
                                <option value="">Plus récents</option>
                                <option value="price_asc">Prix croissant</option>
                                <option value="price_desc">Prix décroissant</option>
                                <option value="rating">Mieux notés</option>
                                <option value="popular">Populaires</option>
                            </select>
                        </div>

                        <!-- Reset -->
                        <button @click="resetFilters"
                            class="w-full py-2 rounded-lg text-sm font-medium text-gray-300 border border-gray-700 hover:bg-gray-800 hover:text-white transition">
                            Réinitialiser
                        </button>

                    </div>
                </aside>

                <div class="flex-1">
                    <div v-if="props.products.data.length === 0" class="text-center py-20">
                        <div class="text-5xl mb-3">🔍</div>
                        <p class="text-gray-500">Aucun produit trouvé.</p>
                    </div>
                    <transition-group v-else name="fade" tag="div"
                        class="articles-grid max-w-[1300px] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">



                        <a class="group article-card bg-transparent rounded-3xl hover:scale-95 transition-transform duration-200 relative"
                            v-for="article in products.data" :key="article.id"
                            :href="route('products.show', article.slug)">
                            <template v-if="article.stock_quantity <= 0">
                                <div class="aspect-square w-full rounded-3xl relative">
                                    <img v-if="article.cover_image?.url"
                                        :src="`/storage/${article.cover_image.url_webp ?? article.cover_image.url}`"
                                        :alt="article.cover_image.alt_text"
                                        class="aspect-square w-full rounded-3xl object-cover opacity-50">
                                    <div v-else
                                        class="w-full aspect-square flex items-center justify-center text-gray-300 text-4xl">
                                        📦</div>
                                    <div
                                        class="absolute inset-0 bg-black202020/75 rounded-3xl flex items-center justify-center font-semibold p-2">
                                        <span class="bg-redd4183d text-whitef1f1f1 p-2 rounded text-center">{{
                                            $t('rupture_stock') }}</span>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <div v-if="article.cover_image?.url">
                                    <img :src="`/storage/${article.cover_image.url_webp ?? article.cover_image.url}`"
                                        :alt="article.cover_image.alt_text"
                                        class="aspect-square w-full rounded-3xl object-cover">
                                    <span v-if="article.sale_price"
                                        class="absolute top-2 left-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-3xl font-medium">
                                        Promo </span>


                                </div>
                                <div v-else class="aspect-square w-full rounded-3xl relative bg-black202020/75">
                                    <div
                                        class="w-full h-full flex items-center justify-center text-gray-300 text-4xl rounded-3xl object-cover">
                                        📦</div>
                                </div>


                            </template>
                            <h3 class="mt-4 text-sm md:text-lg font-semibold text-whitef1f1f1">
                                <!-- {{ article.name }} -->
                                <!-- Limiter le name a 24 caracteres et ... si il en reste -->
                                <span :title="article.name">
                                    {{ (article.name || '').length > 27 ? (article.name.slice(0, 24) + '...') :
                                        article.name }}
                                </span>
                                <br> <span class="italic text-whitef1f1f1/85 text-xs">({{ $t('step_store') }}, {{
                                    article.store.name
                                    }})</span>
                            </h3>
                            <p
                                class="mt-1 text-lg md:text-2xl font-semibold text-whitef1f1f1 flex flex-wrap items-center">

                                <!-- SI PROMO -->
                                <template v-if="article.sale_price">
                                    <span>
                                        {{ convertirPrix(article.sale_price, devise, langue) }}
                                    </span>

                                    <span class="line-through text-sm text-whitef1f1f1/75 ml-2">
                                        {{ convertirPrix(article.base_price, devise, langue) }}
                                    </span>

                                    <span class="text-sm text-green-400 ml-2">
                                        -{{ Math.round(((article.base_price - article.sale_price) / article.base_price)
                                            * 100)
                                        }}%
                                    </span>
                                </template>

                                <!-- PAS DE PROMO -->
                                <template v-else>
                                    {{ convertirPrix(article.base_price, devise, langue) }}
                                </template>

                            </p>
                            <div
                                class="stars absolute top-3 right-3 rounded-[12px] bg-primary p-2 font-medium text-sm text-whitef1f1f1">
                                <span>{{ article.rating_count ?? 0 }} ⭐</span>
                            </div>
                        </a>
                    </transition-group>

                    <div class="pagination flex justify-center gap-2 flex-wrap">
                        <a v-for="link in products.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                            class="px-3 py-2 rounded-xl border border-white/20 text-white" :class="{
                                'bg-primary text-white': link.active,
                                'opacity-50 pointer-events-none': !link.url
                            }"></a>
                    </div>
                </div>
            </div>

        </section>
        <Footer />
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
