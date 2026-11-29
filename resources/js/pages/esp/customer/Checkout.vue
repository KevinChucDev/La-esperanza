
<script setup lang="ts">
import { computed, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import { useOrder } from '@/composables/useOrder'
import { formatPrice } from '@/lib/formatPrice'
import type { ServiceMethod } from '@/types/esp'

defineOptions({
    layout: CustomerLayout
})

const page = usePage()
const user = computed(() => page.props.auth.user)

const DELIVERY_COST = 30

const {
    orderItems,
    totalUnits,
    subtotal,
    formattedSubtotal,
    clearOrder
} = useOrder()

const customerName = ref(user.value?.name ?? '')
const phone = ref('')
const service = ref<ServiceMethod>('pickup')
const address = ref('')
const tableNumber = ref('')
const notes = ref('')
const formError = ref('')

const hasItems = computed(() => orderItems.value.length > 0)

const shippingCost = computed(() =>
    service.value === 'delivery' ? DELIVERY_COST : 0
)

const total = computed(() => subtotal.value + shippingCost.value)

const formattedTotal = computed(() => formatPrice(total.value))

const serviceOptions: {
    value: ServiceMethod
    label: string
    description: string
    icon: string
}[] = [
    {
        value: 'dine_in',
        label: 'Comer aquí',
        description: 'Disfruta tu pedido en el restaurante',
        icon: 'shop'
    },
    {
        value: 'pickup',
        label: 'Ir a buscar',
        description: 'Pasa por tu pedido al local',
        icon: 'bag-check'
    },
    {
        value: 'delivery',
        label: 'A domicilio',
        description: 'Recibe tu pedido en casa',
        icon: 'bicycle'
    }
]

function submitOrder() {
    formError.value = ''

    const cleanName = customerName.value.trim()
    const cleanPhone = phone.value.trim()
    const cleanAddress = address.value.trim()

    if (!hasItems.value) {
        formError.value = 'Tu pedido está vacío.'
        return
    }

    if (!cleanName) {
        formError.value = 'Escribe tu nombre para identificar tu pedido.'
        return
    }

    if (service.value !== 'dine_in' && !cleanPhone) {
        formError.value = 'Necesitamos tu teléfono para contactarte.'
        return
    }

    if (service.value === 'delivery' && !cleanAddress) {
        formError.value = 'Escribe la dirección donde entregaremos tu pedido.'
        return
    }

    router.post('/pedidos', {
        customer_name: cleanName,
        phone: cleanPhone || null,
        service: service.value,
        table_number: service.value === 'dine_in'
            ? tableNumber.value.trim() || null
            : null,
        address: service.value === 'delivery'
            ? cleanAddress
            : null,
        notes: notes.value.trim() || null,
        items: orderItems.value.map(item => ({
            product_id: item.product.id,
            variant_id: item.variant.id,
            extra_ids: item.extras.map(extra => extra.id),
            quantity: item.quantity
        }))
    }, {
        onError: errors => {
            formError.value = Object.values(errors)[0]
                || 'No se pudo registrar el pedido.'
        },
        onSuccess: () => {
            clearOrder()
        }
    })
}
</script>

<template>
    <div class="space-y-6">
        <!-- Progreso -->
        <nav aria-label="Progreso del pedido" class="space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-esp-muted">
                <span>Paso 4 de 4 · Confirmación</span>
                <span class="text-esp-primary-dark">100%</span>
            </div>

            <ol class="grid grid-cols-4 gap-2" aria-hidden="true">
                <li
                    v-for="step in 4"
                    :key="step"
                    class="h-2 rounded-full bg-esp-primary"
                ></li>
            </ol>
        </nav>

        <!-- Formulario -->
        <div
            v-if="hasItems"
            class="grid gap-6 lg:grid-cols-12 lg:items-start"
        >
            <form
                novalidate
                class="space-y-6 rounded-esp-card border border-esp-border bg-esp-paper p-5 lg:col-span-7"
                @submit.prevent="submitOrder"
            >
                <header class="space-y-1">
                    <h1 class="text-2xl font-black tracking-tight text-esp-dark">
                        Finalizar pedido
                    </h1>

                    <p class="text-sm text-esp-muted">
                        Completa tus datos para preparar tu pedido.
                    </p>
                </header>

                <!-- Nombre -->
                <div class="space-y-1.5">
                    <label
                        for="customer-name"
                        class="block text-sm font-extrabold text-esp-dark"
                    >
                        Tu nombre *
                    </label>

                    <input
                        id="customer-name"
                        v-model="customerName"
                        type="text"
                        autocomplete="name"
                        placeholder="Ej. Sofía Ramírez"
                        :readonly="!!user"
                        class="w-full rounded-xl border border-esp-border bg-esp-cream/50 px-4 py-3 text-sm text-esp-dark focus:border-esp-primary focus:outline-none read-only:cursor-not-allowed read-only:opacity-75"
                    />

                    <p v-if="user" class="text-xs text-esp-muted">
                        Nombre de tu cuenta.
                    </p>
                </div>

                <!-- Modalidad -->
                <fieldset class="space-y-2.5">
                    <legend class="text-sm font-extrabold uppercase tracking-wider text-esp-dark">
                        ¿Cómo quieres recibir tu pedido?
                    </legend>

                    <div class="grid gap-2.5">
                        <label
                            v-for="option in serviceOptions"
                            :key="option.value"
                            class="flex cursor-pointer items-center gap-3 rounded-xl border p-3.5 transition"
                            :class="service === option.value
                                ? 'border-esp-primary bg-esp-soft'
                                : 'border-esp-border bg-esp-paper'"
                        >
                            <input
                                v-model="service"
                                type="radio"
                                name="service"
                                :value="option.value"
                                class="accent-esp-primary"
                            />

                            <i
                                :class="`bi bi-${option.icon}`"
                                class="text-xl text-esp-primary"
                                aria-hidden="true"
                            ></i>

                            <span>
                                <span class="block text-sm font-extrabold text-esp-dark">
                                    {{ option.label }}
                                </span>

                                <span class="block text-xs text-esp-muted">
                                    {{ option.description }}
                                </span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <!-- Teléfono -->
                <div v-if="service !== 'dine_in'" class="space-y-1.5">
                    <label
                        for="customer-phone"
                        class="block text-sm font-extrabold text-esp-dark"
                    >
                        Teléfono *
                    </label>

                    <input
                        id="customer-phone"
                        v-model="phone"
                        type="tel"
                        autocomplete="tel"
                        placeholder="Tu número de contacto"
                        class="w-full rounded-xl border border-esp-border bg-esp-cream/50 px-4 py-3 text-sm text-esp-dark focus:border-esp-primary focus:outline-none"
                    />
                </div>

                <!-- Mesa -->
                <div v-if="service === 'dine_in'" class="space-y-1.5">
                    <label
                        for="table-number"
                        class="block text-sm font-extrabold text-esp-dark"
                    >
                        Número de mesa (opcional)
                    </label>

                    <input
                        id="table-number"
                        v-model="tableNumber"
                        type="text"
                        placeholder="Ej. Mesa 4"
                        class="w-full rounded-xl border border-esp-border bg-esp-cream/50 px-4 py-3 text-sm text-esp-dark focus:border-esp-primary focus:outline-none"
                    />
                </div>

                <!-- Dirección -->
                <div v-if="service === 'delivery'" class="space-y-1.5">
                    <label
                        for="delivery-address"
                        class="block text-sm font-extrabold text-esp-dark"
                    >
                        Dirección de entrega *
                    </label>

                    <textarea
                        id="delivery-address"
                        v-model="address"
                        rows="3"
                        autocomplete="street-address"
                        placeholder="Calle, número, colonia y referencias"
                        class="w-full rounded-xl border border-esp-border bg-esp-cream/50 px-4 py-3 text-sm text-esp-dark focus:border-esp-primary focus:outline-none"
                    ></textarea>

                    <p class="text-xs text-esp-muted">
                        Costo de envío: {{ formatPrice(DELIVERY_COST) }}
                    </p>
                </div>

                <!-- Notas -->
                <div class="space-y-1.5">
                    <label
                        for="order-notes"
                        class="block text-sm font-extrabold text-esp-dark"
                    >
                        Notas o indicaciones (opcional)
                    </label>

                    <textarea
                        id="order-notes"
                        v-model="notes"
                        rows="2"
                        placeholder="Alguna indicación para preparar tu pedido"
                        class="w-full rounded-xl border border-esp-border bg-esp-cream/50 px-4 py-3 text-sm text-esp-dark focus:border-esp-primary focus:outline-none"
                    ></textarea>
                </div>

                <p
                    v-if="formError"
                    role="alert"
                    class="text-sm font-bold text-esp-red"
                >
                    {{ formError }}
                </p>

                <div class="flex flex-col gap-2.5 border-t border-esp-border pt-4 sm:flex-row">
                    <BaseButton
                        variant="ghost"
                        href="/pedido"
                        class="sm:w-auto"
                    >
                        Volver a revisar
                    </BaseButton>

                    <BaseButton type="submit" block>
                        Confirmar pedido · {{ formattedTotal }}
                    </BaseButton>
                </div>
            </form>

            <!-- Resumen -->
            <aside
                aria-label="Resumen de tu pedido"
                class="space-y-4 rounded-esp-card border border-esp-border bg-esp-paper p-5 lg:col-span-5"
            >
                <h2 class="text-lg font-extrabold text-esp-dark">
                    Tu orden
                </h2>

                <ul class="divide-y divide-esp-border text-sm">
                    <li
                        v-for="item in orderItems"
                        :key="item.id"
                        class="flex items-start justify-between gap-3 py-2.5 first:pt-0"
                    >
                        <div>
                            <p class="font-bold text-esp-dark">
                                {{ item.quantity }}x {{ item.product.name }}
                            </p>

                            <p class="text-xs text-esp-muted">
                                {{ item.variant.name }}

                                <span v-if="item.extras.length">
                                    · {{ item.extras.map(extra => extra.name).join(', ') }}
                                </span>
                            </p>
                        </div>

                        <span class="font-extrabold text-esp-dark">
                            {{ formatPrice(item.unitPrice * item.quantity) }}
                        </span>
                    </li>
                </ul>

                <dl class="space-y-2 border-t border-esp-border pt-3 text-sm">
                    <div class="flex justify-between text-esp-muted">
                        <dt>Total de artículos</dt>
                        <dd class="font-bold text-esp-dark">
                            {{ totalUnits }}
                        </dd>
                    </div>

                    <div class="flex justify-between">
                        <dt class="font-bold text-esp-dark">Subtotal</dt>
                        <dd class="font-bold text-esp-dark">
                            {{ formattedSubtotal }}
                        </dd>
                    </div>

                    <div class="flex justify-between">
                        <dt class="text-esp-muted">Envío</dt>
                        <dd class="font-bold text-esp-dark">
                            {{ formatPrice(shippingCost) }}
                        </dd>
                    </div>

                    <div class="flex justify-between border-t border-esp-border pt-3 text-base">
                        <dt class="font-extrabold text-esp-dark">Total</dt>
                        <dd class="text-xl font-black text-esp-primary">
                            {{ formattedTotal }}
                        </dd>
                    </div>
                </dl>
            </aside>
        </div>

        <!-- Pedido vacío -->
        <section
            v-else
            class="space-y-4 rounded-esp-card border border-esp-border bg-esp-paper p-8 text-center"
        >
            <i
                class="bi bi-bag-x text-4xl text-esp-primary"
                aria-hidden="true"
            ></i>

            <h1 class="text-xl font-extrabold text-esp-dark">
                No tienes productos para confirmar
            </h1>

            <p class="text-sm text-esp-muted">
                Agrega productos desde el menú para continuar.
            </p>

            <BaseButton href="/menu">
                Ir al menú
            </BaseButton>
        </section>
    </div>
</template>
