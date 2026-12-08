import { fileURLToPath, URL } from 'node:url';
import vue from '@vitejs/plugin-vue';
import { defineConfig } from 'vite';
import symfonyPlugin from 'vite-plugin-symfony';

// In dev, the browser loads the Vite files through Caddy (https://localhost/build/...),
// which forwards them to the node container. See CADDY_SERVER_EXTRA_DIRECTIVES in compose.override.yaml.
const devOrigin = new URL(process.env.VITE_DEV_ORIGIN ?? 'https://localhost');

export default defineConfig({
    plugins: [vue(), symfonyPlugin()],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./assets', import.meta.url)),
        },
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        origin: devOrigin.origin,
        hmr: {
            protocol: devOrigin.protocol === 'https:' ? 'wss' : 'ws',
            host: devOrigin.hostname,
            clientPort: Number(devOrigin.port || (devOrigin.protocol === 'https:' ? 443 : 80)),
        },
    },
    build: {
        rollupOptions: {
            input: {
                app: './assets/main.ts',
            },
        },
    },
});
