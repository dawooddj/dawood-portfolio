import { gsap, ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import * as tweens from '@@js/core/animations/tweens';
import { playOnEnter, responsive } from '@@js/core/animations/animationHelpers';

/** The container triggers a single tween over all items, staggered. */
const stagger = ({ container, items, tweenName, options }) => {
	responsive(options, (start) => {
		const timeline = gsap.timeline({ paused: true }).add(tweens[tweenName](items, options));
		ScrollTrigger.create(playOnEnter(container, timeline, start, options));
	});
};

export default stagger;
