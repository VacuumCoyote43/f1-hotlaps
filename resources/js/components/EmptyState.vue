<script setup>
import Icon from './Icon.vue';

defineProps({
    icon: { type: String, default: 'flag' },
    titulo: { type: String, required: true },
    texto: { type: String, default: null },
});
</script>

<template>
    <div class="relative overflow-hidden rounded-2xl border border-dashed border-white/10 px-6 py-12 text-center">
        <div class="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-white/[0.05] text-ink-muted ring-1 ring-white/10">
            <Icon :name="icon" :size="26" />
        </div>
        <h3 class="text-lg font-bold">{{ titulo }}</h3>
        <p v-if="texto" class="mx-auto mt-1 max-w-md text-ink-muted">{{ texto }}</p>
        <div v-if="$slots.default" class="mt-5 flex justify-center gap-2">
            <slot />
        </div>
    </div>
</template>
