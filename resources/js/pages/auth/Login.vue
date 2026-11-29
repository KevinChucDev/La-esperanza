
<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3'
import { store } from '@/routes/login'
import { request } from '@/routes/password'

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password below to log in',
    },
})

defineProps<{
    status?: string
    canResetPassword: boolean
}>()
</script>

<template>
    <Head title="Log in" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <!-- Correo electrónico -->
            <div class="grid gap-2">
                <label for="email" class="text-sm font-medium">
                    Email address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    required
                    autofocus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.email" class="text-sm text-red-500">
                    {{ errors.email }}
                </p>
            </div>

            <!-- Contraseña -->
            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <label for="password" class="text-sm font-medium">
                        Password
                    </label>

                    <Link
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm underline underline-offset-4 hover:opacity-75"
                        :tabindex="5"
                    >
                        Forgot your password?
                    </Link>
                </div>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Password"
                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.password" class="text-sm text-red-500">
                    {{ errors.password }}
                </p>
            </div>

            <!-- Recordar sesión -->
            <div class="flex items-center gap-3">
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    value="1"
                    :tabindex="3"
                    class="h-4 w-4 rounded border-input accent-primary"
                />

                <label for="remember" class="text-sm font-medium">
                    Remember me
                </label>
            </div>

            <!-- Enviar formulario -->
            <button
                type="submit"
                class="mt-4 flex w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <span
                    v-if="processing"
                    class="h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"
                />

                {{ processing ? 'Logging in...' : 'Log in' }}
            </button>
        </div>
    </Form>
</template>
