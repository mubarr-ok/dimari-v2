import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/forum.css',
                'resources/css/achievements.css',
                'resources/css/mobile-optimizations.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
