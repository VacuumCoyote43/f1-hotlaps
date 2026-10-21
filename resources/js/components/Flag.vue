<script setup>
defineProps({
    codigo: { type: String, default: null },
    size: { type: String, default: 'md' }, // sm | md | lg
});

const tamanos = {
    sm: 'h-3.5 w-5 rounded-[2px]',
    md: 'h-5 w-7 rounded-[3px]',
    lg: 'h-9 w-12 rounded-md',
};
</script>

<template>
    <span
        v-if="codigo"
        class="fi inline-block shrink-0 bg-cover! shadow-[0_0_0_1px_rgb(255_255_255/0.12)]"
        :class="[`fi-${codigo}`, tamanos[size]]"
    />
    <span v-else class="inline-grid shrink-0 place-items-center bg-carbon-600" :class="tamanos[size]">
        <span class="kerb size-full rounded-[inherit] opacity-40" />
    </span>
</template>
