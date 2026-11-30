
<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import AdminLayout from '@/layouts/esp/AdminLayout.vue'
import { formatPrice } from '@/lib/formatPrice'

defineOptions({
    layout: AdminLayout,
})

type Summary = {
    orders: number
    income: number
    average: number
}

type TrendItem = {
    label: string
    orders: number
    income: number
}

type ServiceItem = {
    service: string
    orders: number
    income: number
}

type ProductItem = {
    name: string
    quantity: number
    income: number
}

const props = withDefaults(defineProps<{
    summary: {
        today: Summary
        week: Summary
        month: Summary
        range: Summary
    }
    trend?: TrendItem[]
    services?: ServiceItem[]
    topProducts?: ProductItem[]
    period?: string
}>(), {
    trend: () => [],
    services: () => [],
    topProducts: () => [],
    period: 'week',
})

const selectedPeriod = ref(props.period)
const chartMode = ref<'income' | 'orders'>('income')

const periodOptions = [
    { label: '7 días', value: 'week' },
    { label: '30 días', value: 'month' },
    { label: '12 meses', value: 'year' },
]

const servicesLabels: Record<string, string> = {
    dine_in: 'Comer aquí',
    pickup: 'Recoger',
    delivery: 'A domicilio',
}

const totalServiceOrders = computed(() =>
    props.services.reduce((total, item) => total + item.orders, 0)
)

const maxChartValue = computed(() => {
    const values = props.trend.map(item =>
        chartMode.value === 'income' ? item.income : item.orders
    )

    return Math.max(...values, 1)
})

const maxProductQuantity = computed(() =>
    Math.max(...props.topProducts.map(item => item.quantity), 1)
)

const chartPoints = computed(() => {
    const width = 700
    const height = 220
    const padding = 12
    const usableHeight = height - padding * 2

    return props.trend.map((item, index) => {
        const value = chartMode.value === 'income'
            ? item.income
            : item.orders

        const x = props.trend.length === 1
            ? width / 2
            : (index / (props.trend.length - 1)) * width

        const y = height - padding - (value / maxChartValue.value) * usableHeight

        return {
            ...item,
            x,
            y,
            value,
        }
    })
})

const chartLine = computed(() =>
    chartPoints.value
        .map((point, index) => `${index === 0 ? 'M' : 'L'} ${point.x} ${point.y}`)
        .join(' ')
)

const chartArea = computed(() =>
    chartLine.value
        ? `${chartLine.value} L 700 220 L 0 220 Z`
        : ''
)

