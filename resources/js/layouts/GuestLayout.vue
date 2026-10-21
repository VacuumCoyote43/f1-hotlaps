<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Wordmark from '@/components/Wordmark.vue';
import Toaster from '@/components/Toaster.vue';
import { useToast } from '@/composables/useToast';

const page = usePage();
const toast = useToast();

watch(
    () => page.props.toast?.id,
    () => page.props.toast && toast.mostrar(page.props.toast.mensaje, page.props.toast.tipo),
    { immediate: true },
);

const clave = computed(() => page.url.split('?')[0]);

// Semáforo de salida: se encienden de una en una y se apagan a la vez
const encendidas = ref(0);
let timer = null;

function secuencia() {
    const siguiente = encendidas.value < 5 ? encendidas.value + 1 : 0;
    encendidas.value = siguiente;
    timer = setTimeout(secuencia, siguiente === 5 ? 1100 : siguiente === 0 ? 1800 : 650);
}

onMounted(() => (timer = setTimeout(secuencia, 600)));
onUnmounted(() => clearTimeout(timer));

// Líneas de velocidad con posiciones y duraciones pseudoaleatorias pero estables
const lineas = Array.from({ length: 18 }, (_, i) => ({
    top: `${(i * 37) % 100}%`,
    delay: `${((i * 0.73) % 3).toFixed(2)}s`,
    dur: `${(1.4 + ((i * 0.41) % 1.6)).toFixed(2)}s`,
    ancho: `${80 + ((i * 53) % 220)}px`,
    roja: i % 5 === 0,
}));
</script>

<template>
    <div class="relative grid min-h-dvh overflow-hidden lg:grid-cols-[1.1fr_1fr]">
        <!-- Escena -->
        <section
            class="relative hidden overflow-hidden border-r border-white/5 bg-carbon-900 lg:flex lg:flex-col lg:justify-between lg:p-12"
        >
            <div class="absolute inset-0" aria-hidden="true">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_30%_40%,rgb(225_6_0/0.25),transparent_60%)]" />
                <div
                    class="absolute inset-0 opacity-[0.07]"
                    style="
                        background-image:
                            linear-gradient(rgb(255 255 255) 1px, transparent 1px),
                            linear-gradient(90deg, rgb(255 255 255) 1px, transparent 1px);
                        background-size: 48px 48px;
                        mask-image: radial-gradient(ellipse at center, black, transparent 75%);
                    "
                />
                <span
                    v-for="(l, i) in lineas"
                    :key="i"
                    class="velocidad absolute h-px"
                    :class="l.roja ? 'bg-gradient-to-r from-transparent to-brand' : 'bg-gradient-to-r from-transparent to-white/40'"
                    :style="{ top: l.top, width: l.ancho, animationDelay: l.delay, animationDuration: l.dur }"
                />
            </div>

            <Wordmark size="lg" class="relative" />

            <div class="relative">
                <!-- Semáforo de salida -->
                <div class="mb-10 flex gap-3" aria-hidden="true">
                    <div v-for="i in 5" :key="i" class="flex flex-col gap-2 rounded-xl bg-black/60 p-2 ring-1 ring-white/10">
                        <span class="size-7 rounded-full bg-carbon-700" />
                        <span
                            class="size-7 rounded-full transition-all duration-150"
                            :class="i <= encendidas ? 'bg-brand shadow-[0_0_24px_4px_rgb(225_6_0/0.7)]' : 'bg-carbon-700'"
                        />
                    </div>
                </div>
                <h1 class="text-6xl leading-[0.95] font-black tracking-tight italic">
                    Cada milésima<br />
                    <span class="bg-gradient-to-r from-brand to-brand-400 bg-clip-text text-transparent">cuenta.</span>
                </h1>
                <p class="mt-5 max-w-md text-lg text-ink-soft">
                    Organiza campeonatos de hotlaps con tus amigos, registra cada intento y sigue la clasificación en directo.
                </p>
            </div>

            <div class="relative flex gap-8 text-sm text-ink-muted">
                <span><b class="time text-ink">P1</b> en directo</span>
                <span><b class="time text-lap-purple">1:23.456</b> vuelta rápida</span>
                <span><b class="time text-ink">25</b> pts por victoria</span>
            </div>
        </section>

        <!-- Formulario -->
        <section class="relative flex items-center justify-center px-5 py-12 sm:px-10">
            <div class="w-full max-w-md">
                <Wordmark class="mb-10 lg:hidden" />
                <Transition name="page" mode="out-in" appear>
                    <div :key="clave">
                        <slot />
                    </div>
                </Transition>
            </div>
        </section>

        <Toaster />
    </div>
</template>

<style scoped>
.velocidad {
    left: -300px;
    animation: pasar linear infinite;
}

@keyframes pasar {
    to {
        transform: translateX(calc(60vw + 600px));
    }
}
</style>
