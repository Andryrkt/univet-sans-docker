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
    // Optimisations pour la production
    minify: 'terser',
    sourcemap: false, // Désactiver les source maps en production
    rollupOptions: {
      input: {
        app: './assets/app.ts',
      },
      external: ['@symfony/stimulus-bundle'],
      output: {
        // Optimiser les noms de fichiers pour le cache
        assetFileNames: 'assets/[name]-[hash][extname]',
        chunkFileNames: 'assets/[name]-[hash].js',
        entryFileNames: 'assets/[name]-[hash].js',
      },
    },
    // Optimiser la taille du bundle
    chunkSizeWarningLimit: 1000,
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
        // Source maps pour le debug (désactivé en production)
        sourceMap: process.env.NODE_ENV !== 'production',
      },
    },
  },
});
