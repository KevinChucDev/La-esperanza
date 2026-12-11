
<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/esp/AdminLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import BaseInput from '@/components/esp/ui/BaseInput.vue'
import BaseModal from '@/components/esp/ui/BaseModal.vue'

defineOptions({
    layout: AdminLayout,
})

type Variant = {
    id: number
    name: string
    stock: number
}

type Product = {
    id: number
    name: string
    description: string
    category: string
    stock: number
    image: string | null
    variants: Variant[]
}

type Extra = {
    id: number
    name: string
    price: number
    stock: number
}

type StockTarget = {
    name: string
    detail: string
    stock: number
    url: string
}

type InventoryItem = {
    id: string
    name: string
    stock: number
}

const props = defineProps<{
    products: Product[]
    extras: Extra[]
}>()

const search = ref('')
const categoryFilter = ref('all')
const editingItem = ref<StockTarget | null>(null)
const stockModal = ref(false)

const stockForm = useForm({
    stock: 0,
})

const categories: Record<string, string> = {
    burgers: 'Hamburguesas',
    dogs: 'Hot dogs',
    drinks: 'Bebidas',
}

const searchTerm = computed(() => search.value.toLowerCase().trim())

const inventoryItems = computed<InventoryItem[]>(() => [
    ...props.products
        .filter(product => product.category !== 'drinks')
        .map(product => ({
            id: `product-${product.id}`,
            name: product.name,
            stock: product.stock,
        })),

    ...props.products
        .filter(product => product.category === 'drinks')
        .flatMap(product => product.variants.map(variant => ({
            id: `variant-${variant.id}`,
            name: `${product.name} - ${variant.name}`,
            stock: variant.stock,
        }))),

    ...props.extras.map(extra => ({
        id: `extra-${extra.id}`,
        name: extra.name,
        stock: extra.stock,
    })),
])

const lowStock = computed(() =>
    inventoryItems.value.filter(item =>
        item.stock > 0 && item.stock <= 6
    ).length
)

const outOfStock = computed(() =>
    inventoryItems.value.filter(item => item.stock === 0).length
)

const filteredProducts = computed(() =>
    props.products.filter(product => {
        if (product.category === 'drinks') return false

        const matchesSearch = product.name.toLowerCase().includes(searchTerm.value)
        const matchesCategory = categoryFilter.value === 'all'
            || product.category === categoryFilter.value

        return matchesSearch && matchesCategory
    })
)

const filteredDrinks = computed(() =>
    props.products.filter(product => {
        if (product.category !== 'drinks') return false

        const matchesSearch = product.name.toLowerCase().includes(searchTerm.value)
            || product.variants.some(variant =>
                variant.name.toLowerCase().includes(searchTerm.value)
            )

        const matchesCategory = categoryFilter.value === 'all'
            || categoryFilter.value === 'drinks'

        return matchesSearch && matchesCategory
    })
)

const filteredExtras = computed(() =>
    props.extras.filter(extra => {
        const matchesSearch = extra.name.toLowerCase().includes(searchTerm.value)
        const matchesCategory = categoryFilter.value === 'all'
            || categoryFilter.value === 'extras'

        return matchesSearch && matchesCategory
    })
)

function openStockModal(item: StockTarget) {
    editingItem.value = item
    stockForm.clearErrors()
    stockForm.stock = item.stock
    stockModal.value = true
}

function closeStockModal() {
    stockModal.value = false
    editingItem.value = null
    stockForm.clearErrors()
}

function updateStock() {
    if (!editingItem.value) return

    stockForm.put(editingItem.value.url, {
        onSuccess: closeStockModal,
    })
}

function editProduct(product: Product) {
    openStockModal({
        name: product.name,
        detail: categories[product.category] ?? product.category,
        stock: product.stock,
        url: `/admin/existencias/${product.id}`,
    })
}

function editVariant(product: Product, variant: Variant) {
    openStockModal({
        name: product.name,
        detail: `Presentación: ${variant.name}`,
        stock: variant.stock,
        url: `/admin/existencias/presentacion/${variant.id}`,
    })
}

function editExtra(extra: Extra) {
    openStockModal({
        name: extra.name,
        detail: 'Extra',
        stock: extra.stock,
        url: `/admin/existencias/extra/${extra.id}`,
    })
}

function stockStatus(stock: number) {
    if (stock === 0) return 'Agotado'
    if (stock <= 6) return 'Stock bajo'
    return 'Disponible'
}

