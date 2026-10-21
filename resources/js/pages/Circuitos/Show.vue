<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, usePage, usePoll } from '@inertiajs/vue3';
import Avatar from '@/components/Avatar.vue';
import EmptyState from '@/components/EmptyState.vue';
import Flag from '@/components/Flag.vue';
import Icon from '@/components/Icon.vue';
import LapTime from '@/components/LapTime.vue';
import UiButton from '@/components/UiButton.vue';
import VueltaModal from '@/components/VueltaModal.vue';
import { fechaCorta, formatGap, formatTiempo, nombreTanda } from '@/composables/tiempo';

const props = defineProps({
    competicion: { type: Object, required: true },
    circuito: { type: Object, required: true },
    navegacion: { type: Object, required: true },
    clasificacion: { type: Array, required: true },
    sinTiempo: { type: Array, required: true },
    libres: { type: Array, required: true },
    pilotos: { type: Array, required: true },
    permisos: { type: Object, required: true },
});

const yo = computed(() => usePage().props.auth.user.id);
const c = computed(() => props.competicion);

// Cronometraje en directo mientras el circuito está abierto
const { start, stop, polling } = usePoll(5000, { only: ['clasificacion', 'sinTiempo', 'libres', 'pilotos'] }, { autoStart: false });
watch(
    () => props.circuito.finalizado,
    (fin) => (fin ? stop() : start()),
    { immediate: true },
);

const seleccionables = computed(() => {
    if (props.circuito.finalizado) return [];
    if (props.permisos.organizador) return props.pilotos.map((p) => p.user.id);
    return props.permisos.participo ? [yo.value] : [];
});
const puedeRegistrar = computed(() => seleccionables.value.length > 0);

function puedeEditar(userId) {
    return !props.circuito.finalizado && (props.permisos.organizador || userId === yo.value);
}

// Récords para colorear: morado = vuelta más rápida (tandas puntuables), verde = mejor personal
const mejorGlobal = computed(() => props.clasificacion[0]?.tiempo ?? null);
const mejorLibres = computed(() => props.libres[0]?.tiempo ?? null);

function marca(vuelta, pilot) {
    if (!vuelta.valida) return null;
    const validas = pilot.vueltas.filter((v) => v.valida && (vuelta.tanda === 0 ? v.tanda === 0 : v.tanda > 0));
    const mejorPropia = Math.min(...validas.map((v) => v.tiempo));
    const mejor = vuelta.tanda === 0 ? mejorLibres.value : mejorGlobal.value;
    if (vuelta.tiempo === mejor) return 'purple';
    if (vuelta.tiempo === mejorPropia) return 'green';
    return null;
}

const tandas = computed(() => [...(c.value.intentos_libres > 0 ? [0] : []), ...Array.from({ length: c.value.tandas }, (_, i) => i + 1)]);
const limite = (t) => (t === 0 ? c.value.intentos_libres : c.value.intentos);

function celda(pilot, tanda, intento) {
    return pilot.vueltas.find((v) => v.tanda === tanda && v.vuelta === intento) ?? null;
}

// Pilotos ordenados como la clasificación para la tabla de tiempos
const pilotosOrdenados = computed(() => {
    const orden = new Map(props.clasificacion.map((f, i) => [f.user.id, i]));
    return [...props.pilotos].sort(
        (a, b) => (orden.get(a.user.id) ?? 99) - (orden.get(b.user.id) ?? 99) || a.user.name.localeCompare(b.user.name),
    );
});

const verIntervalo = ref(false);

// Modal
const modal = ref(false);
const vueltaEditada = ref(null);
const pilotoInicial = ref(null);
const tandaInicial = ref(null);

function registrar(userId = null, tanda = null) {
    vueltaEditada.value = null;
    tandaInicial.value = tanda;
    pilotoInicial.value = userId ?? (seleccionables.value.includes(yo.value) ? yo.value : null);
    modal.value = true;
}

function editar(vuelta, pilot) {
    if (!puedeEditar(pilot.user.id)) return;
    vueltaEditada.value = { ...vuelta, user: pilot.user };
    modal.value = true;
}

function finalizar() {
    router.post(route('circuitos.finalizar', [c.value.id, props.circuito.id]), {}, { preserveScroll: true });
}

const misIntentos = computed(() => {
    const p = props.pilotos.find((x) => x.user.id === yo.value);
    if (!p) return null;
    return tandas.value.map((t) => ({ tanda: t, usadas: p.vueltas.filter((v) => v.tanda === t).length, limite: limite(t) }));
});
</script>

