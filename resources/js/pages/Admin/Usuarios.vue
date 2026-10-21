<script setup>
import { computed, ref } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import Avatar from '@/components/Avatar.vue';
import EmptyState from '@/components/EmptyState.vue';
import FormField from '@/components/FormField.vue';
import Icon from '@/components/Icon.vue';
import PilotoPicker from '@/components/PilotoPicker.vue';
import UiButton from '@/components/UiButton.vue';
import UiModal from '@/components/UiModal.vue';
import UiToggle from '@/components/UiToggle.vue';
import { useConfirm } from '@/composables/useConfirm';

const props = defineProps({
    usuarios: { type: Array, required: true },
    pilotos: { type: Array, required: true },
});

const yo = computed(() => usePage().props.auth.user.id);
const busqueda = ref('');

const filtrados = computed(() => {
    const q = busqueda.value.trim().toLowerCase();
    return props.usuarios.filter((u) => !q || `${u.name} ${u.email} ${u.dorsal}`.toLowerCase().includes(q));
});

const modal = ref(false);
const editado = ref(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    dorsal: null,
    piloto_id: null,
    es_admin: false,
});

function abrir(usuario = null) {
    editado.value = usuario;
    form.clearErrors();
    Object.assign(form, {
        name: usuario?.name ?? '',
        email: usuario?.email ?? '',
        password: '',
        dorsal: usuario?.dorsal ?? null,
        piloto_id: usuario?.piloto_id ?? props.pilotos[0]?.id ?? null,
        es_admin: usuario?.es_admin ?? false,
    });
    modal.value = true;
}

function guardar() {
    const opciones = { preserveScroll: true, onSuccess: () => (modal.value = false) };
    if (editado.value) form.put(route('admin.usuarios.update', editado.value.id), opciones);
    else form.post(route('admin.usuarios.store'), opciones);
}

const { confirmar } = useConfirm();

async function eliminar(u) {
    const ok = await confirmar({
        titulo: `¿Eliminar a ${u.name}?`,
        mensaje: u.propias_count
            ? `También se eliminarán las ${u.propias_count} competiciones que organiza, además de todas sus vueltas.`
            : 'Se eliminarán todas sus vueltas y resultados.',
        confirmar: 'Eliminar usuario',
        peligro: true,
    });
    if (ok) router.delete(route('admin.usuarios.destroy', u.id), { preserveScroll: true });
}
</script>

