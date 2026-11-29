
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import { update } from '@/routes/password'

defineOptions({
    layout: {
        title: 'Reset password',
        description: 'Please enter your new password below',
    },
})

const props = defineProps<{
    token: string
    email: string
    passwordRules: string
}>()

const inputEmail = ref(props.email)
</script>

<template>
    <Head title="Reset password" />

    <Form
        v-bind="update.form()"
        :transform="(data) => ({ ...data, token: props.token, email: inputEmail })"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
    >
        <div class="grid gap-6">
            <!-- Correo electrónico -->
            <div class="grid gap-2">
                <label for="email" class="text-sm font-medium">
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="email"
                    v-model="inputEmail"
                    readonly
                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.email" class="text-sm text-red-500">
                    {{ errors.email }}
                </p>
            </div>

            <!-- Nueva contraseña -->
            <div class="grid gap-2">
                <label for="password" class="text-sm font-medium">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    required
                    autofocus
                    placeholder="Password"
                    :passwordrules="props.passwordRules"
                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.password" class="text-sm text-red-500">
                    {{ errors.password }}
                </p>
            </div>

            <!-- Confirmar contraseña -->
            <div class="grid gap-2">
                <label for="password_confirmation" class="text-sm font-medium">
                    Confirm password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                    placeholder="Confirm password"
                    :passwordrules="props.passwordRules"
                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.password_confirmation" class="text-sm text-red-500">
                    {{ errors.password_confirmation }}
                </p>
            </div>

            <!-- Restablecer contraseña -->
            <button
                type="submit"
                class="mt-4 flex w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                :disabled="processing"
                data-test="reset-password-button"
            >
                <span
                    v-if="processing"
                    class="h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"
                />

                {{ processing ? 'Resetting...' : 'Reset password' }}
            </button>
        </div>
    </Form>
</template>
