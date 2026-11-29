<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import ExtraOption from '@/components/esp/menu/ExtraOption.vue'
import { mockExtras, mockProducts } from '@/data/mockMenu'
import { calculateUnitPrice, useOrder } from '@/composables/useOrder'
import { formatPrice } from '@/lib/formatPrice'
import type { Extra, Product, Variant } from '@/types/esp'

defineOptions({
    layout: CustomerLayout
})

const props = withDefaults(
    defineProps<{
        products?: Product[]
        extras?: Extra[]
    }>(),
    {
        products: () => mockProducts,
        extras: () => mockExtras
    }
)

const {
    orderItems,
    getMaxAllowedQuantity,
    addItem,
    updateItem
} = useOrder()

const searchParams = new URLSearchParams(window.location.search)
const productIdParam = Number(searchParams.get('product'))
const editIndexParam = searchParams.get('edit')

const editIndex = computed<number | null>(() => {
    if (editIndexParam === null) {
        return null
    }
    const idx = Number(editIndexParam)
    if (!Number.isInteger(idx) || idx < 0 || idx >= orderItems.value.length) {
        return null
    }
    return idx
})

const editingItem = computed(() =>
    editIndex.value !== null ? orderItems.value[editIndex.value] : null
)

const product = computed<Product | undefined>(() => {
    if (editingItem.value) {
        return (
            props.products.find((p) => p.id === editingItem.value?.product.id) ??
            editingItem.value.product
        )
    }
    return props.products.find((p) => p.id === productIdParam)
})

const availableExtras = computed<Extra[]>(() => {
    if (!product.value) {
        return []
    }
    return props.extras.filter((extra) => product.value?.extraIds.includes(extra.id))
})

const maxQuantity = computed<number>(() => {
    if (!product.value) {
        return 0
    }
    return getMaxAllowedQuantity(product.value, editIndex.value ?? undefined)
})

const selectedVariant = ref<Variant>({ name: 'Normal', delta: 0 })
const selectedExtraIds = ref<number[]>([])
const quantity = ref<number>(1)

watch(
    product,
    (currentProduct) => {
        if (!currentProduct) {
            return
        }

        if (editingItem.value) {
            const matchedVariant = currentProduct.variants.find(
                (v) => v.name === editingItem.value?.variant.name
            )
            selectedVariant.value =
                matchedVariant ??
                currentProduct.variants[0] ?? { name: 'Normal', delta: 0 }
            selectedExtraIds.value = editingItem.value.extras.map((e) => e.id)
            const allowed = Math.max(1, maxQuantity.value)
            quantity.value = Math.min(editingItem.value.quantity, allowed)
        } else {
            selectedVariant.value = currentProduct.variants[0] ?? {
                name: 'Normal',
                delta: 0
            }
            selectedExtraIds.value = []
            quantity.value = maxQuantity.value > 0 ? 1 : 0
        }
    },
    { immediate: true }
)

const selectedExtras = computed<Extra[]>(() =>
    availableExtras.value.filter((extra) => selectedExtraIds.value.includes(extra.id))
)

const unitPrice = computed<number>(() => {
    if (!product.value) {
        return 0
    }
    return calculateUnitPrice(product.value, selectedVariant.value, selectedExtras.value)
})

const lineTotal = computed<number>(() => unitPrice.value * quantity.value)

function toggleExtra(extraId: number, checked: boolean) {
    if (checked) {
        if (!selectedExtraIds.value.includes(extraId)) {
            selectedExtraIds.value.push(extraId)
        }
        return
    }
    selectedExtraIds.value = selectedExtraIds.value.filter((id) => id !== extraId)
}

function decreaseQuantity() {
    if (quantity.value > 1) {
        quantity.value -= 1
    }
}

function increaseQuantity() {
    if (quantity.value < maxQuantity.value) {
        quantity.value += 1
    }
}

function confirmSelection() {
    if (!product.value || maxQuantity.value <= 0 || quantity.value < 1) {
        return
    }

    const ok =
        editIndex.value !== null
            ? updateItem(
                  editIndex.value,
                  product.value,
                  selectedVariant.value,
                  selectedExtras.value,
                  quantity.value
              )
            : addItem(
                  product.value,
                  selectedVariant.value,
                  selectedExtras.value,
                  quantity.value
              )

    if (ok) {
        router.visit('/pedido')
    }
}

function categoryIcon(category: Product['category']): string {
    if (category === 'burgers') return 'bi-egg-fried'
    if (category === 'dogs') return 'bi-cup-fill'
    return 'bi-cup-straw'
}
</script>

