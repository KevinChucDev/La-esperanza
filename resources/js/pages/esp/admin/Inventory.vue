
<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/esp/AdminLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import BaseInput from '@/components/esp/ui/BaseInput.vue'
import BaseModal from '@/components/esp/ui/BaseModal.vue'
import { formatPrice } from '@/lib/formatPrice'

defineOptions({
    layout: AdminLayout,
})

type Product = {
    id: number
    name: string
    description: string
    category: string
    stock: number
    image: string | null
}

const props = defineProps<{
    products: Product[]
}>()

const search = ref('')
const categoryFilter = ref('all')
const editingProduct = ref<Product | null>(null)
const stockModal = ref(false)

const stockForm = useForm({
    stock: 0,
})

const categories: Record<string, string> = {
    burgers: 'Hamburguesas',
    dogs: 'Hot dogs',
    drinks: 'Bebidas',
}

const lowStock = computed(() =>
    props.products.filter(product => product.stock > 0 && product.stock <= 6).length
)

const outOfStock = computed(() =>
    props.products.filter(product => product.stock === 0).length
)

const filteredProducts = computed(() => {
    return props.products.filter(product => {
        const matchesSearch = product.name
            .toLowerCase()
            .includes(search.value.toLowerCase())

        const matchesCategory = categoryFilter.value === 'all'
            || product.category === categoryFilter.value

        return matchesSearch && matchesCategory
    })
})

function openStockModal(product: Product) {
    editingProduct.value = product
    stockForm.clearErrors()
    stockForm.stock = product.stock
    stockModal.value = true
}

function updateStock() {
    if (!editingProduct.value) return

    stockForm.put(`/admin/existencias/${editingProduct.value.id}`, {
        onSuccess: () => {
            stockModal.value = false
            editingProduct.value = null
        },
    })
}
</script>

<template>
    <Head title="Existencias" />

    <section class="space-y-6">
        <!-- Resumen -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Productos registrados
                    </p>
                    <i class="bi bi-box-seam text-xl text-esp-primary"></i>
                </div>
                <p class="mt-3 text-3xl font-bold text-esp-dark">
                    {{ products.length }}
                </p>
            </article>

            <article class="rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Existencias bajas
                    </p>
                    <i class="bi bi-exclamation-triangle text-xl text-amber-500"></i>
                </div>
                <p class="mt-3 text-3xl font-bold text-amber-600">
                    {{ lowStock }}
                </p>
                <p class="mt-1 text-xs text-gray-400">
                    De 1 a 6 unidades
                </p>
            </article>

            <article class="rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Agotados
                    </p>
                    <i class="bi bi-x-circle text-xl text-red-500"></i>
                </div>
                <p class="mt-3 text-3xl font-bold text-red-600">
                    {{ outOfStock }}
                </p>
            </article>
        </div>

        <!-- Búsqueda y filtros -->
        <div class="flex flex-col gap-3 rounded-2xl border border-esp-border bg-white p-4 sm:flex-row">
            <div class="relative flex-1">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar producto..."
                    class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-sm text-gray-900 placeholder:text-gray-400 outline-none focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                />
            </div>

            <select
                v-model="categoryFilter"
                class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900"
            >
                <option value="all">Todas las categorías</option>
                <option value="burgers">Hamburguesas</option>
                <option value="dogs">Hot dogs</option>
                <option value="drinks">Bebidas</option>
            </select>
        </div>

        <!-- Tabla -->
        <section class="overflow-hidden rounded-2xl border border-esp-border bg-white">
            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-esp-dark">
                    Control de existencias
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Consulta y actualiza las unidades disponibles de cada producto.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left">
                    <thead class="bg-esp-cream text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-4">Producto</th>
                            <th class="px-5 py-4">Categoría</th>
                            <th class="px-5 py-4">Existencias</th>
                            <th class="px-5 py-4">Estado</th>
                            <th class="px-5 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <tr
                            v-for="product in filteredProducts"
                            :key="product.id"
                            class="transition hover:bg-esp-cream/40"
                        >
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img
                                        v-if="product.image"
                                        :src="product.image"
                                        :alt="product.name"
                                        class="h-11 w-11 rounded-xl object-cover"
                                    />

                                    <div
                                        v-else
                                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-esp-cream"
                                    >
                                        <i class="bi bi-image text-xl text-esp-primary"></i>
                                    </div>

                                    <div>
                                        <p class="font-bold text-esp-dark">
                                            {{ product.name }}
                                        </p>
                                        <p class="max-w-xs truncate text-xs text-gray-500">
                                            {{ product.description }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ categories[product.category] ?? product.category }}
                            </td>

                            <td class="px-5 py-4 text-sm font-bold text-esp-dark">
                                {{ product.stock }} unidades
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    :class="product.stock === 0
                                        ? 'bg-red-50 text-red-600'
                                        : product.stock <= 6
                                            ? 'bg-amber-50 text-amber-700'
                                            : 'bg-green-50 text-green-700'"
                                >
                                    {{ product.stock === 0
                                        ? 'Agotado'
                                        : product.stock <= 6
                                            ? 'Stock bajo'
                                            : 'Disponible' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end">
                                    <button
                                        type="button"
                                        @click="openStockModal(product)"
                                        class="flex h-9 items-center gap-2 rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-600 transition hover:border-esp-primary hover:text-esp-primary"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Ajustar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="!filteredProducts.length">
                            <td colspan="5" class="px-5 py-12 text-center">
                                <i class="bi bi-box-seam text-3xl text-gray-300"></i>
                                <p class="mt-2 text-sm text-gray-500">
                                    No se encontraron productos.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </section>

    <!-- Modal para ajustar existencias -->
    <BaseModal
        :open="stockModal"
        title="Ajustar existencias"
        @close="stockModal = false"
    >
        <form @submit.prevent="updateStock" class="space-y-5">
            <div class="rounded-xl bg-esp-cream p-4">
                <p class="text-xs font-medium text-gray-500">
                    Producto seleccionado
                </p>
                <p class="mt-1 font-bold text-esp-dark">
                    {{ editingProduct?.name }}
                </p>
                <p class="mt-1 text-sm text-gray-600">
                    Existencias actuales: {{ editingProduct?.stock }} unidades
                </p>
            </div>

            <BaseInput
                id="inventory-stock"
                v-model="stockForm.stock"
                label="Nueva cantidad disponible"
                type="number"
                required
            />

            <p v-if="stockForm.errors.stock" class="text-xs text-red-600">
                {{ stockForm.errors.stock }}
            </p>

            <p class="text-xs text-gray-500">
                Escribe la cantidad total que tienes disponible. Puedes colocar 0 si el producto se agotó.
            </p>

            <footer class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                <BaseButton
                    variant="outline"
                    type="button"
                    @click="stockModal = false"
                >
                    Cancelar
                </BaseButton>

                <BaseButton type="submit" :disabled="stockForm.processing">
                    {{ stockForm.processing ? 'Guardando...' : 'Guardar cambios' }}
                </BaseButton>
            </footer>
        </form>
    </BaseModal>
</template>
