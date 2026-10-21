<script setup>
import Icon from './Icon.vue';

const model = defineModel({ type: Number, default: null });

defineProps({
    pilotos: { type: Array, required: true },
    compacto: { type: Boolean, default: false },
});
</script>

<template>
    <div
        class="grid gap-2"
        :class="compacto ? 'grid-cols-5 sm:grid-cols-5' : 'grid-cols-4 sm:grid-cols-5 lg:grid-cols-6'"
        role="radiogroup"
    >
        <button
            v-for="p in pilotos"
            :key="p.id"
            type="button"
            role="radio"
            :aria-checked="model === p.id"
            :title="p.nombre"
            class="group relative aspect-square overflow-hidden rounded-xl bg-gradient-to-b from-carbon-600 to-carbon-800 ring-2 transition-all duration-300 ease-[var(--ease-out-expo)]"
            :class="
                model === p.id
                    ? 'scale-[1.04] ring-brand shadow-[0_10px_30px_-8px_rgb(225_6_0/0.8)]'
                    : 'ring-transparent hover:ring-white/20'
            "
            @click="model = p.id"
        >
            <img
                :src="p.src"
                :alt="p.nombre"
                loading="lazy"
                class="size-full object-cover object-top transition-transform duration-500 group-hover:scale-110"
            />
            <span
                class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 to-transparent px-1 pt-4 pb-1 text-[0.65rem] leading-tight font-bold"
            >
                {{ p.nombre.split(' ').at(-1) }}
            </span>
            <Transition
                enter-active-class="transition duration-300 ease-[var(--ease-spring)]"
                enter-from-class="scale-0"
                leave-active-class="transition duration-150"
                leave-to-class="scale-0"
            >
                <span v-if="model === p.id" class="absolute top-1 right-1 grid size-5 place-items-center rounded-full bg-brand text-white">
                    <Icon name="check" :size="12" :stroke="3" />
                </span>
            </Transition>
        </button>
    </div>
</template>
