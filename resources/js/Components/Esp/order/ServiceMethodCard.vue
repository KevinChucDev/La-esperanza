
<script setup lang="ts">
import type { ServiceMethod } from '@/types/esp'

defineProps<{
    method: ServiceMethod
    title: string
    description: string
    icon: string
}>()

const selected = defineModel<ServiceMethod>({ required: true })
</script>

<template>
    <label
        class="flex cursor-pointer items-center gap-3 rounded-xl border p-4 transition"
        :class="selected === method
            ? 'border-esp-primary bg-esp-cream'
            : 'border-gray-200 bg-white'"
    >
        <input
            v-model="selected"
            type="radio"
            name="service-method"
            :value="method"
            class="sr-only"
        />

        <i :class="icon" class="text-2xl text-esp-primary" aria-hidden="true"></i>

        <span class="flex-1">
            <strong class="block text-esp-dark">
                {{ title }}
            </strong>

            <span class="text-sm text-gray-500">
                {{ description }}
            </span>
        </span>

        <i
            class="bi text-xl"
            :class="selected === method
                ? 'bi-check-circle-fill text-esp-primary'
                : 'bi-circle text-gray-300'"
            aria-hidden="true"
        ></i>
    </label>
</template>
