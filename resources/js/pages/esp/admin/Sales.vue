
<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3'
import { computed, ref, watch } from 'vue'
import AdminLayout from '@/layouts/esp/AdminLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import BaseModal from '@/components/esp/ui/BaseModal.vue'
import { formatPrice } from '@/lib/formatPrice'

defineOptions({
    layout: AdminLayout,
})

type Extra = {
    id: number
    name: string
    price: number
}

type OrderItem = {
    id: number
    product_name: string
    variant_name: string
    quantity: number
    unit_price: number
    line_total: number
    extras: Extra[]
}

type Order = {
    id: number
    number: string
    customer_name: string
    phone: string | null
    service: string
    table_number: string | null
    address: string | null
    notes: string | null
    subtotal: number
    shipping_cost: number
    total: number
    status: string
    created_at: string
    items: OrderItem[]
}

type PaginationLink = {
    url: string | null
    label: string
    active: boolean
}

const props = defineProps<{
    orders: {
        data: Order[]
        links: PaginationLink[]
        current_page: number
        last_page: number
        total: number
    }
    summary: {
        income: number
        count: number
        pending: number
        completed: number
    }
    filters: {
        search: string
        status: string
        date: string
    }
}>()

const search = ref(props.filters.search)
const statusFilter = ref(props.filters.status)
const dateFilter = ref(props.filters.date)

const selectedOrder = ref<Order | null>(null)
const detailModal = ref(false)

const statusForm = useForm({
    status: '',
})

const statuses: Record<string, string> = {
    pending: 'Pendiente',
    preparing: 'En preparación',
    ready: 'Listo',
    completed: 'Completado',
    cancelled: 'Cancelado',
}

const services: Record<string, string> = {
    dine_in: 'Comer aquí',
    pickup: 'Recoger',
    delivery: 'A domicilio',
}

const statusClasses: Record<string, string> = {
    pending: 'bg-amber-50 text-amber-700',
    preparing: 'bg-blue-50 text-blue-700',
    ready: 'bg-emerald-50 text-emerald-700',
    completed: 'bg-stone-100 text-stone-600',
    cancelled: 'bg-red-50 text-red-600',
}

const paginationLinks = computed(() =>
    props.orders.links.filter(link =>
        link.label !== '&laquo; Previous'
        && link.label !== 'Next &raquo;'
    )
)

