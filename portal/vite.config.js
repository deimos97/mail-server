import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // Las imágenes, también: salen con hash en /build/ (caché de un año en nginx)
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/img/ventanilla-720.webp', 'resources/img/ventanilla-1040.webp'],
            refresh: true,
            fonts: [
                // Solo woff2 y en el repo: con bunny() el plugin emite una @font-face por formato y el navegador
                // descarga cada peso dos veces (woff2 y woff)
                local('Inter', {
                    variants: [400, 500, 700, 800].map((weight) => ({
                        src: `resources/fonts/inter-${weight}.woff2`,
                        weight,
                    })),
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
