import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js', 
                'resources/css/bmw-headlights.css',
                'resources/js/bmw-headlights.js',
                'resources/css/bmw-headlights-3d.css',
                'resources/js/bmw-headlights-3d.js',
                // New Porsche-style animated Auth portal
                'resources/js/auth-portal-entry.jsx'
            ],
            refresh: true,
        }),
        react(),
        tailwindcss(),
    ],
});
