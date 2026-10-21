<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { onClickOutside, useResizeObserver, useWindowScroll } from '@vueuse/core';
import Wordmark from '@/components/Wordmark.vue';
import Icon from '@/components/Icon.vue';
import Avatar from '@/components/Avatar.vue';
import Toaster from '@/components/Toaster.vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import { useToast } from '@/composables/useToast';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const toast = useToast();

const enlaces = computed(() => {
    // Dependencia explícita de la URL: route().current() no es reactivo por sí solo
    void page.url;
    return [
        { label: 'Inicio', icon: 'home', href: route('home'), activo: route().current('home') },
        {
            label: 'Competiciones',
            icon: 'trophy',
            href: route('competiciones.index'),
            activo: route().current('competiciones.*') || route().current('circuitos.*'),
        },
        { label: 'Perfil', icon: 'user', href: route('perfil.edit'), activo: route().current('perfil.*') },
        ...(user.value?.es_admin
            ? [{ label: 'Admin', icon: 'shield', href: route('admin.usuarios.index'), activo: route().current('admin.*') }]
            : []),
    ];
});

// Indicador deslizante bajo el enlace activo
const nav = ref(null);
const indicador = ref({ left: 0, width: 0, visible: false });

function medir() {
    const el = nav.value?.querySelector('[data-activo="true"]');
    indicador.value = el ? { left: el.offsetLeft, width: el.offsetWidth, visible: true } : { ...indicador.value, visible: false };
}

onMounted(() => nextTick(medir));
watch(
    () => page.url,
    () => nextTick(medir),
);
useResizeObserver(nav, medir);

// Menú de usuario
const menu = ref(false);
const menuRef = ref(null);
onClickOutside(menuRef, () => (menu.value = false));
watch(
    () => page.url,
    () => (menu.value = false),
);

const { y } = useWindowScroll();
const conScroll = computed(() => y.value > 8);

// Mensajes flash del servidor → avisos
watch(
    () => page.props.toast?.id,
    () => {
        const t = page.props.toast;
        if (t) toast.mostrar(t.mensaje, t.tipo === 'error' ? 'error' : 'success');
    },
    { immediate: true },
);

// Errores de validación que no se pintan junto a un campo (p.ej. límite de intentos)
const quitarListener = router.on('error', (e) => {
    const sueltos = ['circuito', 'user', 'tanda', 'user_id', 'es_admin'];
    const msg = sueltos.map((k) => e.detail.errors[k]).find(Boolean);
    if (msg) toast.error(msg);
});
onUnmounted(quitarListener);

function logout() {
    router.post(route('logout'));
}

// Clave de la transición: la ruta sin query, para no animar al filtrar
const clave = computed(() => page.url.split('?')[0]);
</script>

<template>
    <div class="min-h-dvh pb-24 sm:pb-12">
        <header
            class="sticky top-0 z-40 transition-all duration-500"
            :class="conScroll ? 'border-b border-white/[0.06] bg-carbon-950/75 backdrop-blur-xl' : 'border-b border-transparent'"
        >
            <div class="mx-auto flex h-16 max-w-7xl items-center gap-6 px-4 sm:px-6">
                <Link :href="route('home')" aria-label="Inicio">
                    <Wordmark />
                </Link>

                <nav ref="nav" class="relative hidden h-full items-center gap-1 sm:flex">
                    <Link
                        v-for="e in enlaces"
                        :key="e.label"
                        :href="e.href"
                        :data-activo="e.activo"
                        class="flex h-full items-center gap-2 px-3 text-[0.95rem] font-semibold transition-colors duration-300"
                        :class="e.activo ? 'text-ink' : 'text-ink-muted hover:text-ink-soft'"
                    >
                        <Icon :name="e.icon" :size="18" />
                        {{ e.label }}
                    </Link>
                    <span
                        class="absolute bottom-0 h-0.5 rounded-full bg-brand shadow-[0_0_14px_var(--color-brand)] transition-all duration-500 ease-[var(--ease-out-expo)]"
                        :class="indicador.visible ? 'opacity-100' : 'opacity-0'"
                        :style="{ left: `${indicador.left}px`, width: `${indicador.width}px` }"
                    />
                </nav>

                <div v-if="user" ref="menuRef" class="relative ml-auto">
                    <button
                        type="button"
                        class="flex items-center gap-3 rounded-full py-1 pr-3 pl-1 transition hover:bg-white/[0.06]"
                        :aria-expanded="menu"
                        @click="menu = !menu"
                    >
                        <Avatar :user="user" size="sm" />
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-sm font-bold">{{ user.name }}</span>
                            <span class="time block text-xs text-ink-muted">#{{ user.dorsal }}</span>
                        </span>
                        <Icon
                            name="chevron-down"
                            :size="16"
                            class="text-ink-muted transition-transform duration-300"
                            :class="menu && 'rotate-180'"
                        />
                    </button>

                    <Transition
                        enter-active-class="transition duration-300 ease-[var(--ease-out-expo)]"
                        enter-from-class="-translate-y-2 scale-95 opacity-0"
                        leave-active-class="transition duration-150"
                        leave-to-class="opacity-0 scale-95"
                    >
                        <div v-if="menu" class="panel absolute right-0 mt-2 w-60 origin-top-right border-white/10 bg-carbon-800/95 p-1.5">
                            <div class="px-3 py-2.5">
                                <p class="font-bold">{{ user.name }}</p>
                                <p class="truncate text-sm text-ink-muted">{{ user.email }}</p>
                            </div>
                            <div class="my-1 h-px bg-white/5" />
                            <Link
                                :href="route('perfil.edit')"
                                class="flex items-center gap-3 rounded-lg px-3 py-2 text-ink-soft transition hover:bg-white/[0.06] hover:text-ink"
                            >
                                <Icon name="user" :size="18" /> Mi perfil
                            </Link>
                            <Link
                                v-if="user.es_admin"
                                :href="route('admin.usuarios.index')"
                                class="flex items-center gap-3 rounded-lg px-3 py-2 text-ink-soft transition hover:bg-white/[0.06] hover:text-ink"
                            >
                                <Icon name="shield" :size="18" /> Administración
                            </Link>
                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-brand-400 transition hover:bg-brand/10"
                                @click="logout"
                            >
                                <Icon name="logout" :size="18" /> Cerrar sesión
                            </button>
                        </div>
                    </Transition>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 sm:pt-8">
            <Transition name="page" mode="out-in" appear>
                <div :key="clave">
                    <slot />
                </div>
            </Transition>
        </main>

        <!-- Navegación inferior en móvil -->
        <nav class="fixed inset-x-3 bottom-3 z-40 sm:hidden">
            <div class="panel flex items-center justify-around border-white/10 bg-carbon-850/90 p-1.5">
                <Link
                    v-for="e in enlaces"
                    :key="e.label"
                    :href="e.href"
                    class="relative flex flex-1 flex-col items-center gap-0.5 rounded-xl py-1.5 text-[0.7rem] font-semibold transition-colors"
                    :class="e.activo ? 'text-ink' : 'text-ink-muted'"
                >
                    <span
                        class="absolute inset-0 rounded-xl bg-white/[0.07] transition-all duration-500 ease-[var(--ease-spring)]"
                        :class="e.activo ? 'scale-100 opacity-100' : 'scale-75 opacity-0'"
                    />
                    <Icon :name="e.icon" :size="20" class="relative" :class="e.activo && 'text-brand-400'" />
                    <span class="relative">{{ e.label }}</span>
                </Link>
            </div>
        </nav>

        <Toaster />
        <ConfirmDialog />
    </div>
</template>
