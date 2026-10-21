<script setup>
import { computed } from 'vue';
import Avatar from './Avatar.vue';
import Icon from './Icon.vue';

const props = defineProps({
    filas: { type: Array, required: true },
    yo: { type: Number, default: null },
});

const maximo = computed(() => Math.max(1, ...props.filas.map((f) => f.puntos)));

function colorPosicion(p, puntos) {
    if (!puntos) return 'text-ink-muted';
    return { 1: 'text-gold', 2: 'text-silver', 3: 'text-bronze' }[p] ?? 'text-ink-soft';
}
</script>

<template>
    <div class="relative">
        <div class="grid grid-cols-[2.5rem_1fr_auto] items-center gap-3 px-4 pb-2 sm:grid-cols-[2.5rem_1fr_4rem_4rem_5rem]">
            <span class="eyebrow">Pos</span>
            <span class="eyebrow">Piloto</span>
            <span class="eyebrow hidden text-center sm:block" title="Victorias">Vict.</span>
            <span class="eyebrow hidden text-center sm:block">Podios</span>
            <span class="eyebrow text-right">Puntos</span>
        </div>
        <TransitionGroup tag="ol" name="list" class="relative space-y-1.5">
            <li
                v-for="(f, i) in filas"
                :key="f.user.id"
                class="relative grid grid-cols-[2.5rem_1fr_auto] items-center gap-3 overflow-hidden rounded-xl px-4 py-2.5 transition-colors sm:grid-cols-[2.5rem_1fr_4rem_4rem_5rem]"
                :class="f.user.id === yo ? 'bg-brand/10 ring-1 ring-brand/30' : 'bg-white/[0.025] hover:bg-white/[0.05]'"
                :style="{ '--i': i }"
            >
                <!-- Barra proporcional a los puntos -->
                <span
                    class="barra absolute inset-y-0 left-0 bg-gradient-to-r from-white/[0.05] to-transparent"
                    :style="{ width: `${(f.puntos / maximo) * 100}%`, '--i': i }"
                />
                <span class="time relative text-xl font-black italic" :class="colorPosicion(f.posicion, f.puntos)">
                    {{ f.posicion }}
                </span>
                <span class="relative flex min-w-0 items-center gap-3">
                    <Avatar :user="f.user" size="sm" dorsal />
                    <span class="truncate font-semibold">
                        {{ f.user.name }}
                        <span v-if="f.user.id === yo" class="ml-1 text-xs font-bold text-brand-400">TÚ</span>
                    </span>
                </span>
                <span class="time relative hidden text-center text-ink-soft sm:block">
                    <template v-if="f.victorias">
                        <Icon name="trophy" :size="14" class="mr-0.5 inline text-gold" />{{ f.victorias }}
                    </template>
                    <template v-else>—</template>
                </span>
                <span class="time relative hidden text-center text-ink-soft sm:block">{{ f.podios || '—' }}</span>
                <span class="time relative text-right text-lg font-bold">{{ f.puntos }}</span>
            </li>
        </TransitionGroup>
    </div>
</template>

<style scoped>
.barra {
    transform-origin: left;
    animation: llenar 1.2s var(--ease-out-expo) both;
    animation-delay: calc(var(--i) * 70ms + 200ms);
}

@keyframes llenar {
    from {
        transform: scaleX(0);
    }
}
</style>
