import { gsap } from '@@js/third-party-components/gsap-imports';
import { cleanUp } from '@@js/core/animations/animationHelpers';

/** Fade in from the left by `x` px. */
const fadeInLeft = (targets, options) =>
	gsap.fromTo(
		targets,
		{ autoAlpha: 0, x: -options.x },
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

export default fadeInLeft;
