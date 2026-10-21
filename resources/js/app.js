import '../css/app.css';
import '@fontsource/titillium-web/400.css';
import '@fontsource/titillium-web/600.css';
import '@fontsource/titillium-web/700.css';
import '@fontsource/titillium-web/900.css';
import '@fontsource-variable/jetbrains-mono';
import 'flag-icons/css/flag-icons.min.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { ZiggyVue } from 'ziggy-js';
import AppLayout from '@/layouts/AppLayout.vue';
import { spotlight } from '@/directives/spotlight';

const appName = import.meta.env.VITE_APP_NAME || 'F1 Hotlaps';

createInertiaApp({
    title: (title) => (title ? `${title} · ${appName}` : appName),
    resolve: async (name) => {
        const pages = import.meta.glob('./pages/**/*.vue');
        const page = await pages[`./pages/${name}.vue`]();
        // Layout persistente por defecto: no se desmonta entre visitas y permite animar el cambio de página
        page.default.layout ??= AppLayout;
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .directive('spotlight', spotlight)
            .mount(el);
    },
    progress: {
        color: '#e10600',
        delay: 120,
        showSpinner: false,
    },
});
