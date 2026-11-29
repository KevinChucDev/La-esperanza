<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import CustomerLayout from '@/layouts/esp/CustomerLayout.vue'
import BaseButton from '@/components/esp/ui/BaseButton.vue'
import { useOrder } from '@/composables/useOrder'

const { totalUnits, formattedSubtotal } = useOrder()

defineOptions({
    layout: CustomerLayout
})
</script>

<template>
    <div class="space-y-8 md:space-y-12">
        <!-- Bienvenida + hero -->
        <div class="grid gap-6 md:grid-cols-2 md:items-center md:gap-10">
            <header class="space-y-3 pt-2 md:col-start-1 md:self-end">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-esp-primary-dark">
                    La Esperanza · Hecho a tu gusto
                </p>

                <h1 class="text-[34px] font-black leading-[1.08] tracking-tight text-esp-dark md:text-5xl">
                    ¡Algo rico<br />se te antoja!
                </h1>

                <p class="text-sm text-esp-muted md:text-base">
                    Pide sin registrarte. Elige, personaliza y listo.
                </p>
            </header>

            <section
                aria-labelledby="hero-title"
                class="relative flex h-[204px] items-center overflow-hidden rounded-[26px] bg-[linear-gradient(135deg,#ffcc9c,#f27e45)] p-[22px] text-[#542a17] md:col-start-2 md:row-span-2 md:row-start-1 md:h-[340px] md:p-10"
            >
                <span
                    aria-hidden="true"
                    class="pointer-events-none absolute -right-12 top-12 size-[185px] rounded-full border-[28px] border-white/15 md:size-[280px]"
                ></span>

                <img
                    src="/images/hamburgo.png"
                    alt=""
                    class="absolute -bottom-2 right-0 w-[155px] -rotate-[13deg] drop-shadow-[8px_14px_10px_rgba(145,65,29,0.32)] md:bottom-0 md:right-6 md:w-[290px]"
                />

                <div class="relative z-10 w-[60%] space-y-2 md:w-1/2">
                    <span class="inline-block rounded-full bg-orange-100 px-2.5 py-1 text-[10px] font-extrabold text-orange-800">
                        Recién hecho
                    </span>

                    <h2 id="hero-title" class="text-[22px] font-extrabold leading-tight md:text-3xl">
                        Tu pedido empieza aquí.
                    </h2>

                    <p class="text-xs text-[#703b23] md:text-sm">
                        Fácil, rápido y a tu gusto.
                    </p>
                </div>
            </section>

            <div class="md:col-start-1 md:max-w-xs md:self-start">
                <BaseButton href="/menu" block>
                    Comenzar mi pedido
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </BaseButton>
            </div>
        </div>

        <!-- Indicador de pedido activo -->
        <section
            v-if="totalUnits > 0"
            aria-label="Resumen de tu pedido actual"
            class="rounded-esp-card border border-esp-primary/40 bg-esp-paper p-4 sm:p-5"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-esp-soft text-esp-primary">
                        <i class="bi bi-bag-check-fill text-xl" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-esp-primary-dark">
                            Pedido en curso
                        </p>
                        <p class="text-base font-black text-esp-dark">
                            {{ totalUnits }} {{ totalUnits === 1 ? 'producto' : 'productos' }} · {{ formattedSubtotal }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <BaseButton variant="ghost" size="sm" href="/menu">
                        Seguir pidiendo
                    </BaseButton>
                    <BaseButton size="sm" href="/pedido">
                        Revisar pedido
                    </BaseButton>
                </div>
            </div>
        </section>

        <!-- Categorías -->
        <section aria-labelledby="categories-title" class="space-y-3">
            <h2 id="categories-title" class="text-[19px] font-extrabold text-esp-dark md:text-2xl">
                ¿Qué se te antoja?
            </h2>

            <nav aria-label="Categorías del menú">
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-5">
                    <li>
                        <Link
                            href="/menu?category=burgers"
                            class="esp-glass block overflow-hidden rounded-[20px] border border-[#f0e4db] bg-esp-paper pb-3.5 transition hover:border-esp-primary"
                        >
                            <span class="mb-3 grid h-[110px] place-items-center bg-[linear-gradient(160deg,#ffead0,#ffc699)] md:h-[140px]">
                                <img
                                    src="/images/hamburgo.png"
                                    alt=""
                                    class="h-[84px] w-auto object-contain drop-shadow-[0_8px_6px_rgba(145,65,29,0.25)] md:h-[108px]"
                                />
                            </span>
                            <span class="block px-3 text-sm font-extrabold text-esp-dark">Hamburguesas</span>
                            <small class="block px-3 text-[11px] text-esp-muted">Jugosas y al momento</small>
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/menu?category=dogs"
                            class="esp-glass block overflow-hidden rounded-[20px] border border-[#f0e4db] bg-esp-paper pb-3.5 transition hover:border-esp-primary"
                        >
                            <span class="mb-3 grid h-[110px] place-items-center bg-[linear-gradient(160deg,#fce5d7,#ffb4a0)] md:h-[140px]">
                                <img
                                    src="/images/hot-dog.png"
                                    alt=""
                                    class="h-[84px] w-auto object-contain drop-shadow-[0_8px_6px_rgba(163,62,25,0.25)] md:h-[108px]"
                                />
                            </span>
                            <span class="block px-3 text-sm font-extrabold text-esp-dark">Hot dogs</span>
                            <small class="block px-3 text-[11px] text-esp-muted">Clásicos y especiales</small>
                        </Link>
                    </li>

                    <li class="hidden sm:block">
                        <Link
                            href="/menu?category=drinks"
                            class="esp-glass block overflow-hidden rounded-[20px] border border-[#f0e4db] bg-esp-paper pb-3.5 transition hover:border-esp-primary"
                        >
                            <span class="mb-3 grid h-[110px] place-items-center bg-[linear-gradient(160deg,#e5ecfb,#bbccef)] md:h-[140px]">
                                <img
                                    src="/images/soda.png"
                                    alt=""
                                    class="h-[84px] w-auto object-contain drop-shadow-[0_8px_6px_rgba(61,90,138,0.25)] md:h-[108px]"
                                />
                            </span>
                            <span class="block px-3 text-sm font-extrabold text-esp-dark">Bebidas</span>
                            <small class="block px-3 text-[11px] text-esp-muted">Frías para acompañar</small>
                        </Link>
                    </li>
                </ul>
            </nav>
        </section>
    </div>
</template>