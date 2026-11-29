<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3'
import { useGlass } from '@/composables/useGlass'
import { espTabs, isActiveTab } from '@/lib/espNav'

const page = usePage()
const { glass, toggle } = useGlass()
</script>

<template>
    <header class="esp-glass sticky top-0 z-40 border-b border-esp-border bg-esp-cream/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 md:px-6">
            <Link
                href="/"
                class="flex items-center gap-2.5 text-[17px] font-black tracking-tight text-esp-dark"
            >
                <img
                    src="/images/logo-esp.png"
                    alt=""
                    class="size-[42px] rounded-full bg-esp-cream object-contain shadow-sm"
                />
                La Esperanza
            </Link>

            <nav aria-label="Navegación principal" class="hidden items-center gap-1 md:flex">
                <Link
                    v-for="tab in espTabs"
                    :key="tab.href"
                    :href="tab.href"
                    :aria-current="isActiveTab(page.url, tab.href) ? 'page' : undefined"
                    class="flex items-center gap-2 rounded-full px-4 py-2 text-sm font-bold transition"
                    :class="isActiveTab(page.url, tab.href)
                        ? 'bg-esp-soft text-esp-primary-dark'
                        : 'text-esp-muted hover:text-esp-dark'"
                >
                    <i :class="`bi bi-${tab.icon}`" aria-hidden="true"></i>
                    {{ tab.label }}
                </Link>
            </nav>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    aria-label="Estilo Liquid Glass"
                    :aria-pressed="glass"
                    class="flex items-center gap-1.5 rounded-full border px-3 py-2 text-xs font-extrabold transition"
                    :class="glass
                        ? 'border-esp-primary bg-esp-primary text-white'
                        : 'border-esp-border bg-esp-paper text-esp-dark'"
                    @click="toggle"
                >
                    <i class="bi bi-droplet-half" aria-hidden="true"></i>
                    <span class="hidden sm:inline">Liquid Glass</span>
                </button>

                <Link
                    href="/cuenta"
                    aria-label="Mi cuenta"
                    class="grid size-10 place-items-center rounded-full border border-orange-100 bg-esp-paper text-esp-dark md:hidden"
                >
                    <i class="bi bi-person" aria-hidden="true"></i>
                </Link>
            </div>
        </div>
    </header>
</template>