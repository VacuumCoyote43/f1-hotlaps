<script setup>
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { watchDebounced } from '@vueuse/core';
import CompeticionCard from '@/components/CompeticionCard.vue';
import EmptyState from '@/components/EmptyState.vue';
import Icon from '@/components/Icon.vue';
import UiButton from '@/components/UiButton.vue';

const props = defineProps({
    competiciones: { type: Array, required: true },
    filtros: { type: Object, required: true },
});

const q = ref(props.filtros.q);
const filtro = ref(props.filtros.filtro);
const cargando = ref(false);

const opciones = [
    { id: 'todas', label: 'Todas' },
    { id: 'mias', label: 'Organizo' },
    { id: 'participo', label: 'Participo' },
    { id: 'abiertas', label: 'Para unirme' },
];

function buscar() {
    router.get(
        route('competiciones.index'),
        { q: q.value || undefined, filtro: filtro.value === 'todas' ? undefined : filtro.value },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['competiciones', 'filtros'],
            onStart: () => (cargando.value = true),
            onFinish: () => (cargando.value = false),
        },
    );
}

watch(filtro, buscar);
watchDebounced(q, buscar, { debounce: 300 });
</script>

<template>
    <Head title="Competiciones" />

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="stagger">
            <p class="eyebrow" style="--i: 0">Calendario</p>
            <h1 class="mt-1 text-4xl font-black tracking-tight" style="--i: 1">Competiciones</h1>
        </div>
        <UiButton :href="route('competiciones.create')" icon="plus">Nueva competición</UiButton>
    </div>

    <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="relative w-full md:max-w-sm">
            <Icon name="search" :size="18" class="absolute top-1/2 left-3.5 -translate-y-1/2 text-ink-muted" />
            <input v-model="q" type="search" placeholder="Buscar competición…" class="field pl-10" aria-label="Buscar" />
            <span
                v-if="cargando"
                class="absolute top-1/2 right-3.5 size-4 -translate-y-1/2 animate-spin rounded-full border-2 border-ink-muted border-r-transparent"
            />
        </div>

        <div class="flex gap-1 overflow-x-auto rounded-xl bg-white/[0.04] p-1 ring-1 ring-white/5">
            <button
                v-for="o in opciones"
                :key="o.id"
                type="button"
                class="relative shrink-0 rounded-lg px-3.5 py-1.5 text-sm font-semibold transition-colors duration-300"
                :class="filtro === o.id ? 'text-white' : 'text-ink-muted hover:text-ink'"
                @click="filtro = o.id"
            >
                <span
                    class="absolute inset-0 rounded-lg bg-brand transition-all duration-500 ease-[var(--ease-spring)]"
                    :class="filtro === o.id ? 'scale-100 opacity-100' : 'scale-50 opacity-0'"
                />
                <span class="relative">{{ o.label }}</span>
            </button>
        </div>
    </div>

    <TransitionGroup
        v-if="competiciones.length"
        tag="div"
        class="relative grid gap-4 transition-opacity duration-300 md:grid-cols-2 xl:grid-cols-3"
        :class="cargando && 'opacity-60'"
        enter-active-class="transition duration-500 ease-[var(--ease-out-expo)]"
        enter-from-class="translate-y-4 scale-95 opacity-0"
        leave-active-class="transition duration-200 absolute"
        leave-to-class="opacity-0 scale-95"
        move-class="transition duration-500 ease-[var(--ease-out-expo)]"
    >
        <CompeticionCard
            v-for="c in competiciones"
            :key="c.id"
            :competicion="c"
            :unible="!c.participo && c.publica && c.participantes_count < c.max_participantes"
        />
    </TransitionGroup>

    <EmptyState
        v-else
        icon="search"
        titulo="No hay competiciones"
        :texto="q ? `Nada coincide con «${q}».` : 'Prueba con otro filtro o crea la tuya.'"
    >
        <UiButton :href="route('competiciones.create')" icon="plus">Crear competición</UiButton>
    </EmptyState>
</template>
