
<script setup lang="ts">
import { computed } from 'vue'
import BaseButton from '../ui/BaseButton.vue'
import { formatPrice } from '@/lib/formatPrice'
import type { Product } from '@/types/esp'

const props = defineProps<{
    product: Product
}>()

const emit = defineEmits<{
    select: [product: Product]
}>()

const isOutOfStock = computed(() => props.product.stock <= 0)
</script>

<template>
    <article class="flex gap-3 rounded-2xl border border-orange-100 bg-white p-2.5">
        <div
            class="flex h-[90px] w-[90px] shrink-0 items-center justify-center overflow-hidden rounded-xl bg-esp-cream"
        >
            <img
                v-if="product.image"
                :src="product.image"
                :alt="product.name"
                class="h-full w-full object-cover"
            />

            <i
                v-else
                class="bi bi-image text-3xl text-esp-primary"
                aria-hidden="true"
            ></i>
        </div>

        <div class="flex min-w-0 flex-1 flex-col justify-between py-0.5">
            <header>
                <h3 class="text-sm font-bold leading-tight text-esp-dark">
                    {{ product.name }}
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                    {{ product.description }}
                </p>
            </header>

            <div class="mt-2 flex items-center justify-between gap-2">
                <span class="font-bold text-esp-dark">
                    {{ formatPrice(product.price) }}
                </span>

                <BaseButton
                    :disabled="isOutOfStock"
                    class="shrink-0 disabled:cursor-not-allowed disabled:opacity-50"
                    @click="emit('select', product)"
                >
                    Elegir
                    <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </BaseButton>
            </div>

            <p
                v-if="!isOutOfStock"
                class="mt-1 text-[10px] font-bold text-green-700"
            >
                {{ product.stock }} disponibles
            </p>

            <p v-else class="mt-1 text-[10px] font-bold text-red-600">
                Agotado
            </p>
        </div>
    </article>
</template>
