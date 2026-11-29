
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3'
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController'
import { edit } from '@/routes/security'

type Props = {
    passwordRules: string
}

const props = defineProps<Props>()

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Security settings',
                href: edit(),
            },
        ],
    },
})
</script>

<template>
    <Head title="Security settings" />

    <h1 class="sr-only">Security settings</h1>

    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-medium">Update password</h2>

            <p class="text-sm text-muted-foreground">
                Ensure your account is using a long, random password to stay secure.
            </p>
        </div>

        <Form
            v-bind="SecurityController.update.form()"
            :options="{ preserveScroll: true }"
            reset-on-success
            :reset-on-error="[
                'password',
                'password_confirmation',
                'current_password',
            ]"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <!-- Contraseña actual -->
            <div class="grid gap-2">
                <label for="current_password" class="text-sm font-medium">
                    Current password
                </label>

                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    placeholder="Current password"
                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.current_password" class="text-sm text-red-500">
                    {{ errors.current_password }}
                </p>
            </div>

            <!-- Nueva contraseña -->
            <div class="grid gap-2">
                <label for="password" class="text-sm font-medium">
                    New password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="New password"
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
                    required
                    autocomplete="new-password"
                    placeholder="Confirm password"
                    :passwordrules="props.passwordRules"
                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.password_confirmation" class="text-sm text-red-500">
                    {{ errors.password_confirmation }}
                </p>
            </div>

            <!-- Guardar cambios -->
            <div class="flex items-center gap-4">
                <button
                    type="submit"
                    :disabled="processing"
                    data-test="update-password-button"
                    class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:pointer-events-none disabled:opacity-50"
                >
                    {{ processing ? 'Saving...' : 'Save' }}
                </button>
            </div>
        </Form>
    </div>
</template>
