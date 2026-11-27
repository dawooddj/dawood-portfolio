import { gsap } from '@@js/third-party-components/gsap-imports';
import { cleanUp } from '@@js/core/animations/animationHelpers';

/** Fade in while moving up by `y` px. */
const fadeUp = (targets, options) =>
	gsap.fromTo(
		targets,
		{ autoAlpha: 0, y: options.y },
		{
			autoAlpha: 1,
			y: 0,
			duration: options.duration,
			ease: options.ease,
			stagger: options.stagger,
			delay: options.delay,
			...cleanUp(options),
		},
	);

export default fadeUp;
