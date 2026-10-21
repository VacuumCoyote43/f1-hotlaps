<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import Avatar from '@/components/Avatar.vue';
import CircuitoModal from '@/components/CircuitoModal.vue';
import CountUp from '@/components/CountUp.vue';
import EmptyState from '@/components/EmptyState.vue';
import Flag from '@/components/Flag.vue';
import Icon from '@/components/Icon.vue';
import Podium from '@/components/Podium.vue';
import PointsChart from '@/components/PointsChart.vue';
import StandingsTable from '@/components/StandingsTable.vue';
import Tabs from '@/components/Tabs.vue';
import UiButton from '@/components/UiButton.vue';
import { useConfirm } from '@/composables/useConfirm';
import { fechaCorta, formatTiempo } from '@/composables/tiempo';

const props = defineProps({
    competicion: { type: Object, required: true },
    circuitos: { type: Array, required: true },
    clasificacion: { type: Array, required: true },
    evolucion: { type: Object, required: true },
    participantes: { type: Array, required: true },
    invitables: { type: Array, required: true },
    catalogo: { type: Array, required: true },
    permisos: { type: Object, required: true },
});

const yo = computed(() => usePage().props.auth.user.id);
const { confirmar } = useConfirm();
const c = computed(() => props.competicion);

// Pestaña activa sincronizada con el hash de la URL (#calendario, #pilotos…)
const tabs = computed(() => [
    { id: 'clasificacion', label: 'Clasificación', icon: 'trophy' },
    { id: 'calendario', label: 'Calendario', icon: 'calendar', badge: props.circuitos.length },
    { id: 'pilotos', label: 'Pilotos', icon: 'users', badge: props.participantes.length },
    { id: 'reglamento', label: 'Reglamento', icon: 'rules' },
]);
const tab = ref('clasificacion');
function leerHash() {
    const h = window.location.hash.slice(1);
    if (tabs.value.some((t) => t.id === h)) tab.value = h;
}
onMounted(() => {
    leerHash();
    window.addEventListener('hashchange', leerHash);
});
onUnmounted(() => window.removeEventListener('hashchange', leerHash));
watch(tab, (t) => history.replaceState(history.state, '', `#${t}`));

const finalizados = computed(() => props.circuitos.filter((x) => x.finalizado).length);
const progreso = computed(() => (props.circuitos.length ? (finalizados.value / props.circuitos.length) * 100 : 0));
const hayPuntos = computed(() => props.clasificacion.some((f) => f.puntos > 0));
const circuitosEvolucion = computed(() => props.evolucion.circuitos.map((id) => props.circuitos.find((x) => x.id === id)).filter(Boolean));

function estado(circuito) {
    if (circuito.finalizado) return { texto: 'Finalizado', clase: 'bg-lap-green/15 text-lap-green', icon: 'checkered' };
    if (circuito.vueltas_count) return { texto: 'En curso', clase: 'bg-brand/15 text-brand-400', icon: 'timer', vivo: true };
    return { texto: 'Próximo', clase: 'bg-white/10 text-ink-soft', icon: 'calendar' };
}

// --- Participación ---
function unirse() {
    router.post(route('competiciones.unirse', c.value.id), {}, { preserveScroll: true });
}

async function abandonar() {
    const ok = await confirmar({
        titulo: '¿Abandonar la competición?',
        mensaje: 'Se borrarán tus vueltas y resultados en esta competición.',
        confirmar: 'Abandonar',
        peligro: true,
    });
    if (ok) router.delete(route('competiciones.abandonar', c.value.id), { preserveScroll: true });
}

const invitado = ref('');
function invitar() {
    if (!invitado.value) return;
    router.post(
        route('competiciones.participantes.store', c.value.id),
        { user_id: invitado.value },
        { preserveScroll: true, onSuccess: () => (invitado.value = '') },
    );
}

async function expulsar(user) {
    const ok = await confirmar({
        titulo: `¿Sacar a ${user.name} de la parrilla?`,
        mensaje: 'Se borrarán sus vueltas y resultados en esta competición.',
        confirmar: 'Sacar de la parrilla',
        peligro: true,
    });
    if (ok) router.delete(route('competiciones.participantes.destroy', [c.value.id, user.id]), { preserveScroll: true });
}

const filaDe = (id) => props.clasificacion.find((f) => f.user.id === id);

// --- Calendario ---
const modalCircuito = ref(false);
const circuitoEditado = ref(null);

function nuevoCircuito() {
    circuitoEditado.value = null;
    modalCircuito.value = true;
}

