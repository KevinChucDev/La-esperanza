
<script setup lang="ts">
import { computed, ref } from 'vue'
import { Form, Head, Link, usePage } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'

interface AccountOrder {
    id: number
    number: string
    service: 'dine_in' | 'pickup' | 'delivery'
    status: string
    total: number
    createdAt: string
    items: {
        id: number
        name: string
        variant: string
        quantity: number
        extras: string[]
    }[]
}

defineProps<{
    orders: AccountOrder[]
}>()

const mode = ref<'login' | 'register'>('login')
const selectedOrder = ref<AccountOrder | null>(null)

const page = usePage()
const user = computed(() => page.props.auth.user)

const serviceLabel = (service: AccountOrder['service']) => ({
    dine_in: 'Comer en restaurante',
    pickup: 'Ir a buscar',
    delivery: 'A domicilio',
}[service])

const statusLabel = (status: string) => ({
    pending: 'Pendiente',
    preparing: 'En preparación',
    ready: 'Listo',
    completed: 'Completado',
    cancelled: 'Cancelado',
}[status] ?? status)

const statusClass = (status: string) => ({
    pending: 'bg-amber-50 text-amber-700',
    preparing: 'bg-blue-50 text-blue-700',
    ready: 'bg-emerald-50 text-emerald-700',
    completed: 'bg-stone-100 text-stone-600',
    cancelled: 'bg-red-50 text-red-600',
}[status] ?? 'bg-stone-100 text-stone-600')

const openOrder = (order: AccountOrder) => {
    selectedOrder.value = order
}

const closeOrder = () => {
    selectedOrder.value = null
}

const printOrder = () => {
    if (!selectedOrder.value) return

    window.open(
        `/cuenta/pedidos/${selectedOrder.value.id}/ticket`,
        '_blank'
    )
}

defineOptions({
    layout: CustomerLayout
})
</script>

