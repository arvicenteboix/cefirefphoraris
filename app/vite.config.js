import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue2 from '@vitejs/plugin-vue2';
import { copyFileSync, mkdirSync, existsSync, readdirSync } from 'fs';
import { resolve } from 'path';

const faWebfonts = resolve('node_modules/@fortawesome/fontawesome-free/webfonts');

function copyFontAwesomeFonts() {
    return {
        name: 'copy-fa-webfonts',
        writeBundle() {
            const outDir = resolve('public/build/webfonts');
            if (!existsSync(outDir)) mkdirSync(outDir, { recursive: true });
            for (const f of readdirSync(faWebfonts)) {
                if (f.endsWith('.woff2') || f.endsWith('.ttf')) {
                    copyFileSync(resolve(faWebfonts, f), resolve(outDir, f));
                }
            }
        },
    };
}

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/sass/landing.scss',
            ],
            refresh: true,
        }),
        vue2({
            template: {
                transformAssetUrls: false,
            },
        }),
        copyFontAwesomeFonts(),
    ],
    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm.js',
        },
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        hmr: { host: 'localhost' },
        watch: { ignored: ['**/storage/framework/views/**'] },
    },
    build: { chunkSizeWarningLimit: 6000 },
});
