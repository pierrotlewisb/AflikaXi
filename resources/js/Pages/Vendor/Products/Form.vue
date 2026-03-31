<template>
    <div class="appHtml flex-col">
        <HeaderVendor />

        <main class="flex-1 max-w-4xl mx-auto w-full px-4 py-8">
            <!-- Header -->
            <div class="flex items-center gap-3 mb-6">
                <Link :href="route('vendor.products.index')" class="text-gray-400 hover:text-gray-600">← Retour</Link>
                <h1 class="text-2xl font-bold text-white">
                    {{ product ? 'Modifier le produit' : 'Nouveau produit' }}
                </h1>
            </div>

            <!-- Flash -->
            <div v-if="$page.props.flash?.status" class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg text-sm">
                {{ $page.props.flash.status }}
            </div>

            <!-- Alert: Images & Variantes seulement en édition -->
            <div v-if="!product"
                class="mb-4 p-3 bg-gray-100 text-gray-800 border border-blue-200 rounded-lg text-sm flex items-start gap-2">
                <span class="text-lg">ℹ️</span>
                <div>
                    <strong>Créez d'abord le produit</strong> pour pouvoir ajouter des images et des variantes. Vous
                    pourrez les gérer après avoir enregistré le produit.
                </div>
            </div>
            <form @submit.prevent="submitForm" class="space-y-6">

                <!-- Section 1 : Informations générales -->
                <div class="bg-black202020 rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-green0c7634 mb-4">Informations générales</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Nom du produit <span
                                    class="text-red-500">*</span></label>
                            <input v-model="form.name" type="text"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                            <InputError :message="form.errors.name" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Catégorie <span
                                    class="text-red-500">*</span></label>
                            <select v-model="form.category_id"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">— Aucune catégorie —</option>
                                <template v-for="cat in categoryTree" :key="cat.id">
                                    <option :value="cat.id">{{ cat.indent }}{{ cat.name }}</option>
                                </template>
                            </select>
                            <InputError :message="form.errors.category_id" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Description</label>
                            <textarea v-model="form.description" rows="4"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"></textarea>
                            <InputError :message="form.errors.description" />
                        </div>
                    </div>
                </div>

                <!-- Section 2 : Prix & Stock -->
                <div class="bg-black202020 rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-green0c7634 mb-4">Prix & Stock</h2>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Prix de base <span
                                    class="text-red-500">*</span></label>
                            <input v-model="form.base_price" type="number" min="0" step="0.01"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                            <InputError :message="form.errors.base_price" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Prix promotionnel <span
                                    class="text-gray-400 text-xs">(optionnel)</span></label>
                            <input v-model="form.sale_price" type="number" min="0" step="0.01"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                            <InputError :message="form.errors.sale_price" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Devise <span
                                    class="text-red-500">*</span></label>
                            <select v-model="form.currency"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option v-for="c in currencies" :key="c" :value="c">{{ c }}</option>
                            </select>
                            <InputError :message="form.errors.currency" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Référence (SKU)</label>
                            <input v-model="form.sku" type="text"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                            <InputError :message="form.errors.sku" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Stock <span
                                    class="text-red-500">*</span></label>
                            <input v-model="form.stock_quantity" type="number" min="0"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                            <InputError :message="form.errors.stock_quantity" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Seuil d'alerte stock</label>
                        <input v-model="form.low_stock_threshold" type="number" min="0"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                        <InputError :message="form.errors.low_stock_threshold" />
                    </div>
                </div>

                <!-- Section 3 : Détails -->
                <div class="bg-black202020 rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-green0c7634 mb-4">Détails</h2>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Poids (grammes)</label>
                            <input v-model="form.weight_grams" type="number" min="0"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                            <InputError :message="form.errors.weight_grams" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Pays d'origine <span
                                    class="text-red-500">*</span></label>
                            <select v-model="form.origin_country"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">— Sélectionner —</option>
                                <option v-for="c in countries" :key="c.code" :value="c.code">{{ c.name }}</option>
                            </select>
                            <InputError :message="form.errors.origin_country" />
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input v-model="form.is_handmade" type="checkbox" class="w-4 h-4 accent-green-600" />
                            <span class="text-sm font-medium text-whitef1f1f1">Fait main / artisanal</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Tags</label>
                        <div class="flex flex-wrap gap-2 mb-2">
                            <span v-for="(tag, i) in form.tags" :key="i"
                                class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-50 text-green-700 rounded-full text-sm">
                                {{ tag }}
                                <button type="button" @click="removeTag(i)" class="hover:text-red-500">×</button>
                            </span>
                        </div>
                        <input v-model="tagInput" @keydown.enter.prevent="addTag" type="text"
                            placeholder="Appuyez sur Entrée pour ajouter"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                    </div>
                </div>

                <!-- Section 4 : Statut -->
                <div class="bg-black202020 rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-green0c7634 mb-4">Statut</h2>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Statut du produit <span
                                class="text-red-500">*</span></label>
                        <select v-model="form.status"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="draft">Brouillon</option>
                            <option value="active">Actif</option>
                            <option value="archived">Archivé</option>
                        </select>
                        <InputError :message="form.errors.status" />
                    </div>

                    <button type="submit" :disabled="form.processing"
                        class="w-full py-3 bg-green0c7634 text-white rounded-lg font-medium hover:opacity-90 transition disabled:opacity-50">
                        {{ product ? 'Enregistrer' : 'Créer le produit' }}
                    </button>
                </div>
            </form>

            <!-- Section 5 : Variantes (uniquement en édition) -->
            <div v-if="product" class="mt-6 bg-black202020 rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-green0c7634">Variantes</h2>
                    <button type="button" @click="showVariantModal = true"
                        class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-sm hover:bg-blue-100 transition">
                        + Ajouter une variante
                    </button>
                </div>

                <div v-if="form.variants.length === 0" class="text-gray-400 text-sm py-4 text-center">
                    Aucune variante.
                </div>

                <table v-else class="w-full text-sm rounded-[12px]">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Nom</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">SKU</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Prix</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Stock</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Actif</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y bg-white" >
                        <tr v-for="(v, i) in form.variants" :key="i">
                            <td class="px-3 py-2">{{ v.name }}</td>
                            <td class="px-3 py-2 text-gray-500">{{ v.sku ?? '—' }}</td>
                            <td class="px-3 py-2">{{ v.price_override ?? '—' }}</td>
                            <td class="px-3 py-2">{{ v.stock_quantity }}</td>
                            <td class="px-3 py-2">
                                <span :class="v.is_active ? 'text-green-600' : 'text-gray-400'">{{ v.is_active ? 'Oui' :
                                    'Non'
                                }}</span>
                            </td>
                            <td class="px-3 py-2 text-right">
                                <button type="button" @click="removeVariant(i)"
                                    class="text-red-400 hover:text-red-600 text-xs">Supprimer</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Section 6 : Images (uniquement en édition) -->
            <div v-if="product" class="mt-6 bg-black202020 rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-semibold text-green0c7634 mb-4">Images</h2>

                <!-- Galerie existante -->
                <div v-if="product.images?.length" class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-4">
                    <div v-for="img in product.images" :key="img.id" class="relative group">
                        <img :src="`/storage/${img.url_webp ?? img.url}`" :alt="img.alt_text"
                            class="w-full aspect-square object-cover rounded-lg border" />
                        <span v-if="img.is_cover"
                            class="absolute top-1 left-1 bg-green0c7634 text-white text-xs px-1.5 py-0.5 rounded">
                            Couverture
                        </span>
                        <div
                            class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 rounded-lg transition flex items-end justify-center pb-2 gap-1 opacity-0 group-hover:opacity-100">
                            <button v-if="!img.is_cover" type="button" @click="setCover(img)"
                                class="text-xs bg-white text-gray-800 px-1.5 py-0.5 rounded hover:bg-gray-100">
                                Couverture
                            </button>
                            <button type="button" @click="deleteImage(img)"
                                class="text-xs bg-red-500 text-white px-1.5 py-0.5 rounded hover:bg-red-600">
                                ×
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Upload -->
                <div class="border-2 border-dashed border-gray-200 rounded-lg p-4">
                    <label class="block text-sm font-medium text-whitef1f1f1 mb-2">Ajouter des images</label>
                    <input ref="imageInput" type="file" accept="image/jpeg,image/png,image/webp" multiple
                        @change="uploadImages"
                        class="block w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-green-50 file:text-green-700 hover:file:bg-green-100" />
                    <p class="text-xs text-gray-400 mt-1">JPEG, PNG ou WebP · max 5 Mo par image</p>
                </div>
            </div>
        </main>

        <!-- Modal variante -->
        <Teleport to="body">
            <div v-if="showVariantModal" class="fixed inset-0 z-50 flex items-center justify-center  bg-opacity-40 p-4"
                style="background-color: rgb(0 0 0 / .5);">
                <div class="bg-black202020 rounded-xl shadow-xl w-full max-w-md p-6">
                    <h3 class="text-lg font-semibold text-green0c7634 mb-4">Ajouter une variante</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Nom <span
                                    class="text-red-500">*</span></label>
                            <input v-model="newVariant.name" type="text"
                                class="w-full border rounded-lg px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">SKU</label>
                            <input v-model="newVariant.sku" type="text"
                                class="w-full border rounded-lg px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Prix spécifique</label>
                            <input v-model="newVariant.price_override" type="number" min="0" step="0.01"
                                class="w-full border rounded-lg px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Stock</label>
                            <input v-model="newVariant.stock_quantity" type="number" min="0"
                                class="w-full border rounded-lg px-3 py-2 text-sm" />
                        </div>
                        <div class="flex items-center gap-2">
                            <input v-model="newVariant.is_active" type="checkbox" id="var-active"
                                class="w-4 h-4 accent-green-600" />
                            <label for="var-active" class="text-sm text-whitef1f1f1">Active</label>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-5">
                        <button type="button" @click="addVariant"
                            class="flex-1 py-2 bg-green0c7634 text-white rounded-lg text-sm hover:opacity-90">
                            Ajouter
                        </button>
                        <button type="button" @click="showVariantModal = false"
                            class="flex-1 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">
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
import { Link, useForm, router } from '@inertiajs/vue3'
import HeaderUser from '@/Components/HeaderUser.vue'
import FooterUser from '@/Components/FooterUser.vue'
import Cookies from '@/Components/Cookies.vue'
import ScrollToTop from '@/Components/ScrollToTop.vue'
import InputError from '@/Components/InputError.vue'
import HeaderVendor from '@/Components/HeaderVendor.vue'

