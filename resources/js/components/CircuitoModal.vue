<script setup>
import { computed, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import UiModal from './UiModal.vue';
import UiButton from './UiButton.vue';
import FormField from './FormField.vue';
import Flag from './Flag.vue';
import Icon from './Icon.vue';

const abierto = defineModel({ type: Boolean, default: false });

const props = defineProps({
    competicionId: { type: Number, required: true },
    circuito: { type: Object, default: null }, // null = nuevo
    catalogo: { type: Array, default: () => [] },
});

const form = useForm({
    nombre: '',
    pais: '',
    codigo: '',
    fecha: '',
    mapa: null,
    quitar_mapa: false,
});

const busqueda = ref('');
const vistaPrevia = ref(null);

watch(abierto, (v) => {
    if (!v) return;
    form.clearErrors();
    busqueda.value = '';
    vistaPrevia.value = props.circuito?.mapa_url ?? null;
    Object.assign(form, {
        nombre: props.circuito?.nombre ?? '',
        pais: props.circuito?.pais ?? '',
        codigo: props.circuito?.codigo ?? '',
        fecha: props.circuito?.fecha ?? '',
        mapa: null,
        quitar_mapa: false,
    });
});

const filtrados = computed(() => {
    const q = busqueda.value.trim().toLowerCase();
    return props.catalogo.filter((c) => !q || `${c.nombre} ${c.pais}`.toLowerCase().includes(q));
});

function elegir(c) {
    Object.assign(form, { nombre: c.nombre, pais: c.pais, codigo: c.codigo });
}

function onMapa(e) {
    const f = e.target.files[0];
    form.mapa = f ?? null;
    form.quitar_mapa = false;
    vistaPrevia.value = f ? URL.createObjectURL(f) : null;
}

function quitarMapa() {
    form.mapa = null;
    form.quitar_mapa = true;
    vistaPrevia.value = null;
}

function enviar() {
    const opciones = {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => (abierto.value = false),
    };
    if (props.circuito) {
        // Los ficheros solo viajan por POST: se simula el PUT con _method
        form.transform((d) => ({ ...d, _method: 'put' })).post(
            route('circuitos.update', [props.competicionId, props.circuito.id]),
            opciones,
        );
    } else {
        form.transform((d) => d).post(route('circuitos.store', props.competicionId), opciones);
    }
}
</script>

<template>
    <UiModal
        v-model="abierto"
        :titulo="circuito ? 'Editar circuito' : 'Añadir circuito'"
        :subtitulo="circuito ? null : 'Elige uno del calendario o crea uno propio'"
        ancho="max-w-2xl"
    >
        <form id="form-circuito" class="space-y-5" @submit.prevent="enviar">
            <div v-if="!circuito && catalogo.length">
                <div class="relative mb-3">
                    <Icon name="search" :size="16" class="absolute top-1/2 left-3 -translate-y-1/2 text-ink-muted" />
                    <input v-model="busqueda" type="search" placeholder="Buscar circuito o país…" class="field h-10 pl-9 text-sm" />
                </div>
                <div class="grid max-h-52 grid-cols-2 gap-1.5 overflow-y-auto pr-1 sm:grid-cols-3">
                    <button
                        v-for="c in filtrados"
                        :key="c.nombre"
                        type="button"
                        class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-left text-sm ring-1 transition duration-200"
                        :class="
                            form.nombre === c.nombre
                                ? 'bg-brand/15 ring-brand/60'
                                : 'ring-white/5 hover:bg-white/[0.05] hover:ring-white/15'
                        "
                        @click="elegir(c)"
                    >
                        <Flag :codigo="c.codigo" size="sm" />
                        <span class="min-w-0">
                            <span class="block truncate font-semibold">{{ c.nombre }}</span>
                            <span class="block truncate text-xs text-ink-muted">{{ c.pais }}</span>
                        </span>
                    </button>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <FormField label="Nombre" for="c-nombre" :error="form.errors.nombre">
                    <input id="c-nombre" v-model="form.nombre" type="text" required maxlength="80" class="field" />
                </FormField>
                <FormField label="País" for="c-pais" :error="form.errors.pais">
                    <div class="relative">
                        <input id="c-pais" v-model="form.pais" type="text" required maxlength="80" class="field pr-12" />
                        <Flag :codigo="form.codigo || null" size="sm" class="absolute top-1/2 right-3.5 -translate-y-1/2" />
                    </div>
                </FormField>
                <FormField label="Código de bandera" for="c-codigo" :error="form.errors.codigo" hint="ISO de 2 letras: es, it, gb…">
                    <input id="c-codigo" v-model="form.codigo" type="text" maxlength="2" class="field time uppercase" />
                </FormField>
                <FormField label="Fecha" for="c-fecha" :error="form.errors.fecha" hint="Opcional">
                    <input id="c-fecha" v-model="form.fecha" type="date" class="field [color-scheme:dark]" />
                </FormField>
            </div>

            <FormField label="Mapa del trazado" :error="form.errors.mapa" hint="Imagen opcional (máx. 4 MB)">
                <div class="flex items-center gap-4">
                    <div class="grid h-20 w-32 shrink-0 place-items-center overflow-hidden rounded-xl bg-carbon-900 ring-1 ring-white/10">
                        <img v-if="vistaPrevia" :src="vistaPrevia" alt="" class="size-full object-contain p-1" />
                        <Icon v-else name="map-pin" class="text-ink-muted" />
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <label
                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg bg-white/[0.06] px-3 text-sm font-semibold ring-1 ring-white/10 transition hover:bg-white/10"
                        >
                            <Icon name="upload" :size="16" /> Subir imagen
                            <input type="file" accept="image/*" class="sr-only" @change="onMapa" />
                        </label>
                        <UiButton v-if="vistaPrevia" variant="ghost" size="sm" icon="trash" @click="quitarMapa">Quitar</UiButton>
                    </div>
                </div>
                <div v-if="form.progress" class="mt-2 h-1 overflow-hidden rounded-full bg-white/10">
                    <div class="h-full bg-brand transition-all" :style="{ width: `${form.progress.percentage}%` }" />
                </div>
            </FormField>
        </form>

        <template #footer>
            <UiButton variant="ghost" @click="abierto = false">Cancelar</UiButton>
            <UiButton type="submit" form="form-circuito" :loading="form.processing" :icon="circuito ? 'check' : 'plus'">
                {{ circuito ? 'Guardar' : 'Añadir al calendario' }}
            </UiButton>
        </template>
    </UiModal>
</template>
