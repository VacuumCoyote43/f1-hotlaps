<script setup>
import { computed } from 'vue';
import { formatTiempo } from '@/composables/tiempo';

const props = defineProps({
    vuelta: { type: Object, required: true },
    // "purple" vuelta más rápida de todos, "green" mejor personal
    marca: { type: String, default: null },
});

const clase = computed(() => {
    if (props.vuelta.dnf) return 'bg-carbon-700 text-ink-muted';
    if (props.vuelta.offtrack) return 'bg-brand/10 text-brand-400/80 line-through decoration-2';
    if (props.marca === 'purple') return 'bg-lap-purple/20 text-lap-purple ring-1 ring-lap-purple/40';
    if (props.marca === 'green') return 'bg-lap-green/15 text-lap-green ring-1 ring-lap-green/30';
    return 'bg-white/[0.04] text-ink-soft';
});
</script>

<template>
    <span class="time inline-flex h-7 items-center rounded-md px-2 text-[0.8rem] font-semibold transition" :class="clase">
        <template v-if="vuelta.dnf">DNF</template>
        <template v-else>{{ formatTiempo(vuelta.tiempo) }}</template>
    </span>
</template>