const props = defineProps({
    product: Object,
    categories: Array,
})

// ─── Form ─────────────────────────────────────────────────────────────────────

const form = useForm({
    name: props.product?.name ?? '',
    category_id: props.product?.category_id ?? '',
    description: props.product?.description ?? '',
    base_price: props.product?.base_price ?? '',
    sale_price: props.product?.sale_price ?? '',
    currency: props.product?.currency ?? 'XOF',
    stock_quantity: props.product?.stock_quantity ?? 0,
    low_stock_threshold: props.product?.low_stock_threshold ?? 5,
    sku: props.product?.sku ?? '',
    weight_grams: props.product?.weight_grams ?? '',
    is_handmade: props.product?.is_handmade ?? false,
    origin_country: props.product?.origin_country ?? '',
    status: props.product?.status ?? 'draft',
    tags: props.product?.tags ?? [],
    variants: props.product?.variants ?? [],
})

function submitForm() {
    if (props.product) {
        form.patch(route('vendor.products.update', props.product.id))
    } else {
        form.post(route('vendor.products.store'))
    }
}

// ─── Tags ─────────────────────────────────────────────────────────────────────

const tagInput = ref('')

function addTag() {
    const val = tagInput.value.trim()
    if (val && !form.tags.includes(val)) {
        form.tags.push(val)
    }
    tagInput.value = ''
}

