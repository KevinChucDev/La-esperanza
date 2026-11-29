
<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController'
import { edit } from '@/routes/profile'

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Profile settings',
                href: edit(),
            },
        ],
    },
})

const page = usePage()
const user = computed(() => page.props.auth.user)
</script>

<template>
    <Head title="Profile settings" />

    <h1 class="text-xl font-semibold">
        Profile settings
    </h1>

    <div class="mt-6 flex flex-col space-y-6">
        <div>
            <h2 class="text-lg font-medium">Profile</h2>
            <p class="text-sm text-muted-foreground">
                Update your name and email address.
            </p>
        </div>

        <Form
            v-bind="ProfileController.update.form()"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <!-- Nombre -->
            <div class="grid gap-2">
                <label for="name" class="text-sm font-medium">
                    Name
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    :value="user.name"
                    required
                    autocomplete="name"
                    placeholder="Full name"
                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.name" class="text-sm text-red-500">
                    {{ errors.name }}
                </p>
            </div>

            <!-- Correo electrónico -->
            <div class="grid gap-2">
                <label for="email" class="text-sm font-medium">
                    Email address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    :value="user.email"
                    required
                    autocomplete="username"
                    placeholder="Email address"
                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                />

                <p v-if="errors.email" class="text-sm text-red-500">
                    {{ errors.email }}
                </p>
            </div>

            <!-- Guardar cambios -->
            <div class="flex items-center gap-4">
                <button
                    type="submit"
                    :disabled="processing"
                    data-test="update-profile-button"
                    class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{ processing ? 'Saving...' : 'Save' }}
                </button>
            </div>
        </Form>
    </div>
</template>
