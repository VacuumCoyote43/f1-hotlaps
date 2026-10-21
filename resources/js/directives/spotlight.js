/**
 * v-spotlight: actualiza --mx/--my con la posición del ratón para el foco de luz de .spotlight.
 */
export const spotlight = {
    mounted(el) {
        el.classList.add('spotlight');
        el._spotlight = (e) => {
            const r = el.getBoundingClientRect();
            el.style.setProperty('--mx', `${e.clientX - r.left}px`);
            el.style.setProperty('--my', `${e.clientY - r.top}px`);
        };
        el.addEventListener('pointermove', el._spotlight, { passive: true });
    },
    unmounted(el) {
        el.removeEventListener('pointermove', el._spotlight);
    },
};
