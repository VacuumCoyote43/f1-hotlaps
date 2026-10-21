<script setup>
import { watch, onBeforeUnmount } from 'vue';
import Icon from './Icon.vue';

const abierto = defineModel({ type: Boolean, default: false });

const props = defineProps({
    titulo: { type: String, default: null },
    subtitulo: { type: String, default: null },
    ancho: { type: String, default: 'max-w-lg' },
    cerrable: { type: Boolean, default: true },
});

const emit = defineEmits(['cerrado']);

function cerrar() {
    if (props.cerrable) abierto.value = false;
}

function onKey(e) {
    if (e.key === 'Escape') cerrar();
}

watch(abierto, (v) => {
    document.documentElement.style.overflow = v ? 'hidden' : '';
    if (v) window.addEventListener('keydown', onKey);
    else window.removeEventListener('keydown', onKey);
});

onBeforeUnmount(() => {
    document.documentElement.style.overflow = '';
    window.removeEventListener('keydown', onKey);
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0"
            leave-active-class="transition duration-200 ease-in"
            leave-to-class="opacity-0"
            @after-leave="emit('cerrado')"
        >
            <div
                v-if="abierto"
                class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto bg-black/70 p-0 backdrop-blur-md sm:items-center sm:p-6"
                @mousedown.self="cerrar"
            >
                <Transition
                    appear
                    enter-active-class="transition duration-500 ease-[var(--ease-out-expo)]"
                    enter-from-class="translate-y-8 scale-[0.96] opacity-0"
                    leave-active-class="transition duration-200 ease-in"
                    leave-to-class="translate-y-4 opacity-0"
                >
                    <div
                        role="dialog"
                        aria-modal="true"
                        class="panel relative w-full rounded-b-none border-white/10 bg-carbon-850 sm:rounded-2xl"
                        :class="ancho"
                    >
                        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-brand to-transparent" />
                        <header v-if="titulo" class="flex items-start justify-between gap-4 px-6 pt-6">
                            <div>
                                <h2 class="text-xl font-bold tracking-tight">{{ titulo }}</h2>
                                <p v-if="subtitulo" class="mt-0.5 text-sm text-ink-muted">{{ subtitulo }}</p>
                            </div>
                            <button
                                v-if="cerrable"
                                type="button"
                                class="-mt-1 -mr-2 grid size-9 place-items-center rounded-lg text-ink-muted transition hover:rotate-90 hover:bg-white/10 hover:text-ink"
                                aria-label="Cerrar"
                                @click="cerrar"
                            >
                                <Icon name="x" />
                            </button>
                        </header>
                        <div class="px-6 py-5">
                            <slot />
                        </div>
                        <footer
                            v-if="$slots.footer"
                            class="flex flex-col-reverse gap-2 border-t border-white/5 px-6 py-4 sm:flex-row sm:justify-end"
                        >
                            <slot name="footer" />
                        </footer>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
