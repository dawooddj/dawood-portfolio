import { gsap, ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import * as tweens from '@@js/core/animations/tweens';
import { convertDataParams, playOnEnter, responsive } from '@@js/core/animations/animationHelpers';
import { resolveTween } from '@@js/core/animations/markup';

/**
 * The container triggers one timeline. Items play in DOM order, each starting
 * `stagger` seconds after the previous one, and each may use its own tween
 * (e.g. heading = splitText, paragraph = fadeUp, image = clipReveal).
 */
const group = ({ container, items, tweenName, options }) => {
	responsive(options, (start) => {
		const timeline = gsap.timeline({ paused: true });

		items.forEach((item, index) => {
			const itemOptions = { ...options, ...convertDataParams(item) };
			const tween = tweens[resolveTween(item, tweenName)];
			timeline.add(tween(item, itemOptions), index === 0 ? 0 : `<${options.stagger}`);
		});

		ScrollTrigger.create(playOnEnter(container, timeline, start, options));
	});
};

export default group;
