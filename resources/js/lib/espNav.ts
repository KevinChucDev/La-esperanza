export const espTabs = [
    { href: '/', icon: 'house-door', label: 'Inicio' },
    { href: '/menu', icon: 'grid', label: 'Menú' },
    { href: '/pedido', icon: 'receipt', label: 'Mi pedido' },
    { href: '/cuenta', icon: 'person', label: 'Cuenta' }
]

export const isActiveTab = (url: string, href: string) =>
    href === '/' ? url === '/' : url.startsWith(href)