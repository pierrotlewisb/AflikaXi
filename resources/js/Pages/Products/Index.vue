<template>
    <div class="appHtml flex-col">
        <Header />

        <main class="flex-1 max-w-7xl mx-auto w-full px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-white">Catalogue</h1>
                <!-- Searchbar -->
                <div class="mt-3 relative max-w-md">
                    <input v-model="localFilters.q" @input="applyFilters" type="text"
                        placeholder="Rechercher un produit..."
                        class="w-full pl-4 pr-10 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                    <span class="absolute right-3 top-2.5 text-gray-400">🔍</span>
                </div>
            </div>

            <div class="flex gap-6">
                <!-- Sidebar filtres -->
                <aside class="hidden sm:block w-64 flex-shrink-0">
                    <div class="bg-white rounded-lg shadow-sm border p-4 sticky top-4 space-y-5">
                        <h3 class="font-semibold text-gray-800">Filtres</h3>

                        <!-- Catégories -->
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase mb-2">Catégorie</p>
                            <div class="space-y-1">
                                <button @click="setCategory('')"
                                    :class="!localFilters.category ? 'text-green-700 font-medium' : 'text-gray-600'"
                                    class="block w-full text-left text-sm hover:text-green-700 py-0.5">
                                    Toutes
                                </button>
                                <template v-for="cat in categories" :key="cat.id">
                                    <button @click="setCategory(cat.slug)"
                                        :class="localFilters.category === cat.slug ? 'text-green-700 font-medium' : 'text-gray-600'"
                                        class="block w-full text-left text-sm hover:text-green-700 py-0.5">
                                        {{ cat.name }}
                                    </button>
                                    <button v-for="child in cat.children ?? []" :key="child.id"
                                        @click="setCategory(child.slug)"
                                        :class="localFilters.category === child.slug ? 'text-green-700 font-medium' : 'text-gray-500'"
                                        class="block w-full text-left text-sm hover:text-green-700 py-0.5 pl-4">
                                        ↳ {{ child.name }}
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Prix -->
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase mb-2">Prix</p>
                            <div class="flex gap-2">
                                <input v-model="localFilters.min_price" @change="applyFilters" type="number" min="0"
                                    placeholder="Min" class="w-1/2 border rounded px-2 py-1 text-sm" />
                                <input v-model="localFilters.max_price" @change="applyFilters" type="number" min="0"
                                    placeholder="Max" class="w-1/2 border rounded px-2 py-1 text-sm" />
                            </div>
                        </div>

                        <!-- Fait main -->
                        <div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input v-model="localFilters.handmade" @change="applyFilters" type="checkbox"
                                    class="w-4 h-4 accent-green-600" />
                                <span class="text-sm text-gray-700">Fait main uniquement</span>
                            </label>
                        </div>

                        <!-- Sort -->
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase mb-2">Trier par</p>
                            <select v-model="localFilters.sort" @change="applyFilters"
                                class="w-full border rounded px-2 py-1.5 text-sm">
                                <option value="">Plus récents</option>
                                <option value="price_asc">Prix croissant</option>
                                <option value="price_desc">Prix décroissant</option>
                                <option value="rating">Mieux notés</option>
                                <option value="popular">Populaires</option>
                            </select>
                        </div>

                        <!-- Reset -->
                        <button @click="resetFilters"
                            class="w-full py-1.5 border rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                            Réinitialiser
                        </button>
                    </div>
                </aside>

                <!-- Grille produits -->
                <div class="flex-1">
                    <!-- Empty state -->
                    <div v-if="products.data.length === 0" class="text-center py-20">
                        <div class="text-5xl mb-3">🔍</div>
                        <p class="text-gray-500">Aucun produit trouvé.</p>
                    </div>

                    <!-- Grid -->
                    <div v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        <Link v-for="product in products.data" :key="product.id"
                            :href="route('products.show', product.slug)"
                            class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition group">
                            <!-- Image -->
                            <div class="aspect-square relative overflow-hidden bg-gray-100">
                                <img v-if="product.cover_image?.url"
                                    :src="`/storage/${product.cover_image.url_webp ?? product.cover_image.url}`"
                                    :alt="product.cover_image.alt_text"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
                                <div v-else
                                    class="w-full h-full flex items-center justify-center text-gray-300 text-4xl">📦
                                </div>
                                <span v-if="product.sale_price"
                                    class="absolute top-2 left-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded font-medium">
                                    Promo
                                </span>
                            </div>

                            <!-- Info -->
                            <div class="p-3">
                                <p class="text-xs text-gray-400 mb-0.5">{{ product.store?.name }}</p>
                                <h3 class="text-sm font-medium text-gray-900 line-clamp-2 mb-1">{{ product.name }}</h3>

                                <!-- Prix -->
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="font-semibold text-gray-900 text-sm">
                                        {{ formatPrice(product.sale_price ?? product.base_price, product.currency) }}
                                    </span>
                                    <span v-if="product.sale_price" class="text-xs text-gray-400 line-through">
                                        {{ formatPrice(product.base_price, product.currency) }}
                                    </span>
                                </div>

                                <!-- Étoiles -->
                                <div class="flex items-center gap-1">
                                    <span class="text-yellow-400 text-xs">{{ '★'.repeat(Math.round(product.rating_avg ??
                                        0)) }}{{
                                            '☆'.repeat(5 - Math.round(product.rating_avg ?? 0)) }}</span>
                                    <span class="text-xs text-gray-400">({{ product.rating_count ?? 0 }})</span>
                                </div>

                                <!-- Stock faible -->
                                <p v-if="product.stock_quantity <= 5 && product.stock_quantity > 0"
                                    class="text-xs text-orange-500 mt-1">
                                    Stock faible ({{ product.stock_quantity }})
                                </p>
                            </div>
                        </Link>
                    </div>

                    <!-- Pagination -->
                    <div v-if="products.links?.length > 3" class="flex justify-center gap-1 mt-8">
                        <template v-for="link in products.links" :key="link.label">
                            <Link v-if="link.url" :href="link.url" v-html="link.label" :class="[
                                'px-3 py-1.5 rounded text-sm',
                                link.active ? 'bg-green0c7634 text-white' : 'text-gray-600 hover:bg-gray-100'
                            ]" />
                            <span v-else v-html="link.label" class="px-3 py-1.5 rounded text-sm text-gray-300" />
                        </template>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
        <Cookies />
        <ScrollToTop />
    </div>
</template>

<script setup>
import { reactive } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import Header from '@/Components/Header.vue'
import Footer from '@/Components/Footer.vue'
import Cookies from '@/Components/Cookies.vue'
import ScrollToTop from '@/Components/ScrollToTop.vue'

const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
})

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

    router.get(route('products.index'), params, { preserveState: true, replace: true })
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
    router.get(route('products.index'), {}, { preserveState: false, replace: true })
}

function formatPrice(amount, currency) {
    if (!amount && amount !== 0) return '—'
    return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency ?? 'XOF', maximumFractionDigits: 0 }).format(amount)
}
</script>
