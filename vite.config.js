import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/js/bootstrap.js',
                'resources/js/home.js',
                'resources/js/competiciones.js',
                'resources/js/users.js',
                'resources/js/competiciones_show.js',
                'resources/js/circuitos_sesion.js',

                'resources/sass/competiciones.scss',
                //circuit
                'resources/sass/circuit.scss',
                'resources/sass/circuito.scss',
                //footer.scss
                'resources/sass/footer.scss',
                //login.scss
                'resources/sass/login.scss',
                //podio.scss
                'resources/sass/podio.scss',
                //preview-competicion.scss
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
