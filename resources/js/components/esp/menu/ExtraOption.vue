<script setup lang="ts">
import { formatPrice } from '@/lib/formatPrice'
import type { Extra } from '@/types/esp'

defineProps<{
    extra: Extra
}>()

const selected = defineModel<boolean>({ default: false })
</script>

<template>
    <button
        type="button"
        :aria-pressed="selected"
        class="esp-glass flex w-full items-center gap-3 rounded-esp-card border p-4 text-left transition"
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
                selected
                    ? 'bi-check-circle-fill text-esp-primary'
                    : 'bi-circle text-esp-muted'
            "
            aria-hidden="true"
        ></i>

        <span class="flex-1 font-semibold text-esp-dark">
            {{ extra.name }}
        </span>

        <span class="text-sm font-bold text-esp-primary-dark">
            +{{ formatPrice(extra.price) }}
        </span>
    </button>
</template>