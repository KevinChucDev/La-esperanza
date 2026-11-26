<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/Esp/CustomerLayouts.vue'
import CategoryTabs from '@/Components/Esp/menu/CategoryTabs.vue'
import ProductCard from '@/Components/Esp/menu/ProductCard.vue'
import type { Product } from '@/types/esp'

defineOptions({
    layout: CustomerLayout
})

type Category = 'all' | 'burgers' | 'dogs' | 'drinks'

const params = new URLSearchParams(window.location.search)
const initial = params.get('category')

const selectedCategory = ref<Category>(
    initial === 'burgers' || initial === 'dogs' || initial === 'drinks'
        ? initial
        : 'all'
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
                v-if="selectedCategory === 'all' || selectedCategory === 'burgers'"
                :product="{
                    id: 1,
                    name: 'Hamburguesa clásica',
                    description: 'Carne de res, queso, lechuga y tomate.',
                    price: 65,
                    image: '/images/esp/hamburguesa-clasica.jpg',
                    available: true
                }"
                @select="goToCustomize"
            />

            <ProductCard
                v-if="selectedCategory === 'all' || selectedCategory === 'burgers'"
                :product="{
                    id: 3,
                    name: 'Hamburguesa doble',
                    description: 'Doble carne de res, doble queso y aderezo de la casa.',
                    price: 85,
                    image: null,
                    available: true
                }"
                @select="goToCustomize"
            />

            <ProductCard
                v-if="selectedCategory === 'all' || selectedCategory === 'dogs'"
                :product="{
                    id: 2,
                    name: 'Hot dog especial',
                    description: 'Salchicha, aderezos y complementos.',
                    price: 45,
                    image: '/images/esp/hot-dog-especial.jpg',
                    available: true
                }"
                @select="goToCustomize"
            />

            <ProductCard
                v-if="selectedCategory === 'all' || selectedCategory === 'dogs'"
                :product="{
                    id: 4,
                    name: 'Hot dog con tocino',
                    description: 'Salchicha envuelta en tocino, cebolla y aderezos.',
                    price: 55,
                    image: null,
                    available: true
                }"
                @select="goToCustomize"
            />

            <ProductCard
                v-if="selectedCategory === 'all' || selectedCategory === 'drinks'"
                :product="{
                    id: 5,
                    name: 'Refresco 600 ml',
                    description: 'Bien frío para acompañar tu pedido.',
                    price: 25,
                    image: null,
                    available: true
                }"
                @select="goToCustomize"
            />
        </section>
    </div>
</template>