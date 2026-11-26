
export const formatPrice = (price: number) =>
    price.toLocaleString('es-MX', {
        style: 'currency',
        currency: 'MXN'
    })
