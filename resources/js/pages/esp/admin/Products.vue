
<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/esp/AdminLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'

import ProductTable from '@/components/esp/admin/products/ProductTable.vue'
import ProductFormModal from '@/components/esp/admin/products/ProductFormModal.vue'
import ExtraTable from '@/components/esp/admin/products/ExtraTable.vue'
import ExtraFormModal from '@/components/esp/admin/products/ExtraFormModal.vue'
import DeleteConfirmModal from '@/components/esp/admin/products/DeleteConfirmModal.vue'

defineOptions({
    layout: AdminLayout,
})

type Variant = {
    id?: number
    name: string
    delta: number
    stock: number
}

type Product = {
    id: number
    name: string
    description: string
    category: string
    price: number
    stock: number
    image: string | null
    variants: Variant[]
    extraIds: number[]
}

type Extra = {
    id: number
    name: string
    price: number
    stock: number
}

const props = defineProps<{
    products: Product[]
    extras: Extra[]
}>()

const activeTab = ref<'products' | 'extras'>('products')
const search = ref('')
const categoryFilter = ref('all')

const productModal = ref(false)
const extraModal = ref(false)

const editingProduct = ref<Product | null>(null)
const editingExtra = ref<Extra | null>(null)

const deletingProduct = ref<Product | null>(null)
const deletingExtra = ref<Extra | null>(null)

const productForm = useForm({
    name: '',
    description: '',
    category: 'burgers',
    price: 0,
    stock: 0,
    image: null as File | null,
    variants: [{ name: 'Normal', delta: 0, stock: 0 }] as Variant[],
    extra_ids: [] as number[],
})

const extraForm = useForm({
    name: '',
    price: 0,
    stock: 0,
})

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

const filteredExtras = computed(() => {
    return props.extras.filter(extra =>
        extra.name.toLowerCase().includes(search.value.toLowerCase())
    )
})

function openCreateProduct() {
    editingProduct.value = null

    productForm.reset()
    productForm.clearErrors()

    productForm.name = ''
    productForm.description = ''
    productForm.category = 'burgers'
    productForm.price = 0
    productForm.stock = 0
    productForm.image = null
    productForm.variants = [
        { name: 'Normal', delta: 0, stock: 0 },
    ]
    productForm.extra_ids = []

    productModal.value = true
}

function openEditProduct(product: Product) {
    editingProduct.value = product
    productForm.clearErrors()

    productForm.name = product.name
    productForm.description = product.description
    productForm.category = product.category
    productForm.price = product.price
    productForm.stock = product.stock
    productForm.image = null

    productForm.variants = product.variants.map(variant => ({
        id: variant.id,
        name: variant.name,
        delta: variant.delta,
        stock: variant.stock ?? 0,
    }))

    productForm.extra_ids = [...product.extraIds]

    productModal.value = true
}

function saveProduct(data: {
    name: string
    description: string
    category: string
    price: number
    stock: number
    image: File | null
    variants: Variant[]
    extra_ids: number[]
}) {
    productForm.name = data.name
    productForm.description = data.description
    productForm.category = data.category
    productForm.price = data.price
    productForm.stock = data.stock
    productForm.image = data.image
    productForm.variants = data.variants
    productForm.extra_ids = data.extra_ids

    productForm.transform(formData => {
        return editingProduct.value
            ? { ...formData, _method: 'PUT' }
            : formData
    })

    const options = {
        forceFormData: true,
        onSuccess: () => {
            productModal.value = false
            editingProduct.value = null
        },
    }

    if (editingProduct.value) {
        productForm.post(
            `/admin/productos/${editingProduct.value.id}`,
            options
        )
    } else {
        productForm.post('/admin/productos', options)
    }
}

function openCreateExtra() {
    editingExtra.value = null

    extraForm.reset()
    extraForm.clearErrors()

    extraForm.name = ''
    extraForm.price = 0
    extraForm.stock = 0

    extraModal.value = true
}

function openEditExtra(extra: Extra) {
    editingExtra.value = extra
    extraForm.clearErrors()

    extraForm.name = extra.name
    extraForm.price = extra.price
    extraForm.stock = extra.stock ?? 0

    extraModal.value = true
}

function saveExtra(data: {
    name: string
    price: number
    stock: number
}) {
    extraForm.name = data.name
    extraForm.price = data.price
    extraForm.stock = data.stock

    const options = {
        onSuccess: () => {
            extraModal.value = false
            editingExtra.value = null
        },
    }

    if (editingExtra.value) {
        extraForm.put(
            `/admin/extras/${editingExtra.value.id}`,
            options
        )
    } else {
        extraForm.post('/admin/extras', options)
    }
}

