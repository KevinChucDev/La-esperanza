
<script setup lang="ts">
import BaseButton from '../ui/BaseButton.vue'
import { formatPrice } from '@/lib/formatPrice'
import type { Product } from '@/types/esp'

defineProps<{
    product: Product
}>()

const emit = defineEmits<{
    select: [product: Product]
}>()
</script>

<template>
    <article class="overflow-hidden rounded-2xl border border-orange-100 bg-white">
        <img
            v-if="product.image"
            :src="product.image"
            :alt="product.name"
            class="aspect-[4/3] w-full object-cover"
        />

        <div
            v-else
            class="flex aspect-[4/3] items-center justify-center bg-esp-cream"
        >
            <i class="bi bi-image text-4xl text-esp-primary" aria-hidden="true"></i>
        </div>

        <div class="space-y-3 p-4">
            <header>
                <h3 class="text-lg font-bold text-esp-dark">
                    {{ product.name }}
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    {{ product.description }}
                </p>
            </header>

            <p v-if="!product.available" class="text-sm font-medium text-red-600">
                Agotado
            </p>

            <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-esp-dark">
                    {{ formatPrice(product.price) }}
                </span>

                <BaseButton
                    :disabled="!product.available"
                    class="disabled:cursor-not-allowed disabled:opacity-50"
                    @click="emit('select', product)"
                >
                    <i class="bi bi-sliders me-1" aria-hidden="true"></i>
                    Personalizar
                </BaseButton>
            </div>
        </div>
    </article>
</template>
