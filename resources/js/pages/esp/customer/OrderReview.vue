<script setup lang="ts">
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import { useOrder } from '@/composables/useOrder'
import { formatPrice } from '@/lib/formatPrice'
import type { OrderItem, Product } from '@/types/esp'

defineOptions({
    layout: CustomerLayout
})

const {
    orderItems,
    totalUnits,
    subtotal,
    formattedSubtotal,
    getMaxAllowedQuantity,
    updateItem,
    removeItem,
    clearOrder
} = useOrder()

const hasItems = computed(() => orderItems.value.length > 0)

function editLine(index: number, item: OrderItem) {
    router.visit(`/customize?product=${item.product.id}&edit=${index}`)
}

function changeLineQuantity(index: number, item: OrderItem, delta: number) {
    const maxAllowed = getMaxAllowedQuantity(item.product, index)
    const nextQuantity = item.quantity + delta

    if (nextQuantity < 1 || nextQuantity > maxAllowed) {
        return
    }

    updateItem(index, item.product, item.variant, item.extras, nextQuantity)
}

function categoryIcon(category: Product['category']): string {
    if (category === 'burgers') return 'bi-egg-fried'
    if (category === 'dogs') return 'bi-cup-fill'
    return 'bi-cup-straw'
}
</script>

<template>
    <div class="space-y-6">
        <!-- Barra de progreso del pedido guiado (Paso 3 de 4) -->
        <nav aria-label="Progreso del pedido" class="space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-esp-muted">
                <span>Paso 3 de 4 · Revisar pedido</span>
                <span class="text-esp-primary-dark">75%</span>
            </div>
            <ol class="grid grid-cols-4 gap-2" aria-hidden="true">
                <li class="h-2 rounded-full bg-esp-primary"></li>
                <li class="h-2 rounded-full bg-esp-primary"></li>
                <li class="h-2 rounded-full bg-esp-primary"></li>
                <li class="h-2 rounded-full bg-esp-border"></li>
            </ol>
        </nav>

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-esp-dark sm:text-3xl">
                    Revisa tu pedido
                </h1>
                <p class="text-sm text-esp-muted">
                    Confirma tus personalizaciones y cantidades antes de continuar.
                </p>
            </div>

            <BaseButton
                v-if="hasItems"
                variant="ghost"
                size="sm"
                @click="clearOrder"
            >
                <i class="bi bi-trash3" aria-hidden="true"></i>
                Vaciar pedido
            </BaseButton>
        </div>

        <!-- Estado vacío -->
        <section
            v-if="!hasItems"
            class="rounded-esp-card border border-esp-border bg-esp-paper p-8 text-center space-y-4"
        >
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-esp-soft text-esp-primary">
                <i class="bi bi-bag-x text-2xl" aria-hidden="true"></i>
            </div>
            <div class="space-y-1">
                <h2 class="text-lg font-extrabold text-esp-dark">
                    Aún no agregas productos
                </h2>
                <p class="text-sm text-esp-muted">
                    Explora el menú y personaliza tu hamburguesa, hot dog o bebida.
                </p>
            </div>
            <BaseButton href="/menu">
                Ir al menú
            </BaseButton>
        </section>

        <!-- Lista de líneas y resumen -->
        <div v-else class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <section aria-label="Productos en tu pedido" class="space-y-4 lg:col-span-7">
                <article
                    v-for="(item, index) in orderItems"
                    :key="item.id"
                    class="rounded-esp-card border border-esp-border bg-esp-paper p-4 transition"
                >
                    <div class="flex gap-4">
                        <figure class="h-20 w-24 shrink-0 overflow-hidden rounded-esp bg-esp-soft">
                            <img
                                v-if="item.product.image"
                                :src="item.product.image"
                                :alt="item.product.name"
                                class="h-full w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-esp-cream"
                            >
                                <i
                                    class="bi text-2xl text-esp-primary"
                                    :class="categoryIcon(item.product.category)"
                                    aria-hidden="true"
                                ></i>
                            </div>
                        </figure>

                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="font-extrabold text-esp-dark">
                                    {{ item.product.name }}
                                </h2>
                                <span class="shrink-0 font-black text-esp-dark">
                                    {{ formatPrice(item.unitPrice * item.quantity) }}
                                </span>
                            </div>

                            <p class="text-xs font-semibold text-esp-muted">
                                Presentación: {{ item.variant.name }}
                                <span v-if="item.variant.delta > 0">
                                    (+{{ formatPrice(item.variant.delta) }})
                                </span>
                            </p>

                            <ul
                                v-if="item.extras.length > 0"
                                class="flex flex-wrap gap-1.5 pt-1"
                            >
                                <li
                                    v-for="extra in item.extras"
                                    :key="extra.id"
                                    class="rounded-full bg-esp-soft px-2.5 py-0.5 text-xs font-semibold text-esp-primary-dark"
                                >
                                    + {{ extra.name }} ({{ formatPrice(extra.price) }})
                                </li>
                            </ul>

                            <p class="text-xs text-esp-muted pt-0.5">
                                Unitario: {{ formatPrice(item.unitPrice) }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-esp-border pt-3">
                        <div class="flex items-center gap-2">
                            <BaseButton
                                variant="ghost"
                                size="sm"
                                :aria-label="`Disminuir cantidad de ${item.product.name}`"
                                :disabled="item.quantity <= 1"
                                @click="changeLineQuantity(index, item, -1)"
                            >
                                <i class="bi bi-dash-lg" aria-hidden="true"></i>
                            </BaseButton>

                            <span class="min-w-7 text-center text-sm font-black text-esp-dark">
                                {{ item.quantity }}
                            </span>

                            <BaseButton
                                variant="ghost"
                                size="sm"
                                :aria-label="`Aumentar cantidad de ${item.product.name}`"
                                :disabled="item.quantity >= getMaxAllowedQuantity(item.product, index)"
                                @click="changeLineQuantity(index, item, 1)"
                            >
                                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            </BaseButton>
                        </div>

                        <div class="flex items-center gap-2">
                            <BaseButton
                                variant="ghost"
                                size="sm"
                                @click="editLine(index, item)"
                            >
                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                Editar
                            </BaseButton>

                            <BaseButton
                                variant="ghost"
                                size="sm"
                                @click="removeItem(index)"
                            >
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                                Quitar
                            </BaseButton>
                        </div>
                    </div>
                </article>
            </section>

            <!-- Resumen del pedido -->
            <aside
                aria-label="Resumen del pedido"
                class="rounded-esp-card border border-esp-border bg-esp-paper p-5 space-y-4 lg:col-span-5"
            >
                <h2 class="text-lg font-extrabold text-esp-dark">
                    Resumen
                </h2>

                <dl class="space-y-2 text-sm">
                    <div class="flex items-center justify-between text-esp-muted">
                        <dt>Artículos</dt>
                        <dd class="font-bold text-esp-dark">{{ totalUnits }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-esp-border pt-3 text-base">
                        <dt class="font-bold text-esp-dark">Subtotal</dt>
                        <dd class="text-xl font-black text-esp-dark">{{ formattedSubtotal }}</dd>
                    </div>
                </dl>

                <div class="space-y-2.5 pt-2">
                    <BaseButton block href="/checkout">
                        Continuar a confirmación
                    </BaseButton>

                    <BaseButton block variant="ghost" href="/menu">
                        Agregar más productos
                    </BaseButton>
                </div>

                <span class="sr-only">{{ formatPrice(subtotal) }}</span>
            </aside>
        </div>
    </div>
</template>