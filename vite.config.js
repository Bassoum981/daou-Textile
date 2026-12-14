import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/filament/admin/theme.css'],
            refresh: true,
            // Polices de la charte (kit logo) : téléchargées au build et servies par le site, sans appel externe.
            /*
             * Polices auto-hébergées (licence SIL OFL), woff2 « latin » uniquement : ce sous-ensemble
             * couvre tout le français (accents, œ, espaces fines). Le fournisseur Bunny déclarait aussi
             * des .woff et un sous-ensemble latin-ext, que le navigateur téléchargeait en double.
             */
            fonts: [
                local('Inter', {
                    variants: [400, 500, 600, 700].map((weight) => ({ src: `resources/fonts/inter-${weight}-latin.woff2`, weight })),
                    preload: [{ weight: 400 }, { weight: 600 }],
                    fallbacks: ['system-ui', 'sans-serif'],
                }),
                local('Cinzel', {
                    variants: [{ src: 'resources/fonts/cinzel-600-latin.woff2', weight: 600 }],
                    preload: true,
                    fallbacks: ['Georgia', 'serif'],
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
