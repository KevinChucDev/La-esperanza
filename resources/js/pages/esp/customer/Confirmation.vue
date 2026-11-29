
<script setup lang="ts">
import { onMounted, ref } from 'vue'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import ReceiptTicket from '@/components/esp/order/ReceiptTicket.vue'
import type { OrderReceipt } from '@/types/esp'

defineOptions({
    layout: CustomerLayout
})

const STORAGE_KEY = 'esp_last_confirmed_order'

const confirmedOrder = ref<OrderReceipt | null>(null)

onMounted(() => {
    try {
        const raw = sessionStorage.getItem(STORAGE_KEY)

        if (!raw) {
            return
        }

        const parsed = JSON.parse(raw) as OrderReceipt

        if (
            parsed &&
            parsed.number &&
            Array.isArray(parsed.items) &&
            parsed.items.length > 0
        ) {
            confirmedOrder.value = parsed
        }
    } catch {
        confirmedOrder.value = null
    }
})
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
                <li v-for="step in 4" :key="step" class="h-2 rounded-full bg-esp-primary"></li>
            </ol>
        </nav>

        <!-- Sin pedido -->
        <section
            v-if="!confirmedOrder"
            class="space-y-4 rounded-esp-card border border-esp-border bg-esp-paper p-8 text-center"
        >
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-esp-soft text-esp-primary">
                <i class="bi bi-receipt text-2xl" aria-hidden="true"></i>
            </div>

            <div class="space-y-1">
                <h1 class="text-xl font-extrabold text-esp-dark">
                    No hay un pedido confirmado reciente
                </h1>

                <p class="text-sm text-esp-muted">
                    Si quieres armar una nueva orden, empieza desde el menú.
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-2.5">
                <BaseButton href="/menu">Ir al menú</BaseButton>
                <BaseButton variant="ghost" href="/">Ir al inicio</BaseButton>
            </div>
        </section>

        <!-- Pedido confirmado -->
        <section v-else aria-live="polite" class="space-y-6">
            <header class="space-y-2 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-esp-soft text-esp-primary">
                    <i class="bi bi-check-circle-fill text-3xl" aria-hidden="true"></i>
                </div>

                <p class="text-xs font-extrabold uppercase tracking-wider text-esp-primary-dark">
                    Pedido registrado
                </p>

                <h1 class="text-2xl font-black tracking-tight text-esp-dark">
                    ¡Gracias, {{ confirmedOrder.customerName }}!
                </h1>

                <p class="text-sm text-esp-muted">
                    Tu comprobante está listo.
                </p>
            </header>

            <ReceiptTicket :order="confirmedOrder" />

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
