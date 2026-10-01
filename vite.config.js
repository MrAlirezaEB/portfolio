import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            ssr: 'resources/js/ssr.js',
            refresh: true,
        }),
        vue({
            template: { transformAssetUrls: { base: null, includeAbsolute: false } },
        }),
    ],
    // Bundle every dependency into bootstrap/ssr/ssr.js so the SSR container needs no node_modules.
    ssr: { noExternal: true },
    server: {
        // Runs inside the vite container; the browser reaches it on localhost:5173.
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        origin: 'http://localhost:5173',
        // Pages are served by the app on :8080, so allow that origin to load dev assets.
        cors: { origin: process.env.APP_URL || 'http://localhost:8080' },
        hmr: { host: 'localhost' },
        watch: { ignored: ['**/storage/framework/views/**', '**/vendor/**'] },
    },
});
