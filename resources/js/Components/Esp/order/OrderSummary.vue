
<script setup lang="ts">
import BaseButton from '../ui/BaseButton.vue'
import { formatPrice } from '@/lib/formatPrice'
import type { OrderItem } from '@/types/esp'

defineProps<{
    items: OrderItem[]
    total: number
}>()

const emit = defineEmits<{
    edit: [id: string]
    remove: [id: string]
    changeQuantity: [id: string, quantity: number]
}>()
</script>

<template>
    <section class="rounded-2xl border border-orange-100 bg-white p-5">
        <header class="mb-4">
            <h2 class="text-xl font-bold text-esp-dark">
                Tu pedido
            </h2>
        </header>

        <p v-if="!items.length" class="text-sm text-gray-500">
            Todavía no has seleccionado productos.
        </p>

        <ul v-else class="divide-y divide-gray-100">
            <li v-for="item in items" :key="item.id" class="space-y-3 py-4">
                <div class="flex justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-esp-dark">
                            {{ item.product.name }}
                        </h3>

                        <p v-for="extra in item.extras" :key="extra.id" class="text-xs text-gray-500">
                            + {{ extra.name }}
                        </p>
                    </div>

                    <span class="font-semibold text-esp-dark">
                        {{ formatPrice(item.unitPrice * item.quantity) }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            :aria-label="`Disminuir cantidad de ${item.product.name}`"
                            :disabled="item.quantity <= 1"
                            class="text-esp-primary disabled:opacity-30"
                            @click="emit('changeQuantity', item.id, item.quantity - 1)"
                        >
                            <i class="bi bi-dash-circle text-xl" aria-hidden="true"></i>
                        </button>

                        <span class="font-medium">{{ item.quantity }}</span>

                        <button
                            type="button"
                            :aria-label="`Aumentar cantidad de ${item.product.name}`"
                            class="text-esp-primary"
                            @click="emit('changeQuantity', item.id, item.quantity + 1)"
                        >
                            <i class="bi bi-plus-circle text-xl" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="flex gap-2">
                        <BaseButton variant="outline" @click="emit('edit', item.id)">
                            Editar
                        </BaseButton>

                        <BaseButton variant="outline" @click="emit('remove', item.id)">
                            Quitar
                        </BaseButton>
                    </div>
                </div>
            </li>
        </ul>

        <footer class="mt-4 flex justify-between border-t pt-4">
            <span class="font-bold">Total</span>
            <span class="text-xl font-bold text-esp-primary">
                {{ formatPrice(total) }}
            </span>
        </footer>
    </section>
</template>
