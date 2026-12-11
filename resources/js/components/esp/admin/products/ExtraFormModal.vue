
<script setup lang="ts">
import { ref, watch } from 'vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import BaseInput from '@/components/esp/ui/BaseInput.vue'
import BaseModal from '@/components/esp/ui/BaseModal.vue'

type Extra = {
    id: number
    name: string
    price: number
    stock: number
}

const props = defineProps<{
    open: boolean
    extra: Extra | null
    processing?: boolean
    errors?: Record<string, string>
}>()

const emit = defineEmits<{
    close: []
    save: [data: {
        name: string
        price: number
        stock: number
    }]
}>()

const name = ref('')
const price = ref<number | string>(0)
const stock = ref<number | string>(0)

watch(
    () => props.open,
    open => {
        if (!open) return

        name.value = props.extra?.name ?? ''
        price.value = props.extra?.price ?? 0
        stock.value = props.extra?.stock ?? 0
    }
)

function save() {
    emit('save', {
        name: name.value.trim(),
        price: Number(price.value),
        stock: Number(stock.value),
    })
}
</script>

<template>
    <BaseModal
        :open="open"
        :title="extra ? 'Editar extra' : 'Nuevo extra'"
        @close="emit('close')"
    >
        <form @submit.prevent="save" class="space-y-5">
            <BaseInput
                id="extra-name"
                v-model="name"
                label="Nombre del extra"
                placeholder="Ej. Extra queso"
                required
            />

            <p v-if="errors?.name" class="text-xs text-red-600">
                {{ errors.name }}
            </p>

            <BaseInput
                id="extra-price"
                v-model="price"
                label="Precio adicional (MXN)"
                type="number"
                required
            />

            <p v-if="errors?.price" class="text-xs text-red-600">
                {{ errors.price }}
            </p>

            <BaseInput
                id="extra-stock"
                v-model="stock"
                label="Existencias disponibles"
                type="number"
                required
            />

            <p v-if="errors?.stock" class="text-xs text-red-600">
                {{ errors.stock }}
            </p>

            <p
                v-if="!extra"
                class="rounded-xl bg-esp-cream p-3 text-xs text-gray-600"
            >
                Este extra se asignará automáticamente a todos los productos que no sean bebidas.
            </p>

            <footer class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                <BaseButton
                    variant="outline"
                    type="button"
                    @click="emit('close')"
                >
                    Cancelar
                </BaseButton>

                <BaseButton type="submit" :disabled="processing">
                    {{ processing ? 'Guardando...' : 'Guardar extra' }}
                </BaseButton>
            </footer>
        </form>
    </BaseModal>
</template>
