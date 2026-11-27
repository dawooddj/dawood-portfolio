/**
 * Finds animation containers and hands each one to its animation type.
 *
 * Markup API (full guide: docs/animations.md)
 *   Container: .js-animate (or .js-animate-reset for a nested, independent group)
 *     type:    data-animation-type="stagger"    or class anim-stagger
 *     tween:   data-animation-tween="splitText" or class anim-split-text
 *     options: data-gsap-duration="1" data-gsap-start="top 70%" ...
 *   Items: .js-animate-item inside the container. If there are none, the container's
 *   direct children are used (with class anim-children), otherwise the container itself.
 */
import { gsap, ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import { siteVars } from '@@js/siteVars';
import { $qall } from '@@js/utility-scripts/domHelpers';
import * as types from '@@js/core/animations/types';
import { convertDataParams, defaultAnimationOptions } from '@@js/core/animations/animationHelpers';
import { DEFAULT_TYPE, fromMarkup, resolveTween } from '@@js/core/animations/markup';

/** Items for this container, without stealing items that belong to a nested reset container. */
const getItemsToAnimate = (container) => {
	const items = $qall('.js-animate-item', container).filter((item) => {
		const owner = item.parentElement.closest('.js-animate, .js-animate-reset');
		return owner === container;
	});

	if (items.length) return items;
	if (container.classList.contains('anim-children')) return [...container.children];
	return [container];
};

const animate = (container) => {
	const typeName = fromMarkup(container, 'animationType', types) ?? DEFAULT_TYPE;

	types[typeName]({
		container,
		items: getItemsToAnimate(container),
		tweenName: resolveTween(container),
		options: { ...defaultAnimationOptions, ...convertDataParams(container) },
	});
};

/** Slow scroll-linked drift: .js-parallax with optional data-gsap-speed (default 0.15). */
const initParallax = () => {
	$qall('.js-parallax').forEach((element) => {
		const speed = Number(element.dataset.gsapSpeed ?? 0.15);
		gsap.to(element, {
			yPercent: speed * -100,
			ease: 'none',
			scrollTrigger: { trigger: element, start: 'top bottom', end: 'bottom top', scrub: true },
		});
	});
};

const initialiseAnimations = () => {
	const root = document.documentElement;

	// Reduced motion: no scroll animations; the content simply shows.
	if (!siteVars.prefersReducedMotion) {
		try {
			$qall('.js-animate, .js-animate-reset').forEach(animate);
			initParallax();
			ScrollTrigger.refresh();
		} catch (error) {
			// Never leave content hidden because an animation failed.
			root.classList.add('anim-off');
			console.error('[animations]', error);
		}
	}

	// Tells the CSS fail-safe (inc/assets.php) that animations are set up.
	root.classList.add('anim-ready');
};

export default initialiseAnimations;
