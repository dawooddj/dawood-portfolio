import { gsap } from '@@js/third-party-components/gsap-imports';

/** Opacity only: the calmest option. */
const fadeIn = (targets, options) =>
	gsap.fromTo(
		targets,
		{ autoAlpha: 0 },
		{
			autoAlpha: 1,
			duration: options.duration,
			ease: 'power1.out',
			stagger: options.stagger,
			delay: options.delay,
		},
	);

export default fadeIn;
