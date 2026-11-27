import { existsSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';

const themeDir = dirname(fileURLToPath(import.meta.url));
const devOrigin = 'http://localhost:5173';

/**
 * While `vite` (dev server) runs, write ui/hot so PHP loads assets from the dev
 * server instead of ui/ (see inc/assets.php). Also full-reload the browser when
 * PHP, templates, parts, patterns or theme.json change.
 */
function wordpressDev() {
	const hotFile = resolve(themeDir, 'ui/hot');
	const removeHotFile = () => existsSync(hotFile) && rmSync(hotFile);

	return {
		name: 'dawood-wordpress-dev',
		apply: 'serve',
		configureServer(server) {
			server.httpServer?.once('listening', () => {
				mkdirSync(dirname(hotFile), { recursive: true });
				writeFileSync(hotFile, devOrigin);
			});
			process.on('exit', removeHotFile);
			['SIGINT', 'SIGTERM', 'SIGHUP'].forEach((signal) =>
				process.on(signal, () => {
					removeHotFile();
					process.exit();
				}),
			);

			['templates', 'parts', 'patterns', 'blocks', 'inc', 'theme.json', 'functions.php'].forEach(
				(path) => server.watcher.add(resolve(themeDir, path)),
			);
			server.watcher.on('change', (file) => {
				if (/\.(php|html|json)$/.test(file) && !file.includes('node_modules')) {
					server.ws.send({ type: 'full-reload' });
				}
			});
		},
	};
}

export default defineConfig(({ command }) => ({
	root: themeDir,
	base: command === 'serve' ? '/' : './',
	publicDir: false,
	plugins: [wordpressDev()],
	resolve: {
		// LLF/RSG-style aliases. Keep in sync with jsconfig.json (editor autocomplete).
		alias: {
			'@@js': resolve(themeDir, 'ui-dev/scripts'),
			'@@uiDev': resolve(themeDir, 'ui-dev'),
			'@@blocks': resolve(themeDir, 'blocks'),
			'@@nm': resolve(themeDir, 'node_modules'),
		},
	},
	css: {
		devSourcemap: true,
		preprocessorOptions: {
			scss: {
				loadPaths: [resolve(themeDir, 'ui-dev/scss')],
			},
		},
	},
	server: {
		host: 'localhost',
		port: 5173,
		strictPort: true,
		cors: true,
		origin: devOrigin,
	},
	build: {
		outDir: 'ui',
		emptyOutDir: true,
		manifest: true,
		sourcemap: false,
		rollupOptions: {
			input: {
				main: resolve(themeDir, 'ui-dev/scripts/main.js'),
				editor: resolve(themeDir, 'ui-dev/scss/editor.scss'),
			},
		},
	},
}));
