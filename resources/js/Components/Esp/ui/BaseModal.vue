
<script setup lang="ts">
import BaseButton from './BaseButton.vue'

defineProps<{
    open: boolean
    title: string
}>()

const emit = defineEmits(['close'])
</script>

<template>
    <Teleport to="body">
        <div
            v-if="open"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @click.self="emit('close')"
        >
            <section
                role="dialog"
                aria-modal="true"
                :aria-label="title"
                class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl"
            >
                <header class="mb-4">
                    <h2 class="text-xl font-bold text-esp-dark">
                        {{ title }}
                    </h2>
                </header>

                <div>
                    <slot />
                </div>

                <footer class="mt-6 flex justify-end">
                    <slot name="footer">
                        <BaseButton variant="outline" @click="emit('close')">
                            Cerrar
                        </BaseButton>
                    </slot>
                </footer>
            </section>
        </div>
    </Teleport>
</template>
