
<script setup lang="ts">
defineProps<{
    title: string
    description: string
}>()
</script>

<template>
    <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-esp-primary-dark">
                Gestión del negocio
            </p>

            <h1 class="text-2xl font-extrabold tracking-tight text-esp-dark sm:text-3xl">
                {{ title }}
            </h1>

            <p class="mt-2 max-w-2xl text-sm text-gray-500">
                {{ description }}
            </p>
        </div>

       
    </header>
</template>
