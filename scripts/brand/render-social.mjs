/**
 * Render the raster brand images that search engines and social networks need
 * (they don't accept SVG):
 *
 *   node scripts/brand/render-social.mjs
 *
 * - assets/brand/avatar.png       800x800, the cartoon portrait on mint (Person schema image)
 * - assets/brand/social-card.png  1200x630, default share image (og:image / twitter:image)
 *
 * - scripts/brand/linkedin-banner.png  3168x792 (1584x396 at 2x), LinkedIn cover image
 *
 * The first two are attached to the media library by scripts/seed-content.php.
 */
import { createRequire } from 'node:module';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const theme = join(here, '../../source/web/wp-content/themes/dawood');
const req = createRequire(join(theme, 'package.json'));
const puppeteer = req('puppeteer-core');
const chromeLauncher = req('chrome-launcher');

const url = (p) => pathToFileURL(join(theme, p)).href;
const avatar = `<img src="${url('assets/photos/avatar.webp')}" alt="">`;

const fonts = `
@font-face{font-family:Bricolage;src:url(${url('assets/fonts/bricolage-grotesque-wght.woff2')}) format('woff2');font-weight:200 800}
@font-face{font-family:Instrument;src:url(${url('assets/fonts/instrument-sans-wght.woff2')}) format('woff2');font-weight:400 700}
@font-face{font-family:Mono;src:url(${url('assets/fonts/jetbrains-mono-wght.woff2')}) format('woff2');font-weight:400 800}
*{box-sizing:border-box;margin:0}
body{width:1200px;height:630px;overflow:hidden}`;

const card = `<!doctype html><meta charset="utf-8"><style>${fonts}
body{background:#fffbf2 radial-gradient(#12121233 2px,transparent 2.5px) 0 0/32px 32px;font-family:Instrument;color:#121212;display:flex;align-items:center;gap:64px;padding:0 80px}
.av{flex:none;width:400px;height:400px;background:#8ee3c8;border:6px solid #121212;border-radius:28px;overflow:hidden;box-shadow:16px 16px 0 #121212}
.av img{display:block;width:100%;height:100%}
.chip{display:inline-block;font:700 22px Mono;letter-spacing:.06em;text-transform:uppercase;background:#ffd23f;border:4px solid #121212;border-radius:999px;padding:8px 20px;box-shadow:5px 5px 0 #121212;transform:rotate(-2deg)}
h1{font:800 96px/0.95 Bricolage;letter-spacing:-.02em;margin:28px 0 18px}
p{font:600 34px/1.25 Instrument;white-space:nowrap}
.tags{margin-top:28px;font:600 22px Mono;color:#3a3af5}
.url{margin-top:14px;font:800 26px Mono}
</style>
<div class="av">${avatar}</div>
<div><span class="chip">Open to new roles</span><h1>Dawood<br>Mehmood</h1>
<p>WordPress &amp; Front-End Developer</p>
<div class="tags">WordPress · Elementor · Shopify · Figma</div>
<div class="url">dawoodmehmood.site</div></div>`;