<template>
    <div class="space-y-6">
        <!-- Barra de progreso del pedido guiado (Paso 2 de 4) -->
        <nav aria-label="Progreso del pedido" class="space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-esp-muted">
                <span>Paso 2 de 4 · Personalizar</span>
                <span class="text-esp-primary-dark">50%</span>
            </div>
            <ol class="grid grid-cols-4 gap-2" aria-hidden="true">
                <li class="h-2 rounded-full bg-esp-primary"></li>
                <li class="h-2 rounded-full bg-esp-primary"></li>
                <li class="h-2 rounded-full bg-esp-border"></li>
                <li class="h-2 rounded-full bg-esp-border"></li>
            </ol>
        </nav>

        <div v-if="!product" class="rounded-esp-card border border-esp-border bg-esp-paper p-6 text-center space-y-4">
            <p class="font-bold text-esp-dark">No encontramos ese producto.</p>
            <BaseButton href="/menu">Volver al menú</BaseButton>
        </div>

        <div v-else class="grid gap-6 md:grid-cols-12 md:items-start">
            <!-- Resumen visual del producto -->
            <section class="rounded-esp-card border border-esp-border bg-esp-paper p-4 md:col-span-5 space-y-4">
                <figure class="overflow-hidden rounded-esp bg-esp-soft">
                    <img
                        v-if="product.image"
                        :src="product.image"
                        :alt="product.name"
                        class="aspect-[4/3] w-full object-cover"
                    />
                    <div
                        v-else
                        class="flex aspect-[4/3] items-center justify-center bg-esp-cream"
                    >
                        <i
                            class="bi text-5xl text-esp-primary"
                            :class="categoryIcon(product.category)"
                            aria-hidden="true"
                        ></i>
                    </div>
                </figure>

                <div class="space-y-1">
                    <h1 class="text-2xl font-black tracking-tight text-esp-dark">
                        {{ product.name }}
                    </h1>
                    <p class="text-sm text-esp-muted">
                        {{ product.description }}
                    </p>
                </div>

                <div class="flex items-center justify-between border-t border-esp-border pt-3 text-sm">
                    <span class="text-esp-muted">Precio unitario</span>
                    <span class="text-base font-extrabold text-esp-dark">
                        {{ formatPrice(unitPrice) }}
                    </span>
                </div>
            </section>

            <!-- Opciones de personalización -->
            <section class="space-y-6 rounded-esp-card border border-esp-border bg-esp-paper p-5 md:col-span-7">
                <!-- Variantes (se ocultan si solo hay 1) -->
                <fieldset v-if="product.variants.length > 1" class="space-y-2.5">
                    <legend class="text-sm font-extrabold uppercase tracking-wider text-esp-dark">
                        Presentación
                    </legend>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <label
                            v-for="variant in product.variants"
                            :key="variant.name"
                            class="flex cursor-pointer items-center justify-between rounded-xl border p-3.5 transition"
                            :class="
                                selectedVariant.name === variant.name
                                    ? 'border-esp-primary bg-esp-soft'
                                    : 'border-esp-border bg-esp-paper'
                            "
                        >
                            <span class="flex items-center gap-2.5 font-semibold text-esp-dark">
                                <input
                                    v-model="selectedVariant"
                                    type="radio"
                                    :value="variant"
                                    class="accent-esp-primary"
                                />
                                {{ variant.name }}
                            </span>
                            <span v-if="variant.delta > 0" class="text-xs font-bold text-esp-primary-dark">
                                +{{ formatPrice(variant.delta) }}
                            </span>
                        </label>
                    </div>
                </fieldset>

                <!-- Extras opcionales -->
                <div v-if="availableExtras.length > 0" class="space-y-2.5">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-esp-dark">
                        Extras opcionales
                    </h2>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <ExtraOption
                            v-for="extra in availableExtras"
                            :key="extra.id"
                            :extra="extra"
                            :model-value="selectedExtraIds.includes(extra.id)"
                            @update:model-value="toggleExtra(extra.id, $event)"
                        />
                    </div>
                </div>

                <!-- Cantidad -->
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-esp-border pt-4">
                    <div class="space-y-0.5">
                        <span class="block text-sm font-extrabold text-esp-dark">Cantidad</span>
                        <span class="block text-xs text-esp-muted">
                            Máximo disponible: {{ maxQuantity }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <BaseButton
                            variant="ghost"
                            size="sm"
                            aria-label="Restar unidad"
                            :disabled="quantity <= 1 || maxQuantity <= 0"
                            @click="decreaseQuantity"
                        >
                            <i class="bi bi-dash-lg" aria-hidden="true"></i>
                        </BaseButton>

                        <span class="min-w-8 text-center text-base font-black text-esp-dark">
                            {{ quantity }}
                        </span>

                        <BaseButton
                            variant="ghost"
                            size="sm"
                            aria-label="Sumar unidad"
                            :disabled="quantity >= maxQuantity || maxQuantity <= 0"
                            @click="increaseQuantity"
                        >
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        </BaseButton>
                    </div>
                </div>

                <!-- Total en vivo y confirmación -->
                <div class="space-y-3 border-t border-esp-border pt-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-esp-muted">Total de esta línea</span>
                        <span class="text-2xl font-black text-esp-dark">
                            {{ formatPrice(lineTotal) }}
                        </span>
                    </div>

                    <p v-if="maxQuantity <= 0" class="text-sm font-semibold text-esp-red">
                        Ya alcanzaste el límite de existencias disponible para este producto.
                    </p>

                    <div class="flex flex-col gap-2.5 sm:flex-row">
                        <BaseButton
                            variant="ghost"
                            href="/menu"
                            class="sm:w-auto"
                        >
                            Volver al menú
                        </BaseButton>

                        <BaseButton
                            block
                            :disabled="maxQuantity <= 0 || quantity < 1"
                            @click="confirmSelection"
                        >
                            {{ editIndex !== null ? 'Guardar cambios' : 'Confirmar selección' }}
                        </BaseButton>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>