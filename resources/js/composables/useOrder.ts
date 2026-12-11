
import { computed, ref, watch } from 'vue'
import type { Extra, OrderItem, Product, Variant } from '@/types/esp'
import { formatPrice } from '@/lib/formatPrice'

const STORAGE_KEY = 'esp_order_items'
export const MAX_ORDER_ITEM_QUANTITY = 20

function loadInitialItems(): OrderItem[] {
    if (typeof window === 'undefined') return []

    try {
        const raw = window.localStorage.getItem(STORAGE_KEY)
        if (!raw) return []

        const parsed = JSON.parse(raw)
        return Array.isArray(parsed) ? parsed : []
    } catch {
        return []
    }
}

const orderItems = ref<OrderItem[]>(loadInitialItems())

watch(
    orderItems,
    items => {
        if (typeof window === 'undefined') return

        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(items))
        } catch {
            // Ignora errores de almacenamiento.
        }
    },
    { deep: true }
)

export function calculateUnitPrice(
    product: Product,
    variant: Variant,
    extras: Extra[]
): number {
    const extrasTotal = extras.reduce((sum, extra) => sum + extra.price, 0)

    return Math.max(0, product.price + variant.delta + extrasTotal)
}

function createOrderItemId(): string {
    if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
        return crypto.randomUUID()
    }

    return `esp-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`
}

function hasSameConfiguration(
    item: OrderItem,
    product: Product,
    variant: Variant,
    extras: Extra[]
): boolean {
    const currentExtraIds = item.extras.map(extra => extra.id).sort((a, b) => a - b)
    const newExtraIds = extras.map(extra => extra.id).sort((a, b) => a - b)

    return (
        item.product.id === product.id &&
        item.variant.id === variant.id &&
        currentExtraIds.length === newExtraIds.length &&
        currentExtraIds.every((id, index) => id === newExtraIds[index])
    )
}

export function useOrder() {
    const totalUnits = computed(() =>
        orderItems.value.reduce((sum, item) => sum + item.quantity, 0)
    )

    const subtotal = computed(() =>
        orderItems.value.reduce(
            (sum, item) => sum + item.unitPrice * item.quantity,
            0
        )
    )

    const formattedSubtotal = computed(() => formatPrice(subtotal.value))

    function getReservedProductQuantity(
        productId: number,
        excludeIndex?: number
    ): number {
        return orderItems.value.reduce((sum, item, index) => {
            if (excludeIndex !== undefined && index === excludeIndex) return sum

            return item.product.id === productId
                ? sum + item.quantity
                : sum
        }, 0)
    }

    function getReservedVariantQuantity(
        variantId: number,
        excludeIndex?: number
    ): number {
        return orderItems.value.reduce((sum, item, index) => {
            if (excludeIndex !== undefined && index === excludeIndex) return sum

            return item.variant.id === variantId
                ? sum + item.quantity
                : sum
        }, 0)
    }

    function getReservedExtraQuantity(
        extraId: number,
        excludeIndex?: number
    ): number {
        return orderItems.value.reduce((sum, item, index) => {
            if (excludeIndex !== undefined && index === excludeIndex) return sum

            const hasExtra = item.extras.some(extra => extra.id === extraId)

            return hasExtra ? sum + item.quantity : sum
        }, 0)
    }

    function getMaxAllowedQuantity(
        product: Product,
        excludeIndex?: number,
        variant?: Variant,
        extras: Extra[] = []
    ): number {
        let available = MAX_ORDER_ITEM_QUANTITY

        if (product.category === 'drinks') {
            if (!variant) return 0

            available = Math.min(
                available,
                variant.stock - getReservedVariantQuantity(variant.id, excludeIndex)
            )
        } else {
            available = Math.min(
                available,
                product.stock - getReservedProductQuantity(product.id, excludeIndex)
            )
        }

        for (const extra of extras) {
            available = Math.min(
                available,
                extra.stock - getReservedExtraQuantity(extra.id, excludeIndex)
            )
        }

        return Math.max(0, available)
    }

    function addItem(
        product: Product,
        variant: Variant,
        extras: Extra[] = [],
        quantity = 1
    ): boolean {
        const maxAllowed = getMaxAllowedQuantity(
            product,
            undefined,
            variant,
            extras
        )

        if (maxAllowed <= 0) return false

        const safeQuantity = Math.min(Math.max(1, quantity), maxAllowed)

        const existingIndex = orderItems.value.findIndex(item =>
            hasSameConfiguration(item, product, variant, extras)
        )

        const unitPrice = calculateUnitPrice(product, variant, extras)

        if (existingIndex !== -1) {
            const existingItem = orderItems.value[existingIndex]
            const newQuantity = existingItem.quantity + safeQuantity

            if (newQuantity === existingItem.quantity) return false

            existingItem.quantity = newQuantity
            return true
        }

        orderItems.value.push({
            id: createOrderItemId(),
            product,
            variant,
            extras,
            quantity: safeQuantity,
            unitPrice
        })

        return true
    }

    function updateItem(
        index: number,
        product: Product,
        variant: Variant,
        extras: Extra[] = [],
        quantity = 1
    ): boolean {
        if (index < 0 || index >= orderItems.value.length) return false

        const current = orderItems.value[index]

        const maxAllowed = getMaxAllowedQuantity(
            product,
            index,
            variant,
            extras
        )

        if (maxAllowed <= 0) return false

        const safeQuantity = Math.min(Math.max(1, quantity), maxAllowed)

        orderItems.value[index] = {
            id: current.id,
            product,
            variant,
            extras,
            quantity: safeQuantity,
            unitPrice: calculateUnitPrice(product, variant, extras)
        }

        return true
    }

    function removeItem(index: number): void {
        if (index < 0 || index >= orderItems.value.length) return

        orderItems.value.splice(index, 1)
    }

    function clearOrder(): void {
        orderItems.value = []
    }

    return {
        orderItems,
        totalUnits,
        subtotal,
        formattedSubtotal,
        getReservedProductQuantity,
        getReservedVariantQuantity,
        getReservedExtraQuantity,
        getMaxAllowedQuantity,
        addItem,
        updateItem,
        removeItem,
        clearOrder
    }
}