<template>
    <Head title="Tu cuenta" />

    <!-- Página de cuenta -->
    <div class="mx-auto max-w-2xl space-y-6 pb-8 print:hidden">

        <!-- Usuario autenticado -->
        <template v-if="user">
            <!-- Encabezado -->
            <header class="relative overflow-hidden rounded-3xl bg-esp-dark px-6 py-7 text-white">
                <div class="relative z-10">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-200">
                        Mi cuenta
                    </p>

                    <h1 class="mt-2 text-3xl font-black tracking-tight">
                        ¡Hola, {{ user.name }}!
                    </h1>

                    <p class="mt-2 text-sm text-white/70">
                        Bienvenido de nuevo a La Esperanza.
                    </p>
                </div>

                <i class="bi bi-person-circle absolute -bottom-7 -right-3 text-[130px] text-white/10" aria-hidden="true"></i>
            </header>

            <!-- Información del usuario -->
            <section class="flex items-center gap-4 rounded-2xl border border-[#efe5dd] bg-white p-4 shadow-sm">
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-esp-soft text-esp-primary-dark">
                    <i class="bi bi-person-fill text-2xl" aria-hidden="true"></i>
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate font-extrabold text-esp-dark">
                        {{ user.name }}
                    </p>

                    <p class="truncate text-sm text-esp-muted">
                        {{ user.email }}
                    </p>
                </div>

                <i class="bi bi-patch-check-fill text-xl text-esp-primary" aria-label="Cuenta activa"></i>
            </section>

            <!-- Acción principal -->
            <Link
                href="/menu"
                class="flex items-center justify-between rounded-2xl bg-esp-primary px-5 py-4 text-white shadow-sm transition hover:brightness-95"
            >
                <div>
                    <p class="font-extrabold">¿Qué se te antoja hoy?</p>
                    <p class="mt-0.5 text-xs text-white/80">Explora nuestro menú y haz tu pedido.</p>
                </div>

                <i class="bi bi-arrow-right-circle-fill text-2xl" aria-hidden="true"></i>
            </Link>

            <!-- Historial -->
            <section class="space-y-4">
                <header class="flex items-end justify-between">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.15em] text-esp-primary-dark">
                            Historial
                        </p>

                        <h2 class="mt-1 text-2xl font-black text-esp-dark">
                            Mis pedidos
                        </h2>
                    </div>

                    <span class="rounded-full bg-esp-soft px-3 py-1.5 text-xs font-extrabold text-esp-primary-dark">
                        {{ orders.length }} {{ orders.length === 1 ? 'pedido' : 'pedidos' }}
                    </span>
                </header>

                <!-- Sin pedidos -->
                <div
                    v-if="orders.length === 0"
                    class="rounded-3xl border border-dashed border-[#e7d8cc] bg-white px-6 py-10 text-center"
                >
                    <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-esp-soft text-esp-primary">
                        <i class="bi bi-receipt text-3xl" aria-hidden="true"></i>
                    </div>

                    <h3 class="mt-4 font-extrabold text-esp-dark">
                        Aún no tienes pedidos
                    </h3>

                    <p class="mx-auto mt-1 max-w-xs text-sm text-esp-muted">
                        Cuando realices tu primer pedido con esta cuenta, podrás consultarlo aquí.
                    </p>

                    <Link
                        href="/menu"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-esp-primary px-5 py-3 text-sm font-extrabold text-white transition hover:brightness-95"
                    >
                        Explorar menú
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </Link>
                </div>

                <!-- Lista de pedidos -->
                <div v-else class="space-y-3">
                    <article
                        v-for="order in orders"
                        :key="order.id"
                        class="rounded-2xl border border-[#efe5dd] bg-white p-4 shadow-sm transition hover:border-esp-primary/40"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-esp-muted">
                                    Número de pedido
                                </p>

                                <h3 class="mt-1 text-base font-black text-esp-dark">
                                    #{{ order.number }}
                                </h3>

                                <p class="mt-1 text-xs text-esp-muted">
                                    <i class="bi bi-calendar3 mr-1" aria-hidden="true"></i>
                                    {{ order.createdAt }}
                                </p>
                            </div>

                            <span
                                class="shrink-0 rounded-full px-3 py-1.5 text-[10px] font-extrabold"
                                :class="statusClass(order.status)"
                            >
                                {{ statusLabel(order.status) }}
                            </span>
                        </div>

                        <div class="my-4 flex items-center justify-between border-y border-[#f1e9e3] py-3">
                            <div>
                                <p class="text-xs text-esp-muted">
                                    {{ order.items.length }} {{ order.items.length === 1 ? 'producto' : 'productos' }}
                                </p>

                                <p class="mt-1 text-xs font-bold text-esp-dark">
                                    {{ serviceLabel(order.service) }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-esp-muted">
                                    Total
                                </p>

                                <p class="text-lg font-black text-esp-primary-dark">
                                    ${{ Number(order.total).toFixed(2) }}
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#efe5dd] bg-esp-paper px-4 py-3 text-sm font-extrabold text-esp-dark transition hover:border-esp-primary hover:text-esp-primary-dark"
                            @click="openOrder(order)"
                        >
                            <i class="bi bi-eye" aria-hidden="true"></i>
                            Ver pedido
                        </button>
                    </article>
                </div>
            </section>

            <!-- Cerrar sesión -->
            <Form action="/logout" method="post">
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#efe5dd] bg-white px-4 py-3 text-sm font-bold text-esp-muted transition hover:border-red-200 hover:text-red-600"
                >
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    Cerrar sesión
                </button>
            </Form>
        </template>

        <!-- Visitante -->
        <template v-else>
            <header class="rounded-3xl bg-esp-dark px-6 py-7 text-white">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-200">
                    La Esperanza
                </p>

                <h1 class="mt-2 text-3xl font-black">
                    Tu cuenta
                </h1>

                <p class="mt-2 text-sm text-white/70">
                    Accede a tu cuenta o continúa como invitado.
                </p>
            </header>

            <section class="rounded-3xl border border-[#efe5dd] bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5 flex rounded-xl bg-esp-paper p-1">
                    <button
                        type="button"
                        class="flex-1 rounded-lg px-3 py-2.5 text-sm font-extrabold transition"
                        :class="mode === 'login' ? 'bg-white text-esp-primary-dark shadow-sm' : 'text-esp-muted'"
                        @click="mode = 'login'"
                    >
                        Iniciar sesión
                    </button>

                    <button
                        type="button"
                        class="flex-1 rounded-lg px-3 py-2.5 text-sm font-extrabold transition"
                        :class="mode === 'register' ? 'bg-white text-esp-primary-dark shadow-sm' : 'text-esp-muted'"
                        @click="mode = 'register'"
                    >
                        Registrarme
                    </button>
                </div>

                <div class="mb-5">
                    <h2 class="text-xl font-black text-esp-dark">
                        {{ mode === 'login' ? 'Qué bueno verte de nuevo' : 'Crea tu cuenta' }}
                    </h2>

                    <p class="mt-1 text-sm text-esp-muted">
                        {{ mode === 'login'
                            ? 'Ingresa tus datos para continuar.'
                            : 'Completa tus datos para registrarte.'
                        }}
                    </p>
                </div>

                <!-- Login -->
                <Form
                    v-if="mode === 'login'"
                    action="/login"
                    method="post"
                    :reset-on-success="['password']"
                    v-slot="{ errors, processing }"
                    class="space-y-4"
                >
                    <div class="space-y-1.5">
                        <label for="email" class="text-xs font-bold text-esp-dark">
                            Correo electrónico
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="correo@ejemplo.com"
                            class="w-full rounded-xl border border-[#e7ddd5] bg-esp-paper px-4 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />

                        <p v-if="errors.email" class="text-xs text-red-600">
                            {{ errors.email }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="text-xs font-bold text-esp-dark">
                            Contraseña
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Tu contraseña"
                            class="w-full rounded-xl border border-[#e7ddd5] bg-esp-paper px-4 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />

                        <p v-if="errors.password" class="text-xs text-red-600">
                            {{ errors.password }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="processing"
                        class="w-full rounded-xl bg-esp-primary px-4 py-3.5 text-sm font-extrabold text-white transition hover:brightness-95 disabled:opacity-60"
                    >
                        {{ processing ? 'Iniciando sesión...' : 'Iniciar sesión' }}
                    </button>
                </Form>

                <!-- Registro -->
                <Form
                    v-else
                    action="/register"
                    method="post"
                    :reset-on-success="['password', 'password_confirmation']"
                    v-slot="{ errors, processing }"
                    class="space-y-4"
                >
                    <div class="space-y-1.5">
                        <label for="name" class="text-xs font-bold text-esp-dark">
                            Nombre completo
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            autocomplete="name"
                            placeholder="Tu nombre"
                            class="w-full rounded-xl border border-[#e7ddd5] bg-esp-paper px-4 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />

                        <p v-if="errors.name" class="text-xs text-red-600">
                            {{ errors.name }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="register-email" class="text-xs font-bold text-esp-dark">
                            Correo electrónico
                        </label>

                        <input
                            id="register-email"
                            name="email"
                            type="email"
                            required
                            autocomplete="email"
                            placeholder="correo@ejemplo.com"
                            class="w-full rounded-xl border border-[#e7ddd5] bg-esp-paper px-4 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />

                        <p v-if="errors.email" class="text-xs text-red-600">
                            {{ errors.email }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="register-password" class="text-xs font-bold text-esp-dark">
                            Contraseña
                        </label>

                        <input
                            id="register-password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Crea una contraseña"
                            class="w-full rounded-xl border border-[#e7ddd5] bg-esp-paper px-4 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />

                        <p v-if="errors.password" class="text-xs text-red-600">
                            {{ errors.password }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="text-xs font-bold text-esp-dark">
                            Confirmar contraseña
                        </label>

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Repite tu contraseña"
                            class="w-full rounded-xl border border-[#e7ddd5] bg-esp-paper px-4 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />
                    </div>

                    <button
                        type="submit"
                        :disabled="processing"
                        class="w-full rounded-xl bg-esp-primary px-4 py-3.5 text-sm font-extrabold text-white transition hover:brightness-95 disabled:opacity-60"
                    >
                        {{ processing ? 'Creando cuenta...' : 'Crear cuenta' }}
                    </button>
                </Form>
            </section>

            <Link
                href="/menu"
                class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#efe5dd] bg-white px-4 py-3.5 text-sm font-extrabold text-esp-dark transition hover:border-esp-primary"
            >
                Continuar como invitado
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </Link>
        </template>

        <!-- Modal de detalle del pedido -->
        <div
            v-if="selectedOrder"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 backdrop-blur-sm sm:p-6"
            @click.self="closeOrder"
        >
            <section
                role="dialog"
                aria-modal="true"
                aria-labelledby="order-modal-title"
                class="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-3xl bg-esp-paper shadow-2xl"
            >
                <!-- Encabezado modal -->
                <header class="flex items-center justify-between bg-esp-dark px-5 py-4 text-white">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-orange-200">
                            Detalle del pedido
                        </p>

                        <h2 id="order-modal-title" class="mt-1 text-lg font-black">
                            #{{ selectedOrder.number }}
                        </h2>
                    </div>

                    <button
                        type="button"
                        aria-label="Cerrar detalle"
                        class="flex size-9 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20"
                        @click="closeOrder"
                    >
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </header>

                <!-- Contenido modal -->
                <div class="space-y-5 overflow-y-auto p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-esp-muted">Fecha del pedido</p>
                            <p class="mt-1 text-sm font-bold text-esp-dark">
                                {{ selectedOrder.createdAt }}
                            </p>
                        </div>

                        <span
                            class="rounded-full px-3 py-1.5 text-xs font-extrabold"
                            :class="statusClass(selectedOrder.status)"
                        >
                            {{ statusLabel(selectedOrder.status) }}
                        </span>
                    </div>

                    <div class="rounded-2xl border border-[#efe5dd] bg-white p-4">
                        <h3 class="mb-3 text-sm font-black text-esp-dark">
                            Productos
                        </h3>

                        <div class="space-y-4">
                            <div
                                v-for="item in selectedOrder.items"
                                :key="item.id"
                                class="flex gap-3"
                            >
                                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-esp-soft text-sm font-black text-esp-primary-dark">
                                    {{ item.quantity }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-extrabold text-esp-dark">
                                        {{ item.name }}
                                    </p>

                                    <p class="mt-0.5 text-xs text-esp-muted">
                                        {{ item.variant }}
                                    </p>

                                    <p
                                        v-if="item.extras.length"
                                        class="mt-1 text-xs text-esp-primary-dark"
                                    >
                                        <i class="bi bi-plus-circle mr-1" aria-hidden="true"></i>
                                        {{ item.extras.join(', ') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#efe5dd] bg-white p-4">
                        <p class="text-xs text-esp-muted">
                            Modalidad de entrega
                        </p>

                        <p class="mt-1 font-extrabold text-esp-dark">
                            <i class="bi bi-shop mr-1 text-esp-primary" aria-hidden="true"></i>
                            {{ serviceLabel(selectedOrder.service) }}
                        </p>

                        <div class="mt-4 border-t border-[#f1e9e3] pt-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-esp-dark">Total del pedido</span>

                                <span class="text-xl font-black text-esp-primary-dark">
                                    ${{ Number(selectedOrder.total).toFixed(2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones modal -->
                <footer class="flex gap-3 border-t border-[#efe5dd] bg-white p-4">
                    <button
                        type="button"
                        class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-[#efe5dd] px-3 py-3 text-sm font-bold text-esp-dark transition hover:bg-esp-paper"
                        @click="closeOrder"
                    >
                        Cerrar
                    </button>

                    <button
                        type="button"
                        class="flex flex-[1.5] items-center justify-center gap-2 rounded-xl bg-esp-primary px-3 py-3 text-sm font-extrabold text-white transition hover:brightness-95"
                        @click="printOrder"
                    >
                        <i class="bi bi-printer" aria-hidden="true"></i>
                        Imprimir comprobante
                    </button>
                </footer>
            </section>
        </div>
    </div>

    <!-- Comprobante exclusivo para impresión -->
    <section
        v-if="selectedOrder"
        class="mx-auto hidden w-full max-w-md bg-white p-8 text-black print:block"
    >
        <header class="border-b-2 border-dashed border-black pb-5 text-center">
            <h1 class="text-2xl font-black">La Esperanza</h1>
            <p class="mt-1 text-sm">Comprobante de pedido</p>
            <p class="mt-3 text-lg font-black">
                Pedido #{{ selectedOrder.number }}
            </p>
            <p class="mt-1 text-xs">
                {{ selectedOrder.createdAt }}
            </p>
        </header>

        <section class="space-y-2 border-b border-dashed border-black py-4 text-sm">
            <p>
                <strong>Cliente:</strong> {{ user?.name }}
            </p>

            <p>
                <strong>Modalidad:</strong> {{ serviceLabel(selectedOrder.service) }}
            </p>

            <p>
                <strong>Estado:</strong> {{ statusLabel(selectedOrder.status) }}
            </p>
        </section>

        <section class="space-y-4 border-b border-dashed border-black py-4">
            <h2 class="text-sm font-black uppercase">
                Detalle del pedido
            </h2>

            <div
                v-for="item in selectedOrder.items"
                :key="item.id"
                class="text-sm"
            >
                <p class="font-bold">
                    {{ item.quantity }} × {{ item.name }}
                </p>

                <p class="text-xs">
                    {{ item.variant }}
                </p>

                <p
                    v-if="item.extras.length"
                    class="mt-1 text-xs"
                >
                    Extras: {{ item.extras.join(', ') }}
                </p>
            </div>
        </section>

        <footer class="pt-4 text-center">
            <p class="text-lg font-black">
                Total: ${{ Number(selectedOrder.total).toFixed(2) }}
            </p>

            <p class="mt-5 text-xs">
                ¡Gracias por tu preferencia!
            </p>

            <p class="mt-1 text-[10px]">
                La Esperanza
            </p>
        </footer>
    </section>
</template>
