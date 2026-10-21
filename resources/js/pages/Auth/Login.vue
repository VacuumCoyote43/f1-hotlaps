<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import FormField from '@/components/FormField.vue';
import UiButton from '@/components/UiButton.vue';
import Icon from '@/components/Icon.vue';

defineOptions({ layout: GuestLayout });

const form = useForm({
    login: '',
    password: '',
    remember: true,
});

function enviar() {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Iniciar sesión" />

    <div class="stagger">
        <p class="eyebrow text-brand-400!" style="--i: 0">Box, box</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight" style="--i: 1">Entra al paddock</h1>
        <p class="mt-2 text-ink-muted" style="--i: 2">Inicia sesión con tu usuario o tu email.</p>

        <form class="mt-8 space-y-5" style="--i: 3" @submit.prevent="enviar">
            <FormField label="Usuario o email" for="login" :error="form.errors.login">
                <div class="relative">
                    <Icon name="user" :size="18" class="absolute top-1/2 left-3.5 -translate-y-1/2 text-ink-muted" />
                    <input
                        id="login"
                        v-model="form.login"
                        type="text"
                        autocomplete="username"
                        autofocus
                        required
                        class="field pl-10"
                        :aria-invalid="!!form.errors.login"
                    />
                </div>
            </FormField>

            <FormField label="Contraseña" for="password" :error="form.errors.password">
                <div class="relative">
                    <Icon name="lock" :size="18" class="absolute top-1/2 left-3.5 -translate-y-1/2 text-ink-muted" />
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="field pl-10"
                    />
                </div>
            </FormField>

            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink-soft select-none">
                <input v-model="form.remember" type="checkbox" class="size-4 accent-brand" />
                Mantener la sesión iniciada
            </label>

            <UiButton type="submit" size="lg" block :loading="form.processing" icon-right="arrow-right"> Iniciar sesión </UiButton>
        </form>

        <p class="mt-8 text-center text-ink-muted" style="--i: 4">
            ¿Primera vez por aquí?
            <Link
                :href="route('register')"
                class="font-semibold text-ink underline decoration-brand decoration-2 underline-offset-4 hover:text-brand-400"
            >
                Crea tu cuenta
            </Link>
        </p>
    </div>
</template>
