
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
        :disabled="!extra.available"
        :aria-pressed="selected"
        class="flex w-full items-center gap-3 rounded-xl border p-4 text-left transition disabled:cursor-not-allowed disabled:opacity-50"
        :class="selected ? 'border-esp-primary bg-esp-cream' : 'border-gray-200 bg-white'"
        @click="selected = !selected"
    >
        <i
            class="bi text-xl"
            :class="selected ? 'bi-check-circle-fill text-esp-primary' : 'bi-circle text-gray-400'"
            aria-hidden="true"
        ></i>

        <span class="flex-1 font-medium text-esp-dark">
            {{ extra.name }}
        </span>

        <span v-if="extra.available" class="text-sm font-semibold text-esp-dark">
            +{{ formatPrice(extra.price) }}
        </span>

        <span v-else class="text-sm text-gray-500">
            No disponible
        </span>
    </button>
</template>
