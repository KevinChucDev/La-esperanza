
<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/esp/AdminLayout.vue'
import KpiCard from '@/components/esp/admin/KpiCard.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import { formatPrice } from '@/lib/formatPrice'

defineOptions({
    layout: AdminLayout,
})

type Stats = {
    today: {
        sales: number
        orders: number
    }
    week: {
        sales: number
        orders: number
    }
    month: {
        sales: number
        orders: number
    }
    productsSold: number
}

type SalesDay = {
    date: string
    label: string
    total: number
}

type LowStockProduct = {
    id: number
    name: string
    stock: number
    image: string | null
}

type LatestOrder = {
    id: number
    number: string
    customer_name: string
    service: string
    total: string | number
    status: string
    created_at: string
}

defineProps<{
    stats: Stats
    salesChart: SalesDay[]
    lowStockProducts: LowStockProduct[]
    latestOrders: LatestOrder[]
}>()

const serviceLabels: Record<string, string> = {
    dine_in: 'Restaurante',
    pickup: 'Para recoger',
    delivery: 'A domicilio',
}

const statusLabels: Record<string, string> = {
    pending: 'Pendiente',
    confirmed: 'Confirmado',
    cancelled: 'Cancelado',
}

const maxSales = (days: SalesDay[]) =>
    Math.max(...days.map(day => day.total), 1)

const barHeight = (total: number, days: SalesDay[]) =>
    total === 0 ? 3 : Math.max((total / maxSales(days)) * 100, 5)

const orderDate = (date: string) =>
    new Date(date).toLocaleString('es-MX', {
        dateStyle: 'short',
        timeStyle: 'short',
    })
</script>

