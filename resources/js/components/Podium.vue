<script setup>
import { computed } from 'vue';
import Avatar from './Avatar.vue';
import CountUp from './CountUp.vue';

const props = defineProps({
    // Filas de clasificación: { posicion, user, puntos }
    filas: { type: Array, required: true },
    unidad: { type: String, default: 'pts' },
});

// Orden visual clásico: 2º - 1º - 3º
const escalones = computed(() => {
    const [p1, p2, p3] = props.filas;
    return [
        { fila: p2, puesto: 2, alto: 'h-24', color: 'from-silver/30', anillo: 'ring-silver', delay: 150 },
        { fila: p1, puesto: 1, alto: 'h-32', color: 'from-gold/35', anillo: 'ring-gold', delay: 0 },
        { fila: p3, puesto: 3, alto: 'h-16', color: 'from-bronze/30', anillo: 'ring-bronze', delay: 300 },
    ].filter((e) => e.fila);
});
</script>

<template>
    <div class="flex items-end justify-center gap-2 sm:gap-4">
        <div
            v-for="e in escalones"
            :key="e.fila.user.id"
            class="podio flex w-28 flex-col items-center sm:w-36"
            :style="{ '--d': `${e.delay}ms` }"
        >
            <div class="relative mb-3 flex flex-col items-center">
                <span v-if="e.puesto === 1" class="absolute -top-6 text-2xl drop-shadow-[0_0_12px_var(--color-gold)]" aria-hidden="true"
                    >👑</span
                >
                <Avatar :user="e.fila.user" :size="e.puesto === 1 ? 'lg' : 'md'" :ring="e.anillo" dorsal />
                <span class="mt-2 max-w-full truncate font-bold">{{ e.fila.user.name }}</span>
                <span class="time text-sm text-ink-soft"> <CountUp :value="e.fila.puntos" :delay="e.delay + 300" /> {{ unidad }} </span>
            </div>
            <div
                class="escalon relative flex w-full items-start justify-center overflow-hidden rounded-t-xl border-t border-white/15 bg-gradient-to-b to-transparent pt-2"
                :class="[e.alto, e.color]"
            >
                <span class="text-4xl font-black text-white/80 italic">{{ e.puesto }}</span>
                <span class="shimmer absolute inset-0" />
            </div>
        </div>
    </div>
</template>

<style scoped>
.podio {
    animation: subir 0.9s var(--ease-out-expo) both;
    animation-delay: var(--d);
}

.escalon {
    transform-origin: bottom;
    animation: crecer 1s var(--ease-out-expo) both;
    animation-delay: calc(var(--d) + 100ms);
}

@keyframes subir {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
}

@keyframes crecer {
    from {
        transform: scaleY(0);
    }
}
</style>
