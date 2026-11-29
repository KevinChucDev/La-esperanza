
<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

withDefaults(defineProps<{
    variant?: 'primary' | 'dark' | 'ghost' | 'outline'
    size?: 'md' | 'sm'
    href?: string
    block?: boolean
    type?: 'button' | 'submit'
}>(), {
    variant: 'primary',
    size: 'md',
    type: 'button'
})

const variants = {
    primary: 'bg-esp-primary text-white shadow-md shadow-orange-500/20 hover:bg-esp-primary-dark',
    dark: 'bg-esp-dark text-white hover:opacity-90',
    ghost: 'border border-esp-border bg-esp-paper text-esp-dark hover:bg-esp-soft',
    outline: 'border border-esp-border bg-white text-esp-dark hover:border-esp-primary hover:text-esp-primary-dark'
}

const sizes = {
    md: 'rounded-esp-btn px-5 py-3.5 text-sm',
    sm: 'rounded-xl px-3 py-2.5 text-xs'
}
</script>

<template>
    <component
        :is="href ? Link : 'button'"
        v-bind="href ? { href } : { type }"
        class="inline-flex items-center justify-center gap-2 font-extrabold leading-tight transition disabled:cursor-not-allowed disabled:opacity-40"
        :class="[variants[variant], sizes[size], block && 'w-full']"
    >
        <slot />
    </component>
</template>
