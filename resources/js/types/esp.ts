
export type Category = 'burgers' | 'dogs' | 'drinks'

export type CategoryFilter = Category | 'all'

export interface Variant {
    id: number
    name: string
    delta: number
    stock: number
}

export interface Extra {
    id: number
    name: string
    price: number
    stock: number
}

export interface Product {
    id: number
    name: string
    description: string
    category: Category
    price: number
    stock: number
    image?: string | null
    variants: Variant[]
    extras?: Extra[]
    extraIds: number[]
}

export interface OrderItem {
    id: string
    product: Product
    variant: Variant
    extras: Extra[]
    quantity: number
    unitPrice: number
}

export type ServiceMethod = 'dine_in' | 'pickup' | 'delivery'

export interface OrderReceiptItem {
    id: number
    product: {
        id: number | null
        name: string
    }
    variant: {
        name: string
    }
    extras: Extra[]
    quantity: number
    unitPrice: number
}

export interface OrderReceipt {
    number: string
    customerName: string
    phone?: string | null
    notes?: string | null
    service: ServiceMethod
    tableNumber?: string | null
    address?: string | null
    items: OrderReceiptItem[]
    subtotal: number
    shippingCost: number
    total: number
}
