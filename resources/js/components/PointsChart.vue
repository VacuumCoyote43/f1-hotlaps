<script setup>
import { computed, ref } from 'vue';
import Flag from './Flag.vue';

/**
 * Evolución de puntos acumulados por circuito. SVG a mano: cada línea se "dibuja"
 * al aparecer y al pasar por encima se resalta un piloto y se muestra el detalle.
 */
const props = defineProps({
    circuitos: { type: Array, required: true }, // [{ id, nombre, codigo }]
    series: { type: Array, required: true }, // [{ user, serie: [n...] }]
    yo: { type: Number, default: null },
});

const colores = ['#e10600', '#b14bff', '#22d36b', '#f5c518', '#3fa9f5', '#ff7a1a', '#ff4fa3', '#14d8c4', '#a3e635', '#c9ced8'];

const W = 900;
const H = 280;
const pad = { t: 16, r: 16, b: 30, l: 36 };

const activo = ref(null);
const punto = ref(null);

const maximo = computed(() => Math.max(10, ...props.series.flatMap((s) => s.serie)));
const pasos = computed(() => Math.max(1, props.circuitos.length));

function x(i) {
    // Se incluye un punto de partida (0 puntos) antes del primer circuito
    return pad.l + (i / pasos.value) * (W - pad.l - pad.r);
}

function y(v) {
    return H - pad.b - (v / maximo.value) * (H - pad.t - pad.b);
}

const lineas = computed(() =>
    props.series
        .map((s, idx) => {
            const puntos = [0, ...s.serie].map((v, i) => [x(i), y(v)]);
            return {
                ...s,
                color: colores[idx % colores.length],
                puntos,
                d: puntos.map(([px, py], i) => `${i ? 'L' : 'M'}${px.toFixed(1)},${py.toFixed(1)}`).join(' '),
                total: s.serie.at(-1) ?? 0,
            };
        })
        .sort((a, b) => b.total - a.total),
);

const marcas = computed(() => {
    const paso = maximo.value > 200 ? 100 : maximo.value > 80 ? 25 : 10;
    const out = [];
    for (let v = 0; v <= maximo.value; v += paso) out.push(v);
    return out;
});

function onMove(e) {
    const svg = e.currentTarget.getBoundingClientRect();
    const px = ((e.clientX - svg.left) / svg.width) * W;
    const i = Math.round(((px - pad.l) / (W - pad.l - pad.r)) * pasos.value);
    punto.value = i >= 1 && i <= pasos.value ? i : null;
}
</script>

<template>
    <div>
        <div class="relative">
            <svg
                :viewBox="`0 0 ${W} ${H}`"
                class="w-full overflow-visible"
                role="img"
                aria-label="Evolución de puntos por circuito"
                @pointermove="onMove"
                @pointerleave="punto = null"
            >
                <g class="text-[10px]" fill="currentColor">
                    <g v-for="m in marcas" :key="m">
                        <line :x1="pad.l" :x2="W - pad.r" :y1="y(m)" :y2="y(m)" stroke="rgb(255 255 255 / 0.06)" />
                        <text :x="pad.l - 8" :y="y(m) + 3" text-anchor="end" class="time fill-ink-muted">{{ m }}</text>
                    </g>
                </g>

                <line
                    v-if="punto"
                    :x1="x(punto)"
                    :x2="x(punto)"
                    :y1="pad.t"
                    :y2="H - pad.b"
                    stroke="rgb(255 255 255 / 0.25)"
                    stroke-dasharray="3 4"
                />

                <g v-for="(l, idx) in lineas" :key="l.user.id">
                    <path
                        :d="l.d"
                        fill="none"
                        :stroke="l.color"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        pathLength="1"
                        class="linea transition-[opacity,stroke-width] duration-300"
                        :style="{ '--i': idx }"
                        :stroke-width="activo === l.user.id || (activo === null && l.user.id === yo) ? 3.5 : 2"
                        :opacity="activo === null || activo === l.user.id ? 1 : 0.15"
                    />
                    <circle
                        v-for="([cx, cy], i) in l.puntos.slice(1)"
                        :key="i"
                        :cx="cx"
                        :cy="cy"
                        :r="punto === i + 1 ? 5 : 3"
                        :fill="l.color"
                        class="punto transition-all duration-200"
                        :style="{ '--i': idx }"
                        :opacity="activo === null || activo === l.user.id ? 1 : 0.15"
                    />
                </g>

                <g>
                    <text
                        v-for="(c, i) in circuitos"
                        :key="c.id"
                        :x="x(i + 1)"
                        :y="H - 8"
                        text-anchor="middle"
                        class="fill-ink-muted text-[10px] font-semibold"
                        :class="punto === i + 1 && 'fill-ink'"
                    >
                        {{ c.nombre.length > 10 ? c.nombre.slice(0, 9) + '…' : c.nombre }}
                    </text>
                </g>
            </svg>

            <Transition name="fade">
                <div
                    v-if="punto"
                    class="panel pointer-events-none absolute top-2 z-10 w-52 border-white/10 bg-carbon-800/95 p-3 text-sm"
                    :style="{ left: x(punto) / W > 0.6 ? '0.5rem' : 'auto', right: x(punto) / W > 0.6 ? 'auto' : '0.5rem' }"
                >
                    <div class="mb-2 flex items-center gap-2 font-bold">
                        <Flag :codigo="circuitos[punto - 1].codigo" size="sm" />
                        {{ circuitos[punto - 1].nombre }}
                    </div>
                    <div
                        v-for="l in [...lineas].sort((a, b) => b.serie[punto - 1] - a.serie[punto - 1])"
                        :key="l.user.id"
                        class="flex items-center justify-between gap-2 py-0.5"
                    >
                        <span class="flex items-center gap-2 truncate">
                            <span class="size-2 rounded-full" :style="{ background: l.color }" />{{ l.user.name }}
                        </span>
                        <span class="time text-ink-soft">{{ l.serie[punto - 1] }}</span>
                    </div>
                </div>
            </Transition>
        </div>

        <div class="mt-3 flex flex-wrap gap-2">
            <button
                v-for="l in lineas"
                :key="l.user.id"
                type="button"
                class="flex items-center gap-2 rounded-lg px-2.5 py-1 text-sm font-semibold transition"
                :class="activo === l.user.id ? 'bg-white/10 text-ink' : 'text-ink-muted hover:text-ink'"
                @pointerenter="activo = l.user.id"
                @pointerleave="activo = null"
                @focus="activo = l.user.id"
                @blur="activo = null"
            >
                <span class="h-1 w-4 rounded-full" :style="{ background: l.color }" />
                {{ l.user.name }}
                <span class="time text-xs text-ink-muted">{{ l.total }}</span>
            </button>
        </div>
    </div>
</template>

<style scoped>
.linea {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    animation: dibujar 1.6s var(--ease-out-expo) forwards;
    animation-delay: calc(var(--i) * 120ms + 150ms);
}

.punto {
    animation: aparecer 0.4s ease both;
    animation-delay: calc(var(--i) * 120ms + 1.2s);
}

@keyframes dibujar {
    to {
        stroke-dashoffset: 0;
    }
}

@keyframes aparecer {
    from {
        opacity: 0;
    }
}
</style>
