
<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { dashboard } from '@/routes'

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
})
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div
                v-for="item in 3"
                :key="item"
                class="aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            />
        </div>

        <div class="min-h-[50vh] flex-1 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border md:min-h-min" />
    </div>
</template>
