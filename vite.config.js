import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
  // Base para WordPress (importante para paths corretos)
  base: './',
  
  build: {
    outDir: 'dist',                    // pasta de saída do build
    manifest: true,                    // gera manifest.json (útil para enqueue)
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'assets/js/main.js'),
      },
    },
  },
  
  css: {
    preprocessorOptions: {
      scss: {
        additionalData: `@import "assets/scss/_variables.scss";` // futuro
      }
    }
  },
  
  server: {
    port: 5173,                        // porta padrão do Vite
    strictPort: true,
    hmr: {
      port: 5173
    }
  }
});