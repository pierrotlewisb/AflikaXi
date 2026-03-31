<template>
    <div class="appHtml flex-col">
        <LoadingPage />
        <Header />


        <main class="flex-1 max-w-5xl mx-auto w-full px-4 py-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-white">Catégories</h1>
                <button @click="openCreate"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-green0c7634 text-white rounded-lg hover:opacity-90 transition font-medium text-sm">
                    + Nouvelle catégorie
                </button>
            </div>

            <!-- Flash -->
            <div v-if="$page.props.flash?.status" class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg text-sm">
                {{ $page.props.flash.status }}
            </div>

            <!-- Arborescence -->
            <div class="space-y-3">
                <div v-if="categories.length === 0" class="text-center py-12 text-gray-400">
                    Aucune catégorie.
                </div>

                <div v-for="cat in categories" :key="cat.id"
                    class="bg-white rounded-lg shadow-sm border overflow-hidden">
                    <!-- Catégorie root -->
                    <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b">
                        <div>
                            <span class="font-semibold text-gray-800">{{ cat.name }}</span>
                            <span class="ml-2 text-xs text-gray-400 font-mono">{{ cat.slug }}</span>
                            <span :class="cat.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                                class="ml-2 px-1.5 py-0.5 rounded text-xs">
                                {{ cat.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <button @click="openEdit(cat)"
                                class="px-3 py-1 text-xs bg-blue-50 text-blue-700 rounded hover:bg-blue-100 transition">
                                Modifier
                            </button>
                            <button @click="deleteCategory(cat)"
                                class="px-3 py-1 text-xs bg-red-50 text-red-700 rounded hover:bg-red-100 transition">
                                Supprimer
                            </button>
                        </div>
                    </div>

                    <!-- Sous-catégories -->
                    <div v-if="cat.children?.length" class="divide-y divide-gray-50">
                        <div v-for="child in cat.children" :key="child.id"
                            class="flex items-center justify-between px-4 py-2.5 pl-8">
                            <div>
                                <span class="text-gray-400 mr-1">↳</span>
                                <span class="text-sm text-gray-700">{{ child.name }}</span>
                                <span class="ml-2 text-xs text-gray-400 font-mono">{{ child.slug }}</span>
                                <span
                                    :class="child.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                                    class="ml-2 px-1.5 py-0.5 rounded text-xs">
                                    {{ child.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="flex gap-2">
                                <button @click="openEdit(child)"
                                    class="px-2 py-0.5 text-xs bg-blue-50 text-blue-700 rounded hover:bg-blue-100 transition">
                                    Modifier
                                </button>
                                <button @click="deleteCategory(child)"
                                    class="px-2 py-0.5 text-xs bg-red-50 text-red-700 rounded hover:bg-red-100 transition">
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Modal créer/éditer -->
        <Teleport to="body">
            <div v-if="showModal"
                class="fixed inset-0 z-50 flex items-center justify-center bg-opacity-40 p-4" style="background-color: rgb(0 0 0 / .5);">
                <div class="bg-black202020 rounded-xl shadow-xl w-full max-w-md p-6">
                    <h3 class="text-lg font-semibold text-green0c7634 mb-4">
                        {{ editing ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}
                    </h3>

                    <form @submit.prevent="submitCategory" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Nom <span
                                    class="text-red-500">*</span></label>
                            <input v-model="form.name" type="text"
                                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent" />
                            <p v-if="form.errors.name" class="text-xs text-red-500 mt-1">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Catégorie parente</label>
                            <select v-model="form.parent_id"
                                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">— Racine</option>
                                <option v-for="cat in flatCategories" :key="cat.id" :value="cat.id"
                                    :disabled="editing && cat.id === currentId">
                                    {{ cat.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.parent_id" class="text-xs text-red-500 mt-1">{{ form.errors.parent_id
                                }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Description</label>
                            <textarea v-model="form.description" rows="2"
                                class="w-full border rounded-lg px-3 py-2 text-sm resize-none focus:ring-2 focus:ring-green-500 focus:border-transparent"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-whitef1f1f1 mb-1">Ordre d'affichage</label>
                                <input v-model="form.display_order" type="number" min="0"
                                    class="w-full border rounded-lg px-3 py-2 text-sm" />
                            </div>
                            <div class="flex items-end pb-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input v-model="form.is_active" type="checkbox" class="w-4 h-4 accent-green-600" />
                                    <span class="text-sm text-whitef1f1f1">Active</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex gap-2 mt-2">
                            <button type="submit" :disabled="form.processing"
                                class="flex-1 py-2 bg-green0c7634 text-white rounded-lg text-sm font-medium hover:opacity-90 disabled:opacity-50">
                                {{ editing ? 'Enregistrer' : 'Créer' }}
                            </button>
                            <button type="button" @click="closeModal"
                                class="flex-1 py-2 border rounded-lg text-sm text-whitef1f1f1 hover:bg-gray-50">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <Footer />
        <ScrollToTop />
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import Footer from '../Components/Footer.vue';
import ScrollToTop from '@/Components/ScrollToTop.vue';
import Header from '../Components/Header.vue';
import LoadingPage from '@/Components/LoadingPage.vue';

const props = defineProps({
    categories: Array,
})

const showModal = ref(false)
const editing = ref(false)
const currentId = ref(null)

const form = useForm({
    name: '',
    parent_id: '',
    description: '',
    display_order: 0,
    is_active: true,
})

// Liste plate de toutes les catégories (root + children)
const flatCategories = computed(() => {
    const result = []
    for (const cat of props.categories) {
        result.push(cat)
        if (cat.children?.length) result.push(...cat.children)
    }
    return result
})

function openCreate() {
    editing.value = false
    currentId.value = null
    form.reset()
    form.is_active = true
    form.display_order = 0
    showModal.value = true
}

function openEdit(cat) {
    editing.value = true
    currentId.value = cat.id
    form.name = cat.name
    form.parent_id = cat.parent_id ?? ''
    form.description = cat.description ?? ''
    form.display_order = cat.display_order ?? 0
    form.is_active = cat.is_active ?? true
    showModal.value = true
}

function closeModal() {
    showModal.value = false
    form.reset()
}

function submitCategory() {
    if (editing.value) {
        form.patch(route('admin.categories.update', currentId.value), {
            onSuccess: closeModal,
        })
    } else {
        form.post(route('admin.categories.store'), {
            onSuccess: closeModal,
        })
    }
}

function deleteCategory(cat) {
    if (!confirm(`Supprimer la catégorie "${cat.name}" ? Les sous-catégories seront remontées et les produits associés seront sans catégorie.`)) return
    router.delete(route('admin.categories.destroy', cat.id))
}
</script>
