
<script setup lang="ts">
import { computed, ref } from 'vue'
import { Form, Head, Link, usePage } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'

const mode = ref<'login' | 'register'>('login')

const page = usePage()
const user = computed(() => page.props.auth.user)

defineOptions({
    layout: CustomerLayout
})
</script>

<template>
    <Head title="Tu cuenta" />

    <div class="mx-auto max-w-md space-y-5">

        <!-- Usuario autenticado -->
        <section v-if="user" class="space-y-5">
            <header class="space-y-1 pt-2">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-esp-primary-dark">
                    Tu espacio
                </p>

                <h1 class="text-[28px] font-black leading-tight tracking-tight text-esp-dark">
                    ¡Hola, {{ user.name }}!
                </h1>

                <p class="text-[13px] text-esp-muted">
                    Ya tienes una sesión activa.
                </p>
            </header>

            <!-- Información de la cuenta -->
            <section class="rounded-esp-card border border-[#efe5dd] bg-esp-paper p-4">
                <div class="flex items-center gap-3">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-esp-soft text-esp-primary">
                        <i class="bi bi-person-fill text-xl" aria-hidden="true"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-extrabold text-esp-dark">
                            {{ user.name }}
                        </p>

                        <p class="truncate text-xs text-esp-muted">
                            {{ user.email }}
                        </p>
                    </div>
                </div>
            </section>

            <Link
                href="/menu"
                class="flex w-full items-center justify-center gap-2 rounded-[13px] bg-esp-primary px-4 py-3 text-sm font-extrabold text-white transition hover:brightness-95"
            >
                Hacer un pedido
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </Link>

            <!-- Cerrar sesión -->
            <Form action="/logout" method="post">
                <button
                    type="submit"
                    class="w-full rounded-[13px] border border-[#efe5dd] bg-white px-4 py-3 text-sm font-bold text-esp-dark transition hover:border-esp-primary"
                >
                    <i class="bi bi-box-arrow-right mr-2" aria-hidden="true"></i>
                    Cerrar sesión
                </button>
            </Form>
        </section>

        <!-- Visitante: login y registro -->
        <template v-else>

            <!-- Encabezado -->
            <header class="space-y-1 pt-2">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-esp-primary-dark">
                    Tu espacio
                </p>

                <h1 class="text-[28px] font-black leading-tight tracking-tight text-esp-dark">
                    Tu cuenta
                </h1>

                <p class="text-[13px] text-esp-muted">
                    Pedir como invitado siempre está permitido.
                </p>
            </header>

            <!-- Formulario -->
            <section class="rounded-esp-card border border-[#efe5dd] bg-esp-paper p-4 sm:p-5">
                <h2 class="text-base font-extrabold text-esp-dark">
                    {{ mode === 'login' ? 'Inicia sesión' : 'Crea tu cuenta' }}
                </h2>

                <p class="mb-4 mt-1 text-xs text-esp-muted">
                    {{
                        mode === 'login'
                            ? 'Ingresa tus datos para acceder a tu cuenta.'
                            : 'Regístrate para crear tu cuenta de cliente.'
                    }}
                </p>

                <!-- Iniciar sesión -->
                <Form
                    v-if="mode === 'login'"
                    action="/login"
                    method="post"
                    :reset-on-success="['password']"
                    v-slot="{ errors, processing }"
                    class="space-y-3"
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
                            class="w-full rounded-[13px] border border-[#e7ddd5] bg-white px-3 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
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
                            class="w-full rounded-[13px] border border-[#e7ddd5] bg-white px-3 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />

                        <p v-if="errors.password" class="text-xs text-red-600">
                            {{ errors.password }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="processing"
                        class="w-full rounded-[13px] bg-esp-primary px-4 py-3 text-sm font-extrabold text-white shadow-md shadow-orange-500/15 transition hover:brightness-95 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {{ processing ? 'Iniciando sesión...' : 'Iniciar sesión' }}
                    </button>

                    <button
                        type="button"
                        class="pt-1 text-xs font-extrabold text-esp-primary-dark"
                        @click="mode = 'register'"
                    >
                        ¿Aún no tienes cuenta? Regístrate
                    </button>
                </Form>

                <!-- Registro -->
                <Form
                    v-else
                    action="/register"
                    method="post"
                    :reset-on-success="['password', 'password_confirmation']"
                    v-slot="{ errors, processing }"
                    class="space-y-3"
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
                            class="w-full rounded-[13px] border border-[#e7ddd5] bg-white px-3 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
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
                            class="w-full rounded-[13px] border border-[#e7ddd5] bg-white px-3 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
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
                            class="w-full rounded-[13px] border border-[#e7ddd5] bg-white px-3 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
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
                            class="w-full rounded-[13px] border border-[#e7ddd5] bg-white px-3 py-3 text-sm text-esp-dark outline-none transition focus:border-esp-primary focus:ring-2 focus:ring-esp-primary/20"
                        />
                    </div>

                    <button
                        type="submit"
                        :disabled="processing"
                        class="w-full rounded-[13px] bg-esp-primary px-4 py-3 text-sm font-extrabold text-white shadow-md shadow-orange-500/15 transition hover:brightness-95 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {{ processing ? 'Creando cuenta...' : 'Crear cuenta' }}
                    </button>

                    <button
                        type="button"
                        class="pt-1 text-xs font-extrabold text-esp-primary-dark"
                        @click="mode = 'login'"
                    >
                        ¿Ya tienes cuenta? Inicia sesión
                    </button>
                </Form>
            </section>

            <!-- Continuar como invitado -->
            <Link
                href="/menu"
                class="flex w-full items-center justify-center rounded-[13px] border border-[#efe5dd] bg-white px-4 py-3 text-sm font-extrabold text-esp-dark transition hover:border-esp-primary"
            >
                Continuar como invitado
                <i class="bi bi-arrow-right ml-2" aria-hidden="true"></i>
            </Link>

            
        </template>
    </div>
</template>
