import { ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import * as tweens from '@@js/core/animations/tweens';
import { responsive } from '@@js/core/animations/animationHelpers';

/**
 * Items that enter the viewport at about the same time animate together, staggered.
 * Best for grids (project cards, blog posts). Plays once.
 */
const batch = ({ items, tweenName, options }) => {
	responsive(options, (start) => {
		ScrollTrigger.batch(items, {
			start,
			interval: options.interval,
			batchMax: options.batchMax,
			markers: options.markersVisible,
			once: true,
			onEnter: (entered) => tweens[tweenName](entered, options),
		});
	});
};

export default batch;
