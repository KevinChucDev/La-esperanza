
<script setup lang="ts">
import AppHeader from '@/Components/Esp/Layout/AppHeader.vue'
import BottomNavigation from '@/Components/Esp/Layout/BottomNavigation.vue'
</script>

<template>
    <div class="min-h-screen bg-esp-cream text-esp-dark">
        <AppHeader />

        <main class="mx-auto w-full max-w-6xl px-4 pb-28 pt-6">
            <slot />
        </main>

        <BottomNavigation />
    </div>
</template>
