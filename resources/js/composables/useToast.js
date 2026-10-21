import { reactive } from 'vue';

const toasts = reactive([]);
let siguienteId = 0;

/**
 * Avisos globales. Los mensajes flash de Laravel llegan por la prop compartida "toast"
 * y AppLayout los empuja aquí; también se pueden lanzar desde cualquier componente.
 */
export function useToast() {
    function quitar(id) {
        const i = toasts.findIndex((t) => t.id === id);
        if (i !== -1) toasts.splice(i, 1);
    }

    function mostrar(mensaje, tipo = 'success', duracion = 4200) {
        const id = ++siguienteId;
        // Las vueltas rápidas se celebran en morado, como en el cronometraje oficial
        const destacado = tipo === 'success' && /VUELTA MÁS RÁPIDA/.test(mensaje);
        toasts.push({ id, mensaje, tipo: destacado ? 'record' : tipo, duracion });
        if (toasts.length > 4) toasts.shift();
        setTimeout(() => quitar(id), duracion);
    }

    return {
        toasts,
        quitar,
        success: (m) => mostrar(m, 'success'),
        error: (m) => mostrar(m, 'error', 6000),
        mostrar,
    };
}
