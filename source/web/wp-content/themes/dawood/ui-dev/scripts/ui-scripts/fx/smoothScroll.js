/**
 * Smooth scrolling with Lenis, driven by GSAP's ticker so ScrollTrigger stays in sync.
 * Mouse and trackpad only: touch screens keep their native scrolling. The page still
 * scrolls natively underneath (Lenis only eases wheel input), so keyboard scrolling,
 * find-in-page and screen readers behave as usual. Never loaded with reduced motion.
 */
import Lenis from 'lenis';
import { gsap, ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import { $q } from '@@js/utility-scripts/domHelpers';

/** Elements whose own scrolling Lenis must leave alone. */
const keepNativeScroll = (node) =>
	node.id === 'ai-business-assistant-widget-host' ||
	Boolean(node.closest?.('.wp-block-navigation__responsive-container.is-menu-open, [data-lenis-prevent]'));

const initSmoothScroll = () => {
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

	const headerHeight = $q('.site-header')?.offsetHeight ?? 0;
	const lenis = new Lenis({
		duration: 1.1,
		anchors: { offset: -(headerHeight + 16) },
		prevent: keepNativeScroll,
	});

	lenis.on('scroll', ScrollTrigger.update);
	gsap.ticker.add((time) => lenis.raf(time * 1000));
	gsap.ticker.lagSmoothing(0);
};

export default initSmoothScroll;
