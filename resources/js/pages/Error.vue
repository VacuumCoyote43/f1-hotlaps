<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';

const props = defineProps({
    status: { type: Number, required: true },
});

const textos = {
    403: { titulo: 'Zona restringida', texto: 'No tienes pase para este paddock.' },
    404: { titulo: 'Fuera de pista', texto: 'La página que buscas no existe o ya no está en el calendario.' },
    419: { titulo: 'Sesión caducada', texto: 'Recarga la página e inténtalo de nuevo.' },
    429: { titulo: 'Demasiado rápido', texto: 'Has hecho demasiadas peticiones. Espera un momento.' },
    500: { titulo: 'Avería en boxes', texto: 'Algo ha fallado en el servidor. Inténtalo de nuevo en un rato.' },
    503: { titulo: 'Bandera roja', texto: 'Estamos en mantenimiento. Volvemos enseguida.' },
};

const info = computed(() => textos[props.status] ?? textos[500]);
</script>

<template>
    <Head :title="info.titulo" />
    <div class="grid min-h-[60vh] place-items-center text-center">
        <div class="stagger">
            <p class="time text-[8rem] leading-none font-black text-brand italic drop-shadow-[0_0_40px_rgb(225_6_0/0.5)]" style="--i: 0">
                {{ status }}
            </p>
            <h1 class="mt-2 text-3xl font-black tracking-tight" style="--i: 1">{{ info.titulo }}</h1>
            <p class="mt-2 text-ink-muted" style="--i: 2">{{ info.texto }}</p>
            <div class="mt-8" style="--i: 3">
                <UiButton :href="route('home')" icon="home">Volver al inicio</UiButton>
            </div>
        </div>
    </div>
</template>