function stockClasses(stock: number) {
    if (stock === 0) return 'bg-red-50 text-red-600'
    if (stock <= 6) return 'bg-amber-50 text-amber-700'
    return 'bg-green-50 text-green-700'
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
                        Registros de inventario
                    </p>
                    <i class="bi bi-box-seam text-xl text-esp-primary"></i>
                </div>

                <p class="mt-3 text-3xl font-bold text-esp-dark">
                    {{ inventoryItems.length }}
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
                    placeholder="Buscar producto, presentación o extra..."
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
                <option value="extras">Extras</option>
            </select>
        </div>

        <!-- Productos -->
        <section
            v-if="categoryFilter === 'all' || categoryFilter === 'burgers' || categoryFilter === 'dogs'"
            class="overflow-hidden rounded-2xl border border-esp-border bg-white"
        >
            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-esp-dark">
                    Productos
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Existencias de hamburguesas y hot dogs.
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
                            <td class="px-5 py-4 font-semibold text-esp-dark">
                                {{ product.name }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ categories[product.category] }}
                            </td>

                            <td class="px-5 py-4 text-sm font-bold text-esp-dark">
                                {{ product.stock }} unidades
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    :class="stockClasses(product.stock)"
                                >
                                    {{ stockStatus(product.stock) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end">
                                    <button
                                        type="button"
                                        @click="editProduct(product)"
                                        class="flex h-9 items-center gap-2 rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-600 transition hover:border-esp-primary hover:text-esp-primary"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Ajustar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="!filteredProducts.length">
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">
                                No se encontraron productos.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Bebidas -->
        <section
            v-if="categoryFilter === 'all' || categoryFilter === 'drinks'"
            class="overflow-hidden rounded-2xl border border-esp-border bg-white"
        >
            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-esp-dark">
                    Bebidas
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Cada presentación tiene existencias independientes.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left">
                    <thead class="bg-esp-cream text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-4">Bebida</th>
                            <th class="px-5 py-4">Presentación</th>
                            <th class="px-5 py-4">Existencias</th>
                            <th class="px-5 py-4">Estado</th>
                            <th class="px-5 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <template v-for="product in filteredDrinks" :key="product.id">
                            <tr
                                v-for="variant in product.variants"
                                :key="variant.id"
                                class="transition hover:bg-esp-cream/40"
                            >
                                <td class="px-5 py-4 font-semibold text-esp-dark">
                                    {{ product.name }}
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ variant.name }}
                                </td>

                                <td class="px-5 py-4 text-sm font-bold text-esp-dark">
                                    {{ variant.stock }} unidades
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-bold"
                                        :class="stockClasses(variant.stock)"
                                    >
                                        {{ stockStatus(variant.stock) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end">
                                        <button
                                            type="button"
                                            @click="editVariant(product, variant)"
                                            class="flex h-9 items-center gap-2 rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-600 transition hover:border-esp-primary hover:text-esp-primary"
                                        >
                                            <i class="bi bi-pencil"></i>
                                            Ajustar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <tr v-if="!filteredDrinks.length || !filteredDrinks.some(product => product.variants.length)">
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">
                                No se encontraron presentaciones de bebidas.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Extras -->
        <section
            v-if="categoryFilter === 'all' || categoryFilter === 'extras'"
            class="overflow-hidden rounded-2xl border border-esp-border bg-white"
        >
            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-esp-dark">
                    Extras
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Existencias individuales de cada extra.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left">
                    <thead class="bg-esp-cream text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-4">Extra</th>
                            <th class="px-5 py-4">Existencias</th>
                            <th class="px-5 py-4">Estado</th>
                            <th class="px-5 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <tr
                            v-for="extra in filteredExtras"
                            :key="extra.id"
                            class="transition hover:bg-esp-cream/40"
                        >
                            <td class="px-5 py-4 font-semibold text-esp-dark">
                                {{ extra.name }}
                            </td>

                            <td class="px-5 py-4 text-sm font-bold text-esp-dark">
                                {{ extra.stock }} unidades
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    :class="stockClasses(extra.stock)"
                                >
                                    {{ stockStatus(extra.stock) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end">
                                    <button
                                        type="button"
                                        @click="editExtra(extra)"
                                        class="flex h-9 items-center gap-2 rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-600 transition hover:border-esp-primary hover:text-esp-primary"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Ajustar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="!filteredExtras.length">
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-500">
                                No se encontraron extras.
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
        @close="closeStockModal"
    >
        <form @submit.prevent="updateStock" class="space-y-5">
            <div class="rounded-xl bg-esp-cream p-4">
                <p class="text-xs font-medium text-gray-500">
                    Elemento seleccionado
                </p>

                <p class="mt-1 font-bold text-esp-dark">
                    {{ editingItem?.name }}
                </p>

                <p class="mt-1 text-sm text-gray-600">
                    {{ editingItem?.detail }}
                </p>

                <p class="mt-1 text-sm text-gray-600">
                    Existencias actuales: {{ editingItem?.stock }} unidades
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
                Escribe la cantidad total que tienes disponible. Puedes colocar 0 si se agotó.
            </p>

            <footer class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                <BaseButton
                    variant="outline"
                    type="button"
                    @click="closeStockModal"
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
