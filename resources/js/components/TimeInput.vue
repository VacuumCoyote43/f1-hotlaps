<script setup>
import { computed, ref, watch } from 'vue';
import { digitosAMs, formatDigitos, msADigitos } from '@/composables/tiempo';

/**
 * Entrada de tiempo estilo cronómetro: se teclean solo dígitos y se rellenan
 * desde la derecha (1 2 3 4 5 6 → 1:23.456). El v-model es el tiempo en ms.
 */
const model = defineModel({ type: Number, default: null });

defineProps({
    disabled: { type: Boolean, default: false },
    invalid: { type: Boolean, default: false },
    id: { type: String, default: null },
});

const digitos = ref(msADigitos(model.value));
const input = ref(null);

watch(model, (ms) => {
    if (digitosAMs(digitos.value) !== ms) digitos.value = msADigitos(ms);
});

const texto = computed(() => formatDigitos(digitos.value));
const segundosInvalidos = computed(() => digitos.value.length >= 5 && digitosAMs(digitos.value) === null);

function aplicar(nuevos) {
    digitos.value = nuevos.replace(/^0+/, '').slice(0, 7);
    model.value = digitosAMs(digitos.value);
    // Forzar el texto formateado y dejar el cursor al final
    if (input.value) {
        input.value.value = texto.value;
        alFinal();
    }
}

// Funciona con teclado físico y virtual: se leen los dígitos del valor resultante
function onInput(e) {
    aplicar(e.target.value.replace(/\D/g, ''));
}

function onKeydown(e) {
    if (e.key === 'Delete' || e.key === 'Escape') {
        if (!digitos.value) return;
        e.preventDefault();
        aplicar('');
    }
}

function onPaste(e) {
    e.preventDefault();
    aplicar(e.clipboardData.getData('text').replace(/\D/g, ''));
}

function alFinal() {
    requestAnimationFrame(() => {
        const el = input.value;
        if (el && document.activeElement === el) el.setSelectionRange(el.value.length, el.value.length);
    });
}

defineExpose({ focus: () => input.value?.focus() });
</script>

<template>
    <div class="relative">
        <input
            :id="id"
            ref="input"
            :value="texto"
            inputmode="numeric"
            autocomplete="off"
            :disabled="disabled"
            :aria-invalid="invalid || segundosInvalidos"
            class="field time h-16 text-center text-4xl font-bold tracking-tight caret-transparent disabled:opacity-40"
            :class="digitos ? 'text-ink' : 'text-ink-muted/50'"
            @input="onInput"
            @keydown="onKeydown"
            @paste="onPaste"
            @focus="alFinal"
            @click="alFinal"
        />
        <p v-if="segundosInvalidos" class="mt-1.5 text-center text-sm font-semibold text-brand-400">Los segundos deben ser menores de 60</p>
    </div>
</template>
