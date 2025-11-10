import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { wayfinder } from "@laravel/vite-plugin-wayfinder";
import tailwindcss from '@tailwindcss/vite';
import vuetify from 'vite-plugin-vuetify';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.ts'],
            refresh: true,
        }),
        wayfinder(),
        tailwindcss(),
        vue(),
        vuetify({ autoImport: true, treeShake: true })
    ],
});
