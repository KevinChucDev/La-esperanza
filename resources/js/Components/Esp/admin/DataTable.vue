
<script setup lang="ts">
type Column = {
    key: string
    label: string
}

type Row = Record<string, string | number | null>

defineProps<{
    title: string
    columns: Column[]
    rows: Row[]
}>()
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-orange-100 bg-white">
        <header class="border-b border-gray-100 px-5 py-4">
            <h2 class="text-lg font-bold text-esp-dark">
                {{ title }}
            </h2>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-esp-cream text-esp-dark">
                    <tr>
                        <th
                            v-for="column in columns"
                            :key="column.key"
                            scope="col"
                            class="whitespace-nowrap px-5 py-3 font-semibold"
                        >
                            {{ column.label }}
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    <tr v-for="(row, index) in rows" :key="row.id ?? index">
                        <td
                            v-for="column in columns"
                            :key="column.key"
                            class="whitespace-nowrap px-5 py-4 text-esp-dark"
                        >
                            <slot
                                :name="`cell-${column.key}`"
                                :row="row"
                                :value="row[column.key]"
                            >
                                {{ row[column.key] ?? '—' }}
                            </slot>
                        </td>
                    </tr>

                    <tr v-if="!rows.length">
                        <td
                            :colspan="columns.length"
                            class="px-5 py-8 text-center text-gray-500"
                        >
                            No hay registros disponibles.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
