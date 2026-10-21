<script setup>
import Icon from './Icon.vue';

const model = defineModel({ type: Number, default: 0 });

const props = defineProps({
    min: { type: Number, default: 0 },
    max: { type: Number, default: 99 },
    id: { type: String, default: null },
});

function cambiar(delta) {
    model.value = Math.min(props.max, Math.max(props.min, (Number(model.value) || 0) + delta));
}

function normalizar() {
    cambiar(0);
}
</script>

<template>
    <div class="field flex items-center gap-1 p-1!">
        <button
            type="button"
            class="grid size-8 place-items-center rounded-lg text-ink-soft transition hover:bg-white/10 hover:text-ink active:scale-90 disabled:opacity-30"
            :disabled="model <= min"
            aria-label="Restar"
            @click="cambiar(-1)"
        >
            <Icon name="chevron-down" :size="16" />
        </button>
        <input
            :id="id"
            v-model.number="model"
            type="number"
            :min="min"
            :max="max"
            class="time w-full min-w-0 bg-transparent text-center text-lg font-bold outline-none"
            @blur="normalizar"
        />
        <button
            type="button"
            class="grid size-8 place-items-center rounded-lg text-ink-soft transition hover:bg-white/10 hover:text-ink active:scale-90 disabled:opacity-30"
            :disabled="model >= max"
            aria-label="Sumar"
            @click="cambiar(1)"
        >
            <Icon name="chevron-up" :size="16" />
        </button>
    </div>
</template>
