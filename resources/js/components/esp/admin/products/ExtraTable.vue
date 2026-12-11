
<script setup lang="ts">
import { formatPrice } from '@/lib/formatPrice'

type Extra = {
    id: number
    name: string
    price: number
    stock: number
}

defineProps<{
    extras: Extra[]
}>()

const emit = defineEmits<{
    edit: [extra: Extra]
    delete: [extra: Extra]
}>()
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[600px] text-left">
            <thead class="bg-esp-cream text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-5 py-4">Nombre</th>
                    <th class="px-5 py-4">Precio adicional</th>
                    <th class="px-5 py-4">Existencias</th>
                    <th class="px-5 py-4 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                <tr
                    v-for="extra in extras"
                    :key="extra.id"
                    class="transition hover:bg-esp-cream/40"
                >
                    <td class="px-5 py-4 font-semibold text-esp-dark">
                        {{ extra.name }}
                    </td>

                    <td class="px-5 py-4 text-sm font-bold text-esp-dark">
                        {{ formatPrice(extra.price) }}
                    </td>

                    <td class="px-5 py-4 text-sm">
                        <span
                            :class="extra.stock <= 6
                                ? 'font-semibold text-red-600'
                                : 'text-gray-600'"
                        >
                            {{ extra.stock }} disponibles
                        </span>
                    </td>

                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-2">
                            <button
                                type="button"
                                @click="emit('edit', extra)"
                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-esp-primary hover:text-esp-primary"
                                aria-label="Editar extra"
                            >
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button
                                type="button"
                                @click="emit('delete', extra)"
                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                                aria-label="Eliminar extra"
                            >
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <tr v-if="!extras.length">
                    <td colspan="4" class="px-5 py-12 text-center">
                        <i class="bi bi-plus-circle text-3xl text-gray-300"></i>
                        <p class="mt-2 text-sm text-gray-500">
                            No se encontraron extras.
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
