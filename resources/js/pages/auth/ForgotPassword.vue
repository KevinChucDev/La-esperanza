
<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3'
import { login } from '@/routes'
import { email } from '@/routes/password'

defineOptions({
    layout: {
        title: 'Forgot password',
        description: 'Enter your email to receive a password reset link',
    },
})

defineProps<{
    status?: string
}>()
</script>

<template>
    <Head title="Forgot password" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        {{ status }}
    </div>

    <div class="space-y-6">
        <Form
            v-bind="email.form()"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <label for="email" class="text-sm font-medium">
                    Email address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="email"
                    autofocus
                    required
                    placeholder="email@example.com"
                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.email" class="text-sm text-red-500">
                    {{ errors.email }}
                </p>
            </div>

            <div class="my-6 flex items-center justify-start">
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                    :disabled="processing"
                    data-test="email-password-reset-link-button"
                >
                    <span
                        v-if="processing"
                        class="h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"
                    />

                    {{ processing ? 'Sending...' : 'Email password reset link' }}
                </button>
            </div>
        </Form>

        <div class="space-x-1 text-center text-sm text-muted-foreground">
            <span>Or, return to</span>

            <Link
                :href="login()"
                class="underline underline-offset-4 hover:opacity-75"
            >
                log in
            </Link>
        </div>
    </div>
</template>
