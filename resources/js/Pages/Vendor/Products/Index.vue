<template>
    <div class="appHtml flex-col">
        <HeaderVendor />

        <main class="flex-1 max-w-7xl mx-auto w-full px-4 py-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-white">Mes produits</h1>
                <Link :href="route('vendor.products.create')"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-green0c7634 text-white rounded-lg hover:opacity-90 transition font-medium">
                    + Nouveau produit
                </Link>
            </div>


            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-black202020  rounded-[16px] p-5">
                    <div class="text-2xl font-bold text-gray-400">{{ products.meta?.total ?? products.data.length }}
                    </div>
                    <div class="text-sm text-whitef1f1f1">Total</div>
                </div>
                <div class="bg-black202020  rounded-[16px] p-5">
                    <div class="text-2xl font-bold text-green-400">{{ activeCount }}</div>
                    <div class="text-sm text-whitef1f1f1">Actifs</div>
                </div>
                <div class="bg-black202020  rounded-[16px] p-5">
                    <div class="text-2xl font-bold text-gray-400">{{ draftCount }}</div>
                    <div class="text-sm text-whitef1f1f1">Brouillons</div>
                </div>
            </div>

            <!-- Flash message -->
            <div v-if="$page.props.flash?.status" class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg text-sm">
                {{ $page.props.flash.status }}
            </div>

            <!-- Empty state -->
            <div v-if="products.data.length === 0" class="text-center py-20">
                <div class="text-6xl mb-4">📦</div>
                <p class="text-whitef1f1f1 text-lg mb-4">Aucun produit pour l'instant.</p>
                <Link :href="route('vendor.products.create')"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-green0c7634 text-white rounded-lg hover:opacity-90 transition">
                    + Créer mon premier produit
                </Link>
            </div>

            <!-- Table -->
            <div v-else class="bg-white rounded-lg shadow-sm border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Image</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Nom</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Catégorie</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Prix</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Stock</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Statut</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50">
                                <!-- Image -->
                                <td class="px-4 py-3">
                                    <img v-if="product.cover_image?.url"
                                        :src="`/storage/${product.cover_image.url_webp ?? product.cover_image.url}`"
                                        :alt="product.cover_image.alt_text" class="w-12 h-12 rounded object-cover" />
                                    <div v-else
                                        class="w-12 h-12 rounded bg-gray-200 flex items-center justify-center text-gray-400 text-xs">
                                        N/A
                                    </div>
                                </td>

                                <!-- Nom -->
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ product.name }}</div>
                                    <div class="text-xs text-gray-400">{{ product.slug }}</div>
                                </td>

                                <!-- Catégorie -->
                                <td class="px-4 py-3 text-gray-600">
                                    {{ product.category?.name ?? '—' }}
                                </td>

                                <!-- Prix -->
                                <td class="px-4 py-3">
                                    <span v-if="product.sale_price" class="line-through text-gray-400 text-xs mr-1">
                                        {{ formatPrice(product.base_price, product.currency) }}
                                    </span>
                                    <span class="font-medium text-gray-900">
                                        {{ formatPrice(product.sale_price ?? product.base_price, product.currency) }}
                                    </span>
                                </td>

                                <!-- Stock -->
                                <td class="px-4 py-3">
                                    <span
                                        :class="product.stock_quantity <= product.low_stock_threshold ? 'text-red-600 font-medium' : 'text-gray-900'">
                                        {{ product.stock_quantity }}
                                    </span>
                                </td>

                                <!-- Statut -->
                                <td class="px-4 py-3">
                                    <span :class="statusBadge(product.status)"
                                        class="px-2 py-0.5 rounded-full text-xs font-medium">
                                        {{ statusLabel(product.status) }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link :href="route('vendor.products.edit', product.id)"
                                            class="px-3 py-1 text-xs bg-blue-50 text-blue-700 rounded hover:bg-blue-100 transition">
                                            Modifier
                                        </Link>
                                        <button @click="openDeleteModal(product)"
                                            class="px-3 py-1 text-xs bg-red-50 text-red-700 rounded hover:bg-red-100 transition">
                                            Supprimer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="products.links?.length > 3" class="flex items-center justify-center gap-1 p-4 border-t">
                    <template v-for="link in products.links" :key="link.label">
                        <Link v-if="link.url" :href="link.url" v-html="link.label" :class="[
                            'px-3 py-1 rounded text-sm',
                            link.active ? 'bg-green0c7634 text-white' : 'text-gray-600 hover:bg-gray-100'
                        ]" />
                        <span v-else v-html="link.label"
                            class="px-3 py-1 rounded text-sm text-gray-400 cursor-not-allowed" />
                    </template>
                </div>
            </div>
        </main>

        <!-- Delete Confirmation Modal -->
        <Teleport to="body">
            <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4"
                style="background-color: rgb(0 0 0 / .5);">
                <div class="bg-black202020 rounded-xl shadow-xl w-full max-w-sm p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Supprimer le produit</h3>
                    <p class="text-gray-300 mb-6">
                        Êtes-vous sûr de vouloir supprimer <strong>{{ productToDelete?.name }}</strong> ? Cette action
                        est
                        irréversible.
                    </p>
                    <div class="flex gap-3">
                        <button type="button" @click="confirmDelete"
                            class="flex-1 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition">
                            Supprimer
                        </button>
                        <button type="button" @click="cancelDelete"
                            class="flex-1 py-2 bg-gray-700 text-white rounded-lg font-medium hover:bg-gray-600 transition">
                            Annuler
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
        <FooterUser />
        <Cookies />
        <ScrollToTop />
    </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import FooterUser from '@/Components/FooterUser.vue'
import Cookies from '@/Components/Cookies.vue'
import ScrollToTop from '@/Components/ScrollToTop.vue'
import HeaderVendor from '@/Components/HeaderVendor.vue'

const props = defineProps({
    products: Object,
})

const activeCount = computed(() =>
    props.products.data.filter(p => p.status === 'active').length
)
const draftCount = computed(() =>
    props.products.data.filter(p => p.status === 'draft').length
)

function formatPrice(amount, currency) {
    if (!amount && amount !== 0) return '—'
    return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: currency ?? 'XOF', maximumFractionDigits: 0 }).format(amount)
}

function statusBadge(status) {
    return {
        draft: 'bg-gray-100 text-gray-700',
        active: 'bg-green-100 text-green-700',
        archived: 'bg-yellow-100 text-yellow-700',
        out_of_stock: 'bg-red-100 text-red-700',
    }[status] ?? 'bg-gray-100 text-gray-700'
}

function statusLabel(status) {
    return {
        draft: 'Brouillon',
        active: 'Actif',
        archived: 'Archivé',
        out_of_stock: 'Rupture',
    }[status] ?? status
}

function deleteProduct(product) {
    if (!confirm(`Supprimer le produit "${product.name}" ?`)) return
    router.delete(route('vendor.products.destroy', product.id))
}

const showDeleteModal = ref(false)
const productToDelete = ref(null)

function openDeleteModal(product) {
  productToDelete.value = product
  showDeleteModal.value = true
}

function confirmDelete() {
  if (productToDelete.value) {
    router.delete(route('vendor.products.destroy', productToDelete.value.id))
    showDeleteModal.value = false
    productToDelete.value = null
  }
}

function cancelDelete() {
  showDeleteModal.value = false
  productToDelete.value = null
}
</script>
