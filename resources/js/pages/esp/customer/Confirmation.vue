
<script setup lang="ts">
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import ReceiptTicket from '@/components/esp/order/ReceiptTicket.vue'
import type { OrderReceipt } from '@/types/esp'

defineOptions({
    layout: CustomerLayout
})

defineProps<{
    order: OrderReceipt
}>()
</script>

<template>
    <div class="space-y-6">
        <!-- Progreso completado -->
        <nav aria-label="Progreso del pedido" class="space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-esp-muted">
                <span>Pedido confirmado</span>
                <span class="text-esp-primary-dark">Listo</span>
            </div>

            <ol class="grid grid-cols-4 gap-2" aria-hidden="true">
                <li
                    v-for="step in 4"
                    :key="step"
                    class="h-2 rounded-full bg-esp-primary"
                ></li>
            </ol>
        </nav>

        <!-- Pedido confirmado -->
        <section aria-live="polite" class="space-y-6">
            <header class="space-y-2 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-esp-soft text-esp-primary">
                    <i class="bi bi-check-circle-fill text-3xl" aria-hidden="true"></i>
                </div>

                <p class="text-xs font-extrabold uppercase tracking-wider text-esp-primary-dark">
                    Pedido registrado
                </p>

                <h1 class="text-2xl font-black tracking-tight text-esp-dark">
                    ¡Gracias, {{ order.customerName }}!
                </h1>

                <p class="text-sm text-esp-muted">
                    Tu comprobante está listo.
                </p>
            </header>

            <ReceiptTicket :order="order" />

            <div class="flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                <BaseButton href="/menu">
                    Hacer otro pedido
                </BaseButton>

                <BaseButton variant="ghost" href="/">
                    Volver al inicio
                </BaseButton>
            </div>
        </section>
    </div>
</template>
