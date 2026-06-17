import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';
import path from 'path';

// Vite hack, make always new hash after build
const injectCssBuildId = () => {
  return {
    name: 'inject-css-build-id',
    generateBundle(_, bundle) {
      const timestamp = Date.now();
      for (const file of Object.values(bundle)) {
        if (file.type === 'asset' && file.fileName.endsWith('.css')) {
          file.source += `\n/* build-id: ${timestamp} */`;
        }
      }
    },
  };
};

export default defineConfig(({ command }) => ({
  base: command === 'serve' ? '' : '/wp-content/themes/smi/public/build/',
  build: {
    target: 'es2019',
  },
  server: {
    host: 'tomuittenbogert.ddev.site',
    port: 5181,
    hmr: {
      host: 'tomuittenbogert.ddev.site',
    },
  },
  publicDir: false,
  define: {
    __BUILD_TIMESTAMP__: JSON.stringify(Date.now()),
  },
  plugins: [
    injectCssBuildId(),
    laravel({
      input: [
        'resources/styles/app.scss',
        'resources/scripts/app.js',
        'resources/styles/editor.css',
        'resources/scripts/editor.js',
      ],
      refresh: true,
    }),
    wordpressPlugin(),
    wordpressThemeJson({
      config: './tailwind.config.js',
      disableTailwindColors: false,
      disableTailwindFonts: false,
      disableTailwindFontSizes: false,
    }),
  ],
  resolve: {
    alias: {
      '@scripts': path.resolve(__dirname, 'resources/scripts'),
      '@styles': path.resolve(__dirname, 'resources/styles'),
      '@fonts': path.resolve(__dirname, 'resources/fonts'),
      '@images': path.resolve(__dirname, 'resources/images'),
    },
  },
  root: '',
}));
