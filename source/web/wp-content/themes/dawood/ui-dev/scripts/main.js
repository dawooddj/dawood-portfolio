/**
 * Front-end entry (LLF/RSG structure).
 * The SCSS is imported here so Vite can hot-reload it in dev.
 *
 * Performance: GSAP and the animation system are a separate chunk, loaded when the
 * browser is idle, so they never compete with the first paint (LCP) or the first
 * interactions (INP). Visitors who prefer reduced motion never download them.
 */
import '../scss/main.scss';

import { siteVars } from '@@js/siteVars';
import { watchMediaState } from '@@js/utility-scripts/mediaState';

const whenIdle = (callback) => {
	if ('requestIdleCallback' in window) {
		window.requestIdleCallback(callback, { timeout: 1500 });
	} else {
		window.setTimeout(callback, 200);
	}
};

const startUiScripts = () => {
	const root = document.documentElement;
	// Scroll animations plus the effects in ui-scripts/fx (kept as a plain string so this
	// entry never imports GSAP).
	const hasAnimations = document.querySelector(
		'.js-animate, .js-animate-reset, .js-parallax, .fx-words, .fx-hscroll, .fx-index, .fx-marquee, .experience, .wp-block-button'
	);

	if (siteVars.prefersReducedMotion || !hasAnimations) {
		root.classList.add('anim-ready');
		return;
	}

	import('@@js/ui-scripts/runUiScripts')
		.then(({ default: runUiScripts }) => runUiScripts())
		.catch((error) => {
			// Never leave content hidden because a chunk failed to load.
			root.classList.add('anim-off');
			console.error('[ui-scripts]', error);
		});
};

const init = () => {
	watchMediaState();
	whenIdle(startUiScripts);
};

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', init);
} else {
	init();
}
