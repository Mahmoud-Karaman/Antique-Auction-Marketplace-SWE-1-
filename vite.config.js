import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  plugins: [tailwindcss()],
  publicDir: false,
  build: {
    outDir: 'Main_project/public/assets/css',
    emptyOutDir: false,
    rollupOptions: {
      input: 'src/input.css',
      output: {
        assetFileNames: 'tailwind.css',
      },
    },
  },
});