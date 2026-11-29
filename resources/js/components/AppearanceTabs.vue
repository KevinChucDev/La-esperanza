<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance'
import type { Appearance } from '@/types'

const { appearance, updateAppearance } = useAppearance()

const options: { value: Appearance; label: string }[] = [
    { value: 'light', label: 'Claro' },
    { value: 'dark', label: 'Oscuro' },
    { value: 'system', label: 'Sistema' },
]
</script>

<template>
    <div
        class="flex flex-wrap gap-2"
        role="group"
        aria-label="Preferencia de apariencia"
    >
        <button
            v-for="option in options"
            :key="option.value"
            type="button"
            :aria-pressed="appearance === option.value"
            class="rounded-md border px-4 py-2 text-sm font-medium transition-colors"
            :class="
                appearance === option.value
                    ? 'border-primary bg-primary text-primary-foreground'
                    : 'border-border bg-background text-foreground hover:bg-accent'
            "
            @click="updateAppearance(option.value)"
        >
            {{ option.label }}
        </button>
    </div>
</template>
