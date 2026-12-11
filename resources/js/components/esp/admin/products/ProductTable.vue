
<script setup lang="ts">
import { formatPrice } from '@/lib/formatPrice'

type Product = {
    id: number
    name: string
    description: string
    category: string
    price: number
    stock: number
    image: string | null
    variants: {
        id?: number
        name: string
        delta: number
        stock: number
    }[]
    extraIds: number[]
}

defineProps<{
    products: Product[]
}>()

const emit = defineEmits<{
    edit: [product: Product]
    delete: [product: Product]
}>()

const categories: Record<string, string> = {
    burgers: 'Hamburguesas',
    dogs: 'Hot dogs',
    drinks: 'Bebidas',
}
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead class="bg-esp-cream text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-5 py-4">Producto</th>
                    <th class="px-5 py-4">Categoría</th>
                    <th class="px-5 py-4">Precio</th>
                    <th class="px-5 py-4">Existencias</th>
                    <th class="px-5 py-4 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                <tr
                    v-for="product in products"
                    :key="product.id"
                    class="transition hover:bg-esp-cream/40"
                >
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <img
                                v-if="product.image"
                                :src="product.image"
                                :alt="product.name"
                                class="h-12 w-12 rounded-xl object-cover"
                            />

                            <div
                                v-else
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-esp-cream"
                            >
                                <i class="bi bi-image text-xl text-esp-primary"></i>
                            </div>

                            <div class="min-w-0">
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
                        {{ formatPrice(product.price) }}
                    </td>

                    <td class="px-5 py-4">
                        <template v-if="product.category === 'drinks'">
                            <div class="space-y-1">
                                <p
                                    v-for="variant in product.variants"
                                    :key="variant.id ?? variant.name"
                                    class="text-xs"
                                    :class="variant.stock <= 6
                                        ? 'font-semibold text-red-600'
                                        : 'text-gray-600'"
                                >
                                    {{ variant.name }}: {{ variant.stock }} unidades
                                </p>
                            </div>
                        </template>

                        <span
                            v-else
                            class="rounded-full px-3 py-1 text-xs font-bold"
                            :class="product.stock <= 6
                                ? 'bg-red-50 text-red-600'
                                : 'bg-green-50 text-green-700'"
                        >
                            {{ product.stock }} unidades
                        </span>
                    </td>

                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-2">
                            <button
                                type="button"
                                @click="emit('edit', product)"
                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-esp-primary hover:text-esp-primary"
                                aria-label="Editar producto"
                            >
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button
                                type="button"
                                @click="emit('delete', product)"
                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                                aria-label="Eliminar producto"
                            >
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <tr v-if="!products.length">
                    <td colspan="5" class="px-5 py-12 text-center">
                        <i class="bi bi-bag-x text-3xl text-gray-300"></i>
                        <p class="mt-2 text-sm text-gray-500">
                            No se encontraron productos.
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
