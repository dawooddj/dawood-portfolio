/**
 * Shared animation defaults, option parsing and responsive ScrollTrigger set-up.
 * See docs/animations.md for the markup API.
 */
import { gsap } from '@@js/third-party-components/gsap-imports';
import { siteVars } from '@@js/siteVars';
import { camelize, parseValue } from '@@js/utility-scripts/domHelpers';

// Defaults used when neither the tween nor the markup sets a value.
export const defaultAnimationOptions = {
	// Tween
	duration: 0.8,
	ease: 'power3.out',
	stagger: 0.12,
	delay: 0,
	y: 40,
	x: 40,
	// ScrollTrigger
	start: 'top 85%', // large screens
	startSs: 'top 92%', // small screens
	playReverse: false, // reverse when scrolling back up past the start
	markersVisible: false, // debug only
	// Batch only
	interval: 0.1,
	batchMax: 4,
};

/**
 * data-gsap-* attributes → options object.
 * data-gsap-duration="1.2" data-gsap-start-ss="top 95%" → { duration: 1.2, startSs: 'top 95%' }
 */
export const convertDataParams = (element) => {
	const params = {};

	for (const { name, value } of element.attributes) {
		if (name.startsWith('data-gsap-')) {
			params[camelize(name.slice('data-gsap-'.length))] = parseValue(value);
		}
	}

	return params;
};

// One matchMedia instance: when the screen size category changes, every animation is
// reverted and rebuilt with the right start position.
const mm = gsap.matchMedia();

/**
 * Run `build(start)` once per screen-size category with that category's start position.
 */
export const responsive = (options, build) => {
	mm.add({ small: siteVars.smallScreenQuery, large: siteVars.largeScreenQuery }, (context) => {
		build(context.conditions.small ? options.startSs : options.start);
	});
};

/**
 * ScrollTrigger config that plays a paused timeline once it enters the viewport.
 * onLeave also plays it, for pages loaded already scrolled past the element.
 */
export const playOnEnter = (trigger, timeline, start, options) => ({
	trigger,
	start,
	markers: options.markersVisible,
	onEnter: () => timeline.play(),
	onLeave: () => timeline.play(),
	onLeaveBack: () => options.playReverse && timeline.reverse(),
});

/**
 * Props that clean up after a tween so CSS (e.g. hover transforms) works again.
 * Kept when playReverse is on, because the reverse needs the values.
 */
export const cleanUp = (options, props = 'transform') => (options.playReverse ? {} : { clearProps: props });
