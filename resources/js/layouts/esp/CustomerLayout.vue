<script setup lang="ts">
import AppHeader from '@/components/esp/layout/AppHeader.vue'
import BottomNavigation from '@/components/esp/layout/BottomNavigation.vue'
</script>

<template>
    <div class="esp-page relative min-h-screen bg-esp-cream text-esp-dark">
        <div class="esp-orbs" aria-hidden="true">
            <span class="orb-a"></span>
            <span class="orb-b"></span>
            <span class="orb-c"></span>
        </div>

        <div class="relative z-10">
            <AppHeader />

            <main class="mx-auto w-full max-w-6xl px-4 pb-32 pt-6 md:px-6 md:pb-14 md:pt-10">
                <slot />
            </main>

            <BottomNavigation />
        </div>
    </div>
</template>