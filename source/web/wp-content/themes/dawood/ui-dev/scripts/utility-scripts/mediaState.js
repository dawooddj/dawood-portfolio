/**
 * Keeps siteVars and <html> state classes in sync with the user's device and settings:
 * .prefers-reduced-motion, .is-small-screen, .is-hover-device
 */
import { siteVars } from '@@js/siteVars';

const watch = (query, onChange) => {
	const list = window.matchMedia(query);
	const update = () => onChange(list.matches);
	update();
	list.addEventListener('change', update);
};

export const watchMediaState = () => {
	const root = document.documentElement.classList;

	watch('(prefers-reduced-motion: reduce)', (matches) => {
		siteVars.prefersReducedMotion = matches;
		root.toggle('prefers-reduced-motion', matches);
	});

	watch(siteVars.smallScreenQuery, (matches) => {
		siteVars.isSmallScreen = matches;
		root.toggle('is-small-screen', matches);
	});

	watch('(hover: hover) and (pointer: fine)', (matches) => {
		siteVars.isHoverDevice = matches;
		root.toggle('is-hover-device', matches);
	});
};
