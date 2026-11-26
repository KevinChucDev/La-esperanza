
<script setup lang="ts">
defineProps<{
    title: string
    value: string | number
    icon: string
    description?: string
}>()
</script>

<template>
    <article class="rounded-2xl border border-orange-100 bg-white p-5">
        <header class="flex items-center justify-between gap-3">
            <h3 class="text-sm font-medium text-gray-500">
                {{ title }}
            </h3>

            <i :class="icon" class="text-xl text-esp-primary" aria-hidden="true"></i>
        </header>

        <p class="mt-3 text-3xl font-bold text-esp-dark">
            {{ value }}
        </p>

        <p v-if="description" class="mt-1 text-xs text-gray-500">
            {{ description }}
        </p>
    </article>
</template>