function editarCircuito(circuito) {
    circuitoEditado.value = circuito;
    modalCircuito.value = true;
}

async function eliminarCircuito(circuito) {
    const ok = await confirmar({
        titulo: `¿Eliminar ${circuito.nombre}?`,
        mensaje: circuito.vueltas_count ? `Se perderán sus ${circuito.vueltas_count} vueltas registradas.` : '',
        confirmar: 'Eliminar circuito',
        peligro: true,
    });
    if (ok) router.delete(route('circuitos.destroy', [c.value.id, circuito.id]), { preserveScroll: true });
}

function finalizar(circuito) {
    router.post(route('circuitos.finalizar', [c.value.id, circuito.id]), {}, { preserveScroll: true });
}

// Reordenación optimista: la lista se mueve al instante (FLIP) y luego se guarda
const orden = ref([...props.circuitos]);
watch(
    () => props.circuitos,
    (v) => (orden.value = [...v]),
);

function mover(i, delta) {
    const j = i + delta;
    if (j < 0 || j >= orden.value.length) return;
    const lista = [...orden.value];
    [lista[i], lista[j]] = [lista[j], lista[i]];
    orden.value = lista;
    router.put(route('circuitos.ordenar', c.value.id), { ids: lista.map((x) => x.id) }, { preserveScroll: true, preserveState: true });
}
</script>

