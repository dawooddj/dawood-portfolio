import { gsap } from '@@js/third-party-components/gsap-imports';
import { cleanUp } from '@@js/core/animations/animationHelpers';

/** Fade in from the right by `x` px. */
const fadeInRight = (targets, options) =>
	gsap.fromTo(
		targets,
		{ autoAlpha: 0, x: options.x },
		{
			autoAlpha: 1,
			x: 0,
			duration: options.duration,
			ease: options.ease,
			stagger: options.stagger,
			delay: options.delay,
			...cleanUp(options),
		},
	);

export default fadeInRight;
