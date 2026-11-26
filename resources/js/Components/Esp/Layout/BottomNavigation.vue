
<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
</script>

<template>
    <nav
        aria-label="Navegación principal"
        class="fixed bottom-0 left-0 right-0 z-40 flex justify-around border-t border-orange-100 bg-esp-cream py-3 md:hidden"
    >
        <Link
            href="/"
            :aria-current="page.url === '/' ? 'page' : undefined"
            class="flex min-w-14 flex-col items-center gap-1 text-xs"
            :class="page.url === '/' ? 'text-esp-primary' : 'text-esp-dark/60'"
        >
            <i class="bi bi-house-door text-xl" aria-hidden="true"></i>
            <span>Inicio</span>
        </Link>

        <Link
            href="/menu"
            :aria-current="page.url.startsWith('/menu') ? 'page' : undefined"
            class="flex min-w-14 flex-col items-center gap-1 text-xs"
            :class="page.url.startsWith('/menu') ? 'text-esp-primary' : 'text-esp-dark/60'"
        >
            <i class="bi bi-grid text-xl" aria-hidden="true"></i>
            <span>Menú</span>
        </Link>

        <Link
            href="/pedido"
            :aria-current="page.url.startsWith('/pedido') ? 'page' : undefined"
            class="flex min-w-14 flex-col items-center gap-1 text-xs"
            :class="page.url.startsWith('/pedido') ? 'text-esp-primary' : 'text-esp-dark/60'"
        >
            <i class="bi bi-receipt text-xl" aria-hidden="true"></i>
            <span>Mi pedido</span>
        </Link>

        <Link
            href="/cuenta"
            :aria-current="page.url.startsWith('/cuenta') ? 'page' : undefined"
            class="flex min-w-14 flex-col items-center gap-1 text-xs"
            :class="page.url.startsWith('/cuenta') ? 'text-esp-primary' : 'text-esp-dark/60'"
        >
            <i class="bi bi-person text-xl" aria-hidden="true"></i>
            <span>Cuenta</span>
        </Link>
    </nav>
</template>
