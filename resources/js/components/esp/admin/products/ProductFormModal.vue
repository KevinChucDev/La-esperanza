
<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import BaseInput from '@/components/esp/ui/BaseInput.vue'
import BaseModal from '@/components/esp/ui/BaseModal.vue'
import { formatPrice } from '@/lib/formatPrice'

type Variant = {
    id?: number
    name: string
    delta: number
    stock: number
}

type Extra = {
    id: number
    name: string
    price: number
}

type Product = {
    id: number
    name: string
    description: string
    category: string
    price: number
    stock: number
    image: string | null
    variants: Variant[]
    extraIds: number[]
}

const props = defineProps<{
    open: boolean
    product: Product | null
    extras: Extra[]
    processing?: boolean
    errors?: Record<string, string>
}>()

const emit = defineEmits<{
    close: []
    save: [data: {
        name: string
        description: string
        category: string
        price: number
        stock: number
        image: File | null
        variants: Variant[]
        extra_ids: number[]
    }]
}>()

const name = ref('')
const description = ref('')
const category = ref('burgers')
const price = ref<number | string>(0)
const stock = ref<number | string>(0)
const image = ref<File | null>(null)
const imagePreview = ref<string | null>(null)
const variants = ref<Variant[]>([])
const extraIds = ref<number[]>([])

const isEditing = computed(() => !!props.product)

function resetForm() {
    name.value = ''
    description.value = ''
    category.value = 'burgers'
    price.value = 0
    stock.value = 0
    image.value = null
    imagePreview.value = null
    variants.value = [
        { name: 'Normal', delta: 0, stock: 0 },
    ]
    extraIds.value = []
}

function loadProduct(product: Product | null) {
    resetForm()

    if (!product) return

    name.value = product.name
    description.value = product.description
    category.value = product.category
    price.value = product.price
    stock.value = product.stock
    imagePreview.value = product.image

    variants.value = product.variants.length
        ? product.variants.map(variant => ({
            id: variant.id,
            name: variant.name,
            delta: Number(variant.delta),
            stock: Number(variant.stock ?? 0),
        }))
        : [{ name: 'Normal', delta: 0, stock: 0 }]

    extraIds.value = [...product.extraIds]
}

watch(
    () => props.open,
    open => {
        if (open) loadProduct(props.product)
    }
)

function addVariant() {
    variants.value.push({
        name: '',
        delta: 0,
        stock: 0,
    })
}

function removeVariant(index: number) {
    if (variants.value.length <= 1) return

    variants.value.splice(index, 1)
}

function selectImage(event: Event) {
    const target = event.target as HTMLInputElement
    const file = target.files?.[0]

    if (!file) return

    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value)
    }

    image.value = file
    imagePreview.value = URL.createObjectURL(file)
}

function save() {
    emit('save', {
        name: name.value.trim(),
        description: description.value.trim(),
        category: category.value,
        price: Number(price.value),
        stock: Number(stock.value),
        image: image.value,
        variants: variants.value.map(variant => ({
            id: variant.id,
            name: variant.name.trim(),
            delta: Number(variant.delta || 0),
            stock: Number(variant.stock || 0),
        })),
        extra_ids: category.value === 'drinks'
            ? []
            : extraIds.value,
    })
}

onBeforeUnmount(() => {
    if (imagePreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value)
    }
})
</script>

