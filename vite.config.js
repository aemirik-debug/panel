import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament/moonpik.css',
                'resources/css/corporate.css',
                'resources/css/sector-portal.css',
                'resources/js/sector-qr.js',
                'resources/js/arkon-portal.js',
                'resources/css/studio.css',
                'resources/js/studio.js',
                'resources/css/moonpik-stitch.css',
                'resources/js/moonpik-stitch/main.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