function changePeriod(period: string) {
    selectedPeriod.value = period

    router.get('/admin/reportes', {
        period,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}
</script>

<template>
    <Head title="Reportes" />

    <section class="space-y-6 dashboard-enter">

        <!-- Encabezado y periodo -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-esp-dark">
                    Rendimiento del negocio
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Analiza los ingresos y el comportamiento de tus ventas.
                </p>
            </div>

            <div class="flex rounded-xl border border-esp-border bg-white p-1">
                <button
                    v-for="option in periodOptions"
                    :key="option.value"
                    type="button"
                    @click="changePeriod(option.value)"
                    class="rounded-lg px-3 py-2 text-xs font-semibold transition-all duration-200 sm:text-sm"
                    :class="selectedPeriod === option.value
                        ? 'bg-esp-primary text-white shadow-sm'
                        : 'text-gray-500 hover:bg-esp-cream'"
                >
                    {{ option.label }}
                </button>
            </div>
        </div>

        <!-- Indicadores -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <article class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Ingresos del periodo
                    </p>
                    <i class="bi bi-cash-stack text-xl text-esp-primary"></i>
                </div>

                <p class="mt-3 text-3xl font-bold text-esp-dark">
                    {{ formatPrice(summary.range.income) }}
                </p>

                <p class="mt-2 text-xs text-gray-500">
                    {{ summary.range.orders }} pedidos registrados
                </p>
            </article>

            <article class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Pedidos del periodo
                    </p>
                    <i class="bi bi-receipt text-xl text-blue-600"></i>
                </div>

                <p class="mt-3 text-3xl font-bold text-esp-dark">
                    {{ summary.range.orders }}
                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Pedidos no cancelados
                </p>
            </article>

            <article class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">
                        Ticket promedio
                    </p>
                    <i class="bi bi-calculator text-xl text-emerald-600"></i>
                </div>

                <p class="mt-3 text-3xl font-bold text-esp-dark">
                    {{ formatPrice(summary.range.average) }}
                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Promedio por pedido
                </p>
            </article>

        </div>

        <!-- Gráfica principal -->
        <section class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-bold text-esp-dark">
                        Comportamiento de ventas
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Consulta la evolución del periodo seleccionado.
                    </p>
                </div>

                <div class="flex rounded-xl bg-esp-cream p-1">
                    <button
                        type="button"
                        @click="chartMode = 'income'"
                        class="rounded-lg px-3 py-2 text-xs font-semibold transition-all duration-200"
                        :class="chartMode === 'income'
                            ? 'bg-white text-esp-primary shadow-sm'
                            : 'text-gray-500 hover:text-esp-dark'"
                    >
                        Ingresos
                    </button>

                    <button
                        type="button"
                        @click="chartMode = 'orders'"
                        class="rounded-lg px-3 py-2 text-xs font-semibold transition-all duration-200"
                        :class="chartMode === 'orders'
                            ? 'bg-white text-esp-primary shadow-sm'
                            : 'text-gray-500 hover:text-esp-dark'"
                    >
                        Pedidos
                    </button>
                </div>
            </div>

            <div v-if="trend.length" class="mt-6">

                <div class="overflow-x-auto">
                    <svg
                        viewBox="0 0 700 220"
                        class="h-56 min-w-[500px] w-full overflow-visible"
                        role="img"
                        aria-label="Gráfica de comportamiento de ventas"
                    >
                        <line
                            v-for="line in [0, 1, 2, 3]"
                            :key="line"
                            x1="0"
                            :y1="12 + line * 65"
                            x2="700"
                            :y2="12 + line * 65"
                            stroke="#eee7e1"
                            stroke-width="1"
                            stroke-dasharray="4 5"
                        />

                        <path
                            :d="chartArea"
                            fill="#C16024"
                            fill-opacity="0.10"
                        />

                        <path
                            :d="chartLine"
                            class="chart-line"
                            fill="none"
                            stroke="#C16024"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                        <g v-for="point in chartPoints" :key="point.label">
                            <circle
                                :cx="point.x"
                                :cy="point.y"
                                r="5"
                                fill="#C16024"
                                stroke="white"
                                stroke-width="2"
                            >
                                <title>
                                    {{ point.label }}:
                                    {{ chartMode === 'income'
                                        ? formatPrice(point.value)
                                        : `${point.value} pedidos` }}
                                </title>
                            </circle>
                        </g>
                    </svg>
                </div>

                <div class="mt-3 flex flex-wrap justify-between gap-2">
                    <span
                        v-for="point in chartPoints"
                        :key="point.label"
                        class="text-[10px] text-gray-400"
                    >
                        {{ point.label }}
                    </span>
                </div>

            </div>

            <div v-else class="py-12 text-center text-sm text-gray-500">
                No hay información para mostrar.
            </div>

        </section>

        <!-- Modalidades y productos -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

            <!-- Modalidades -->
            <section class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">

                <div class="mb-5">
                    <h2 class="font-bold text-esp-dark">
                        Ventas por modalidad
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Distribución de pedidos según el servicio.
                    </p>
                </div>

                <div v-if="services.length" class="space-y-5">

                    <article
                        v-for="service in services"
                        :key="service.service"
                        class="space-y-2"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-esp-dark">
                                    {{ servicesLabels[service.service] ?? service.service }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ service.orders }} pedidos
                                </p>
                            </div>

                            <p class="text-sm font-bold text-esp-dark">
                                {{ formatPrice(service.income) }}
                            </p>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-esp-cream">
                            <div
                                class="animated-bar h-full rounded-full bg-esp-primary"
                                :style="{
                                    width: `${totalServiceOrders
                                        ? (service.orders / totalServiceOrders) * 100
                                        : 0}%`
                                }"
                            ></div>
                        </div>
                    </article>

                </div>

                <p v-else class="py-8 text-center text-sm text-gray-500">
                    Todavía no hay ventas registradas.
                </p>

            </section>

            <!-- Productos más vendidos -->
            <section class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">

                <div class="mb-5">
                    <h2 class="font-bold text-esp-dark">
                        Productos más vendidos
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Los 5 productos con mayor cantidad de unidades.
                    </p>
                </div>

                <div v-if="topProducts.length" class="space-y-5">

                    <article
                        v-for="(product, index) in topProducts"
                        :key="product.name"
                        class="space-y-2"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-esp-cream text-sm font-bold text-esp-primary">
                                    {{ index + 1 }}
                                </span>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-esp-dark">
                                        {{ product.name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ product.quantity }} unidades
                                    </p>
                                </div>
                            </div>

                            <p class="shrink-0 text-sm font-bold text-esp-dark">
                                {{ formatPrice(product.income) }}
                            </p>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-esp-cream">
                            <div
                                class="animated-bar h-full rounded-full bg-emerald-600"
                                :style="{
                                    width: `${(product.quantity / maxProductQuantity) * 100}%`
                                }"
                            ></div>
                        </div>
                    </article>

                </div>

                <p v-else class="py-8 text-center text-sm text-gray-500">
                    Todavía no hay productos vendidos.
                </p>

            </section>

        </div>

        <!-- Resumen adicional -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <article class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">
                <p class="text-sm text-gray-500">
                    Ingresos de hoy
                </p>

                <p class="mt-2 text-2xl font-bold text-esp-dark">
                    {{ formatPrice(summary.today.income) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    {{ summary.today.orders }} pedidos
                </p>
            </article>

            <article class="dashboard-card rounded-2xl border border-esp-border bg-white p-5">
                <p class="text-sm text-gray-500">
                    Ingresos del mes
                </p>

                <p class="mt-2 text-2xl font-bold text-esp-dark">
                    {{ formatPrice(summary.month.income) }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    {{ summary.month.orders }} pedidos
                </p>
            </article>

        </section>

    </section>
</template>

<style scoped>
.dashboard-enter {
    animation: fade-up 0.5s ease both;
}

.dashboard-card {
    animation: fade-up 0.5s ease both;
    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;
}

.dashboard-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
}

.chart-line {
    stroke-dasharray: 2000;
    stroke-dashoffset: 2000;
    animation: draw-line 1.5s ease forwards;
}

.animated-bar {
    transform-origin: left;
    animation: grow-bar 0.9s ease both;
}

@keyframes fade-up {
    from {
        opacity: 0;
        transform: translateY(15px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes draw-line {
    to {
        stroke-dashoffset: 0;
    }
}

@keyframes grow-bar {
    from {
        transform: scaleX(0);
    }

    to {
        transform: scaleX(1);
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
