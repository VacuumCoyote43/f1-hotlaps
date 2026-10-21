<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import Avatar from '@/components/Avatar.vue';
import CountUp from '@/components/CountUp.vue';
import CompeticionCard from '@/components/CompeticionCard.vue';
import EmptyState from '@/components/EmptyState.vue';
import Flag from '@/components/Flag.vue';
import Icon from '@/components/Icon.vue';
import LapTime from '@/components/LapTime.vue';
import UiButton from '@/components/UiButton.vue';
import { haceTiempo, nombreTanda } from '@/composables/tiempo';

const props = defineProps({
    stats: { type: Object, required: true },
    misCompeticiones: { type: Array, required: true },
    participando: { type: Array, required: true },
    abiertas: { type: Array, required: true },
    ultimasVueltas: { type: Array, required: true },
});

const user = computed(() => usePage().props.auth.user);

const saludo = computed(() => {
    const h = new Date().getHours();
    return h < 7 ? 'Sesión nocturna' : h < 14 ? 'Buenos días' : h < 21 ? 'Buenas tardes' : 'Buenas noches';
});

const tarjetas = computed(() => [
    { label: 'Competiciones', valor: props.stats.competiciones, icon: 'trophy' },
    { label: 'Vueltas', valor: props.stats.vueltas, icon: 'timer' },
    { label: 'Victorias', valor: props.stats.victorias, icon: 'crown', color: 'text-gold' },
    { label: 'Podios', valor: props.stats.podios, icon: 'sparkles', color: 'text-silver' },
    { label: 'Puntos', valor: props.stats.puntos, icon: 'bolt', color: 'text-brand-400' },
]);

const todas = computed(() => [...props.misCompeticiones, ...props.participando]);
</script>

<template>
    <Head title="Inicio" />

    <!-- Hero -->
    <section class="panel relative mb-8 overflow-hidden p-6 sm:p-8">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute -top-24 -right-24 size-96 rounded-full bg-brand/20 blur-3xl" />
            <div class="kerb absolute right-0 bottom-0 h-1.5 w-1/2 opacity-60 [mask-image:linear-gradient(90deg,transparent,black)]" />
        </div>
        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-5">
                <Avatar :user="user" size="xl" ring="ring-brand/60" class="hidden sm:inline-flex" />
                <div class="stagger">
                    <p class="eyebrow" style="--i: 0">{{ saludo }}</p>
                    <h1 class="mt-1 text-4xl font-black tracking-tight italic sm:text-5xl" style="--i: 1">
                        {{ user.name }}<span class="text-brand">.</span>
                    </h1>
                    <p class="mt-1 text-ink-soft" style="--i: 2">
                        <template v-if="todas.length"
                            >Tienes {{ todas.length }} {{ todas.length === 1 ? 'campeonato' : 'campeonatos' }} en marcha. ¡A por la
                            pole!</template
                        >
                        <template v-else>Todavía no corres en ningún campeonato.</template>
                    </p>
                </div>
            </div>
            <UiButton :href="route('competiciones.create')" icon="plus" size="lg">Nueva competición</UiButton>
        </div>

        <dl class="stagger relative mt-8 grid grid-cols-2 gap-3 sm:grid-cols-5">
            <div
                v-for="(t, i) in tarjetas"
                :key="t.label"
                class="rounded-xl bg-white/[0.03] p-4 ring-1 ring-white/5"
                :class="i === 4 && 'col-span-2 sm:col-span-1'"
                :style="{ '--i': i + 3 }"
            >
                <dt class="flex items-center gap-1.5 text-sm text-ink-muted">
                    <Icon :name="t.icon" :size="16" :class="t.color" /> {{ t.label }}
                </dt>
                <dd class="time mt-1 text-3xl font-bold"><CountUp :value="t.valor" :delay="i * 80" /></dd>
            </div>
        </dl>
    </section>

    <div class="grid gap-8 lg:grid-cols-[1fr_22rem]">
        <div class="space-y-10">
            <section>
                <div class="mb-4 flex items-end justify-between">
                    <h2 class="text-2xl font-bold tracking-tight">Mis competiciones</h2>
                    <Link :href="route('competiciones.index')" class="text-sm font-semibold text-ink-muted transition hover:text-ink">
                        Ver todas <Icon name="arrow-right" :size="14" class="inline" />
                    </Link>
                </div>
                <div v-if="misCompeticiones.length" class="stagger grid gap-4 md:grid-cols-2">
                    <CompeticionCard v-for="(c, i) in misCompeticiones" :key="c.id" :competicion="c" :style="{ '--i': i }" />
                </div>
                <EmptyState
                    v-else
                    icon="flag"
                    titulo="Aún no organizas ninguna"
                    texto="Crea tu campeonato, elige circuitos y sistema de puntos, e invita a tus amigos."
                >
                    <UiButton :href="route('competiciones.create')" icon="plus">Crear competición</UiButton>
                </EmptyState>
            </section>

            <section v-if="participando.length">
                <h2 class="mb-4 text-2xl font-bold tracking-tight">Participo en</h2>
                <div class="stagger grid gap-4 md:grid-cols-2">
                    <CompeticionCard v-for="(c, i) in participando" :key="c.id" :competicion="c" :style="{ '--i': i }" />
                </div>
            </section>

            <section v-if="abiertas.length">
                <div class="mb-4">
                    <h2 class="text-2xl font-bold tracking-tight">Parrillas abiertas</h2>
                    <p class="text-ink-muted">Competiciones públicas con plazas libres.</p>
                </div>
                <div class="stagger grid gap-4 md:grid-cols-2">
                    <CompeticionCard v-for="(c, i) in abiertas" :key="c.id" :competicion="c" unible :style="{ '--i': i }" />
                </div>
            </section>
        </div>

        <aside>
            <div class="panel sticky top-24 p-5">
                <h2 class="flex items-center gap-2 text-lg font-bold"><Icon name="timer" class="text-brand-400" /> Tus últimas vueltas</h2>
                <ol v-if="ultimasVueltas.length" class="stagger mt-4 space-y-1">
                    <li v-for="(v, i) in ultimasVueltas" :key="v.id" :style="{ '--i': i }">
                        <Link
                            :href="route('circuitos.show', [v.competicion.id, v.circuito.id])"
                            class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/[0.05]"
                        >
                            <Flag :codigo="v.circuito.codigo" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold">{{ v.circuito.nombre }}</span>
                                <span class="block truncate text-xs text-ink-muted">
                                    {{ nombreTanda(v.tanda) }} · {{ haceTiempo(v.fecha) }}
                                </span>
                            </span>
                            <LapTime :vuelta="v" />
                        </Link>
                    </li>
                </ol>
                <p v-else class="mt-4 text-sm text-ink-muted">Cuando registres vueltas aparecerán aquí.</p>
            </div>
        </aside>
    </div>
</template>
