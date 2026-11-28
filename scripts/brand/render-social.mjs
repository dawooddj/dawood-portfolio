/**
 * Render the raster brand images that search engines and social networks need
 * (they don't accept SVG):
 *
 *   node scripts/brand/render-social.mjs
 *
 * - assets/brand/avatar.png       800x800, the cartoon avatar (Person schema image)
 * - assets/brand/social-card.png  1200x630, default share image (og:image / twitter:image)
 *
 * Both are attached to the media library by scripts/seed-content.php.
 */
import { createRequire } from 'node:module';
import { mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const theme = join(here, '../../source/web/wp-content/themes/dawood');
const req = createRequire(join(theme, 'package.json'));
const puppeteer = req('puppeteer-core');
const chromeLauncher = req('chrome-launcher');

const url = (p) => pathToFileURL(join(theme, p)).href;
const avatar = readFileSync(join(theme, 'assets/illustrations/avatar.svg'), 'utf8');

const fonts = `
@font-face{font-family:Bricolage;src:url(${url('assets/fonts/bricolage-grotesque-wght.woff2')}) format('woff2');font-weight:200 800}
@font-face{font-family:Instrument;src:url(${url('assets/fonts/instrument-sans-wght.woff2')}) format('woff2');font-weight:400 700}
@font-face{font-family:Mono;src:url(${url('assets/fonts/jetbrains-mono-wght.woff2')}) format('woff2');font-weight:400 800}
*{box-sizing:border-box;margin:0}
body{width:1200px;height:630px;overflow:hidden}`;

const card = `<!doctype html><meta charset="utf-8"><style>${fonts}
body{background:#fffbf2 radial-gradient(#12121233 2px,transparent 2.5px) 0 0/32px 32px;font-family:Instrument;color:#121212;display:flex;align-items:center;gap:64px;padding:0 80px}
.av{flex:none;width:400px;height:400px;border:6px solid #121212;border-radius:28px;overflow:hidden;box-shadow:16px 16px 0 #121212}
.av svg{display:block;width:100%;height:100%}
.chip{display:inline-block;font:700 22px Mono;letter-spacing:.06em;text-transform:uppercase;background:#ffd23f;border:4px solid #121212;border-radius:999px;padding:8px 20px;box-shadow:5px 5px 0 #121212;transform:rotate(-2deg)}
h1{font:800 96px/0.95 Bricolage;letter-spacing:-.02em;margin:28px 0 18px}
p{font:600 34px/1.25 Instrument;white-space:nowrap}
.tags{margin-top:28px;font:600 22px Mono;color:#3a3af5}
.url{margin-top:14px;font:800 26px Mono}
</style>
<div class="av">${avatar}</div>
<div><span class="chip">Open to new roles</span><h1>Dawood<br>Mehmood</h1>
<p>Front-End &amp; WordPress Team Lead</p>
<div class="tags">React · Next.js · WordPress · Figma → code</div>
<div class="url">dawoodmehmood.site</div></div>`;

const avatarPage = `<!doctype html><meta charset="utf-8"><style>${fonts}body{width:800px;height:800px}svg{display:block;width:800px;height:800px}</style>${avatar}`;

const chrome = await chromeLauncher.launch({ chromeFlags: ['--headless=new', '--allow-file-access-from-files'] });
const browser = await puppeteer.connect({ browserURL: `http://127.0.0.1:${chrome.port}` });
const tmp = mkdtempSync(join(tmpdir(), 'dawood-brand-'));
try {
	for (const [html, w, h, out] of [
		[avatarPage, 800, 800, 'assets/brand/avatar.png'],
		[card, 1200, 630, 'assets/brand/social-card.png'],
	]) {
		const page = await browser.newPage();
		await page.setViewport({ width: w, height: h, deviceScaleFactor: 1 });
		// Loaded from a file (not setContent) so the file:// fonts are allowed.
		const file = join(tmp, 'page.html');
		writeFileSync(file, html);
		await page.goto(pathToFileURL(file).href, { waitUntil: 'networkidle0' });
		await page.evaluate(() => document.fonts.ready);
		await page.screenshot({ path: join(theme, out) });
		await page.close();
		console.log(out);
	}
} finally {
	await browser.disconnect();
	await chrome.kill();
	rmSync(tmp, { recursive: true, force: true });
}
