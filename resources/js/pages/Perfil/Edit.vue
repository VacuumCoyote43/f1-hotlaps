<script setup>
import { computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import CountUp from '@/components/CountUp.vue';
import Flag from '@/components/Flag.vue';
import FormField from '@/components/FormField.vue';
import Icon from '@/components/Icon.vue';
import PilotoPicker from '@/components/PilotoPicker.vue';
import UiButton from '@/components/UiButton.vue';
import { formatTiempo } from '@/composables/tiempo';

const props = defineProps({
    perfil: { type: Object, required: true },
    pilotos: { type: Array, required: true },
    stats: { type: Object, required: true },
});

const form = useForm({
    name: props.perfil.name,
    email: props.perfil.email,
    dorsal: props.perfil.dorsal,
    piloto_id: props.perfil.piloto_id,
});

const pass = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const piloto = computed(() => props.pilotos.find((p) => p.id === form.piloto_id));

function guardar() {
    form.put(route('perfil.update'), { preserveScroll: true });
}

function cambiarPassword() {
    pass.put(route('perfil.password'), {
        preserveScroll: true,
        onSuccess: () => pass.reset(),
        onError: () => pass.reset('password', 'password_confirmation'),
    });
}

const efectividad = computed(() => (props.stats.vueltas ? Math.round((props.stats.validas / props.stats.vueltas) * 100) : 0));
</script>

<template>
    <Head title="Mi perfil" />

    <div class="grid gap-6 lg:grid-cols-[22rem_1fr]">
        <!-- Ficha del piloto -->
        <aside>
            <div class="panel sticky top-24 overflow-hidden">
                <div class="relative aspect-[4/5] overflow-hidden bg-gradient-to-b from-brand/30 via-carbon-800 to-carbon-850">
                    <span class="time absolute -top-6 -left-2 text-[11rem] leading-none font-black text-white/[0.06] italic">{{
                        form.dorsal
                    }}</span>
                    <Transition
                        mode="out-in"
                        enter-active-class="transition duration-500 ease-[var(--ease-out-expo)]"
                        enter-from-class="translate-y-6 scale-95 opacity-0"
                        leave-active-class="transition duration-200"
                        leave-to-class="opacity-0 scale-105"
                    >
                        <img
                            v-if="piloto"
                            :key="piloto.id"
                            :src="piloto.src"
                            :alt="piloto.nombre"
                            class="absolute inset-0 size-full object-cover object-top"
                        />
                    </Transition>
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-carbon-850 via-carbon-850/80 to-transparent p-5 pt-16">
                        <p class="eyebrow">Piloto</p>
                        <h1 class="truncate text-3xl font-black tracking-tight italic">{{ form.name || '—' }}</h1>
                        <p class="time text-brand-400">#{{ form.dorsal }}</p>
                    </div>
                </div>
                <dl class="grid grid-cols-3 divide-x divide-white/5 border-t border-white/5 text-center">
                    <div class="p-3">
                        <dt class="eyebrow">Victorias</dt>
                        <dd class="time text-xl font-bold text-gold"><CountUp :value="stats.victorias" /></dd>
                    </div>
                    <div class="p-3">
                        <dt class="eyebrow">Podios</dt>
                        <dd class="time text-xl font-bold"><CountUp :value="stats.podios" /></dd>
                    </div>
                    <div class="p-3">
                        <dt class="eyebrow">Puntos</dt>
                        <dd class="time text-xl font-bold"><CountUp :value="stats.puntos" /></dd>
                    </div>
                </dl>
                <div class="space-y-3 border-t border-white/5 p-5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-ink-muted">Vueltas registradas</span>
                        <span class="time font-semibold">{{ stats.vueltas }}</span>
                    </div>
                    <div>
                        <div class="mb-1 flex justify-between">
                            <span class="text-ink-muted">Vueltas válidas</span>
                            <span class="time font-semibold">{{ efectividad }}%</span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-white/[0.06]">
                            <div
                                class="h-full rounded-full bg-lap-green transition-[width] duration-1000 ease-[var(--ease-out-expo)]"
                                :style="{ width: `${efectividad}%` }"
                            />
                        </div>
                    </div>
                    <div v-if="stats.mejor_vuelta" class="flex items-center justify-between">
                        <span class="text-ink-muted">Mejor vuelta</span>
                        <span class="flex items-center gap-2">
                            <Flag :codigo="stats.mejor_vuelta.circuito?.codigo" size="sm" />
                            <span class="time font-bold text-lap-purple">{{ formatTiempo(stats.mejor_vuelta.tiempo) }}</span>
                        </span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="stagger space-y-6">
            <form class="panel space-y-5 p-6" style="--i: 0" @submit.prevent="guardar">
                <h2 class="flex items-center gap-2 text-lg font-bold"><Icon name="user" class="text-brand-400" /> Datos del piloto</h2>
                <div class="grid gap-4 sm:grid-cols-[1fr_1fr_7rem]">
                    <FormField label="Usuario" for="name" :error="form.errors.name">
                        <input id="name" v-model="form.name" type="text" required class="field" :aria-invalid="!!form.errors.name" />
                    </FormField>
                    <FormField label="Email" for="email" :error="form.errors.email">
                        <input id="email" v-model="form.email" type="email" required class="field" :aria-invalid="!!form.errors.email" />
                    </FormField>
                    <FormField label="Dorsal" for="dorsal" :error="form.errors.dorsal">
                        <input
                            id="dorsal"
                            v-model.number="form.dorsal"
                            type="number"
                            min="0"
                            max="99"
                            required
                            class="field time text-center font-bold"
                        />
                    </FormField>
                </div>
                <FormField label="Foto de piloto" :error="form.errors.piloto_id">
                    <PilotoPicker v-model="form.piloto_id" :pilotos="pilotos" />
                </FormField>
                <div class="flex items-center justify-end gap-3">
                    <Transition name="fade">
                        <span v-if="form.isDirty" class="text-sm text-ink-muted">Cambios sin guardar</span>
                        <span v-else-if="form.recentlySuccessful" class="flex items-center gap-1 text-sm font-semibold text-lap-green"
                            ><Icon name="check" :size="16" /> Guardado</span
                        >
                    </Transition>
                    <UiButton type="submit" icon="check" :loading="form.processing" :disabled="!form.isDirty">Guardar perfil</UiButton>
                </div>
            </form>

            <form class="panel space-y-5 p-6" style="--i: 1" @submit.prevent="cambiarPassword">
                <h2 class="flex items-center gap-2 text-lg font-bold"><Icon name="lock" class="text-brand-400" /> Contraseña</h2>
                <div class="grid gap-4 sm:grid-cols-3">
                    <FormField label="Actual" for="current_password" :error="pass.errors.current_password">
                        <input
                            id="current_password"
                            v-model="pass.current_password"
                            type="password"
                            autocomplete="current-password"
                            required
                            class="field"
                        />
                    </FormField>
                    <FormField label="Nueva" for="password" :error="pass.errors.password" hint="Mínimo 8 caracteres">
                        <input id="password" v-model="pass.password" type="password" autocomplete="new-password" required class="field" />
                    </FormField>
                    <FormField label="Repite la nueva" for="password_confirmation">
                        <input
                            id="password_confirmation"
                            v-model="pass.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="field"
                        />
                    </FormField>
                </div>
                <div class="flex justify-end">
                    <UiButton type="submit" variant="secondary" icon="lock" :loading="pass.processing">Cambiar contraseña</UiButton>
                </div>
            </form>
        </div>
    </div>
</template>
