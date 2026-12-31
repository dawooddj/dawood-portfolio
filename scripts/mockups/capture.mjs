/**
 * Capture desktop + mobile screenshots of the showcase sites (sites.json) and
 * record basic facts (title, description, platform signals) for the case studies.
 *
 *   node scripts/mockups/capture.mjs            # all sites
 *   node scripts/mockups/capture.mjs vircho     # one slug
 *
 * Output: scripts/mockups/raw/{slug}-desktop.png, -full.png, -mobile.png and facts.json.
 * Then run compose.py to build the neobrutalist mock-ups.
 */
import { createRequire } from 'node:module';
import { readFileSync, writeFileSync, mkdirSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const themeRequire = createRequire(join(here, '../../source/web/wp-content/themes/dawood/package.json'));
const puppeteer = themeRequire('puppeteer-core');
const chromeLauncher = themeRequire('chrome-launcher');

const RAW = join(here, 'raw');
mkdirSync(RAW, { recursive: true });
const only = process.argv[2];
const sites = JSON.parse(readFileSync(join(here, 'sites.json'), 'utf8')).filter((s) => !only || s.slug === only);
const factsFile = join(RAW, 'facts.json');
const facts = existsSync(factsFile) ? JSON.parse(readFileSync(factsFile, 'utf8')) : {};

// Hide cookie/consent banners and chat widgets so the screenshot shows the design.
const HIDE_CSS = `
#onetrust-consent-sdk,#onetrust-banner-sdk,#CybotCookiebotDialog,.cky-consent-container,.cky-overlay,
.cmplz-cookiebanner,#hs-eu-cookie-confirmation,#cookie-notice,.cookie-notice-container,#moove_gdpr_cookie_info_bar,
.sqs-cookie-banner-v2,.sqs-cookie-banner,#cookie-law-info-bar,.cli-modal-backdrop,#usercentrics-root,#termly-code-snippet-support,
[class*="cookie-banner"],[id*="cookie-banner"],[class*="CookieBanner"],#hubspot-messages-iframe-container,
iframe[title*="chat" i],#tidio-chat,.grecaptcha-badge,#wpfront-notification-bar-spacer,nextjs-portal{display:none!important}
html,body{scroll-behavior:auto!important}`;

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function prepare(page, url) {
	await page.goto(url, { waitUntil: 'networkidle2', timeout: 60000 }).catch(() => {});
	await page.waitForSelector('body', { timeout: 30000 });
	await page.addStyleTag({ content: HIDE_CSS }).catch(() => {});
	// Scroll through once so lazy images and scroll animations render, then back to top.
	await page.evaluate(async () => {
		const step = window.innerHeight * 0.8;
		for (let y = 0; y < Math.min(document.documentElement.scrollHeight, 9000); y += step) {
			window.scrollTo(0, y);
			await new Promise((r) => setTimeout(r, 180));
		}
		window.scrollTo(0, 0);
	});
	await sleep(3500);
	// Hide any remaining fixed consent/tracking overlay by its text.
	await page.evaluate(() => {
		for (const el of document.querySelectorAll('body *')) {
			const cs = getComputedStyle(el);
			if (!['fixed', 'sticky'].includes(cs.position)) continue;
			if (el.offsetHeight > window.innerHeight * 0.9 && !/cookie|consent/i.test(el.className + el.id)) continue;
			if (/cookie|tracking consent|meta tracking|we care about your privacy|consent/i.test(el.innerText || '')) el.style.setProperty('display', 'none', 'important');
		}
	});
	await sleep(500);
}

const chrome = await chromeLauncher.launch({ chromeFlags: ['--headless=new', '--disable-gpu', '--hide-scrollbars'] });
const browser = await puppeteer.connect({ browserURL: `http://127.0.0.1:${chrome.port}`, defaultViewport: null });

try {
	for (const { slug, url } of sites) {
		process.stdout.write(`${slug} … `);
		try {
			const page = await browser.newPage();
			await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1 });
			await prepare(page, url);
			await page.screenshot({ path: join(RAW, `${slug}-desktop.png`) });
			const height = await page.evaluate(() => Math.min(document.documentElement.scrollHeight, 3600));
			await page.setViewport({ width: 1440, height, deviceScaleFactor: 1 });
			await sleep(800);
			await page.screenshot({ path: join(RAW, `${slug}-full.png`) });

			facts[slug] = await page.evaluate((u) => {
				const html = document.documentElement.outerHTML;
				const meta = (n) => document.querySelector(`meta[name="${n}"],meta[property="${n}"]`)?.content || '';
				return {
					url: u,
					finalUrl: location.href,
					title: document.title,
					description: meta('description') || meta('og:description'),
					generator: meta('generator'),
					h1: [...document.querySelectorAll('h1')].map((h) => h.innerText.trim()).filter(Boolean).slice(0, 2),
					h2: [...document.querySelectorAll('h2')].map((h) => h.innerText.trim()).filter(Boolean).slice(0, 8),
					signals: {
						wordpress: /wp-content|wp-includes/.test(html),
						elementor: /elementor/.test(html),
						hubspot: /hs-scripts|hubspot|hs-sites|hsforms/i.test(html),
						squarespace: /squarespace/i.test(html),
						shopify: /cdn\.shopify|Shopify\.theme/.test(html),
						webflow: /webflow/i.test(html),
						acf: /acf-|wp-block-acf/.test(html),
					},
				};
			}, url);
			await page.close();

			const m = await browser.newPage();
			await m.setUserAgent('Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1');
			await m.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
			await prepare(m, url);
			await m.screenshot({ path: join(RAW, `${slug}-mobile.png`) });
			await m.close();
			console.log('ok');
		} catch (e) {
			console.log('FAILED', e.message);
			facts[slug] = { url, error: e.message };
		}
		writeFileSync(factsFile, JSON.stringify(facts, null, '\t'));
	}
} finally {
	await browser.disconnect();
	await chrome.kill();
}
