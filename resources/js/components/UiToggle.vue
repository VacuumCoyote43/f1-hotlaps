<script setup>
const model = defineModel({ type: Boolean, default: false });

defineProps({
    label: { type: String, default: null },
    description: { type: String, default: null },
    tone: { type: String, default: 'brand' }, // brand | purple | yellow
});

const tonos = {
    brand: 'bg-brand',
    purple: 'bg-lap-purple',
    yellow: 'bg-lap-yellow',
};
</script>

<template>
    <button
        type="button"
        role="switch"
        :aria-checked="model"
        class="group flex w-full items-center justify-between gap-4 rounded-xl text-left"
        @click="model = !model"
    >
        <span v-if="label" class="min-w-0">
            <span class="block font-semibold text-ink">{{ label }}</span>
            <span v-if="description" class="block text-sm text-ink-muted">{{ description }}</span>
        </span>
        <span class="relative h-7 w-12 shrink-0 rounded-full transition-colors duration-300" :class="model ? tonos[tone] : 'bg-carbon-600'">
            <span
                class="absolute top-1 left-1 size-5 rounded-full bg-white shadow-md transition-transform duration-300 ease-[var(--ease-spring)]"
                :class="model ? 'translate-x-5' : 'translate-x-0'"
            />
        </span>
    </button>
</template>
