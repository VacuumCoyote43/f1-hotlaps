import { reactive } from 'vue';

const estado = reactive({
    abierto: false,
    titulo: '',
    mensaje: '',
    confirmar: 'Confirmar',
    peligro: false,
    resolver: null,
});

/**
 * Diálogo de confirmación basado en promesas: `if (await confirmar({...})) { ... }`.
 * El componente ConfirmDialog (montado en el layout) pinta este estado.
 */
export function useConfirm() {
    function confirmar({ titulo, mensaje = '', confirmar = 'Confirmar', peligro = false }) {
        Object.assign(estado, { abierto: true, titulo, mensaje, confirmar, peligro });
        return new Promise((resolve) => {
            estado.resolver = resolve;
        });
    }

    function responder(valor) {
        estado.abierto = false;
        estado.resolver?.(valor);
        estado.resolver = null;
    }

    return { estado, confirmar, responder };
}