<template>
    <Head title="Usuarios" />

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="stagger">
            <p class="eyebrow" style="--i: 0">Administración</p>
            <h1 class="mt-1 text-4xl font-black tracking-tight" style="--i: 1">Usuarios</h1>
        </div>
        <UiButton icon="user-plus" @click="abrir()">Nuevo usuario</UiButton>
    </div>

    <div class="relative mb-4 max-w-sm">
        <Icon name="search" :size="18" class="absolute top-1/2 left-3.5 -translate-y-1/2 text-ink-muted" />
        <input
            v-model="busqueda"
            type="search"
            placeholder="Buscar por nombre, email o dorsal…"
            class="field pl-10"
            aria-label="Buscar usuario"
        />
    </div>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5 text-left">
                        <th class="px-5 py-3"><span class="eyebrow">Piloto</span></th>
                        <th class="hidden px-3 py-3 md:table-cell"><span class="eyebrow">Email</span></th>
                        <th class="px-3 py-3 text-center"><span class="eyebrow">Compet.</span></th>
                        <th class="hidden px-3 py-3 text-center sm:table-cell"><span class="eyebrow">Vueltas</span></th>
                        <th class="px-3 py-3 text-center"><span class="eyebrow">Rol</span></th>
                        <th class="px-5 py-3" />
                    </tr>
                </thead>
                <TransitionGroup tag="tbody" name="list">
                    <tr
                        v-for="u in filtrados"
                        :key="u.id"
                        class="border-b border-white/[0.04] transition-colors last:border-0 hover:bg-white/[0.02]"
                    >
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <Avatar :user="u" size="sm" dorsal />
                                <div class="min-w-0">
                                    <div class="truncate font-bold">
                                        {{ u.name }} <span v-if="u.id === yo" class="text-xs text-brand-400">(tú)</span>
                                    </div>
                                    <div class="truncate text-xs text-ink-muted md:hidden">{{ u.email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="hidden px-3 py-3 text-ink-soft md:table-cell">{{ u.email }}</td>
                        <td class="time px-3 py-3 text-center">{{ u.competiciones_count }}</td>
                        <td class="time hidden px-3 py-3 text-center sm:table-cell">{{ u.vueltas_count }}</td>
                        <td class="px-3 py-3 text-center">
                            <span v-if="u.es_admin" class="skew-tag bg-brand/15 text-brand-400"><span>Admin</span></span>
                            <span v-else class="text-ink-muted">Piloto</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-1">
                                <button
                                    type="button"
                                    class="grid size-8 place-items-center rounded-lg text-ink-muted transition hover:bg-white/10 hover:text-ink"
                                    title="Editar"
                                    @click="abrir(u)"
                                >
                                    <Icon name="edit" :size="16" />
                                </button>
                                <button
                                    v-if="u.id !== yo"
                                    type="button"
                                    class="grid size-8 place-items-center rounded-lg text-ink-muted transition hover:bg-brand/15 hover:text-brand-400"
                                    title="Eliminar"
                                    @click="eliminar(u)"
                                >
                                    <Icon name="trash" :size="16" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </TransitionGroup>
            </table>
        </div>
        <div v-if="!filtrados.length" class="p-5">
            <EmptyState icon="search" titulo="Sin resultados" :texto="`Ningún usuario coincide con «${busqueda}».`" />
        </div>
    </div>

    <UiModal v-model="modal" :titulo="editado ? `Editar ${editado.name}` : 'Nuevo usuario'" ancho="max-w-2xl">
        <form id="form-usuario" class="space-y-5" @submit.prevent="guardar">
            <div class="grid gap-4 sm:grid-cols-[1fr_7rem]">
                <FormField label="Usuario" for="u-name" :error="form.errors.name">
                    <input id="u-name" v-model="form.name" type="text" required class="field" />
                </FormField>
                <FormField label="Dorsal" for="u-dorsal" :error="form.errors.dorsal">
                    <input
                        id="u-dorsal"
                        v-model.number="form.dorsal"
                        type="number"
                        min="0"
                        max="99"
                        required
                        class="field time text-center font-bold"
                    />
                </FormField>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <FormField label="Email" for="u-email" :error="form.errors.email">
                    <input id="u-email" v-model="form.email" type="email" required class="field" />
                </FormField>
                <FormField
                    label="Contraseña"
                    for="u-password"
                    :error="form.errors.password"
                    :hint="editado ? 'Déjala vacía para no cambiarla' : 'Mínimo 8 caracteres'"
                >
                    <input
                        id="u-password"
                        v-model="form.password"
                        type="password"
                        autocomplete="new-password"
                        :required="!editado"
                        class="field"
                    />
                </FormField>
            </div>
            <FormField label="Foto de piloto" :error="form.errors.piloto_id">
                <PilotoPicker v-model="form.piloto_id" :pilotos="pilotos" compacto />
            </FormField>
            <div class="rounded-xl bg-white/[0.03] p-4 ring-1 ring-white/5">
                <UiToggle v-model="form.es_admin" label="Administrador" description="Puede gestionar usuarios y todas las competiciones" />
                <p v-if="form.errors.es_admin" class="mt-2 text-sm font-semibold text-brand-400">{{ form.errors.es_admin }}</p>
            </div>
        </form>
        <template #footer>
            <UiButton variant="ghost" @click="modal = false">Cancelar</UiButton>
            <UiButton type="submit" form="form-usuario" :loading="form.processing" icon="check">
                {{ editado ? 'Guardar' : 'Crear usuario' }}
            </UiButton>
        </template>
    </UiModal>
</template>
