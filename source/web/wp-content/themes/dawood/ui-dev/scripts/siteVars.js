/**
 * Shared runtime state. Breakpoints mirror ui-dev/scss/abstracts/_breakpoints.scss
 * (md = 782px). Updated by utility-scripts/mediaState.js.
 */
const SMALL_SCREEN_MAX = 781;

export const siteVars = {
	isSmallScreen: false,
	isHoverDevice: false,
	prefersReducedMotion: false,
	smallScreenQuery: `(max-width: ${SMALL_SCREEN_MAX}px)`,
	largeScreenQuery: `(min-width: ${SMALL_SCREEN_MAX + 1}px)`,
};
