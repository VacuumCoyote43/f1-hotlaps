<script setup>
defineProps({
    size: { type: String, default: 'md' }, // md | lg
});
</script>

<template>
    <span class="group inline-flex items-center gap-2 select-none" :class="size === 'lg' ? 'text-3xl' : 'text-xl'">
        <span class="relative flex items-end gap-[3px]" aria-hidden="true">
            <span
                v-for="i in 3"
                :key="i"
                class="block w-[5px] origin-bottom -skew-x-[20deg] rounded-[1px] bg-brand transition-transform duration-500 ease-[var(--ease-spring)] group-hover:scale-y-125"
                :style="{ height: `${0.45 + i * 0.18}em`, transitionDelay: `${i * 40}ms` }"
            />
        </span>
        <span class="font-black tracking-tight italic"> HOT<span class="text-brand">LAPS</span> </span>
    </span>
</template>