<template>
    <BaseModal
        :open="open"
        :title="isEditing ? 'Editar producto' : 'Registrar producto'"
        @close="emit('close')"
    >
        <form
            @submit.prevent="save"
            class="max-h-[70vh] space-y-6 overflow-y-auto pr-1"
        >
            <!-- Información general -->
            <section class="space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-esp-dark">
                        Información del producto
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Datos que aparecerán en el menú de La Esperanza.
                    </p>
                </div>

                <BaseInput
                    id="product-name"
                    v-model="name"
                    label="Nombre del producto"
                    placeholder="Ej. Hamburguesa clásica"
                    required
                />

                <p v-if="errors?.name" class="text-xs text-red-600">
                    {{ errors.name }}
                </p>

                <div class="space-y-2">
                    <label
                        for="product-description"
                        class="block text-sm font-medium text-esp-dark"
                    >
                        Descripción
                    </label>

                    <textarea
                        id="product-description"
                        v-model="description"
                        rows="3"
                        required
                        placeholder="Describe los ingredientes o características..."
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 outline-none focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                    ></textarea>

                    <p v-if="errors?.description" class="text-xs text-red-600">
                        {{ errors.description }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label
                        for="product-category"
                        class="block text-sm font-medium text-esp-dark"
                    >
                        Categoría
                    </label>

                    <select
                        id="product-category"
                        v-model="category"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm text-gray-900 outline-none focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                    >
                        <option value="burgers">Hamburguesas</option>
                        <option value="dogs">Hot dogs</option>
                        <option value="drinks">Bebidas</option>
                    </select>
                </div>
            </section>

            <!-- Precio y existencias -->
            <section class="space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-esp-dark">
                        Precio y existencias
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Define el precio base y las unidades disponibles.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <BaseInput
                        id="product-price"
                        v-model="price"
                        label="Precio base (MXN)"
                        type="number"
                        required
                    />

                    <BaseInput
                        v-if="category !== 'drinks'"
                        id="product-stock"
                        v-model="stock"
                        label="Existencias"
                        type="number"
                        required
                    />
                </div>

                <p v-if="errors?.price" class="text-xs text-red-600">
                    {{ errors.price }}
                </p>

                <p v-if="errors?.stock" class="text-xs text-red-600">
                    {{ errors.stock }}
                </p>
            </section>

            <!-- Presentaciones de bebidas -->
            <section
                v-if="category === 'drinks'"
                class="space-y-4 rounded-xl border border-esp-border p-4"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-esp-dark">
                            Presentaciones
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Define los tamaños, precios adicionales y existencias de cada presentación.
                        </p>
                    </div>

                    <BaseButton
                        type="button"
                        variant="outline"
                        @click="addVariant"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Agregar
                    </BaseButton>
                </div>

                <div
                    v-for="(variant, index) in variants"
                    :key="variant.id ?? `new-${index}`"
                    class="space-y-3 rounded-xl bg-esp-cream/40 p-3"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-esp-dark">
                            Presentación {{ index + 1 }}
                        </span>

                        <button
                            v-if="variants.length > 1"
                            type="button"
                            @click="removeVariant(index)"
                            class="text-sm font-semibold text-red-600 hover:text-red-700"
                        >
                            <i class="bi bi-trash me-1"></i>
                            Quitar
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <BaseInput
                            :id="`variant-name-${index}`"
                            v-model="variant.name"
                            label="Nombre o tamaño"
                            placeholder="Ej. 600 ml"
                            required
                        />

                        <BaseInput
                            :id="`variant-delta-${index}`"
                            v-model="variant.delta"
                            label="Aumento de precio"
                            type="number"
                            required
                        />

                        <BaseInput
                            :id="`variant-stock-${index}`"
                            v-model="variant.stock"
                            label="Existencias"
                            type="number"
                            required
                        />
                    </div>

                    <p
                        v-if="errors?.[`variants.${index}.name`]"
                        class="text-xs text-red-600"
                    >
                        {{ errors[`variants.${index}.name`] }}
                    </p>

                    <p
                        v-if="errors?.[`variants.${index}.stock`]"
                        class="text-xs text-red-600"
                    >
                        {{ errors[`variants.${index}.stock`] }}
                    </p>
                </div>

                <p v-if="errors?.variants" class="text-xs text-red-600">
                    {{ errors.variants }}
                </p>
            </section>

            <!-- Imagen -->
            <section class="space-y-3">
                <div>
                    <h3 class="text-sm font-bold text-esp-dark">
                        Imagen del producto
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Puedes conservar la imagen actual o seleccionar otra.
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-esp-cream">
                        <img
                            v-if="imagePreview"
                            :src="imagePreview"
                            alt="Vista previa del producto"
                            class="h-full w-full object-cover"
                        />

                        <i
                            v-else
                            class="bi bi-image text-3xl text-esp-primary"
                        ></i>
                    </div>

                    <div class="min-w-0 flex-1">
                        <input
                            type="file"
                            accept="image/*"
                            @change="selectImage"
                            class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-esp-cream file:px-3 file:py-2 file:font-semibold file:text-esp-dark"
                        />

                        <p class="mt-2 text-xs text-gray-400">
                            Imagen JPG, PNG o similar. Máximo 5 MB.
                        </p>
                    </div>
                </div>

                <p v-if="errors?.image" class="text-xs text-red-600">
                    {{ errors.image }}
                </p>
            </section>

            <!-- Extras -->
            <section
                v-if="category !== 'drinks'"
                class="space-y-3"
            >
                <div>
                    <h3 class="text-sm font-bold text-esp-dark">
                        Ingredientes adicionales
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        Selecciona qué extras podrá agregar el cliente.
                    </p>
                </div>

                <label
                    v-for="extra in extras"
                    :key="extra.id"
                    class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-gray-100 p-3 transition hover:bg-esp-cream/40"
                >
                    <span class="flex items-center gap-3">
                        <input
                            v-model="extraIds"
                            type="checkbox"
                            :value="extra.id"
                            class="h-4 w-4 rounded border-gray-300 accent-esp-primary"
                        />

                        <span class="text-sm font-medium text-esp-dark">
                            {{ extra.name }}
                        </span>
                    </span>

                    <span class="text-xs font-semibold text-gray-600">
                        +{{ formatPrice(extra.price) }}
                    </span>
                </label>

                <p v-if="!extras.length" class="text-xs text-gray-400">
                    Todavía no hay ingredientes adicionales registrados.
                </p>
            </section>

            <p
                v-if="Object.keys(errors ?? {}).length"
                class="rounded-lg bg-red-50 p-3 text-xs text-red-600"
            >
                Revisa los campos marcados. No se pudo guardar el producto.
            </p>

            <!-- Acciones -->
            <footer class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                <BaseButton
                    variant="outline"
                    type="button"
                    @click="emit('close')"
                >
                    Cancelar
                </BaseButton>

                <BaseButton
                    type="submit"
                    :disabled="processing"
                >
                    {{ processing
                        ? 'Guardando...'
                        : isEditing
                            ? 'Guardar cambios'
                            : 'Registrar producto'
                    }}
                </BaseButton>
            </footer>
        </form>
    </BaseModal>
</template>
