
export interface Product {
    id: number
    name: string
    description: string
    price: number
    image?: string | null
    available: boolean
}

export interface Extra {
    id: number
    name: string
    price: number
    available: boolean
}


export interface OrderItem {
    id: string
    product: Product
    extras: Extra[]
    quantity: number
    unitPrice: number
}

export type ServiceMethod = 'dine_in' | 'pickup' | 'delivery'

export interface OrderReceipt {
    number: string
    customerName?: string
    service: ServiceMethod
    tableNumber?: string
    address?: string
    items: OrderItem[]
    subtotal: number
    shippingCost: number
    total: number
}
