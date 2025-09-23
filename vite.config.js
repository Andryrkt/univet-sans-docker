import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import symfony from 'vite-plugin-symfony';

export default defineConfig({
  plugins: [
    react(),
    symfony({
      // Configuration pour Symfony
      publicDirectory: 'public',
      buildDirectory: 'build',
    }),
  ],
  build: {
    rollupOptions: {
      input: {
        app: './assets/app.ts',
      },
      external: ['@symfony/stimulus-bundle'],
    },
  },
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    hmr: {
      host: 'localhost',
    },
  },
  resolve: {
    alias: {
      '@': '/assets',
    },
  },
  optimizeDeps: {
    include: ['@hotwired/stimulus'],
  },
  css: {
    preprocessorOptions: {
      scss: {
        // Options pour les imports automatiques
        includePaths: ['assets/styles'],
        // Source maps pour le debug
        sourceMap: true,
      },
    },
  },
});
