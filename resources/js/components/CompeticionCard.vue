<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import Icon from './Icon.vue';
import Avatar from './Avatar.vue';
import Flag from './Flag.vue';
import UiButton from './UiButton.vue';
import { fechaCorta } from '@/composables/tiempo';

const props = defineProps({
    competicion: { type: Object, required: true },
    unible: { type: Boolean, default: false },
});

const c = computed(() => props.competicion);
const progreso = computed(() =>
    c.value.circuitos_count ? Math.round((c.value.circuitos_finalizados_count / c.value.circuitos_count) * 100) : 0,
);

function unirse() {
    router.post(route('competiciones.unirse', c.value.id), {}, { preserveScroll: true });
}
</script>

<template>
    <article v-spotlight class="panel lift group flex flex-col overflow-hidden">
        <Link :href="route('competiciones.show', c.id)" class="flex flex-1 flex-col p-5" prefetch>
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="mb-2 flex flex-wrap items-center gap-1.5">
                        <span class="skew-tag" :class="c.publica ? 'bg-white/10 text-ink-soft' : 'bg-lap-yellow/15 text-lap-yellow'">
                            <span class="flex items-center gap-1">
                                <Icon :name="c.publica ? 'globe' : 'lock'" :size="12" />
                                {{ c.publica ? 'Pública' : 'Privada' }}
                            </span>
                        </span>
                        <span v-if="c.es_propia" class="skew-tag bg-brand/15 text-brand-400"><span>Organizo</span></span>
                    </div>
                    <h3 class="truncate text-xl leading-tight font-bold tracking-tight transition-colors group-hover:text-white">
                        {{ c.nombre }}
                    </h3>
                    <p class="mt-0.5 truncate text-sm text-ink-muted">
                        {{ c.tandas }} tandas × {{ c.intentos }} intentos · {{ c.participantes_count }}/{{ c.max_participantes }} pilotos
                    </p>
                </div>

                <div v-if="c.mi_posicion" class="shrink-0 text-right" :title="`Vas ${c.mi_posicion}º con ${c.mis_puntos} puntos`">
                    <div class="eyebrow">Posición</div>
                    <div
                        class="time text-3xl leading-none font-black italic"
                        :class="{
                            'text-gold': c.mi_posicion === 1 && c.mis_puntos > 0,
                            'text-silver': c.mi_posicion === 2 && c.mis_puntos > 0,
                            'text-bronze': c.mi_posicion === 3 && c.mis_puntos > 0,
                        }"
                    >
                        P{{ c.mi_posicion }}
                    </div>
                    <div class="time text-xs text-ink-muted">{{ c.mis_puntos }} pts</div>
                </div>
            </div>

            <div class="mt-5">
                <div class="mb-1.5 flex items-center justify-between text-xs font-semibold text-ink-muted">
                    <span>Temporada</span>
                    <span class="time">{{ c.circuitos_finalizados_count }}/{{ c.circuitos_count }} circuitos</span>
                </div>
                <div class="h-1.5 overflow-hidden rounded-full bg-white/[0.06]">
                    <div
                        class="h-full rounded-full bg-gradient-to-r from-brand-600 to-brand-400 transition-[width] duration-1000 ease-[var(--ease-out-expo)]"
                        :style="{ width: `${progreso}%` }"
                    />
                </div>
            </div>

            <div class="mt-auto flex items-center justify-between gap-3 pt-5 text-sm">
                <div v-if="c.lider" class="flex min-w-0 items-center gap-2">
                    <Avatar :user="c.lider.user" size="xs" ring="ring-gold/60" />
                    <span class="truncate text-ink-soft">
                        <Icon name="crown" :size="14" class="mr-0.5 inline text-gold" />
                        <b class="text-ink">{{ c.lider.user.name }}</b> · {{ c.lider.puntos }} pts
                    </span>
                </div>
                <div v-else class="flex items-center gap-2 text-ink-muted">
                    <Avatar :user="c.organizador" size="xs" />
                    <span class="truncate">por {{ c.organizador.name }}</span>
                </div>

                <div v-if="c.proximo_circuito" class="flex shrink-0 items-center gap-1.5 text-ink-muted">
                    <Flag :codigo="c.proximo_circuito.codigo" size="sm" />
                    <span class="max-w-28 truncate">{{ c.proximo_circuito.nombre }}</span>
                    <span v-if="c.proximo_circuito.fecha" class="time text-xs">· {{ fechaCorta(c.proximo_circuito.fecha) }}</span>
                </div>
                <span v-else-if="c.circuitos_count" class="flex items-center gap-1 text-lap-green">
                    <Icon name="checkered" :size="14" /> Terminada
                </span>
            </div>
        </Link>

        <div v-if="unible" class="border-t border-white/5 p-3">
            <UiButton block size="sm" icon="user-plus" @click="unirse">Unirme a la parrilla</UiButton>
        </div>
    </article>
</template>
