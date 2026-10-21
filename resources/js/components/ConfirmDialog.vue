<script setup>
import { computed } from 'vue';
import UiModal from './UiModal.vue';
import UiButton from './UiButton.vue';
import Icon from './Icon.vue';
import { useConfirm } from '@/composables/useConfirm';

const { estado, responder } = useConfirm();

const abierto = computed({
    get: () => estado.abierto,
    set: (v) => !v && responder(false),
});
</script>

<template>
    <UiModal v-model="abierto" ancho="max-w-md">
        <div class="flex gap-4">
            <div
                class="grid size-12 shrink-0 place-items-center rounded-2xl"
                :class="estado.peligro ? 'bg-brand/15 text-brand-400' : 'bg-white/10 text-ink'"
            >
                <Icon :name="estado.peligro ? 'alert' : 'flag'" :size="24" />
            </div>
            <div>
                <h2 class="text-lg font-bold">{{ estado.titulo }}</h2>
                <p v-if="estado.mensaje" class="mt-1 text-ink-soft">{{ estado.mensaje }}</p>
            </div>
        </div>
        <template #footer>
            <UiButton variant="ghost" @click="responder(false)">Cancelar</UiButton>
            <UiButton :variant="estado.peligro ? 'danger' : 'primary'" @click="responder(true)">
                {{ estado.confirmar }}
            </UiButton>
        </template>
    </UiModal>
</template>
