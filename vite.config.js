import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/styles3.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
