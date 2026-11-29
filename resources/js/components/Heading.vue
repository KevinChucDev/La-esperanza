<script setup lang="ts">
withDefaults(
    defineProps<{
        title: string
        description?: string
        variant?: 'default' | 'small'
    }>(),
    {
        variant: 'default',
    },
)
</script>

<template>
    <header class="space-y-1">
        <h2
            :class="
                variant === 'small'
                    ? 'text-lg font-semibold'
                    : 'text-2xl font-bold'
            "
        >
            {{ title }}
        </h2>
        <p v-if="description" class="text-sm text-muted-foreground">
            {{ description }}
        </p>
    </header>
</template>
