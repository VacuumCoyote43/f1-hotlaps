<script setup>
import { computed } from 'vue';

const props = defineProps({
    user: { type: Object, required: true },
    size: { type: String, default: 'md' }, // xs | sm | md | lg | xl
    dorsal: { type: Boolean, default: false },
    ring: { type: String, default: null },
});

const tamanos = {
    xs: 'size-7',
    sm: 'size-9',
    md: 'size-11',
    lg: 'size-16',
    xl: 'size-28',
};

const iniciales = computed(() => props.user.name?.slice(0, 2).toUpperCase());
</script>

<template>
    <span class="relative inline-flex shrink-0">
        <span
            class="relative overflow-hidden rounded-full bg-gradient-to-br from-carbon-600 to-carbon-800 ring-2"
            :class="[tamanos[size], ring ?? 'ring-white/10']"
        >
            <img v-if="user.avatar" :src="user.avatar" :alt="user.name" loading="lazy" class="size-full object-cover object-top" />
            <span v-else class="grid size-full place-items-center text-sm font-bold text-ink-soft">{{ iniciales }}</span>
        </span>
        <span
            v-if="dorsal && user.dorsal !== null && user.dorsal !== undefined"
            class="time absolute -right-1.5 -bottom-1 rounded-md bg-brand px-1 text-[0.65rem] leading-4 font-bold text-white ring-2 ring-carbon-900"
        >
            {{ user.dorsal }}
        </span>
    </span>
</template>
