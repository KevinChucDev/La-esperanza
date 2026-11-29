<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3'
import { espTabs, isActiveTab } from '@/lib/espNav'

const page = usePage()
</script>

<template>
    <nav
        aria-label="Navegación principal"
        class="esp-glass esp-float fixed inset-x-0 bottom-0 z-40 flex h-[78px] items-center justify-around border-t border-esp-border bg-[#fffdf9] pb-1.5 md:hidden"
    >
        <Link
            v-for="tab in espTabs"
            :key="tab.href"
            :href="tab.href"
            :aria-current="isActiveTab(page.url, tab.href) ? 'page' : undefined"
            class="flex min-w-[70px] flex-col items-center gap-1 text-[10px] font-bold"
            :class="isActiveTab(page.url, tab.href) ? 'text-esp-primary-dark' : 'text-[#8b7e75]'"
        >
            <i :class="`bi bi-${tab.icon}`" class="text-[21px]" aria-hidden="true"></i>
            <span>{{ tab.label }}</span>
        </Link>
    </nav>
</template>