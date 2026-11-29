
<script setup lang="ts">
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'
import CategoryTabs from '@/components/esp/menu/CategoryTabs.vue'
import ProductCard from '@/components/esp/menu/ProductCard.vue'
import type { CategoryFilter, Product } from '@/types/esp'

defineOptions({
    layout: CustomerLayout
})

const props = defineProps<{
    products: Product[]
}>()

const params = new URLSearchParams(window.location.search)
const initial = params.get('category')

const selectedCategory = ref<CategoryFilter>(
    initial === 'burgers' || initial === 'dogs' || initial === 'drinks'
        ? initial
        : 'all'
)

const filteredProducts = computed(() =>
    selectedCategory.value === 'all'
        ? props.products
        : props.products.filter(product => product.category === selectedCategory.value)
)

function goToCustomize(product: Product) {
    router.visit(`/customize?product=${product.id}`)
}
</script>

<template>
    <div class="space-y-6">
        <header class="space-y-1">
            <h1 class="text-2xl font-bold text-esp-dark md:text-3xl">
                Nuestro menú
            </h1>

            <p class="text-sm text-gray-500">
                Elige tu producto y personalízalo a tu gusto.
            </p>
        </header>

        <CategoryTabs v-model="selectedCategory" />

        <section
            aria-label="Lista de productos"
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
        >
            <ProductCard
                v-for="product in filteredProducts"
                :key="product.id"
                :product="product"
                @select="goToCustomize"
            />

            <p
                v-if="!filteredProducts.length"
                class="col-span-full py-10 text-center text-sm text-gray-500"
            >
                No hay productos disponibles en esta categoría.
            </p>
        </section>
    </div>
</template>
