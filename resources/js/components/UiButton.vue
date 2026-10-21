<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from './Icon.vue';

const props = defineProps({
    href: { type: String, default: null },
    method: { type: String, default: 'get' },
    variant: { type: String, default: 'primary' }, // primary | secondary | ghost | danger
    size: { type: String, default: 'md' }, // sm | md | lg
    icon: { type: String, default: null },
    iconRight: { type: String, default: null },
    loading: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    type: { type: String, default: 'button' },
    block: { type: Boolean, default: false },
});

const variantes = {
    primary:
        'bg-brand text-white shadow-[0_10px_30px_-10px_rgb(225_6_0/0.7)] hover:bg-brand-400 hover:shadow-[0_14px_36px_-10px_rgb(225_6_0/0.9)]',
    secondary: 'bg-white/[0.06] text-ink ring-1 ring-white/10 hover:bg-white/[0.1] hover:ring-white/20',
    ghost: 'text-ink-soft hover:bg-white/[0.06] hover:text-ink',
    danger: 'bg-brand/10 text-brand-400 ring-1 ring-brand/30 hover:bg-brand hover:text-white',
};

const tamanos = {
    sm: 'h-8 gap-1.5 rounded-lg px-3 text-sm',
    md: 'h-10 gap-2 rounded-xl px-4 text-[0.95rem]',
    lg: 'h-12 gap-2.5 rounded-xl px-6 text-base',
};

const clases = computed(() => [
    'group/btn relative inline-flex shrink-0 items-center justify-center overflow-hidden font-semibold whitespace-nowrap',
    'transition-all duration-300 ease-out active:scale-[0.97] disabled:pointer-events-none disabled:opacity-50',
    variantes[props.variant],
    tamanos[props.size],
    props.block && 'w-full',
]);

const iconSize = computed(() => (props.size === 'sm' ? 16 : 18));
</script>

<template>
    <component
        :is="href ? Link : 'button'"
        :href="href ?? undefined"
        :method="href ? method : undefined"
        :as="href && method !== 'get' ? 'button' : undefined"
        :type="href ? undefined : type"
        :disabled="disabled || loading"
        :class="clases"
    >
        <!-- Brillo que cruza el botón al pasar el ratón -->
        <span
            v-if="variant === 'primary'"
            class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/25 to-transparent transition-transform duration-700 ease-out group-hover/btn:translate-x-full"
        />
        <span v-if="loading" class="size-4 animate-spin rounded-full border-2 border-current border-r-transparent" />
        <Icon v-else-if="icon" :name="icon" :size="iconSize" />
        <span v-if="$slots.default" class="relative"><slot /></span>
        <Icon
            v-if="iconRight"
            :name="iconRight"
            :size="iconSize"
            class="transition-transform duration-300 group-hover/btn:translate-x-0.5"
        />
    </component>
</template>
