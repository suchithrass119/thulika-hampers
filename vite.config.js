import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/showcase.css',
                'resources/css/concepts/royal.css',
                'resources/css/concepts/minimal.css',
                'resources/css/concepts/enchanted.css',
                'resources/css/concepts/classic.css',
                'resources/css/concepts/compare.css',
                'resources/css/homepage.css',
                'resources/css/shop.css',
                'resources/css/admin.css',
                'resources/css/auth.css',
                'resources/css/m004-2/compare.css',
                'resources/css/m004-2/preview-chrome.css',
                'resources/css/m004-2/dashboard-d.css',
                'resources/css/m004-2/dashboard-e.css',
                'resources/css/m004-2/dashboard-f.css',
                'resources/css/m004-2/dashboard-g.css',
                'resources/js/app.js',
                'resources/js/admin.js',
                'resources/js/auth.js',
                'resources/js/dashboard-preview.js',
                'resources/js/concepts/preview.js',
                ...['royal-spray.svg', 'royal-corner.svg', 'royal-crest.svg', 'garden-bouquet.webp', 'garden-stem.webp', 'garden-garland.webp'].map((file) => `resources/images/art/${file}`),
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        // Fonts and images stay separate files: the CSP does not allow data: fonts.
        assetsInlineLimit: 0,
    },
    server: {
        // A fixed loopback address keeps the dev server private and matches the CSP.
        host: '127.0.0.1',
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
