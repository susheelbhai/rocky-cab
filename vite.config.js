import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react'
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';
import { fileURLToPath } from 'node:url';
export default defineConfig({
    resolve: {
        alias: {
            'ziggy-js': fileURLToPath(new URL('vendor/tightenco/ziggy/dist/index.esm.js', import.meta.url)),
        },
    },
    plugins: [
        laravel({
            input: ['resources/js/app.tsx','resources/css/app.css', 'resources/js/app.js', 'resources/js/sortable-table.js'],
            ssr: 'resources/js/ssr.tsx',
            ssrOutputDirectory: 'bootstrap/ssr',
            refresh: true,
        }),
        tailwindcss(),
        
        react(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