// LinkedIn cover: 1584x396 (rendered at 2x). The profile photo covers the bottom-left
// corner, so the text sits on the right and the portrait tile stays above that area.
const base = `body{width:1584px;height:396px;font-family:Instrument;color:#121212;position:relative;overflow:hidden}
.tile{position:absolute;border:5px solid #121212;border-radius:22px;box-shadow:10px 10px 0 #121212}
.star{position:absolute}`;
const banner = `<!doctype html><meta charset="utf-8"><style>${fonts}${base}
body{background:#fffbf2 radial-gradient(#12121233 2px,transparent 2.5px) 0 0/32px 32px}
.code{left:70px;top:46px;width:210px;height:130px;background:#c8b6ff;transform:rotate(-5deg);display:grid;place-items:center;font:800 64px Mono}
.dot{left:200px;top:196px;width:56px;height:56px;background:#c6f432;border-radius:999px}
.av{left:322px;top:42px;width:240px;height:240px;background:#8ee3c8;overflow:hidden;transform:rotate(3deg)}
.av img{display:block;width:100%;height:100%}
.star{left:508px;top:230px;width:76px;height:76px}
.grid{position:absolute;right:56px;top:34px;bottom:44px;width:930px;display:grid;grid-template-columns:1.4fr 1fr 1fr;grid-template-rows:1fr 1fr;gap:18px}
.b{border:4px solid #121212;border-radius:20px;box-shadow:7px 7px 0 #121212;padding:18px 22px;display:flex;flex-direction:column;justify-content:center}
.main{grid-row:span 2;background:#fff;padding:24px 28px}
.k{font:700 15px Mono;letter-spacing:.08em;text-transform:uppercase}
.main h1{font:800 40px/1.02 Bricolage;letter-spacing:-.02em;margin:12px 0 14px}
.main h1 mark{background:#3a3af5;color:#fff;padding:0 10px;border-radius:8px}
.main p{font:600 18px Instrument}
.b h2{font:800 25px/1.05 Bricolage;letter-spacing:-.01em}
.b span{font:600 14px Mono;white-space:nowrap;margin-top:8px}
.coral h2{font-size:23px}.sun{background:#ffd23f}.mint{background:#8ee3c8}.coral{background:#ff7a59}
.blue{background:#3a3af5;color:#fff}.blue h2{font:800 23px Mono;letter-spacing:0}
</style>
<div class="tile code">&lt;/&gt;</div><div class="tile dot"></div><div class="tile av">${avatar}</div>
<svg class="star" viewBox="0 0 100 100"><path d="M50 4l10 30 32 2-25 20 9 31-26-18-26 18 9-31L8 36l32-2z" fill="#ffd23f" stroke="#121212" stroke-width="5" stroke-linejoin="round"/></svg>
<div class="grid">
<div class="b main"><span class="k">Open to new roles</span><h1><mark>WordPress</mark> &amp;<br>Front-End Developer</h1><p>4+ years · Lahore, PK</p></div>
<div class="b sun"><h2>Custom WordPress</h2><span>Elementor · WooCommerce</span></div>
<div class="b mint"><h2>Shopify &amp; CMS</h2><span>HubSpot · Webflow</span></div>
<div class="b coral"><h2>Figma →<br>pixel-perfect UI</h2><span>HTML · CSS · JS · React</span></div>
<div class="b blue"><span>Portfolio</span><h2>dawoodmehmood.site</h2></div>
</div>`;

const avatarPage =`<!doctype html><meta charset="utf-8"><style>${fonts}body{width:800px;height:800px;background:#8ee3c8}img{display:block;width:800px;height:800px}</style>${avatar}`;

const chrome = await chromeLauncher.launch({ chromeFlags: ['--headless=new', '--allow-file-access-from-files'] });
const browser = await puppeteer.connect({ browserURL: `http://127.0.0.1:${chrome.port}` });
const tmp = mkdtempSync(join(tmpdir(), 'dawood-brand-'));
try {
	for (const [html, w, h, out, scale = 1] of [
		[avatarPage, 800, 800, 'assets/brand/avatar.png'],
		[card, 1200, 630, 'assets/brand/social-card.png'],
		[banner, 1584, 396, join(here, 'linkedin-banner.png'), 2],
	]) {
		const page = await browser.newPage();
		await page.setViewport({ width: w, height: h, deviceScaleFactor: scale });
		// Loaded from a file (not setContent) so the file:// fonts are allowed.
		const file = join(tmp, 'page.html');
		writeFileSync(file, html);
		await page.goto(pathToFileURL(file).href, { waitUntil: 'networkidle0' });
		await page.evaluate(() => document.fonts.ready);
		await page.screenshot({ path: resolve(theme, out) });
		await page.close();
		console.log(out);
	}
} finally {
	await browser.disconnect();
	await chrome.kill();
	rmSync(tmp, { recursive: true, force: true });
}
