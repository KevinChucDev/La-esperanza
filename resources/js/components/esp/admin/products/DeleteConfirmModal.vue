
<script setup lang="ts">
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import BaseModal from '@/components/esp/ui/BaseModal.vue'

defineProps<{
    open: boolean
    title: string
    message: string
    itemName: string
    processing?: boolean
}>()

const emit = defineEmits<{
    close: []
    confirm: []
}>()
</script>

<template>
    <BaseModal
        :open="open"
        :title="title"
        @close="emit('close')"
    >
        <div class="space-y-5">
            <p class="text-sm leading-relaxed text-gray-600">
                {{ message }}
                <strong class="text-esp-dark">{{ itemName }}</strong>?
            </p>

            <div class="flex justify-end gap-2">
                <BaseButton
                    variant="outline"
                    type="button"
                    @click="emit('close')"
                >
                    Cancelar
                </BaseButton>

                <BaseButton
                    variant="dark"
                    type="button"
                    :disabled="processing"
                    @click="emit('confirm')"
                >
                    {{ processing ? 'Eliminando...' : 'Eliminar' }}
                </BaseButton>
            </div>
        </div>
    </BaseModal>
</template>
