/**
 * Starts every UI script. Add new initialisers here (one import + one call).
 */
import { ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import { debounce } from '@@js/utility-scripts/domHelpers';
import initialiseAnimations from '@@js/core/animations/initialiseAnimations';
import initFx from '@@js/ui-scripts/fx';

const runUiScripts = () => {
	// Effects first: the pinned work section adds scroll length, which the scroll
	// animations below need to measure their start positions correctly.
	initFx();
	initialiseAnimations();

	// Layout can shift after resizing, web-font loading and image loading: recalculate trigger positions.
	const refresh = debounce(() => ScrollTrigger.refresh(), 150);
	window.addEventListener('resize', refresh);
	window.addEventListener('load', refresh);
	document.fonts?.ready.then(refresh);
};

export default runUiScripts;
