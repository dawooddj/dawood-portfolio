/**
 * Interaction effects. Each one checks its own markup and does nothing when it is
 * missing. Never loaded with reduced motion (main.js).
 *
 * Tier 1: statement, hscroll, projectIndex, timeline, marquee, magnetic
 * Tier 2: smoothScroll (Lenis), heroType, cursor. Page transitions are pure CSS
 *         (View Transitions, ui-dev/scss/patterns/_fx.scss).
 * Tier 3: tilt (GSAP only), gallery3d (Three.js ring on the Work page, own chunk).
 */
import initTilt from './tilt';
import initGallery3d from './gallery3d';
import initSmoothScroll from './smoothScroll';
import initStatement from './statement';
import initHscroll from './hscroll';
import initProjectIndex from './projectIndex';
import initTimeline from './timeline';
import initMarquee from './marquee';
import initMagnetic from './magnetic';
import initHeroType from './heroType';
import initCursor from './cursor';

const initFx = () => {
	[
		initSmoothScroll,
		initStatement,
		initHscroll,
		initProjectIndex,
		initTimeline,
		initMarquee,
		initMagnetic,
		initHeroType,
		initCursor,
		initTilt,
		initGallery3d,
	].forEach((init) => {
		try {
			init();
		} catch (error) {
			console.error('[fx]', init.name, error);
		}
	});
};

export default initFx;
