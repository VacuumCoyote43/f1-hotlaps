<script setup>
import { computed, nextTick, ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import UiModal from './UiModal.vue';
import UiButton from './UiButton.vue';
import UiToggle from './UiToggle.vue';
import FormField from './FormField.vue';
import TimeInput from './TimeInput.vue';
import Avatar from './Avatar.vue';
import { nombreTanda } from '@/composables/tiempo';
import { useConfirm } from '@/composables/useConfirm';

const abierto = defineModel({ type: Boolean, default: false });

const props = defineProps({
    competicion: { type: Object, required: true },
    circuitoId: { type: Number, required: true },
    pilotos: { type: Array, required: true }, // [{ user, vueltas }]
    seleccionables: { type: Array, required: true }, // ids de pilotos para los que se puede registrar
    vuelta: { type: Object, default: null }, // si se edita una existente: { ...vuelta, user }
    pilotoInicial: { type: Number, default: null },
    tandaInicial: { type: Number, default: null },
});

const editando = computed(() => !!props.vuelta);
const tiempoInput = ref(null);
const otra = ref(false);

const form = useForm({
    user_id: null,
    tanda: 1,
    tiempo: null,
    offtrack: false,
    dnf: false,
});

const tandas = computed(() => [
    ...(props.competicion.intentos_libres > 0 ? [0] : []),
    ...Array.from({ length: props.competicion.tandas }, (_, i) => i + 1),
]);

function usadas(userId, tanda) {
    return props.pilotos.find((p) => p.user.id === userId)?.vueltas.filter((v) => v.tanda === tanda).length ?? 0;
}

function limite(tanda) {
    return tanda === 0 ? props.competicion.intentos_libres : props.competicion.intentos;
}

const disponibles = (tanda) => limite(tanda) - usadas(form.user_id, tanda);

// Primera tanda (sin contar libres) con intentos disponibles
function tandaSugerida(userId) {
    const conHueco = tandas.value.filter((t) => t > 0).find((t) => limite(t) - usadas(userId, t) > 0);
    return conHueco ?? tandas.value.find((t) => limite(t) - usadas(userId, t) > 0) ?? 1;
}

watch(abierto, (v) => {
    if (!v) return;
    form.clearErrors();
    otra.value = false;
    if (props.vuelta) {
        Object.assign(form, {
            user_id: props.vuelta.user.id,
            tanda: props.vuelta.tanda,
            tiempo: props.vuelta.tiempo,
            offtrack: props.vuelta.offtrack,
            dnf: props.vuelta.dnf,
        });
    } else {
        const user = props.pilotoInicial ?? props.seleccionables[0] ?? null;
        const tanda =
            props.tandaInicial !== null && limite(props.tandaInicial) - usadas(user, props.tandaInicial) > 0
                ? props.tandaInicial
                : tandaSugerida(user);
        Object.assign(form, { user_id: user, tanda, tiempo: null, offtrack: false, dnf: false });
    }
    nextTick(() => setTimeout(() => tiempoInput.value?.focus(), 250));
});

watch(
    () => form.user_id,
    (u) => {
        if (!editando.value && u && disponibles(form.tanda) <= 0) form.tanda = tandaSugerida(u);
    },
);

watch(
    () => form.dnf,
    (dnf) => dnf && (form.offtrack = false),
);

const pilotoActual = computed(() => props.pilotos.find((p) => p.user.id === form.user_id)?.user);
const puedeEnviar = computed(() => (form.dnf || form.tiempo) && (editando.value || disponibles(form.tanda) > 0));

function enviar() {
    if (!puedeEnviar.value) return;
    const opciones = {
        preserveScroll: true,
        onSuccess: () => {
            if (otra.value && !editando.value) {
                form.tiempo = null;
                form.offtrack = false;
                form.dnf = false;
                if (disponibles(form.tanda) <= 0) form.tanda = tandaSugerida(form.user_id);
                nextTick(() => tiempoInput.value?.focus());
            } else {
                abierto.value = false;
            }
        },
    };
    if (editando.value) {
        form.transform(({ tiempo, offtrack, dnf }) => ({ tiempo, offtrack, dnf })).put(
            route('vueltas.update', [props.competicion.id, props.circuitoId, props.vuelta.id]),
            opciones,
        );
    } else {
        form.transform((d) => d).post(route('vueltas.store', [props.competicion.id, props.circuitoId]), opciones);
    }
}

const { confirmar } = useConfirm();

async function eliminar() {
    abierto.value = false;
    const ok = await confirmar({
        titulo: '¿Eliminar esta vuelta?',
        mensaje: 'Liberará un intento en la tanda y se recalculará la clasificación.',
        confirmar: 'Eliminar vuelta',
        peligro: true,
    });
    if (ok) router.delete(route('vueltas.destroy', [props.competicion.id, props.circuitoId, props.vuelta.id]), { preserveScroll: true });
}
</script>

<template>
    <UiModal
        v-model="abierto"
        :titulo="editando ? 'Corregir vuelta' : 'Registrar vuelta'"
        :subtitulo="
            editando ? `${nombreTanda(vuelta.tanda)} · intento ${vuelta.vuelta}` : 'Teclea los dígitos del crono: 123456 → 1:23.456'
        "
    >
        <form id="form-vuelta" class="space-y-5" @submit.prevent="enviar">
            <FormField v-if="!editando && seleccionables.length > 1" label="Piloto" for="v-piloto" :error="form.errors.user_id">
                <div class="relative">
                    <span v-if="pilotoActual" class="pointer-events-none absolute top-1/2 left-2.5 flex -translate-y-1/2">
                        <Avatar :user="pilotoActual" size="xs" />
                    </span>
                    <select id="v-piloto" v-model="form.user_id" class="field pl-11">
                        <option v-for="p in pilotos.filter((x) => seleccionables.includes(x.user.id))" :key="p.user.id" :value="p.user.id">
                            #{{ p.user.dorsal }} · {{ p.user.name }}
                        </option>
                    </select>
                </div>
            </FormField>
            <div v-else-if="pilotoActual" class="flex items-center gap-3 rounded-xl bg-white/[0.03] p-3 ring-1 ring-white/5">
                <Avatar :user="pilotoActual" size="sm" dorsal />
                <span class="font-bold">{{ pilotoActual.name }}</span>
            </div>

            <FormField v-if="!editando" label="Sesión" :error="form.errors.tanda">
                <div class="grid grid-cols-[repeat(auto-fill,minmax(6.5rem,1fr))] gap-1.5">
                    <button
                        v-for="t in tandas"
                        :key="t"
                        type="button"
                        :disabled="disponibles(t) <= 0"
                        class="rounded-xl px-3 py-2 text-left ring-1 transition duration-200 disabled:cursor-not-allowed disabled:opacity-35"
                        :class="form.tanda === t ? 'bg-brand/15 ring-brand/70' : 'ring-white/10 hover:ring-white/25'"
                        @click="form.tanda = t"
                    >
                        <span class="block text-sm font-bold">{{ nombreTanda(t) }}</span>
                        <span class="time block text-xs text-ink-muted">
                            {{ disponibles(t) > 0 ? `${disponibles(t)} de ${limite(t)} libres` : 'Completa' }}
                        </span>
                    </button>
                </div>
            </FormField>

            <FormField :error="form.errors.tiempo">
                <TimeInput ref="tiempoInput" v-model="form.tiempo" :disabled="form.dnf" :invalid="!!form.errors.tiempo" />
            </FormField>

            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-white/[0.03] p-3.5 ring-1 ring-white/5">
                    <UiToggle
                        v-model="form.offtrack"
                        tone="yellow"
                        label="Track limits"
                        description="Vuelta invalidada"
                        :class="form.dnf && 'pointer-events-none opacity-40'"
                    />
                </div>
                <div class="rounded-xl bg-white/[0.03] p-3.5 ring-1 ring-white/5">
                    <UiToggle v-model="form.dnf" label="DNF" description="No terminó la vuelta" />
                </div>
            </div>

            <label v-if="!editando" class="flex cursor-pointer items-center gap-2.5 text-sm text-ink-soft select-none">
                <input v-model="otra" type="checkbox" class="size-4 accent-brand" />
                Seguir registrando después de guardar
            </label>
        </form>

        <template #footer>
            <UiButton v-if="editando" variant="danger" icon="trash" class="sm:mr-auto" @click="eliminar">Eliminar</UiButton>
            <UiButton variant="ghost" @click="abierto = false">Cancelar</UiButton>
            <UiButton type="submit" form="form-vuelta" :loading="form.processing" :disabled="!puedeEnviar" icon="timer">
                {{ editando ? 'Guardar' : 'Registrar' }}
            </UiButton>
        </template>
    </UiModal>
</template>
