/**
 * Utilidades de cronometraje. Los tiempos viajan siempre en milisegundos.
 */

/** 83456 → "1:23.456" */
export function formatTiempo(ms) {
    if (ms === null || ms === undefined) return '—';
    const min = Math.floor(ms / 60000);
    const seg = Math.floor((ms % 60000) / 1000);
    const mil = ms % 1000;
    return `${min}:${String(seg).padStart(2, '0')}.${String(mil).padStart(3, '0')}`;
}

/** 1234 → "+1.234"; por encima del minuto muestra "+1:02.345" */
export function formatGap(ms) {
    if (ms === null || ms === undefined) return '';
    if (ms >= 60000) return `+${formatTiempo(ms)}`;
    return `+${(ms / 1000).toFixed(3)}`;
}

/**
 * Convierte los dígitos tecleados en milisegundos rellenando de derecha a izquierda,
 * como un cronómetro: "123456" → 1:23.456. Devuelve null si no es un tiempo válido.
 */
export function digitosAMs(digitos) {
    if (!digitos) return null;
    const d = digitos.padStart(6, '0');
    const mil = parseInt(d.slice(-3), 10);
    const seg = parseInt(d.slice(-5, -3), 10);
    const min = parseInt(d.slice(0, -5), 10);
    if (seg >= 60) return null;
    const total = min * 60000 + seg * 1000 + mil;
    return total > 0 ? total : null;
}

/** Inversa de digitosAMs, para editar un tiempo existente. */
export function msADigitos(ms) {
    if (!ms) return '';
    return formatTiempo(ms).replace(/\D/g, '').replace(/^0+/, '');
}

/** Representación de los dígitos mientras se escriben: "12345" → "0:12.345" */
export function formatDigitos(digitos) {
    const d = (digitos || '').padStart(6, '0');
    const min = String(parseInt(d.slice(0, -5), 10));
    return `${min}:${d.slice(-5, -3)}.${d.slice(-3)}`;
}

export function nombreTanda(tanda) {
    return tanda === 0 ? 'Libres' : `Tanda ${tanda}`;
}

export function ordinal(n) {
    return `${n}º`;
}

export function fechaCorta(fecha) {
    if (!fecha) return null;
    const d = new Date(fecha.length === 10 ? `${fecha}T12:00:00` : fecha);
    return d.toLocaleDateString('es-ES', { day: 'numeric', month: 'short' });
}

export function haceTiempo(fecha) {
    const s = Math.round((Date.now() - new Date(fecha).getTime()) / 1000);
    const rtf = new Intl.RelativeTimeFormat('es', { numeric: 'auto' });
    if (s < 60) return rtf.format(-s, 'second');
    if (s < 3600) return rtf.format(-Math.round(s / 60), 'minute');
    if (s < 86400) return rtf.format(-Math.round(s / 3600), 'hour');
    return rtf.format(-Math.round(s / 86400), 'day');
}
