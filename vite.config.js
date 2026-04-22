import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
  base: './',

  build: {
    outDir: 'dist',
    manifest: true,
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'assets/js/main.js'),
      },
      output: {
        assetFileNames: 'assets/css/[name].[ext]',
        chunkFileNames: 'assets/js/[name].[ext]',
        entryFileNames: 'assets/js/[name].js',
      }
    },
  },

  css: {
    preprocessorOptions: {
      scss: {
        api: 'modern',
      }
    }
  }
});