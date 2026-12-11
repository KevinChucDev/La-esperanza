
<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3'

const page = usePage()

const navigation = [
    { label: 'Resumen', href: '/admin', icon: 'bi-speedometer2' },
    { label: 'Productos y extras', href: '/admin/productos', icon: 'bi-bag' },
    { label: 'Existencias', href: '/admin/existencias', icon: 'bi-boxes' },
    { label: 'Ventas', href: '/admin/ventas', icon: 'bi-receipt' },
    { label: 'Reportes', href: '/admin/reportes', icon: 'bi-graph-up' },
]

const isActive = (href: string) => {
    return href === '/admin'
        ? page.url === '/admin'
        : page.url.startsWith(href)
}

const logout = () => router.post('/logout')
</script>

<template>
    <aside class="w-full bg-[#241a17] text-[#d1c3bc] lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:flex lg:w-[245px] lg:flex-col">
        <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
            <img
                src="/images/logo-esp.png"
                alt="La Esperanza"
                class="h-11 w-11 rounded-xl object-contain"
            />

            <div>
                <p class="text-base font-extrabold text-white">La Esperanza</p>
                <p class="text-xs text-[#a9978e]">Panel administrativo</p>
            </div>
        </div>

        <nav
            aria-label="Navegación administrativa"
            class="flex gap-2 overflow-x-auto px-3 py-4 lg:flex-1 lg:flex-col lg:overflow-x-visible"
        >
            <Link
                v-for="item in navigation"
                :key="item.href"
                :href="item.href"
                class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition"
                :class="isActive(item.href)
                    ? 'bg-[#493329] text-white'
                    : 'text-[#d1c3bc] hover:bg-white/5 hover:text-white'"
            >
                <i
                    :class="['bi', item.icon]"
                    class="text-lg"
                    aria-hidden="true"
                ></i>

                <span>{{ item.label }}</span>
            </Link>

            <Link
                href="/"
                class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#d1c3bc] transition hover:bg-white/5 hover:text-white"
            >
                <i class="bi bi-shop text-lg" aria-hidden="true"></i>
                <span>Ver página del negocio</span>
            </Link>
        </nav>

        <div class="border-t border-white/10 p-3">
            <button
                type="button"
                @click="logout"
                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#d1c3bc] transition hover:bg-red-500/10 hover:text-red-300"
            >
                <i class="bi bi-box-arrow-right text-lg" aria-hidden="true"></i>
                Salir del panel
            </button>
        </div>
    </aside>
</template>
