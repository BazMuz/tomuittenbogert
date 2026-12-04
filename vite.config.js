import { defineConfig } from 'vite';
import { existsSync, readFileSync, unlinkSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const fromTheme = (file) => fileURLToPath(new URL(file, import.meta.url));
const host = 'tomuittenbogert.ddev.site';
const devOrigin = `http://${host}:5181`;

export default defineConfig(({ command }) => ({
  base: command === 'serve' ? '/' : './',
  publicDir: false,
  server: {
    host,
    port: 5181,
    strictPort: true,
    origin: devOrigin,
    cors: { origin: `http://${host}` },
  },
  build: {
    target: 'es2019',
    outDir: 'public/build',
    manifest: 'manifest.json',
    rollupOptions: {
      input: [
        fromTheme('resources/scripts/app.js'),
        fromTheme('resources/styles/editor.css'),
      ],
    },
  },
  plugins: [{
    name: 'wordpress-development-server',
    configureServer(server) {
      const hotFile = fromTheme('public/hot');
      const marker = `${devOrigin}\n`;
      server.httpServer.once('listening', () => writeFileSync(hotFile, marker));
      const cleanup = () => {
        if (existsSync(hotFile) && readFileSync(hotFile, 'utf8') === marker) {
          unlinkSync(hotFile);
        }
      };
      server.httpServer.once('close', cleanup);
      process.once('exit', cleanup);
    },
    handleHotUpdate({ file, server }) {
      if (file.endsWith('.php')) {
        server.ws.send({ type: 'full-reload' });
      }
    },
  }],
  resolve: {
    alias: {
      '@scripts': fromTheme('resources/scripts'),
      '@styles': fromTheme('resources/styles'),
      '@fonts': fromTheme('resources/fonts'),
      '@images': fromTheme('resources/images'),
    },
  },
}));
