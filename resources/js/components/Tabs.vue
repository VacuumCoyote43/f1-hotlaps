<script setup>
import { nextTick, onMounted, ref, watch } from 'vue';
import { useResizeObserver } from '@vueuse/core';
import Icon from './Icon.vue';

const model = defineModel({ type: String, required: true });

const props = defineProps({
    tabs: { type: Array, required: true }, // [{ id, label, icon, badge }]
});

const contenedor = ref(null);
const indicador = ref({ left: 0, width: 0, ready: false });

function medir() {
    const el = contenedor.value?.querySelector(`[data-tab="${model.value}"]`);
    if (!el) return;
    indicador.value = { left: el.offsetLeft, width: el.offsetWidth, ready: true };
    el.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
}

onMounted(() => nextTick(medir));
watch(model, () => nextTick(medir));
watch(
    () => props.tabs.length,
    () => nextTick(medir),
);
useResizeObserver(contenedor, medir);
</script>

<template>
    <div ref="contenedor" class="relative -mx-1 flex gap-1 overflow-x-auto px-1 pb-px" role="tablist">
        <span
            class="absolute bottom-0 h-0.5 rounded-full bg-brand shadow-[0_0_12px_var(--color-brand)]"
            :class="indicador.ready && 'transition-all duration-500 ease-[var(--ease-out-expo)]'"
            :style="{ left: `${indicador.left}px`, width: `${indicador.width}px` }"
        />
        <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            role="tab"
            :data-tab="tab.id"
            :aria-selected="model === tab.id"
            class="flex shrink-0 items-center gap-2 px-3.5 py-3 text-[0.95rem] font-semibold transition-colors duration-300"
            :class="model === tab.id ? 'text-ink' : 'text-ink-muted hover:text-ink-soft'"
            @click="model = tab.id"
        >
            <Icon v-if="tab.icon" :name="tab.icon" :size="18" />
            {{ tab.label }}
            <span
                v-if="tab.badge !== undefined && tab.badge !== null"
                class="time rounded-md px-1.5 text-xs leading-5 transition-colors"
                :class="model === tab.id ? 'bg-brand text-white' : 'bg-white/10 text-ink-muted'"
            >
                {{ tab.badge }}
            </span>
        </button>
    </div>
</template>
