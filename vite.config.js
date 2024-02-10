import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/js/bootstrap.js',
                'resources/js/circuitos_sesion.js',
                'resources/js/circuitos.js',
                'resources/js/competiciones_show.js',
                'resources/js/competiciones.js',
                'resources/js/home.js',
                'resources/js/users.js',
                'resources/js/comun.js',

                'resources/sass/app.scss',
                'resources/sass/circuit.scss',
                'resources/sass/circuito.scss',
                'resources/sass/competiciones.scss',
                'resources/sass/footer.scss',
                'resources/sass/login.scss',
                'resources/sass/podio.scss',
                'resources/sass/preview-competicion.scss',

            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
});