function applyFilters() {
    router.get('/admin/ventas', {
        search: search.value || undefined,
        status: statusFilter.value || undefined,
        date: dateFilter.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

function clearFilters() {
    search.value = ''
    statusFilter.value = ''
    dateFilter.value = ''
    applyFilters()
}

function openDetails(order: Order) {
    selectedOrder.value = order
    statusForm.clearErrors()
    statusForm.status = order.status
    detailModal.value = true
}

function updateStatus() {
    if (!selectedOrder.value) return

    statusForm.put(`/admin/ventas/${selectedOrder.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            detailModal.value = false
            selectedOrder.value = null
        },
    })
}

function goToPage(url: string | null) {
    if (!url) return
    router.visit(url, {
        preserveScroll: true,
        preserveState: true,
    })
}

watch([search, statusFilter, dateFilter], () => {
    applyFilters()
})
</script>

<template>
    <Head title="Ventas" />

    <section class="space-y-6">
        <!-- Resumen -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Ingresos del día
                    </p>
                    <i class="bi bi-cash-stack text-xl text-esp-primary"></i>
                </div>
                <p class="mt-3 text-3xl font-bold text-esp-dark">
                    {{ formatPrice(summary.income) }}
                </p>
            </article>

            <article class="rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Pedidos de hoy
                    </p>
                    <i class="bi bi-receipt text-xl text-esp-primary"></i>
                </div>
                <p class="mt-3 text-3xl font-bold text-esp-dark">
                    {{ summary.count }}
                </p>
            </article>

            <article class="rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Pendientes
                    </p>
                    <i class="bi bi-clock-history text-xl text-amber-500"></i>
                </div>
                <p class="mt-3 text-3xl font-bold text-amber-600">
                    {{ summary.pending }}
                </p>
            </article>

            <article class="rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Completados
                    </p>
                    <i class="bi bi-check-circle text-xl text-green-600"></i>
                </div>
                <p class="mt-3 text-3xl font-bold text-green-600">
                    {{ summary.completed }}
                </p>
            </article>
        </div>

        <!-- Búsqueda y filtros -->
        <div class="flex flex-col gap-3 rounded-2xl border border-esp-border bg-white p-4 lg:flex-row">
            <div class="relative flex-1">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar pedido o cliente..."
                    class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-sm text-gray-900 placeholder:text-gray-400 outline-none focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                />
            </div>

            <select
                v-model="statusFilter"
                class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900"
            >
                <option value="">Todos los estados</option>
                <option value="pending">Pendiente</option>
                <option value="preparing">En preparación</option>
                <option value="ready">Listo</option>
                <option value="completed">Completado</option>
                <option value="cancelled">Cancelado</option>
            </select>

            <input
                v-model="dateFilter"
                type="date"
                class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900"
            />

            <button
                v-if="search || statusFilter || dateFilter"
                type="button"
                @click="clearFilters"
                class="flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:border-red-300 hover:text-red-600"
            >
                <i class="bi bi-x-circle"></i>
                Limpiar
            </button>
        </div>

        <!-- Tabla -->
        <section class="overflow-hidden rounded-2xl border border-esp-border bg-white">
            <div class="flex flex-col justify-between gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-bold text-esp-dark">
                        Registro de ventas
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Consulta los pedidos y administra su estado.
                    </p>
                </div>

                <span class="text-sm text-gray-500">
                    {{ orders.total }} pedidos registrados
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="bg-esp-cream text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-4">Pedido</th>
                            <th class="px-5 py-4">Cliente</th>
                            <th class="px-5 py-4">Modalidad</th>
                            <th class="px-5 py-4">Fecha</th>
                            <th class="px-5 py-4">Total</th>
                            <th class="px-5 py-4">Estado</th>
                            <th class="px-5 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        <tr
                            v-for="order in orders.data"
                            :key="order.id"
                            class="transition hover:bg-esp-cream/40"
                        >
                            <td class="px-5 py-4">
                                <p class="font-bold text-esp-dark">
                                    {{ order.number }}
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ order.items.length }} productos
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-esp-dark">
                                    {{ order.customer_name }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ order.phone || 'Sin teléfono' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ services[order.service] ?? order.service }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ order.created_at }}
                            </td>

                            <td class="px-5 py-4 text-sm font-bold text-esp-dark">
                                {{ formatPrice(order.total) }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    :class="statusClasses[order.status] ?? 'bg-gray-100 text-gray-600'"
                                >
                                    {{ statuses[order.status] ?? order.status }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end">
                                    <button
                                        type="button"
                                        @click="openDetails(order)"
                                        class="flex h-9 items-center gap-2 rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-600 transition hover:border-esp-primary hover:text-esp-primary"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Detalles
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="!orders.data.length">
                            <td colspan="7" class="px-5 py-12 text-center">
                                <i class="bi bi-receipt text-3xl text-gray-300"></i>
                                <p class="mt-2 text-sm text-gray-500">
                                    No se encontraron pedidos.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <footer
                v-if="orders.last_page > 1"
                class="flex flex-col justify-between gap-3 border-t border-gray-100 p-4 sm:flex-row sm:items-center"
            >
                <p class="text-sm text-gray-500">
                    Página {{ orders.current_page }} de {{ orders.last_page }}
                </p>

                <div class="flex flex-wrap items-center gap-1">
                    <button
                        v-for="(link, index) in orders.links"
                        :key="index"
                        type="button"
                        :disabled="!link.url"
                        @click="goToPage(link.url)"
                        class="min-w-9 rounded-lg border px-3 py-2 text-sm transition"
                        :class="link.active
                            ? 'border-esp-primary bg-esp-primary text-white'
                            : 'border-gray-200 text-gray-600 hover:border-esp-primary hover:text-esp-primary disabled:opacity-40'"
                        v-html="link.label"
                    />
                </div>
            </footer>
        </section>
    </section>

    <!-- Modal de detalles -->
    <BaseModal
        :open="detailModal"
        title="Detalle del pedido"
        @close="detailModal = false"
    >
        <div v-if="selectedOrder" class="max-h-[70vh] space-y-5 overflow-y-auto pr-1">
            <!-- Información del pedido -->
            <div class="flex flex-col justify-between gap-3 rounded-xl bg-esp-cream p-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-medium text-gray-500">
                        Número de pedido
                    </p>
                    <p class="mt-1 font-bold text-esp-dark">
                        {{ selectedOrder.number }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ selectedOrder.created_at }}
                    </p>
                </div>

                <span
                    class="w-fit rounded-full px-3 py-1 text-xs font-bold"
                    :class="statusClasses[selectedOrder.status]"
                >
                    {{ statuses[selectedOrder.status] }}
                </span>
            </div>

            <!-- Datos del cliente -->
            <section class="space-y-3">
                <h3 class="font-bold text-esp-dark">
                    Información del cliente
                </h3>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-gray-500">Nombre</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ selectedOrder.customer_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Teléfono</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ selectedOrder.phone || 'No proporcionado' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Modalidad</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ services[selectedOrder.service] ?? selectedOrder.service }}
                        </p>
                    </div>

                    <div v-if="selectedOrder.table_number">
                        <p class="text-xs text-gray-500">Mesa</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ selectedOrder.table_number }}
                        </p>
                    </div>

                    <div v-if="selectedOrder.address" class="sm:col-span-2">
                        <p class="text-xs text-gray-500">Dirección</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ selectedOrder.address }}
                        </p>
                    </div>

                    <div v-if="selectedOrder.notes" class="sm:col-span-2">
                        <p class="text-xs text-gray-500">Notas del pedido</p>
                        <p class="text-sm text-gray-700">
                            {{ selectedOrder.notes }}
                        </p>
                    </div>
                </div>
            </section>

            <div class="border-t border-gray-100"></div>

            <!-- Productos -->
            <section class="space-y-3">
                <h3 class="font-bold text-esp-dark">
                    Productos del pedido
                </h3>

                <article
                    v-for="item in selectedOrder.items"
                    :key="item.id"
                    class="rounded-xl border border-gray-100 p-4"
                >
                    <div class="flex justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-esp-dark">
                                {{ item.quantity }} × {{ item.product_name }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ item.variant_name }}
                            </p>
                        </div>

                        <p class="whitespace-nowrap text-sm font-bold text-esp-dark">
                            {{ formatPrice(item.line_total) }}
                        </p>
                    </div>

                    <div v-if="item.extras.length" class="mt-3 space-y-1 border-t border-gray-100 pt-2">
                        <p class="text-xs font-semibold text-gray-500">
                            Extras
                        </p>

                        <div
                            v-for="extra in item.extras"
                            :key="extra.id"
                            class="flex justify-between text-xs text-gray-600"
                        >
                            <span>{{ extra.name }}</span>
                            <span>{{ formatPrice(extra.price) }}</span>
                        </div>
                    </div>
                </article>
            </section>

            <!-- Totales -->
            <section class="space-y-2 rounded-xl bg-esp-cream p-4">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span>{{ formatPrice(selectedOrder.subtotal) }}</span>
                </div>

                <div class="flex justify-between text-sm text-gray-600">
                    <span>Envío</span>
                    <span>{{ formatPrice(selectedOrder.shipping_cost) }}</span>
                </div>

                <div class="flex justify-between border-t border-gray-200 pt-3 font-bold text-esp-dark">
                    <span>Total</span>
                    <span class="text-lg">
                        {{ formatPrice(selectedOrder.total) }}
                    </span>
                </div>
            </section>

            <!-- Actualizar estado -->
            <form @submit.prevent="updateStatus" class="space-y-3 border-t border-gray-100 pt-4">
                <label class="block text-sm font-bold text-esp-dark">
                    Estado del pedido
                </label>

                <select
                    v-model="statusForm.status"
                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                >
                    <option value="pending">Pendiente</option>
                    <option value="preparing">En preparación</option>
                    <option value="ready">Listo</option>
                    <option value="completed">Completado</option>
                    <option value="cancelled">Cancelado</option>
                </select>

                <p v-if="statusForm.errors.status" class="text-xs text-red-600">
                    {{ statusForm.errors.status }}
                </p>

                <footer class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                    <BaseButton
                        variant="outline"
                        type="button"
                        @click="detailModal = false"
                    >
                        Cerrar
                    </BaseButton>

                    <BaseButton
                        type="submit"
                        :disabled="statusForm.processing || statusForm.status === selectedOrder.status"
                    >
                        {{ statusForm.processing ? 'Guardando...' : 'Actualizar estado' }}
                    </BaseButton>
                </footer>
            </form>
        </div>
    </BaseModal>
</template>