function removeTag(i) {
    form.tags.splice(i, 1)
}

// ─── Categories tree ──────────────────────────────────────────────────────────

const categoryTree = computed(() => {
    const roots = props.categories.filter(c => !c.parent_id)
    const children = props.categories.filter(c => c.parent_id)
    const result = []

    for (const root of roots) {
        result.push({ ...root, indent: '' })
        for (const child of children.filter(c => c.parent_id === root.id)) {
            result.push({ ...child, indent: '  ↳ ' })
        }
    }
    return result
})

// ─── Variants ─────────────────────────────────────────────────────────────────

const showVariantModal = ref(false)
const newVariant = ref({
    name: '',
    sku: '',
    price_override: '',
    stock_quantity: 0,
    is_active: true,
})

function addVariant() {
    if (!newVariant.value.name.trim()) return
    form.variants.push({ ...newVariant.value })
    newVariant.value = { name: '', sku: '', price_override: '', stock_quantity: 0, is_active: true }
    showVariantModal.value = false
}

function removeVariant(i) {
    form.variants.splice(i, 1)
}

// ─── Images ───────────────────────────────────────────────────────────────────

const imageInput = ref(null)

async function uploadImages(e) {
    const files = Array.from(e.target.files)
    for (const file of files) {
        const imgForm = useForm({ image: file })
        await new Promise((resolve) => {
            imgForm.post(route('vendor.products.images.store', props.product.id), {
                forceFormData: true,
                onFinish: resolve,
            })
        })
    }
    if (imageInput.value) imageInput.value.value = ''
    router.reload({ only: ['product'] })
}

