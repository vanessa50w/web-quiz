import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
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
        tailwindcss(),
    ],
    // --- ADICIONE ESTE BLOCO ABAIXO ---
    resolve: {
        alias: {
            // Isso diz: "Quando alguém chamar 'vue', use a versão completa (bundler)"
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
    // ----------------------------------
    server: { 
        watch: {
            ignored: ['**/vendor/**', '**/storage/**'],
        },
    },
});