function deleteProduct() {
    if (!deletingProduct.value) return

    router.delete(
        `/admin/productos/${deletingProduct.value.id}`,
        {
            onSuccess: () => {
                deletingProduct.value = null
            },
        }
    )
}

function deleteExtra() {
    if (!deletingExtra.value) return

    router.delete(
        `/admin/extras/${deletingExtra.value.id}`,
        {
            onSuccess: () => {
                deletingExtra.value = null
            },
        }
    )
}
</script>

<template>
    <Head title="Productos y extras" />

    <section class="space-y-6">
        <!-- Pestañas y acciones -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl border border-esp-border bg-white p-1">
                <button
                    type="button"
                    @click="activeTab = 'products'; search = ''"
                    class="rounded-lg px-4 py-2.5 text-sm font-bold transition"
                    :class="activeTab === 'products'
                        ? 'bg-esp-primary text-white'
                        : 'text-gray-500 hover:bg-esp-cream'"
                >
                    <i class="bi bi-bag me-2"></i>
                    Productos
                    <span class="ms-1">{{ products.length }}</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 'extras'; search = ''"
                    class="rounded-lg px-4 py-2.5 text-sm font-bold transition"
                    :class="activeTab === 'extras'
                        ? 'bg-esp-primary text-white'
                        : 'text-gray-500 hover:bg-esp-cream'"
                >
                    <i class="bi bi-plus-circle me-2"></i>
                    Extras
                    <span class="ms-1">{{ extras.length }}</span>
                </button>
            </div>

            <BaseButton
                v-if="activeTab === 'products'"
                @click="openCreateProduct"
            >
                <i class="bi bi-plus-lg"></i>
                Nuevo producto
            </BaseButton>

            <BaseButton
                v-else
                @click="openCreateExtra"
            >
                <i class="bi bi-plus-lg"></i>
                Nuevo extra
            </BaseButton>
        </div>

        <!-- Búsqueda y filtros -->
        <div class="flex flex-col gap-3 rounded-2xl border border-esp-border bg-white p-4 sm:flex-row">
            <div class="relative flex-1">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar producto o extra..."
                    class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-sm text-gray-900 placeholder:text-gray-400 outline-none focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                />
            </div>

            <select
                v-if="activeTab === 'products'"
                v-model="categoryFilter"
                class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900"
            >
                <option value="all">Todas las categorías</option>
                <option value="burgers">Hamburguesas</option>
                <option value="dogs">Hot dogs</option>
                <option value="drinks">Bebidas</option>
            </select>
        </div>

        <!-- Tabla de productos -->
        <section
            v-if="activeTab === 'products'"
            class="overflow-hidden rounded-2xl border border-esp-border bg-white"
        >
            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-esp-dark">
                    Catálogo de productos
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administra los productos disponibles en el menú.
                </p>
            </div>

            <ProductTable
                :products="filteredProducts"
                @edit="openEditProduct"
                @delete="deletingProduct = $event"
            />
        </section>

        <!-- Tabla de extras -->
        <section
            v-else
            class="overflow-hidden rounded-2xl border border-esp-border bg-white"
        >
            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-esp-dark">
                    Extras disponibles
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administra los ingredientes adicionales y sus precios.
                </p>
            </div>

            <ExtraTable
                :extras="filteredExtras"
                @edit="openEditExtra"
                @delete="deletingExtra = $event"
            />
        </section>
    </section>

    <!-- Formulario de productos -->
    <ProductFormModal
        :open="productModal"
        :product="editingProduct"
        :extras="extras"
        :processing="productForm.processing"
        :errors="productForm.errors"
        @close="productModal = false"
        @save="saveProduct"
    />

    <!-- Formulario de extras -->
    <ExtraFormModal
        :open="extraModal"
        :extra="editingExtra"
        :processing="extraForm.processing"
        :errors="extraForm.errors"
        @close="extraModal = false"
        @save="saveExtra"
    />

    <!-- Confirmar eliminación de producto -->
    <DeleteConfirmModal
        :open="!!deletingProduct"
        title="Eliminar producto"
        message="¿Seguro que deseas eliminar"
        :item-name="deletingProduct?.name ?? ''"
        :processing="false"
        @close="deletingProduct = null"
        @confirm="deleteProduct"
    />

    <!-- Confirmar eliminación de extra -->
    <DeleteConfirmModal
        :open="!!deletingExtra"
        title="Eliminar extra"
        message="¿Seguro que deseas eliminar"
        :item-name="deletingExtra?.name ?? ''"
        :processing="false"
        @close="deletingExtra = null"
        @confirm="deleteExtra"
    />
</template>