<template>
    <Head :title="c.nombre" />

    <!-- Cabecera -->
    <section class="panel relative mb-6 overflow-hidden p-6 sm:p-8">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute -top-32 left-1/3 size-[28rem] rounded-full bg-brand/15 blur-3xl" />
            <div class="absolute right-6 bottom-0 flex gap-2 opacity-[0.07]">
                <span v-for="i in 6" :key="i" class="block h-32 w-6 -skew-x-[20deg] bg-white" />
            </div>
        </div>

        <div class="relative">
            <Link
                :href="route('competiciones.index')"
                class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-ink-muted transition hover:text-ink"
            >
                <Icon name="chevron-left" :size="16" /> Competiciones
            </Link>

            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="stagger min-w-0">
                    <div class="mb-3 flex flex-wrap gap-1.5" style="--i: 0">
                        <span class="skew-tag" :class="c.publica ? 'bg-white/10 text-ink-soft' : 'bg-lap-yellow/15 text-lap-yellow'">
                            <span class="flex items-center gap-1"
                                ><Icon :name="c.publica ? 'globe' : 'lock'" :size="12" /> {{ c.publica ? 'Pública' : 'Privada' }}</span
                            >
                        </span>
                        <span v-if="permisos.participo" class="skew-tag bg-brand/15 text-brand-400"><span>Inscrito</span></span>
                        <span v-if="permisos.llena" class="skew-tag bg-white/10 text-ink-muted"><span>Parrilla completa</span></span>
                    </div>
                    <h1 class="text-4xl leading-none font-black tracking-tight italic sm:text-5xl" style="--i: 1">{{ c.nombre }}</h1>
                    <p v-if="c.descripcion" class="mt-3 max-w-2xl text-ink-soft" style="--i: 2">{{ c.descripcion }}</p>
                    <div class="mt-4 flex items-center gap-2 text-sm text-ink-muted" style="--i: 3">
                        <Avatar :user="c.organizador" size="xs" />
                        Organizada por <b class="text-ink-soft">{{ c.organizador.name }}</b>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <UiButton v-if="permisos.unirse" icon="user-plus" @click="unirse">Unirme</UiButton>
                    <UiButton v-if="permisos.editar" variant="secondary" icon="edit" :href="route('competiciones.edit', c.id)"
                        >Editar</UiButton
                    >
                    <UiButton v-if="permisos.participo" variant="ghost" icon="logout" @click="abandonar">Abandonar</UiButton>
                </div>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-[1fr_auto_auto_auto] sm:items-end">
                <div>
                    <div class="mb-2 flex justify-between text-sm">
                        <span class="font-semibold text-ink-soft">Progreso de la temporada</span>
                        <span class="time text-ink-muted">{{ finalizados }}/{{ circuitos.length }}</span>
                    </div>
                    <div class="relative h-2 overflow-hidden rounded-full bg-white/[0.06]">
                        <div
                            class="progreso h-full rounded-full bg-gradient-to-r from-brand-600 via-brand to-brand-400"
                            :style="{ width: `${progreso}%` }"
                        />
                    </div>
                </div>
                <div
                    v-for="d in [
                        { k: 'Pilotos', v: participantes.length },
                        { k: 'Circuitos', v: circuitos.length },
                        { k: 'Formato', v: `${c.tandas}×${c.intentos}` },
                    ]"
                    :key="d.k"
                    class="sm:pl-6 sm:text-right"
                >
                    <div class="eyebrow">{{ d.k }}</div>
                    <div class="time text-2xl font-bold">
                        <CountUp v-if="typeof d.v === 'number'" :value="d.v" />
                        <template v-else>{{ d.v }}</template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mb-6 border-b border-white/[0.06]">
        <Tabs v-model="tab" :tabs="tabs" />
    </div>

    <Transition name="page" mode="out-in">
        <!-- CLASIFICACIÓN -->
        <section v-if="tab === 'clasificacion'" key="clasificacion" class="space-y-6">
            <template v-if="hayPuntos">
                <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)]">
                    <div class="panel flex flex-col justify-end p-6 pt-12">
                        <Podium :filas="clasificacion.filter((f) => f.puntos > 0).slice(0, 3)" />
                    </div>
                    <div class="panel p-4 sm:p-5">
                        <StandingsTable :filas="clasificacion" :yo="yo" />
                    </div>
                </div>
                <div v-if="circuitosEvolucion.length" class="panel p-5 sm:p-6">
                    <h2 class="mb-4 flex items-center gap-2 text-lg font-bold">
                        <Icon name="chart" class="text-brand-400" /> Evolución del campeonato
                    </h2>
                    <PointsChart :circuitos="circuitosEvolucion" :series="evolucion.series" :yo="yo" />
                </div>
            </template>
            <EmptyState
                v-else
                icon="trophy"
                titulo="La temporada aún no ha arrancado"
                :texto="
                    circuitos.length
                        ? 'En cuanto se registren vueltas aparecerá la clasificación.'
                        : 'Primero hay que añadir circuitos al calendario.'
                "
            >
                <UiButton v-if="permisos.editar && !circuitos.length" icon="plus" @click="tab = 'calendario'"
                    >Montar el calendario</UiButton
                >
                <UiButton
                    v-else-if="circuitos.length"
                    icon="timer"
                    :href="route('circuitos.show', [c.id, (circuitos.find((x) => !x.finalizado) ?? circuitos[0]).id])"
                >
                    Ir al circuito
                </UiButton>
            </EmptyState>
        </section>

        <!-- CALENDARIO -->
        <section v-else-if="tab === 'calendario'" key="calendario">
            <div v-if="permisos.editar" class="mb-4 flex justify-end">
                <UiButton icon="plus" @click="nuevoCircuito">Añadir circuito</UiButton>
            </div>

            <TransitionGroup v-if="orden.length" tag="ol" name="list" class="relative space-y-2">
                <li v-for="(circuito, i) in orden" :key="circuito.id" class="group">
                    <div
                        v-spotlight
                        class="panel flex items-center gap-3 p-3 transition duration-300 sm:gap-4 sm:p-4"
                        :class="circuito.finalizado && 'opacity-90'"
                    >
                        <div class="time w-8 shrink-0 text-center text-2xl font-black text-ink-muted/60 italic sm:w-10">
                            {{ String(i + 1).padStart(2, '0') }}
                        </div>

                        <Link :href="route('circuitos.show', [c.id, circuito.id])" class="flex min-w-0 flex-1 items-center gap-4">
                            <Flag :codigo="circuito.codigo" size="lg" class="transition-transform duration-500 group-hover:scale-110" />
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="truncate text-lg font-bold">{{ circuito.nombre }}</h3>
                                    <span class="skew-tag" :class="estado(circuito).clase">
                                        <span class="flex items-center gap-1">
                                            <span v-if="estado(circuito).vivo" class="size-1.5 animate-pulse rounded-full bg-current" />
                                            {{ estado(circuito).texto }}
                                        </span>
                                    </span>
                                </div>
                                <p class="truncate text-sm text-ink-muted">
                                    {{ circuito.pais }}
                                    <template v-if="circuito.fecha"> · {{ fechaCorta(circuito.fecha) }}</template>
                                    <template v-if="circuito.vueltas_count"> · {{ circuito.vueltas_count }} vueltas</template>
                                </p>
                            </div>

                            <div v-if="circuito.podio.length" class="hidden items-center gap-3 md:flex">
                                <div class="flex -space-x-2">
                                    <Avatar
                                        v-for="p in circuito.podio"
                                        :key="p.user.id"
                                        :user="p.user"
                                        size="sm"
                                        :ring="['ring-gold', 'ring-silver', 'ring-bronze'][p.posicion - 1]"
                                        :title="`${p.posicion}º ${p.user.name}`"
                                    />
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-bold">{{ circuito.podio[0].user.name }}</div>
                                    <div class="time text-xs text-lap-purple">{{ formatTiempo(circuito.podio[0].tiempo) }}</div>
                                </div>
                            </div>
                            <Icon
                                name="chevron-right"
                                class="shrink-0 text-ink-muted transition-transform duration-300 group-hover:translate-x-1"
                            />
                        </Link>

                        <div v-if="permisos.editar" class="flex shrink-0 items-center gap-0.5 border-l border-white/5 pl-2">
                            <div class="hidden flex-col sm:flex">
                                <button
                                    type="button"
                                    class="rounded p-0.5 text-ink-muted transition hover:text-ink disabled:opacity-20"
                                    :disabled="i === 0"
                                    aria-label="Subir"
                                    @click="mover(i, -1)"
                                >
                                    <Icon name="chevron-up" :size="16" />
                                </button>
                                <button
                                    type="button"
                                    class="rounded p-0.5 text-ink-muted transition hover:text-ink disabled:opacity-20"
                                    :disabled="i === orden.length - 1"
                                    aria-label="Bajar"
                                    @click="mover(i, 1)"
                                >
                                    <Icon name="chevron-down" :size="16" />
                                </button>
                            </div>
                            <button
                                type="button"
                                class="grid size-9 place-items-center rounded-lg transition"
                                :class="
                                    circuito.finalizado
                                        ? 'text-lap-green hover:bg-lap-green/10'
                                        : 'text-ink-muted hover:bg-white/10 hover:text-ink'
                                "
                                :title="circuito.finalizado ? 'Reabrir circuito' : 'Finalizar circuito'"
                                @click="finalizar(circuito)"
                            >
                                <Icon name="checkered" :size="18" />
                            </button>
                            <button
                                type="button"
                                class="grid size-9 place-items-center rounded-lg text-ink-muted transition hover:bg-white/10 hover:text-ink"
                                title="Editar"
                                @click="editarCircuito(circuito)"
                            >
                                <Icon name="edit" :size="18" />
                            </button>
                            <button
                                type="button"
                                class="grid size-9 place-items-center rounded-lg text-ink-muted transition hover:bg-brand/15 hover:text-brand-400"
                                title="Eliminar"
                                @click="eliminarCircuito(circuito)"
                            >
                                <Icon name="trash" :size="18" />
                            </button>
                        </div>
                    </div>
                </li>
            </TransitionGroup>

            <EmptyState v-else icon="map-pin" titulo="Calendario vacío" texto="Añade los circuitos en los que se disputará la competición.">
                <UiButton v-if="permisos.editar" icon="plus" @click="nuevoCircuito">Añadir el primero</UiButton>
            </EmptyState>
        </section>

        <!-- PILOTOS -->
        <section v-else-if="tab === 'pilotos'" key="pilotos">
            <div v-if="permisos.editar" class="panel mb-4 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
                <Icon name="user-plus" class="hidden text-brand-400 sm:block" />
                <select
                    v-model="invitado"
                    class="field sm:max-w-xs"
                    :disabled="permisos.llena || !invitables.length"
                    aria-label="Piloto a inscribir"
                >
                    <option value="" disabled>
                        {{
                            permisos.llena
                                ? 'La parrilla está completa'
                                : invitables.length
                                  ? 'Inscribir a un piloto…'
                                  : 'No quedan pilotos por inscribir'
                        }}
                    </option>
                    <option v-for="u in invitables" :key="u.id" :value="u.id">#{{ u.dorsal }} · {{ u.name }}</option>
                </select>
                <UiButton :disabled="!invitado" icon="plus" @click="invitar">Inscribir</UiButton>
                <span class="time text-sm text-ink-muted sm:ml-auto">{{ participantes.length }}/{{ c.max_participantes }} plazas</span>
            </div>

            <TransitionGroup
                v-if="participantes.length"
                tag="div"
                name="list"
                class="relative grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"
            >
                <div v-for="p in participantes" :key="p.id" v-spotlight class="panel lift group relative overflow-hidden p-4 text-center">
                    <span class="time pointer-events-none absolute -top-3 -right-1 text-7xl font-black text-white/[0.04] italic">{{
                        p.dorsal
                    }}</span>
                    <Avatar :user="p" size="lg" dorsal class="mx-auto" :ring="p.id === yo ? 'ring-brand' : undefined" />
                    <div class="mt-3 truncate font-bold">{{ p.name }}</div>
                    <div class="time text-sm text-ink-muted">
                        <template v-if="filaDe(p.id)?.puntos">P{{ filaDe(p.id).posicion }} · {{ filaDe(p.id).puntos }} pts</template>
                        <template v-else>Sin puntos</template>
                    </div>
                    <span v-if="p.id === c.organizador.id" class="skew-tag mt-2 bg-brand/15 text-brand-400"><span>Organizador</span></span>
                    <button
                        v-if="permisos.editar && p.id !== yo"
                        type="button"
                        class="absolute top-2 left-2 grid size-8 place-items-center rounded-lg text-ink-muted opacity-0 transition group-hover:opacity-100 hover:bg-brand/15 hover:text-brand-400 focus:opacity-100"
                        :title="`Sacar a ${p.name}`"
                        @click="expulsar(p)"
                    >
                        <Icon name="user-minus" :size="16" />
                    </button>
                </div>
            </TransitionGroup>
            <EmptyState v-else icon="users" titulo="Parrilla vacía" texto="Todavía no hay pilotos inscritos." />
        </section>

        <!-- REGLAMENTO -->
        <section v-else key="reglamento" class="grid gap-6 lg:grid-cols-2">
            <div class="panel p-6">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-bold">
                    <Icon name="timer" class="text-brand-400" /> Formato de cada circuito
                </h2>
                <ol class="space-y-3 text-ink-soft">
                    <li class="flex gap-3">
                        <span class="time grid size-7 shrink-0 place-items-center rounded-lg bg-white/10 text-sm font-bold">1</span>
                        <span><b class="text-ink">Libres:</b> {{ c.intentos_libres }} intentos para aprender el trazado. No puntúan.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="time grid size-7 shrink-0 place-items-center rounded-lg bg-white/10 text-sm font-bold">2</span>
                        <span
                            ><b class="text-ink">{{ c.tandas }} tandas</b> de <b class="text-ink">{{ c.intentos }} intentos</b> cada
                            una.</span
                        >
                    </li>
                    <li class="flex gap-3">
                        <span class="time grid size-7 shrink-0 place-items-center rounded-lg bg-white/10 text-sm font-bold">3</span>
                        <span
                            >Cuenta tu <b class="text-ink">mejor vuelta válida</b>. Las vueltas con
                            <b class="text-brand-400">track limits</b> o <b class="text-ink">DNF</b> no cuentan.</span
                        >
                    </li>
                    <li class="flex gap-3">
                        <span class="time grid size-7 shrink-0 place-items-center rounded-lg bg-white/10 text-sm font-bold">4</span>
                        <span
                            >El organizador cierra el circuito con la <b class="text-ink">bandera a cuadros</b> y el resultado queda
                            definitivo.</span
                        >
                    </li>
                </ol>
                <div class="mt-6 flex flex-wrap gap-4 text-sm">
                    <span class="flex items-center gap-2"><span class="size-3 rounded bg-lap-purple" /> Vuelta más rápida</span>
                    <span class="flex items-center gap-2"><span class="size-3 rounded bg-lap-green" /> Mejor personal</span>
                    <span class="flex items-center gap-2"><span class="size-3 rounded bg-brand" /> Invalidada</span>
                </div>
            </div>
            <div class="panel p-6">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-bold">
                    <Icon name="trophy" class="text-brand-400" /> Puntos por posición
                </h2>
                <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                    <div
                        v-for="(pts, i) in c.puntos"
                        :key="i"
                        class="stagger rounded-xl bg-white/[0.03] p-3 text-center ring-1 ring-white/5"
                    >
                        <div
                            class="time text-sm font-black italic"
                            :class="['text-gold', 'text-silver', 'text-bronze'][i] ?? 'text-ink-muted'"
                        >
                            P{{ i + 1 }}
                        </div>
                        <div class="time text-xl font-bold">{{ pts }}</div>
                    </div>
                </div>
            </div>
        </section>
    </Transition>

    <CircuitoModal v-model="modalCircuito" :competicion-id="c.id" :circuito="circuitoEditado" :catalogo="catalogo" />
</template>

<style scoped>
.progreso {
    transform-origin: left;
    animation: llenar 1.4s var(--ease-out-expo) both 0.3s;
}

@keyframes llenar {
    from {
        transform: scaleX(0);
    }
}
</style>
