<script setup>
import { computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import FormField from '@/components/FormField.vue';
import Icon from '@/components/Icon.vue';
import UiButton from '@/components/UiButton.vue';
import UiStepper from '@/components/UiStepper.vue';
import UiToggle from '@/components/UiToggle.vue';
import { useConfirm } from '@/composables/useConfirm';

const props = defineProps({
    competicion: { type: Object, default: null },
    defaults: { type: Object, default: null },
    participantesActuales: { type: Number, default: 0 },
});

const editando = computed(() => !!props.competicion);
const inicial = props.competicion ?? props.defaults;

const form = useForm({
    nombre: inicial.nombre ?? '',
    descripcion: inicial.descripcion ?? '',
    publica: inicial.publica,
    tandas: inicial.tandas,
    intentos: inicial.intentos,
    intentos_libres: inicial.intentos_libres,
    max_participantes: inicial.max_participantes,
    puntos: [...inicial.puntos],
    participar: inicial.participar ?? false,
});

const presets = [
    { nombre: 'F1 actual', puntos: [25, 18, 15, 12, 10, 8, 6, 4, 2, 1] },
    { nombre: 'F1 clásico', puntos: [10, 8, 6, 5, 4, 3, 2, 1] },
    { nombre: 'MotoGP', puntos: [25, 20, 16, 13, 11, 10, 9, 8, 7, 6, 5, 4, 3, 2, 1] },
    { nombre: 'Todos puntúan', puntos: null },
];

function aplicarPreset(p) {
    form.puntos = p.puntos ? [...p.puntos] : Array.from({ length: form.max_participantes }, (_, i) => form.max_participantes - i);
}

function presetActivo(p) {
    const objetivo = p.puntos ?? Array.from({ length: form.max_participantes }, (_, i) => form.max_participantes - i);
    return objetivo.length === form.puntos.length && objetivo.every((v, i) => v === Number(form.puntos[i]));
}

function anadirPosicion() {
    if (form.puntos.length < 50) form.puntos.push(0);
}

function quitarPosicion() {
    if (form.puntos.length > 1) form.puntos.pop();
}

const intentosTotales = computed(() => form.tandas * form.intentos + form.intentos_libres);
const maxPuntos = computed(() => Math.max(1, ...form.puntos.map(Number)));

function errorPuntos() {
    return form.errors.puntos ?? Object.entries(form.errors).find(([k]) => k.startsWith('puntos.'))?.[1];
}

function enviar() {
    const opciones = { preserveScroll: true };
    if (editando.value) form.put(route('competiciones.update', props.competicion.id), opciones);
    else form.post(route('competiciones.store'), opciones);
}

const { confirmar } = useConfirm();

async function eliminar() {
    const ok = await confirmar({
        titulo: `¿Eliminar «${props.competicion.nombre}»?`,
        mensaje: 'Se borrarán todos sus circuitos, vueltas y resultados. No se puede deshacer.',
        confirmar: 'Eliminar competición',
        peligro: true,
    });
    if (ok) router.delete(route('competiciones.destroy', props.competicion.id));
}
</script>

<template>
    <Head :title="editando ? `Editar ${competicion.nombre}` : 'Nueva competición'" />

    <div class="mb-8">
        <Link
            :href="editando ? route('competiciones.show', competicion.id) : route('competiciones.index')"
            class="mb-3 inline-flex items-center gap-1 text-sm font-semibold text-ink-muted transition hover:text-ink"
        >
            <Icon name="chevron-left" :size="16" /> Volver
        </Link>
        <h1 class="text-4xl font-black tracking-tight">{{ editando ? 'Editar competición' : 'Nueva competición' }}</h1>
    </div>

    <form class="grid gap-6 lg:grid-cols-[1fr_20rem]" @submit.prevent="enviar">
        <div class="stagger space-y-6">
            <section class="panel space-y-5 p-6" style="--i: 0">
                <h2 class="flex items-center gap-2 text-lg font-bold"><Icon name="flag" class="text-brand-400" /> General</h2>
                <FormField label="Nombre" for="nombre" :error="form.errors.nombre">
                    <input
                        id="nombre"
                        v-model="form.nombre"
                        type="text"
                        maxlength="80"
                        required
                        class="field text-lg font-semibold"
                        placeholder="Hotlaps F1 2026"
                        :aria-invalid="!!form.errors.nombre"
                    />
                </FormField>
                <FormField label="Descripción" for="descripcion" :error="form.errors.descripcion" hint="Opcional: normas, coche, juego…">
                    <textarea id="descripcion" v-model="form.descripcion" rows="2" maxlength="500" class="field resize-none" />
                </FormField>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-white/[0.03] p-4 ring-1 ring-white/5">
                        <UiToggle
                            v-model="form.publica"
                            :label="form.publica ? 'Pública' : 'Privada'"
                            :description="form.publica ? 'Cualquiera puede verla y unirse' : 'Solo tú decides quién entra'"
                        />
                    </div>
                    <div v-if="!editando" class="rounded-xl bg-white/[0.03] p-4 ring-1 ring-white/5">
                        <UiToggle v-model="form.participar" label="Yo también corro" description="Inscribirme como piloto" />
                    </div>
                </div>
            </section>

            <section class="panel p-6" style="--i: 1">
                <h2 class="mb-1 flex items-center gap-2 text-lg font-bold">
                    <Icon name="timer" class="text-brand-400" /> Formato por circuito
                </h2>
                <p class="mb-5 text-sm text-ink-muted">
                    Cuenta la mejor vuelta válida de todas las tandas. Los libres son para practicar y no puntúan.
                </p>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    <FormField label="Tandas" for="tandas" :error="form.errors.tandas">
                        <UiStepper id="tandas" v-model="form.tandas" :min="1" :max="10" />
                    </FormField>
                    <FormField label="Intentos / tanda" for="intentos" :error="form.errors.intentos">
                        <UiStepper id="intentos" v-model="form.intentos" :min="1" :max="20" />
                    </FormField>
                    <FormField label="Intentos libres" for="intentos_libres" :error="form.errors.intentos_libres">
                        <UiStepper id="intentos_libres" v-model="form.intentos_libres" :min="0" :max="30" />
                    </FormField>
                    <FormField label="Máx. pilotos" for="max_participantes" :error="form.errors.max_participantes">
                        <UiStepper
                            id="max_participantes"
                            v-model="form.max_participantes"
                            :min="Math.max(2, participantesActuales)"
                            :max="50"
                        />
                    </FormField>
                </div>
            </section>

            <section class="panel p-6" style="--i: 2">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="flex items-center gap-2 text-lg font-bold">
                            <Icon name="trophy" class="text-brand-400" /> Sistema de puntuación
                        </h2>
                        <p class="text-sm text-ink-muted">Puntos por posición en cada circuito.</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <button
                            v-for="p in presets"
                            :key="p.nombre"
                            type="button"
                            class="rounded-lg px-2.5 py-1 text-sm font-semibold ring-1 transition"
                            :class="presetActivo(p) ? 'bg-brand text-white ring-brand' : 'text-ink-soft ring-white/10 hover:ring-white/25'"
                            @click="aplicarPreset(p)"
                        >
                            {{ p.nombre }}
                        </button>
                    </div>
                </div>

                <TransitionGroup tag="div" name="list" class="relative grid grid-cols-2 gap-2 sm:grid-cols-3 md:grid-cols-5">
                    <label
                        v-for="(_, i) in form.puntos"
                        :key="i"
                        class="relative flex items-center gap-2 overflow-hidden rounded-xl bg-carbon-900/70 py-1.5 pr-2 pl-3 ring-1 ring-white/10 transition focus-within:ring-brand-400/70"
                    >
                        <span
                            class="absolute inset-y-0 left-0 bg-brand/10 transition-[width] duration-500 ease-[var(--ease-out-expo)]"
                            :style="{ width: `${(Number(form.puntos[i]) / maxPuntos) * 100}%` }"
                        />
                        <span
                            class="time relative w-7 text-sm font-black italic"
                            :class="{ 'text-gold': i === 0, 'text-silver': i === 1, 'text-bronze': i === 2, 'text-ink-muted': i > 2 }"
                        >
                            P{{ i + 1 }}
                        </span>
                        <input
                            v-model.number="form.puntos[i]"
                            type="number"
                            min="0"
                            max="1000"
                            class="time relative w-full min-w-0 bg-transparent text-right text-lg font-bold outline-none"
                            :aria-label="`Puntos para la posición ${i + 1}`"
                        />
                    </label>
                </TransitionGroup>

                <div class="mt-4 flex items-center justify-between">
                    <p v-if="errorPuntos()" class="text-sm font-semibold text-brand-400">{{ errorPuntos() }}</p>
                    <p v-else class="text-sm text-ink-muted">Las posiciones sin puntos asignados reciben 0.</p>
                    <div class="flex gap-1">
                        <UiButton variant="secondary" size="sm" icon="x" :disabled="form.puntos.length <= 1" @click="quitarPosicion"
                            >Quitar</UiButton
                        >
                        <UiButton variant="secondary" size="sm" icon="plus" :disabled="form.puntos.length >= 50" @click="anadirPosicion"
                            >Posición</UiButton
                        >
                    </div>
                </div>
            </section>

            <section v-if="editando" class="panel border-brand/20 p-6" style="--i: 3">
                <h2 class="flex items-center gap-2 text-lg font-bold text-brand-400"><Icon name="alert" /> Zona peligrosa</h2>
                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-ink-muted">Eliminar la competición borra todo su historial.</p>
                    <UiButton variant="danger" icon="trash" @click="eliminar">Eliminar competición</UiButton>
                </div>
            </section>
        </div>

        <!-- Resumen fijo -->
        <aside>
            <div class="panel sticky top-24 overflow-hidden p-6">
                <div class="kerb absolute inset-x-0 top-0 h-1 opacity-70" />
                <p class="eyebrow">Resumen</p>
                <h3 class="mt-2 truncate text-2xl font-black tracking-tight italic">{{ form.nombre || 'Sin nombre' }}</h3>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-ink-muted">Visibilidad</dt>
                        <dd class="font-semibold">{{ form.publica ? 'Pública' : 'Privada' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-muted">Formato</dt>
                        <dd class="time font-semibold">{{ form.tandas }} × {{ form.intentos }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-muted">Intentos por circuito</dt>
                        <dd class="time font-semibold">{{ intentosTotales }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-muted">Parrilla</dt>
                        <dd class="time font-semibold">{{ form.max_participantes }} pilotos</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-muted">Ganador</dt>
                        <dd class="time font-semibold text-gold">{{ form.puntos[0] ?? 0 }} pts</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-muted">Puntúan</dt>
                        <dd class="time font-semibold">{{ form.puntos.filter((p) => Number(p) > 0).length }} posiciones</dd>
                    </div>
                </dl>
                <UiButton type="submit" block size="lg" class="mt-6" :loading="form.processing" :icon="editando ? 'check' : 'flag'">
                    {{ editando ? 'Guardar cambios' : 'Crear competición' }}
                </UiButton>
                <Transition name="fade">
                    <p v-if="form.isDirty && editando" class="mt-3 text-center text-xs text-ink-muted">Tienes cambios sin guardar</p>
                </Transition>
            </div>
        </aside>
    </form>
</template>
