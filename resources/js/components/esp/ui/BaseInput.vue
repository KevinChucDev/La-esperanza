
<script setup lang="ts">
defineProps<{
    id: string
    label: string
    type?: string
    placeholder?: string
    required?: boolean
}>()

const model = defineModel<string | number>({ default: '' })
</script>

<template>
    <div class="space-y-2">
        <label :for="id" class="block text-sm font-medium text-esp-dark">
            {{ label }}
        </label>

        <input
            :id="id"
            v-model="model"
            :type="type || 'text'"
            :placeholder="placeholder"
            :required="required"
            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-gray-900 placeholder:text-gray-400 outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
        />
    </div>
</template>
