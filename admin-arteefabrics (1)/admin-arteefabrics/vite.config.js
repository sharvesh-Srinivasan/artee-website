import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js'
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '~bootstrap': path.resolve(__dirname, 'node_modules/bootstrap'),
            'jquery': path.resolve(__dirname, 'node_modules/jquery'),
            // Removed TinyMCE alias
            './bootstrap': path.resolve(__dirname, 'resources/js/bootstrap.js')
        }
    },
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    // Removed TinyMCE chunk
                    bootstrap: ['bootstrap', '@popperjs/core'],
                    jquery: ['jquery']
                }
            }
        }
    }
});