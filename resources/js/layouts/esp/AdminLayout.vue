
<script setup lang="ts">
import AdminSidebar from '@/components/esp/admin/layout/AdminSidebar.vue'
import AdminPageHeader from '@/components/esp/admin/layout/AdminPageHeader.vue'

defineProps<{
    title: string
    description: string
}>()
</script>

<template>
    <div class="min-h-screen bg-esp-cream text-esp-dark">
        <AdminSidebar />

        <main class="min-h-screen w-full px-4 py-6 sm:px-6 lg:ml-[245px] lg:w-[calc(100%-245px)] lg:px-8 lg:py-8">
            <div class="mx-auto w-full max-w-7xl">
                <AdminPageHeader
                    :title="title"
                    :description="description"
                />

                <slot />
            </div>
        </main>
    </div>
</template>
