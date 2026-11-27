import { gsap } from '@@js/third-party-components/gsap-imports';
import { cleanUp } from '@@js/core/animations/animationHelpers';

/** Wipes the element into view from the bottom edge. Made for images and screenshots. */
const clipReveal = (targets, options) =>
	gsap.fromTo(
		targets,
		{ autoAlpha: 1, clipPath: 'inset(100% 0% 0% 0%)' },
		{
			clipPath: 'inset(0% 0% 0% 0%)',
			duration: options.duration * 1.4,
			ease: 'power4.inOut',
			stagger: options.stagger,
			delay: options.delay,
			...cleanUp(options, 'clipPath'),
		},
	);

export default clipReveal;
