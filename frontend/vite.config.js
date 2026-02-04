// /frontend/vite.config.js
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [vue()],
    server: {
        // This is crucial for linking frontend to backend
        proxy: {
            '/api': {
                target: 'http://127.0.0.1:8000', // OR whatever port your Laravel server is running on
                changeOrigin: true,
                secure: false,
            },
        },
    },
});
