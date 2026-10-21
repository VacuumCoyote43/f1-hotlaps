<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { TransitionPresets, useTransition } from '@vueuse/core';

const props = defineProps({
    value: { type: Number, default: 0 },
    duration: { type: Number, default: 1400 },
    delay: { type: Number, default: 0 },
});

const origen = ref(0);
const animado = useTransition(origen, {
    duration: props.duration,
    delay: props.delay,
    transition: TransitionPresets.easeOutExpo,
});

onMounted(() => {
    origen.value = props.value;
});

watch(
    () => props.value,
    (v) => {
        origen.value = v;
    },
);

const texto = computed(() => Math.round(animado.value).toLocaleString('es-ES'));
</script>

<template>
    <span class="tabular-nums">{{ texto }}</span>
</template>