function setCover(img) {
    router.post(route('vendor.products.images.cover', { product: props.product.id, image: img.id }))
}

function deleteImage(img) {
    if (!confirm('Supprimer cette image ?')) return
    router.delete(route('vendor.products.images.destroy', { product: props.product.id, image: img.id }))
}

// ─── Constants ────────────────────────────────────────────────────────────────

const currencies = ['XOF', 'USD', 'EUR', 'GHS', 'NGN', 'KES', 'MAD', 'DZD', 'TND']

const countries = [
    { code: 'DZ', name: 'Algérie' }, { code: 'AO', name: 'Angola' }, { code: 'BJ', name: 'Bénin' },
    { code: 'BW', name: 'Botswana' }, { code: 'BF', name: 'Burkina Faso' }, { code: 'BI', name: 'Burundi' },
    { code: 'CV', name: 'Cap-Vert' }, { code: 'CM', name: 'Cameroun' }, { code: 'CF', name: 'Centrafrique' },
    { code: 'KM', name: 'Comores' }, { code: 'CG', name: 'Congo' }, { code: 'CD', name: 'Congo RDC' },
    { code: 'CI', name: "Côte d'Ivoire" }, { code: 'DJ', name: 'Djibouti' }, { code: 'EG', name: 'Égypte' },
    { code: 'ER', name: 'Érythrée' }, { code: 'ET', name: 'Éthiopie' }, { code: 'GA', name: 'Gabon' },
    { code: 'GM', name: 'Gambie' }, { code: 'GH', name: 'Ghana' }, { code: 'GN', name: 'Guinée' },
    { code: 'GW', name: 'Guinée-Bissau' }, { code: 'GQ', name: 'Guinée équatoriale' }, { code: 'KE', name: 'Kenya' },
    { code: 'LS', name: 'Lesotho' }, { code: 'LR', name: 'Libéria' }, { code: 'LY', name: 'Libye' },
    { code: 'MG', name: 'Madagascar' }, { code: 'MW', name: 'Malawi' }, { code: 'ML', name: 'Mali' },
    { code: 'MR', name: 'Mauritanie' }, { code: 'MU', name: 'Maurice' }, { code: 'MA', name: 'Maroc' },
    { code: 'MZ', name: 'Mozambique' }, { code: 'NA', name: 'Namibie' }, { code: 'NE', name: 'Niger' },
    { code: 'NG', name: 'Nigéria' }, { code: 'RW', name: 'Rwanda' }, { code: 'ST', name: 'Sao Tomé' },
    { code: 'SN', name: 'Sénégal' }, { code: 'SC', name: 'Seychelles' }, { code: 'SL', name: 'Sierra Leone' },
    { code: 'SO', name: 'Somalie' }, { code: 'ZA', name: 'Afrique du Sud' }, { code: 'SS', name: 'Soudan du Sud' },
    { code: 'SD', name: 'Soudan' }, { code: 'SZ', name: 'Eswatini' }, { code: 'TZ', name: 'Tanzanie' },
    { code: 'TD', name: 'Tchad' }, { code: 'TG', name: 'Togo' }, { code: 'TN', name: 'Tunisie' },
    { code: 'UG', name: 'Ouganda' }, { code: 'ZM', name: 'Zambie' }, { code: 'ZW', name: 'Zimbabwe' },
    { code: 'FR', name: 'France' }, { code: 'CN', name: 'Chine' }, { code: 'US', name: 'États-Unis' },
    { code: 'GB', name: 'Royaume-Uni' }, { code: 'IN', name: 'Inde' },
]
</script>
