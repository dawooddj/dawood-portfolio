/**
 * Copies third-party vector/font assets from node_modules into assets/ (committed),
 * so the theme never loads anything from a CDN.
 *
 *   npm run assets
 *
 * - Fonts: Fontsource variable fonts (OFL-1.1), latin subset only.
 * - Tech icons: Simple Icons (CC0-1.0), monochrome paths; colour comes from CSS.
 *   Add a slug to TECH_ICONS, run the script, then add it to the Tech stack field choices.
 */
import { copyFileSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const nm = (p) => resolve(root, 'node_modules', p);

const FONTS = {
	'bricolage-grotesque-wght.woff2':
		'@fontsource-variable/bricolage-grotesque/files/bricolage-grotesque-latin-wght-normal.woff2',
	'instrument-sans-wght.woff2':
		'@fontsource-variable/instrument-sans/files/instrument-sans-latin-wght-normal.woff2',
	'instrument-sans-wght-italic.woff2':
		'@fontsource-variable/instrument-sans/files/instrument-sans-latin-wght-italic.woff2',
	'jetbrains-mono-wght.woff2':
		'@fontsource-variable/jetbrains-mono/files/jetbrains-mono-latin-wght-normal.woff2',
};

export const TECH_ICONS = [
	'wordpress', 'gutenberg', 'woocommerce', 'elementor', 'php', 'mysql', 'javascript',
	'typescript', 'react', 'html5', 'css', 'sass', 'tailwindcss', 'bootstrap', 'mui',
	'greensock', 'vite', 'nodedotjs', 'composer', 'git', 'github', 'shopify', 'hubspot',
	'webflow', 'squarespace', 'wix', 'figma', 'cloudflare', 'cpanel', 'python', 'jquery',
	'nextdotjs', 'claude', 'laravel', 'electron', 'sqlite', 'postgresql', 'threedotjs',
];

mkdirSync(resolve(root, 'assets/fonts'), { recursive: true });
for (const [name, src] of Object.entries(FONTS)) {
	copyFileSync(nm(src), resolve(root, 'assets/fonts', name));
}

mkdirSync(resolve(root, 'assets/icons/tech'), { recursive: true });
const titles = {};
const data = JSON.parse(readFileSync(nm('simple-icons/data/simple-icons.json'), 'utf8'));
const bySlug = new Map(
	data.map((icon) => [
		icon.slug ??
			icon.title
				.toLowerCase()
				.replace(/\+/g, 'plus')
				.replace(/\./g, 'dot')
				.replace(/&/g, 'and')
				.replace(/[^a-z0-9]/g, ''),
		icon,
	]),
);

for (const slug of TECH_ICONS) {
	const svg = readFileSync(nm(`simple-icons/icons/${slug}.svg`), 'utf8')
		.replace(/<title>.*?<\/title>/, '')
		.replace(' role="img"', '')
		.replace('<svg ', '<svg aria-hidden="true" focusable="false" fill="currentColor" ');
	writeFileSync(resolve(root, 'assets/icons/tech', `${slug}.svg`), svg);
	titles[slug] = bySlug.get(slug)?.title ?? slug;
}

writeFileSync(resolve(root, 'assets/icons/tech/index.json'), JSON.stringify(titles, null, '\t') + '\n');
console.log(`Copied ${Object.keys(FONTS).length} fonts and ${TECH_ICONS.length} icons.`);
