import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import inertia from '@inertiajs/vite';
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', // login and register pages
                'resources/css/shop.css', // shop (React pages)
                'resources/css/admin.css', // admin panel
                'resources/js/app.jsx',
                'resources/js/admin.js',
                'resources/js/dashboard-chart.js', // only on the dashboard
            ],
            refresh: true,
        }),
        react(),
        inertia({ ssr: false }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});