<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/Esp/CustomerLayouts.vue'
import ProductCard from '@/Components/Esp/menu/ProductCard.vue'

defineOptions({
    layout: CustomerLayout
})
</script>

<template>
    <div class="space-y-6">
        <!-- Bienvenida -->
        <header class="space-y-3 pt-2">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-orange-700">
                La Esperanza · Hecho a tu gusto
            </p>

            <h1 class="text-4xl font-black leading-[1.08] tracking-tight text-esp-dark">
                ¡Algo rico<br />se te antoja!
            </h1>

            <p class="text-sm text-esp-muted">
                Pide sin registrarte. Elige, personaliza y listo.
            </p>
        </header>

        <!-- Hero -->
        <section
            aria-labelledby="hero-title"
            class="relative flex items-center gap-4 overflow-hidden rounded-[26px] bg-[linear-gradient(135deg,#ffcc9c,#f27e45)] p-5 text-[#542a17]"
        >
            <span
                aria-hidden="true"
                class="pointer-events-none absolute -right-12 top-12 size-44 rounded-full border-[28px] border-white/15"
            ></span>

            <div class="relative z-10 flex-1 space-y-2">
                <span class="inline-block rounded-full bg-orange-100 px-2.5 py-1 text-[10px] font-extrabold text-orange-800">
                    Recién hecho
                </span>

                <h2 id="hero-title" class="text-[22px] font-extrabold leading-tight">
                    Tu pedido empieza aquí.
                </h2>

                <p class="text-xs text-[#703b23]">
                    Fácil, rápido y a tu gusto.
                </p>
            </div>

            <figure class="relative z-10 w-2/5 shrink-0">
                <img
                    src="/images/esp/hero.jpg"
                    alt="Hamburguesas y hot dogs de La Esperanza"
                    class="aspect-square w-full rounded-full border-4 border-white/50 object-cover shadow-lg"
                />
            </figure>
        </section>

        <Link
            href="/menu"
            class="flex w-full items-center justify-center gap-2 rounded-esp-btn bg-esp-primary px-5 py-3.5 text-sm font-extrabold text-white shadow-md shadow-orange-500/20 transition hover:opacity-90"
        >
            Comenzar mi pedido
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </Link>

        <!-- Categorías -->
        <section aria-labelledby="categories-title" class="space-y-3">
            <h2 id="categories-title" class="text-[19px] font-extrabold text-esp-dark">
                ¿Qué se te antoja?
            </h2>

            <nav aria-label="Categorías del menú">
                <ul class="grid grid-cols-2 gap-3">
                    <li>
                        <Link
                            href="/menu?category=burgers"
                            class="block overflow-hidden rounded-esp-card border border-orange-100 bg-esp-paper pb-3 transition hover:border-esp-primary"
                        >
                            <span class="mb-3 grid h-28 place-items-center bg-[linear-gradient(160deg,#ffead0,#ffc699)]">
                                <i class="bi bi-egg-fried text-6xl text-orange-700" aria-hidden="true"></i>
                            </span>
                            <span class="block px-3 text-sm font-extrabold text-esp-dark">Hamburguesas</span>
                            <small class="block px-3 text-[11px] text-esp-muted">Jugosas y al momento</small>
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/menu?category=dogs"
                            class="block overflow-hidden rounded-esp-card border border-orange-100 bg-esp-paper pb-3 transition hover:border-esp-primary"
                        >
                            <span class="mb-3 grid h-28 place-items-center bg-[linear-gradient(160deg,#fce5d7,#ffb4a0)]">
                                <i class="bi bi-cup-fill text-6xl text-orange-700" aria-hidden="true"></i>
                            </span>
                            <span class="block px-3 text-sm font-extrabold text-esp-dark">Hot dogs</span>
                            <small class="block px-3 text-[11px] text-esp-muted">Clásicos y especiales</small>
                        </Link>
                    </li>
                </ul>
            </nav>
        </section>

        <!-- Productos destacados -->
        <section aria-labelledby="favorites-title" class="space-y-3">
            <header class="flex items-center justify-between">
                <h2 id="favorites-title" class="text-[19px] font-extrabold text-esp-dark">
                    Los favoritos
                </h2>

                <Link href="/menu" class="text-xs font-extrabold text-orange-700">
                    Ver todos
                </Link>
            </header>

            <ul class="grid grid-cols-1 gap-3">
                <li>
                    <ProductCard
                        :product="{
                            id: 1,
                            name: 'Hamburguesa clásica',
                            description: 'Carne a la plancha, lechuga, tomate y pan artesanal.',
                            price: 65,
                            image: '/images/esp/hamburguesa-clasica.jpg',
                            available: true
                        }"
                        @select="router.visit('/menu')"
                    />
                </li>

                <li>
                    <ProductCard
                        :product="{
                            id: 2,
                            name: 'Hot dog especial',
                            description: 'Salchicha, queso gratinado, tocino y aderezos.',
                            price: 55,
                            image: '/images/esp/hot-dog-especial.jpg',
                            available: true
                        }"
                        @select="router.visit('/menu')"
                    />
                </li>
            </ul>
        </section>

        <!-- Invitación al pedido -->
        <section
            aria-labelledby="cta-title"
            class="rounded-esp-card border border-dashed border-orange-300 bg-orange-50/60 p-5 text-center"
        >
            <i class="bi bi-receipt text-3xl text-orange-700" aria-hidden="true"></i>

            <h2 id="cta-title" class="mt-2 text-lg font-extrabold text-esp-dark">
                ¿Listo para ordenar?
            </h2>

            <p class="mt-1 text-xs text-esp-muted">
                Personaliza tu comida y disfruta de tu combinación favorita.
            </p>
        </section>

        <!-- Aviso de ofertas futuras -->
        <p class="rounded-esp-card border border-orange-200 bg-orange-50 p-3.5 text-xs leading-relaxed text-orange-900">
            <i class="bi bi-stars" aria-hidden="true"></i>
            <strong>Próximamente:</strong> ofertas especiales para clientes registrados.
            Podrás pedir como invitado siempre.
        </p>
    </div>
</template>