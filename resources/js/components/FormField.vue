<script setup>
defineProps({
    label: { type: String, default: null },
    error: { type: String, default: null },
    hint: { type: String, default: null },
    for: { type: String, default: null },
});
</script>

<template>
    <div class="space-y-1.5">
        <label v-if="label" :for="$props.for" class="block text-sm font-semibold text-ink-soft">
            {{ label }}
        </label>
        <slot />
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="-translate-y-1 opacity-0"
            leave-active-class="transition duration-150"
            leave-to-class="opacity-0"
        >
            <p v-if="error" class="flex items-center gap-1.5 text-sm font-semibold text-brand-400">
                <span class="size-1.5 rounded-full bg-brand-400" />{{ error }}
            </p>
            <p v-else-if="hint" class="text-xs text-ink-muted">{{ hint }}</p>
        </Transition>
    </div>
</template>
