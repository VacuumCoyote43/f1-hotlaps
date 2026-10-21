<script setup>
import Icon from './Icon.vue';
import { useToast } from '@/composables/useToast';

const { toasts, quitar } = useToast();

const estilos = {
    success: { icon: 'check', clase: 'bg-lap-green/15 text-lap-green', barra: 'bg-lap-green' },
    error: { icon: 'alert', clase: 'bg-brand/15 text-brand-400', barra: 'bg-brand' },
    record: { icon: 'bolt', clase: 'bg-lap-purple/20 text-lap-purple', barra: 'bg-lap-purple' },
};
</script>

<template>
    <div
        class="pointer-events-none fixed inset-x-0 bottom-20 z-[60] flex flex-col items-center gap-2 px-4 sm:inset-x-auto sm:right-6 sm:bottom-6 sm:items-end"
        aria-live="polite"
    >
        <TransitionGroup
            enter-active-class="transition duration-500 ease-[var(--ease-spring)]"
            enter-from-class="translate-y-6 scale-90 opacity-0 sm:translate-x-10 sm:translate-y-0"
            leave-active-class="transition duration-300 ease-in absolute"
            leave-to-class="opacity-0 scale-95"
            move-class="transition duration-500 ease-[var(--ease-out-expo)]"
        >
            <div
                v-for="t in toasts"
                :key="t.id"
                class="panel pointer-events-auto relative flex w-full max-w-sm items-center gap-3 overflow-hidden border-white/10 bg-carbon-800/95 py-3 pr-3 pl-3.5"
                :class="t.tipo === 'record' && 'ring-1 ring-lap-purple/50 shadow-[0_0_40px_-8px_var(--color-lap-purple)]'"
                role="status"
            >
                <span class="grid size-9 shrink-0 place-items-center rounded-xl" :class="estilos[t.tipo].clase">
                    <Icon :name="estilos[t.tipo].icon" :size="18" />
                </span>
                <p class="min-w-0 flex-1 text-[0.95rem] leading-snug font-semibold">{{ t.mensaje }}</p>
                <button
                    type="button"
                    class="grid size-7 shrink-0 place-items-center rounded-md text-ink-muted transition hover:bg-white/10 hover:text-ink"
                    aria-label="Cerrar aviso"
                    @click="quitar(t.id)"
                >
                    <Icon name="x" :size="16" />
                </button>
                <span
                    class="toast-bar absolute bottom-0 left-0 h-0.5"
                    :class="estilos[t.tipo].barra"
                    :style="{ animationDuration: `${t.duracion}ms` }"
                />
            </div>
        </TransitionGroup>
    </div>
</template>

<style scoped>
.toast-bar {
    width: 100%;
    transform-origin: left;
    animation: vaciar linear forwards;
}

@keyframes vaciar {
    to {
        transform: scaleX(0);
    }
}
</style>
