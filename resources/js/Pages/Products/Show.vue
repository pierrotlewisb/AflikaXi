<template>
    <div class="appHtml flex-col">
        <Header />

        <main class="flex-1 max-w-7xl mx-auto w-full px-4 py-8">


            <!-- Layout 2 colonnes -->
            <div class="max-w-[1000px] ms-auto me-auto">

                <!-- Breadcrumb -->
                <nav class="flex items-center gap-1 text-sm text-white mb-6 flex-wrap">
                    <Link :href="route('Home')" class="hover:text-green-700">Accueil</Link>
                    <span>/</span>
                    <Link :href="route('products.index')" class="hover:text-green-700">Catalogue</Link>
                    <template v-if="product.category?.parent">
                        <span>/</span>
                        <span>{{ product.category.parent.name }}</span>
                    </template>
                    <template v-if="product.category">
                        <span>/</span>
                        <span>{{ product.category.name }}</span>
                    </template>
                    <span>/</span>
                    <span class="text-whitef1f1f1">{{ product.name }}</span>
                </nav>

                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Colonne gauche : galerie -->
                    <div class="md:w-1/2">
                        <!-- Image principale -->
                        <div class="aspect-square max-w-lg rounded-xl overflow-hidden bg-gray-100 mb-3">
                            <img v-if="activeImage" :src="`/storage/${activeImage.url_webp ?? activeImage.url}`"
                                :alt="activeImage.alt_text" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-300 text-6xl">📦
                            </div>
                        </div>

                        <!-- Thumbnails -->
                        <div v-if="product.images?.length > 1" class="flex gap-2 overflow-x-auto pb-1 custom-scroll">
                            <button v-for="img in product.images" :key="img.id" @click="activeImage = img" :class="[
                                'w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 border-2 transition',
                                activeImage?.id === img.id ? 'border-green-500' : 'border-transparent'
                            ]">
                                <img :src="`/storage/${img.url_webp ?? img.url}`" :alt="img.alt_text"
                                    class="w-full h-full object-cover" />
                            </button>
                        </div>

                        <!-- Description -->
                        <div v-if="product.description" class="mt-2">
                            <h3 class="font-semibold text-gray-800 mb-2 text-white">Description</h3>
                            <p class="text-whitef1f1f1 text-sm leading-relaxed whitespace-pre-line">{{
                                product.description
                            }}</p>
                        </div>
                    </div>

                    <!-- Colonne droite : infos -->
                    <div class="md:w-1/2 flex flex-col gap-4 max-w-lg">
                        <!-- Boutique -->
                        <div v-if="product.store">
                            <a :href="product.store.slug ? `/boutique/${product.store.slug}` : '#'"
                                class="inline-flex items-center gap-1.5 text-sm text-green-700 hover:underline">
                                🏪 {{ product.store.name }}
                            </a>
                        </div>

                        <!-- Titre -->
                        <h1 class="text-2xl font-bold text-primary">{{ product.name }}</h1>

                        <!-- Étoiles + nb avis -->
                        <!-- <div class="flex items-center gap-2">
            <span class="text-yellow-400">{{ '★'.repeat(Math.round(product.rating_avg ?? 0)) }}{{ '☆'.repeat(5 - Math.round(product.rating_avg ?? 0)) }}</span>
            <span class="text-sm text-gray-500">{{ product.rating_avg ? product.rating_avg.toFixed(1) : '0.0' }}</span>
            <span class="text-sm text-gray-400">({{ product.rating_count ?? 0 }} avis)</span>
          </div> -->

                        <!-- Prix -->
                        <div class="flex items-center gap-3">
                            <span class="text-3xl font-bold"
                                :class="product.sale_price ? 'text-green-600' : 'text-green-600'">
                                {{ formatPrice(product.sale_price ?? product.base_price, product.currency) }}
                            </span>
                            <span v-if="product.sale_price" class="text-xl text-gray-400 line-through">
                                {{ formatPrice(product.base_price, product.currency) }}
                            </span>
                            <span class="text-sm text-gray-500">{{ product.currency }}</span>
                        </div>

                        <!-- Variantes -->
                        <div v-if="product.variants?.length" class="space-y-2">
                            <p class="text-sm font-medium text-white">Choisir une variante :</p>
                            <div class="flex flex-wrap gap-2">
                                <button v-for="v in product.variants" :key="v.id" @click="selectedVariant = v"
                                    :disabled="!v.is_active" :class="[
                                        'px-3 py-1.5 rounded-lg border text-sm transition',
                                        selectedVariant?.id === v.id ? 'border-green-500 bg-green-50 text-green-700' : 'border-gray-200 text-whitef1f1f1 hover:border-gray-400',
                                        !v.is_active ? 'opacity-40 cursor-not-allowed' : ''
                                    ]">
                                    {{ v.name }}
                                    <span v-if="v.price_override" class="text-xs ml-1">({{ formatPrice(v.price_override,
                                        product.currency) }})</span>
                                </button>
                            </div>
                        </div>
                        <button v-else :disabled="true" :class="'px-3 py-1.5 rounded-lg border text-sm transition border-gray-200 text-whitef1f1f1'">
                                    Aucune autre variante
                                </button>

                        <!-- Stock -->
                        <div>
                            <span v-if="product.stock_quantity === 0" class="text-red-600 font-medium text-sm">Rupture
                                de
                                stock</span>
                            <span v-else-if="product.stock_quantity <= 5" class="text-orange-500 font-medium text-sm">
                                Stock faible ({{ product.stock_quantity }} restant{{ product.stock_quantity > 1 ? 's' :
                                    '' }})
                            </span>
                            <span v-else class="text-green-600 font-medium text-sm">En stock ({{ product.stock_quantity
                                }})</span>
                        </div>

                        <!-- Badges -->
                        <div class="flex flex-wrap gap-2">
                            <span v-if="product.is_handmade"
                                class="px-2 py-0.5 bg-amber-50 text-amber-700 text-xs rounded-full border border-amber-200">
                                ✋ Fait main
                            </span>
                            <span v-if="product.sale_price"
                                class="px-2 py-0.5 bg-red-50 text-red-700 text-xs rounded-full border border-red-200">
                                Promo
                            </span>
                        </div>

                        <!-- Bouton panier -->
                        <button :disabled="product.stock_quantity === 0"
                            class="w-full py-3 bg-green0c7634 text-white  rounded-[12px] text-xs font-bold hover:opacity-90 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ product.stock_quantity === 0 ? 'Rupture de stock' : 'Ajouter au panier' }}
                        </button>

                        <hr class="border-gray-200" />



                        <!-- Détails -->
                        <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm">
                            <h3 class="font-semibold text-gray-800 mb-2">Détails</h3>
                            <div v-if="product.weight_grams" class="flex justify-between">
                                <span class="text-gray-500">Poids</span>
                                <span class="text-gray-800">{{ product.weight_grams }} g</span>
                            </div>
                            <div v-if="product.origin_country" class="flex justify-between">
                                <span class="text-gray-500">Origine</span>
                                <span class="text-gray-800">{{ product.origin_country }}</span>
                            </div>
                            <div v-if="product.sku" class="flex justify-between">
                                <span class="text-gray-500">Référence</span>
                                <span class="text-gray-800 font-mono text-xs">{{ product.sku }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Fait main</span>
                                <span class="text-gray-800">{{ product.is_handmade ? 'Oui' : 'Non' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Section avis -->
            <section class="mt-12 max-w-[1000px] ms-auto me-auto">
                <h2 class="text-xl font-bold text-white mb-6">Avis clients</h2>

                <div v-if="!product.reviews?.length" class="text-gray-400 text-center py-8">
                    Aucun avis pour l'instant.
                </div>

                <div v-else class="space-y-4">
                    <!-- Note moyenne + répartition -->
                    <div class="bg-white rounded-lg border p-5 flex gap-8 items-start mb-6">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-gray-900">{{ product.rating_avg ?
                                product.rating_avg.toFixed(1) :
                                '—' }}</div>
                            <div class="text-yellow-400 text-lg mt-1">{{ '★'.repeat(Math.round(product.rating_avg ?? 0))
                                }}{{
                                    '☆'.repeat(5 - Math.round(product.rating_avg ?? 0)) }}</div>
                            <div class="text-xs text-gray-400 mt-1">{{ product.rating_count ?? 0 }} avis</div>
                        </div>
                        <div class="flex-1 space-y-1">
                            <div v-for="n in [5, 4, 3, 2, 1]" :key="n" class="flex items-center gap-2 text-xs">
                                <span class="w-4 text-right text-gray-500">{{ n }}</span>
                                <span class="text-yellow-400">★</span>
                                <div class="flex-1 bg-gray-100 rounded-full h-2">
                                    <div class="bg-yellow-400 h-2 rounded-full"
                                        :style="{ width: ratingPercent(n) + '%' }"></div>
                                </div>
                                <span class="text-gray-400 w-6">{{ countByRating(n) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Liste avis -->
                    <div v-for="review in product.reviews" :key="review.id" class="bg-white rounded-lg border p-4">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-9 h-9 rounded-full bg-green0c7634 text-white flex items-center justify-center font-medium text-sm flex-shrink-0">
                                {{ review.user?.name?.charAt(0).toUpperCase() ?? '?' }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="font-medium text-sm text-gray-900">{{ review.user?.name ?? 'Anonyme'
                                        }}</span>
                                    <span class="text-yellow-400 text-xs">{{ '★'.repeat(review.rating) }}{{ '☆'.repeat(5
                                        -
                                        review.rating) }}</span>
                                </div>
                                <p v-if="review.title" class="font-medium text-sm text-gray-800 mb-1">{{ review.title }}
                                </p>
                                <p class="text-sm text-gray-600">{{ review.body }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ formatDate(review.created_at) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <Footer />
        <Cookies />
        <ScrollToTop />
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Header from '@/Components/Header.vue'
import Footer from '@/Components/Footer.vue'
import Cookies from '@/Components/Cookies.vue'
import ScrollToTop from '@/Components/ScrollToTop.vue'

const props = defineProps({
    product: Object,
})

const activeImage = ref(props.product.images?.[0] ?? null)
const selectedVariant = ref(null)

function formatPrice(amount, currency) {
    if (!amount && amount !== 0) return '—'
    return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency ?? 'XOF', maximumFractionDigits: 0 }).format(amount)
}

function formatDate(date) {
    if (!date) return ''
    return new Date(date).toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' })
}

function countByRating(n) {
    return props.product.reviews?.filter(r => r.rating === n).length ?? 0
}

function ratingPercent(n) {
    const total = props.product.reviews?.length ?? 0
    if (total === 0) return 0
    return Math.round((countByRating(n) / total) * 100)
}
</script>
<style>
.custom-scroll::-webkit-scrollbar {
    height: 6px;
}

.custom-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scroll::-webkit-scrollbar-thumb {
    background: #22c55e;
    /* vert Tailwind (green-500) */
    border-radius: 9999px;
}

.custom-scroll::-webkit-scrollbar-thumb:hover {
    background: #16a34a;
}
</style>