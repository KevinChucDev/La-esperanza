
<script setup lang="ts">
import { formatPrice } from '@/lib/formatPrice'
import type { OrderReceipt } from '@/types/esp'

defineProps<{
    order: OrderReceipt
}>()
</script>

<template>
    <article class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-sm">
        <header class="mb-5 border-b border-dashed pb-5 text-center">
            <img
                src="/images/logo-esp.png"
                alt="La Esperanza"
                class="mx-auto mb-3 h-20 w-20 rounded-full"
            />

            <h2 class="text-xl font-bold text-esp-dark">
                La Esperanza
            </h2>

            <p class="text-sm text-gray-500">
                Comprobante de pedido
            </p>

            <p class="mt-2 font-semibold">
                Pedido #{{ order.number }}
            </p>
        </header>

        <!-- Datos del cliente -->
        <section class="space-y-2 text-sm">
            <p v-if="order.customerName">
                Cliente: {{ order.customerName }}
            </p>

            <p v-if="order.phone">
                Teléfono: {{ order.phone }}
            </p>

            <p>
                Modalidad:
                <span v-if="order.service === 'dine_in'">Comer aquí</span>
                <span v-else-if="order.service === 'pickup'">Ir a buscar</span>
                <span v-else>A domicilio</span>
            </p>

            <p v-if="order.service === 'dine_in' && order.tableNumber">
                Mesa: {{ order.tableNumber }}
            </p>

            <p v-if="order.service === 'delivery' && order.address">
                Dirección: {{ order.address }}
            </p>
        </section>

        <!-- Productos -->
        <section class="my-5 border-y border-dashed py-4">
            <h3 class="mb-3 font-semibold">
                Detalle del pedido
            </h3>

            <ul class="space-y-3">
                <li v-for="item in order.items" :key="item.id">
                    <div class="flex justify-between gap-3 text-sm">
                        <span>
                            {{ item.quantity }} × {{ item.product.name }}
                        </span>

                        <span class="font-medium">
                            {{ formatPrice(item.unitPrice * item.quantity) }}
                        </span>
                    </div>

                    <p class="pl-4 text-xs text-gray-500">
                        {{ item.variant.name }}
                    </p>

                    <p
                        v-for="extra in item.extras"
                        :key="extra.id"
                        class="pl-4 text-xs text-gray-500"
                    >
                        + {{ extra.name }}
                    </p>
                </li>
            </ul>

            <p v-if="order.notes" class="mt-4 text-sm">
                <strong>Notas:</strong> {{ order.notes }}
            </p>
        </section>

        <!-- Totales -->
        <footer class="space-y-2">
            <div class="flex justify-between text-sm">
                <span>Subtotal</span>
                <span>{{ formatPrice(order.subtotal) }}</span>
            </div>

            <div v-if="order.service === 'delivery'" class="flex justify-between text-sm">
                <span>Envío</span>
                <span>{{ formatPrice(order.shippingCost) }}</span>
            </div>

            <div class="flex justify-between border-t pt-3 text-lg font-bold">
                <span>Total</span>

                <span class="text-esp-primary">
                    {{ formatPrice(order.total) }}
                </span>
            </div>

            <p class="pt-4 text-center text-sm text-gray-500">
                ¡Gracias por tu pedido!
            </p>
        </footer>
    </article>
</template>
