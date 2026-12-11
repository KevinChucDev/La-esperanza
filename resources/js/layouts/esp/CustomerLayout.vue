
<script setup lang="ts">
import AppHeader from '@/components/esp/layout/AppHeader.vue'
import BottomNavigation from '@/components/esp/layout/BottomNavigation.vue'
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()

const isAdmin = computed(() => {
    const props = page.props as {
        auth?: {
            user?: {
                role?: string
            } | null
        }
    }

    return props.auth?.user?.role === 'admin'
})
</script>

<template>
    <div class="esp-page relative min-h-screen bg-esp-cream text-esp-dark">
        <div class="esp-orbs" aria-hidden="true">
            <span class="orb-a"></span>
            <span class="orb-b"></span>
            <span class="orb-c"></span>
        </div>

        <div class="relative z-10">
            <div
                v-if="isAdmin"
                class="flex flex-wrap items-center justify-between gap-3 bg-esp-dark px-4 py-3 text-white sm:px-6"
            >
                <div class="flex items-center gap-2 text-sm">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>

                    <span>
                        Estás visualizando La Esperanza como administrador
                    </span>
                </div>

                <Link
                    href="/admin"
                    class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-sm font-semibold transition hover:bg-white/20"
                >
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Regresar al panel
                </Link>
            </div>

            <AppHeader />

            <main class="mx-auto w-full max-w-6xl px-4 pb-32 pt-6 md:px-6 md:pb-14 md:pt-10">
                <slot />
            </main>

            <BottomNavigation />
        </div>
    </div>
</template>
