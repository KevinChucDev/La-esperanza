import type { Extra, Product } from '@/types/esp'

export const mockExtras: Extra[] = [
    { id: 1, name: 'Queso extra', price: 10 },
    { id: 2, name: 'Cebolla extra', price: 5 },
    { id: 3, name: 'Tocino extra', price: 15 },
    { id: 4, name: 'Aguacate extra', price: 12 },
    { id: 5, name: 'Jalapeños extra', price: 5 }
]

export const mockProducts: Product[] = [
    {
        id: 1, name: 'Hamburguesa clásica', category: 'burgers', price: 65, stock: 24,
        description: 'Carne de res, queso, lechuga y tomate.',
        image: '/images/hamburguesa-clasica.jpg',
        variants: [{ name: 'Normal', delta: 0 }],
        extraIds: [1, 2, 3, 4, 5]
    },
    {
        id: 2, name: 'Hamburguesa doble', category: 'burgers', price: 85, stock: 16,
        description: 'Doble carne de res, doble queso y aderezo de la casa.',
        image: '/images/hambDo.jpg',
        variants: [{ name: 'Normal', delta: 0 }],
        extraIds: [1, 2, 3, 4, 5]
    },
    {
        id: 3, name: 'Hamburguesa de pollo', category: 'burgers', price: 75, stock: 11,
        description: 'Carne de pollo empanizada, lechuga, tomate y mayonesa.',
        image: '/images/hambPo.jpg',
        variants: [{ name: 'Normal', delta: 0 }],
        extraIds: [1, 2, 4, 5]
    },
    {
        id: 4, name: 'Hot dog especial', category: 'dogs', price: 45, stock: 6,
        description: 'Salchicha, aderezos y complementos.',
        image: '/images/hot.jpg',
        variants: [{ name: 'Normal', delta: 0 }],
        extraIds: [1, 2, 3, 4, 5]
    },
    {
        id: 5, name: 'Hot dog clásico', category: 'dogs', price: 30, stock: 30,
        description: 'Hot dog clásico con todos los ingredientes.',
        image: '/images/hotC.jpg',
        variants: [{ name: 'Normal', delta: 0 }],
        extraIds: [1, 2, 3, 4, 5]
    },
    {
        id: 6, name: 'Refresco 600 ml', category: 'drinks', price: 25, stock: 38,
        description: 'Bien frío para acompañar tu pedido.',
        image: '/images/coca600.jpg',
        variants: [{ name: 'Normal', delta: 0 }],
        extraIds: []
    },
    {
        id: 7, name: 'Agua de Jamaica', category: 'drinks', price: 25, stock: 25,
        description: 'Agua de jamaica natural, perfecta para acompañar tu pedido.',
        image: '/images/aguaJa.jpg',
        variants: [{ name: 'Normal', delta: 0 }],
        extraIds: []
    }
]