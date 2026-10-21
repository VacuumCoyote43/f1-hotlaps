<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import FormField from '@/components/FormField.vue';
import UiButton from '@/components/UiButton.vue';
import PilotoPicker from '@/components/PilotoPicker.vue';

defineOptions({ layout: GuestLayout });

const props = defineProps({
    pilotos: { type: Array, required: true },
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    dorsal: null,
    piloto_id: props.pilotos[0]?.id ?? null,
});

function elegirPiloto(id) {
    // Propone el dorsal del piloto elegido si aún no se ha escrito uno
    const p = props.pilotos.find((x) => x.id === id);
    if (p && (form.dorsal === null || form.dorsal === '')) form.dorsal = p.dorsal;
}

function enviar() {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Crear cuenta" />

    <div class="stagger">
        <p class="eyebrow text-brand-400!" style="--i: 0">Nuevo piloto</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight" style="--i: 1">Consigue tu superlicencia</h1>

        <form class="mt-8 space-y-5" style="--i: 2" @submit.prevent="enviar">
            <div class="grid gap-4 sm:grid-cols-[1fr_7rem]">
                <FormField label="Usuario" for="name" :error="form.errors.name" hint="Letras, números, - y _">
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        autocomplete="username"
                        required
                        class="field"
                        :aria-invalid="!!form.errors.name"
                    />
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

            <FormField label="Email" for="email" :error="form.errors.email">
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    autocomplete="email"
                    required
                    class="field"
                    :aria-invalid="!!form.errors.email"
                />
            </FormField>

            <div class="grid gap-4 sm:grid-cols-2">
                <FormField label="Contraseña" for="password" :error="form.errors.password" hint="Mínimo 8 caracteres">
                    <input id="password" v-model="form.password" type="password" autocomplete="new-password" required class="field" />
                </FormField>
                <FormField label="Repite la contraseña" for="password_confirmation">
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                        class="field"
                    />
                </FormField>
            </div>

            <FormField label="Tu foto de piloto" :error="form.errors.piloto_id">
                <PilotoPicker v-model="form.piloto_id" :pilotos="pilotos" compacto @update:model-value="elegirPiloto" />
            </FormField>

            <UiButton type="submit" size="lg" block :loading="form.processing" icon-right="arrow-right"> Crear cuenta </UiButton>
        </form>

        <p class="mt-8 text-center text-ink-muted" style="--i: 3">
            ¿Ya tienes cuenta?
            <Link
                :href="route('login')"
                class="font-semibold text-ink underline decoration-brand decoration-2 underline-offset-4 hover:text-brand-400"
            >
                Inicia sesión
            </Link>
        </p>
    </div>
</template>
