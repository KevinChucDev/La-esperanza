
export type Category = 'burgers' | 'dogs' | 'drinks'

export type CategoryFilter = Category | 'all'

export interface Variant {
    name: string
    delta: number
}

export interface Extra {
    id: number
    name: string
    price: number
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

export interface OrderReceipt {
    number: string
    customerName?: string
    phone?: string
    notes?: string
    service: ServiceMethod
    tableNumber?: string
    address?: string
    items: OrderItem[]
    subtotal: number
    shippingCost: number
    total: number
}
