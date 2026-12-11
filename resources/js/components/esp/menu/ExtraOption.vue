
<script setup lang="ts">
import { formatPrice } from '@/lib/formatPrice'
import type { Extra } from '@/types/esp'

const props = defineProps<{
    extra: Extra
}>()

const selected = defineModel<boolean>({ default: false })

const isOutOfStock = () => props.extra.stock <= 0
</script>

<template>
    <button
        type="button"
        :disabled="isOutOfStock()"
        :aria-pressed="selected"
        class="esp-glass flex w-full items-center gap-3 rounded-esp-card border p-4 text-left transition disabled:cursor-not-allowed disabled:opacity-50"
        :class="
            selected
                ? 'border-esp-primary bg-esp-soft'
                : 'border-esp-border bg-esp-paper hover:border-esp-primary/50'
        "
        @click="selected = !selected"
    >
        <i
            class="bi text-xl"
            :class="
                isOutOfStock()
                    ? 'bi-x-circle text-red-500'
                    : selected
                        ? 'bi-check-circle-fill text-esp-primary'
                        : 'bi-circle text-esp-muted'
            "
            aria-hidden="true"
        ></i>

        <span class="flex-1">
            <span class="block font-semibold text-esp-dark">
                {{ extra.name }}
            </span>

            <span
                class="text-xs"
                :class="isOutOfStock() ? 'text-red-600' : 'text-green-700'"
            >
                {{ isOutOfStock() ? 'Agotado' : `${extra.stock} disponibles` }}
            </span>
        </span>

        <span class="text-sm font-bold text-esp-primary-dark">
            +{{ formatPrice(extra.price) }}
        </span>
    </button>
</template>
