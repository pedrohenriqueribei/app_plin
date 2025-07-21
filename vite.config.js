import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/inicial/styles.css',
                'resources/css/inicial/all.css',
                'resources/js/main.js',
            ],
            refresh: true,
        }),
    ],
});