<template>
    <Head title="Resumen administrativo" />

    <section class="space-y-8">
        <!-- Indicadores -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <KpiCard
                title="Ventas hoy"
                :value="formatPrice(stats.today.sales)"
                icon="bi bi-cash-stack"
                :description="`${stats.today.orders} pedidos confirmados`"
            />

            <KpiCard
                title="Esta semana"
                :value="formatPrice(stats.week.sales)"
                icon="bi bi-calendar-week"
                :description="`${stats.week.orders} pedidos en los últimos 7 días`"
            />

            <KpiCard
                title="Este mes"
                :value="formatPrice(stats.month.sales)"
                icon="bi bi-calendar-month"
                :description="`${stats.month.orders} pedidos este mes`"
            />

            <KpiCard
                title="Productos vendidos"
                :value="stats.productsSold"
                icon="bi bi-bag-check"
                description="Unidades de pedidos confirmados"
            />
        </div>

        <!-- Gráfica de ventas -->
        <section class="rounded-2xl border border-orange-100 bg-white p-5 sm:p-6">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-esp-dark">
                    Ventas de los últimos 7 días
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Ingresos diarios de pedidos confirmados
                </p>
            </div>

            <div class="flex h-64 items-end gap-3 sm:gap-5">
                <div
                    v-for="(day, index) in salesChart"
                    :key="day.date"
                    class="flex min-w-0 flex-1 flex-col items-center justify-end gap-2"
                >
                    <span class="whitespace-nowrap text-[10px] font-semibold text-gray-500 sm:text-xs">
                        {{ formatPrice(day.total) }}
                    </span>

                    <div class="flex h-40 w-full items-end justify-center">
                        <div
                            class="w-full max-w-12 origin-bottom rounded-t-lg animate-chart-grow"
                            :class="day.total > 0 ? 'bg-esp-primary' : 'bg-gray-200'"
                            :style="{
                                height: `${barHeight(day.total, salesChart)}%`,
                                animationDelay: `${index * 100}ms`,
                            }"
                        ></div>
                    </div>

                    <span class="text-xs font-semibold text-gray-500">
                        {{ day.label }}
                    </span>

                    <span class="text-[10px] text-gray-400">
                        {{ day.date }}
                    </span>
                </div>
            </div>
        </section>

        <!-- Existencias y últimos pedidos -->
        <div class="grid gap-6 xl:grid-cols-2">
            <section class="rounded-2xl border border-orange-100 bg-white p-5">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-esp-dark">
                            Atención a existencias
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Productos con 6 unidades o menos
                        </p>
                    </div>

                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-600">
                        {{ lowStockProducts.length }} productos
                    </span>
                </div>

                <div v-if="lowStockProducts.length" class="divide-y divide-gray-100">
                    <div
                        v-for="product in lowStockProducts"
                        :key="product.id"
                        class="flex items-center justify-between gap-3 py-3"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <img
                                v-if="product.image"
                                :src="product.image"
                                :alt="product.name"
                                class="h-11 w-11 rounded-xl object-cover"
                            />

                            <div
                                v-else
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-esp-cream"
                            >
                                <i class="bi bi-image text-xl text-gray-400"></i>
                            </div>

                            <p class="truncate text-sm font-semibold text-esp-dark">
                                {{ product.name }}
                            </p>
                        </div>

                        <span
                            class="shrink-0 rounded-full px-3 py-1 text-xs font-bold"
                            :class="product.stock === 0
                                ? 'bg-red-100 text-red-700'
                                : 'bg-gray-100 text-gray-600'"
                        >
                            {{ product.stock === 0 ? 'Agotado' : `${product.stock} disponibles` }}
                        </span>
                    </div>
                </div>

                <div v-else class="py-8 text-center">
                    <i class="bi bi-check-circle text-3xl text-green-500"></i>
                    <p class="mt-2 text-sm text-gray-500">
                        No hay productos con existencias bajas.
                    </p>
                </div>

                <div class="mt-4 border-t border-gray-100 pt-4">
                    <BaseButton href="/admin/existencias" variant="outline" block>
                        Ver existencias
                        <i class="bi bi-arrow-right"></i>
                    </BaseButton>
                </div>
            </section>

            <section class="rounded-2xl border border-orange-100 bg-white p-5">
                <div class="mb-5">
                    <h2 class="text-lg font-bold text-esp-dark">
                        Últimos pedidos
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Actividad reciente del negocio
                    </p>
                </div>

                <div v-if="latestOrders.length" class="divide-y divide-gray-100">
                    <div
                        v-for="order in latestOrders"
                        :key="order.id"
                        class="space-y-2 py-4"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-esp-dark">
                                    {{ order.number }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ order.customer_name }}
                                </p>
                            </div>

                            <p class="shrink-0 text-sm font-bold text-esp-dark">
                                {{ formatPrice(Number(order.total)) }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
                                <span>{{ serviceLabels[order.service] ?? order.service }}</span>
                                <span>·</span>
                                <span>{{ orderDate(order.created_at) }}</span>
                            </div>

                            <span
                                class="rounded-full px-3 py-1 text-xs font-bold"
                                :class="{
                                    'bg-yellow-100 text-yellow-700': order.status === 'pending',
                                    'bg-green-100 text-green-700': order.status === 'confirmed',
                                    'bg-red-100 text-red-700': order.status === 'cancelled',
                                }"
                            >
                                {{ statusLabels[order.status] ?? order.status }}
                            </span>
                        </div>
                    </div>
                </div>

                <div v-else class="py-10 text-center">
                    <i class="bi bi-receipt text-3xl text-gray-300"></i>
                    <p class="mt-2 text-sm text-gray-500">
                        Todavía no hay pedidos.
                    </p>
                </div>
            </section>
        </div>
    </section>
</template>

<style scoped>
@keyframes chart-grow {
    from {
        transform: scaleY(0);
    }

    to {
        transform: scaleY(1);
    }
}

.animate-chart-grow {
    animation: chart-grow 700ms cubic-bezier(0.22, 1, 0.36, 1) both;
}

@media (prefers-reduced-motion: reduce) {
    .animate-chart-grow {
        animation: none;
    }
}
</style>
