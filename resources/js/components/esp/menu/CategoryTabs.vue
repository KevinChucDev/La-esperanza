<script setup lang="ts">
import type { CategoryFilter } from '@/types/esp'

const category = defineModel<CategoryFilter>({ default: 'all' })
</script>

<template>
    <nav aria-label="Categorías de comida" class="flex gap-2 overflow-x-auto py-2">
        <button
            type="button"
            :aria-pressed="category === 'all'"
            class="shrink-0 rounded-full border px-4 py-2 text-sm font-medium"
            :class="category === 'all' ? 'border-esp-primary bg-esp-primary text-white' : 'border-orange-100 bg-white text-esp-dark'"
            @click="category = 'all'"
        >
            <i class="bi bi-grid me-1" aria-hidden="true"></i>
            Todo
        </button>

        <button
            type="button"
            :aria-pressed="category === 'burgers'"
            class="shrink-0 rounded-full border px-4 py-2 text-sm font-medium"
            :class="category === 'burgers' ? 'border-esp-primary bg-esp-primary text-white' : 'border-orange-100 bg-white text-esp-dark'"
            @click="category = 'burgers'"
        >
            <i class="bi bi-egg-fried me-1" aria-hidden="true"></i>
            Hamburguesas
        </button>

        <button
            type="button"
            :aria-pressed="category === 'dogs'"
            class="shrink-0 rounded-full border px-4 py-2 text-sm font-medium"
            :class="category === 'dogs' ? 'border-esp-primary bg-esp-primary text-white' : 'border-orange-100 bg-white text-esp-dark'"
            @click="category = 'dogs'"
        >
            <i class="bi bi-cup-fill me-1" aria-hidden="true"></i>
            Hot dogs
        </button>

        <button
            type="button"
            :aria-pressed="category === 'drinks'"
            class="shrink-0 rounded-full border px-4 py-2 text-sm font-medium"
            :class="category === 'drinks' ? 'border-esp-primary bg-esp-primary text-white' : 'border-orange-100 bg-white text-esp-dark'"
            @click="category = 'drinks'"
        >
            <i class="bi bi-cup-straw me-1" aria-hidden="true"></i>
            Bebidas
        </button>
    </nav>
</template>