<template>
    <Head :title="`${circuito.nombre} · ${competicion.nombre}`" />

    <!-- Cabecera -->
    <section class="panel relative mb-6 overflow-hidden">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <span
                :class="`fi fi-${circuito.codigo}`"
                class="absolute -top-10 -right-10 block h-72 w-96 rotate-6 bg-cover! opacity-[0.07] blur-[2px]"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-carbon-850 via-carbon-850/90 to-transparent" />
        </div>
        <div class="relative p-6 sm:p-8">
            <div class="mb-5 flex items-center justify-between gap-4">
                <Link
                    :href="route('competiciones.show', c.id) + '#calendario'"
                    class="inline-flex min-w-0 items-center gap-1 text-sm font-semibold text-ink-muted transition hover:text-ink"
                >
                    <Icon name="chevron-left" :size="16" /> <span class="truncate">{{ c.nombre }}</span>
                </Link>
                <div class="flex shrink-0 gap-1">
                    <UiButton
                        v-if="navegacion.anterior"
                        variant="ghost"
                        size="sm"
                        icon="chevron-left"
                        :href="route('circuitos.show', [c.id, navegacion.anterior.id])"
                        :title="navegacion.anterior.nombre"
                        aria-label="Circuito anterior"
                    />
                    <UiButton
                        v-if="navegacion.siguiente"
                        variant="ghost"
                        size="sm"
                        icon-right="chevron-right"
                        :href="route('circuitos.show', [c.id, navegacion.siguiente.id])"
                        :title="navegacion.siguiente.nombre"
                        aria-label="Circuito siguiente"
                    />
                </div>
            </div>

            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="stagger flex items-center gap-5">
                    <Flag :codigo="circuito.codigo" size="lg" class="h-14! w-20! rounded-lg! shadow-2xl" style="--i: 0" />
                    <div class="min-w-0">
                        <p class="eyebrow" style="--i: 1">
                            Ronda {{ circuito.ronda }} de {{ circuito.total_rondas
                            }}<template v-if="circuito.fecha"> · {{ fechaCorta(circuito.fecha) }}</template>
                        </p>
                        <h1 class="mt-1 text-4xl leading-none font-black tracking-tight italic sm:text-5xl" style="--i: 2">
                            {{ circuito.nombre }}
                        </h1>
                        <p class="mt-1 text-ink-soft" style="--i: 3">{{ circuito.pais }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span v-if="circuito.finalizado" class="skew-tag bg-lap-green/15 py-1.5 text-lap-green">
                        <span class="flex items-center gap-1.5"><Icon name="checkered" :size="14" /> Resultado definitivo</span>
                    </span>
                    <span v-else-if="polling" class="skew-tag bg-brand/15 py-1.5 text-brand-400" title="Se actualiza solo cada 5 segundos">
                        <span class="flex items-center gap-1.5"
                            ><span class="size-2 animate-[pulse-ring_1.8s_infinite] rounded-full bg-brand-400 text-brand-400" /> En
                            directo</span
                        >
                    </span>
                    <UiButton v-if="permisos.organizador" variant="secondary" icon="checkered" @click="finalizar">
                        {{ circuito.finalizado ? 'Reabrir' : 'Bandera a cuadros' }}
                    </UiButton>
                    <UiButton v-if="puedeRegistrar" icon="timer" size="lg" @click="registrar()">Registrar vuelta</UiButton>
                </div>
            </div>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
        <!-- Torre de tiempos -->
        <section class="panel overflow-hidden">
            <header class="flex items-center justify-between gap-4 border-b border-white/5 px-5 py-4">
                <h2 class="flex items-center gap-2 text-lg font-bold"><Icon name="list" class="text-brand-400" /> Clasificación</h2>
                <div class="flex rounded-lg bg-white/[0.05] p-0.5 text-xs font-bold">
                    <button
                        type="button"
                        class="rounded-md px-2.5 py-1 transition"
                        :class="!verIntervalo ? 'bg-white/10 text-ink' : 'text-ink-muted'"
                        @click="verIntervalo = false"
                    >
                        GAP
                    </button>
                    <button
                        type="button"
                        class="rounded-md px-2.5 py-1 transition"
                        :class="verIntervalo ? 'bg-white/10 text-ink' : 'text-ink-muted'"
                        @click="verIntervalo = true"
                    >
                        INT
                    </button>
                </div>
            </header>

            <div v-if="clasificacion.length || sinTiempo.length" class="p-2 sm:p-3">
                <TransitionGroup tag="ol" name="list" class="relative space-y-1">
                    <li
                        v-for="f in clasificacion"
                        :key="f.user.id"
                        class="fila relative grid grid-cols-[2.25rem_1fr_auto] items-center gap-3 rounded-xl px-3 py-2.5 sm:grid-cols-[2.25rem_1fr_7rem_6rem_4rem]"
                        :class="f.user.id === yo ? 'bg-brand/10 ring-1 ring-brand/25' : 'hover:bg-white/[0.03]'"
                    >
                        <span
                            class="time text-center text-lg font-black italic"
                            :class="{
                                'text-gold': f.posicion === 1,
                                'text-silver': f.posicion === 2,
                                'text-bronze': f.posicion === 3,
                                'text-ink-muted': f.posicion > 3,
                            }"
                        >
                            {{ f.posicion }}
                        </span>
                        <span class="flex min-w-0 items-center gap-3">
                            <span class="h-7 w-1 shrink-0 rounded-full" :class="f.posicion === 1 ? 'bg-lap-purple' : 'bg-white/10'" />
                            <Avatar :user="f.user" size="sm" />
                            <span class="min-w-0">
                                <span class="block truncate font-bold">{{ f.user.name }}</span>
                                <span class="time block text-xs text-ink-muted">#{{ f.user.dorsal }} · {{ nombreTanda(f.tanda) }}</span>
                            </span>
                        </span>
                        <span
                            class="time text-right text-base font-bold sm:text-lg"
                            :class="f.posicion === 1 ? 'text-lap-purple' : 'text-ink'"
                        >
                            {{ formatTiempo(f.tiempo) }}
                            <span class="block text-xs font-semibold text-ink-muted sm:hidden">
                                {{ f.posicion === 1 ? 'Líder' : formatGap(verIntervalo ? f.intervalo : f.gap) }}
                            </span>
                        </span>
                        <span class="time hidden text-right text-sm text-ink-muted sm:block">
                            <Transition name="fade" mode="out-in">
                                <span :key="verIntervalo">{{
                                    f.posicion === 1 ? 'Líder' : formatGap(verIntervalo ? f.intervalo : f.gap)
                                }}</span>
                            </Transition>
                        </span>
                        <span class="time hidden text-right font-bold sm:block" :class="f.puntos ? 'text-ink' : 'text-ink-muted'">
                            +{{ f.puntos }}
                        </span>
                    </li>
                    <li
                        v-for="u in sinTiempo"
                        :key="u.id"
                        class="grid grid-cols-[2.25rem_1fr_auto] items-center gap-3 rounded-xl px-3 py-2.5 opacity-60 sm:grid-cols-[2.25rem_1fr_7rem_6rem_4rem]"
                    >
                        <span class="text-center text-ink-muted">—</span>
                        <span class="flex min-w-0 items-center gap-3">
                            <span class="h-7 w-1 shrink-0 rounded-full bg-white/5" />
                            <Avatar :user="u" size="sm" />
                            <span class="truncate font-semibold">{{ u.name }}</span>
                        </span>
                        <span class="text-right text-sm text-ink-muted">Sin tiempo</span>
                    </li>
                </TransitionGroup>
            </div>
            <div v-else class="p-5">
                <EmptyState icon="users" titulo="Nadie en pista" texto="Esta competición todavía no tiene pilotos inscritos." />
            </div>
        </section>

        <aside class="space-y-6">
            <div v-if="misIntentos && !circuito.finalizado" class="panel p-5">
                <h2 class="mb-3 flex items-center gap-2 font-bold"><Icon name="gauge" class="text-brand-400" /> Tus intentos</h2>
                <ul class="space-y-2.5">
                    <li v-for="m in misIntentos" :key="m.tanda">
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="font-semibold text-ink-soft">{{ nombreTanda(m.tanda) }}</span>
                            <span class="time text-ink-muted">{{ m.usadas }}/{{ m.limite }}</span>
                        </div>
                        <div class="flex gap-1">
                            <span
                                v-for="i in m.limite"
                                :key="i"
                                class="h-1.5 flex-1 rounded-full transition-colors duration-500"
                                :class="i <= m.usadas ? (m.tanda === 0 ? 'bg-ink-muted' : 'bg-brand') : 'bg-white/[0.07]'"
                            />
                        </div>
                    </li>
                </ul>
            </div>

            <div v-if="circuito.mapa_url" class="panel overflow-hidden p-4">
                <img :src="circuito.mapa_url" :alt="`Trazado de ${circuito.nombre}`" class="w-full rounded-lg object-contain" />
            </div>

            <div class="panel p-5">
                <h2 class="mb-3 flex items-center gap-2 font-bold"><Icon name="timer" class="text-ink-muted" /> Libres</h2>
                <ol v-if="libres.length" class="space-y-1.5">
                    <li v-for="l in libres" :key="l.user.id" class="flex items-center gap-3 text-sm">
                        <span class="time w-5 text-ink-muted">{{ l.posicion }}</span>
                        <Avatar :user="l.user" size="xs" />
                        <span class="min-w-0 flex-1 truncate font-semibold">{{ l.user.name }}</span>
                        <span class="time" :class="l.posicion === 1 ? 'text-lap-purple' : 'text-ink-soft'">{{
                            formatTiempo(l.tiempo)
                        }}</span>
                    </li>
                </ol>
                <p v-else class="text-sm text-ink-muted">Aún no hay tiempos en libres.</p>
            </div>
        </aside>
    </div>

    <!-- Tiempos por tanda -->
    <section v-if="pilotos.length" class="panel mt-6 overflow-hidden">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-white/5 px-5 py-4">
            <h2 class="flex items-center gap-2 text-lg font-bold"><Icon name="timer" class="text-brand-400" /> Todos los intentos</h2>
            <div class="flex flex-wrap gap-3 text-xs font-semibold text-ink-muted">
                <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-lap-purple" /> Más rápida</span>
                <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-lap-green" /> Mejor personal</span>
                <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-brand" /> Track limits</span>
            </div>
        </header>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left">
                        <th class="sticky left-0 z-10 bg-carbon-850 px-5 py-3"><span class="eyebrow">Piloto</span></th>
                        <th v-for="t in tandas" :key="t" :colspan="limite(t)" class="border-l border-white/5 px-3 py-3 text-center">
                            <span class="eyebrow" :class="t > 0 && 'text-ink-soft!'">{{ nombreTanda(t) }}</span>
                        </th>
                    </tr>
                </thead>
                <TransitionGroup tag="tbody" move-class="transition duration-500 ease-[var(--ease-out-expo)]">
                    <tr
                        v-for="p in pilotosOrdenados"
                        :key="p.user.id"
                        class="border-t border-white/5 transition-colors hover:bg-white/[0.02]"
                    >
                        <td class="sticky left-0 z-10 bg-carbon-850 px-5 py-2">
                            <div class="flex items-center gap-2.5 whitespace-nowrap">
                                <Avatar :user="p.user" size="xs" />
                                <span class="font-semibold" :class="p.user.id === yo && 'text-brand-400'">{{ p.user.name }}</span>
                            </div>
                        </td>
                        <template v-for="t in tandas" :key="t">
                            <td
                                v-for="i in limite(t)"
                                :key="`${t}-${i}`"
                                class="px-1 py-2 text-center"
                                :class="i === 1 && 'border-l border-white/5 pl-3'"
                            >
                                <button
                                    v-if="celda(p, t, i)"
                                    type="button"
                                    class="transition hover:scale-105 disabled:cursor-default disabled:hover:scale-100"
                                    :disabled="!puedeEditar(p.user.id)"
                                    :title="puedeEditar(p.user.id) ? 'Corregir vuelta' : undefined"
                                    @click="editar(celda(p, t, i), p)"
                                >
                                    <LapTime :vuelta="celda(p, t, i)" :marca="marca(celda(p, t, i), p)" />
                                </button>
                                <button
                                    v-else-if="
                                        seleccionables.includes(p.user.id) && i === p.vueltas.filter((v) => v.tanda === t).length + 1
                                    "
                                    type="button"
                                    class="inline-grid h-7 w-[5.5rem] place-items-center rounded-md border border-dashed border-white/15 text-ink-muted transition hover:border-brand-400 hover:text-brand-400"
                                    title="Registrar vuelta"
                                    @click="registrar(p.user.id, t)"
                                >
                                    <Icon name="plus" :size="14" />
                                </button>
                                <span v-else class="inline-block h-7 w-[5.5rem] rounded-md bg-white/[0.02]" />
                            </td>
                        </template>
                    </tr>
                </TransitionGroup>
            </table>
        </div>
    </section>

    <VueltaModal
        v-model="modal"
        :competicion="competicion"
        :circuito-id="circuito.id"
        :pilotos="pilotos"
        :seleccionables="seleccionables"
        :vuelta="vueltaEditada"
        :piloto-inicial="pilotoInicial"
        :tanda-inicial="tandaInicial"
    />
</template>
