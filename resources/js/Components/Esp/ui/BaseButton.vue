
<script setup lang="ts">
withDefaults(defineProps<{
    variant?: 'primary' | 'outline'
    type?: 'button' | 'submit'
}>(), {
    variant: 'primary',
    type: 'button'
})
</script>

<template>
    <button
        :type="type"
        class="rounded-xl px-5 py-3 font-semibold transition"
        :class="variant === 'primary'
            ? 'bg-esp-primary text-white hover:opacity-90'
            : 'border border-esp-primary text-esp-primary'"
    >
        <slot />
    </button>
</template>
