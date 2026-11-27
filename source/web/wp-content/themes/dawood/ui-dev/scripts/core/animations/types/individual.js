import { gsap, ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import * as tweens from '@@js/core/animations/tweens';
import { convertDataParams, playOnEnter, responsive } from '@@js/core/animations/animationHelpers';
import { resolveTween } from '@@js/core/animations/markup';

/** Each item triggers itself. Items may override the tween and options. */
const individual = ({ container, items, tweenName, options }) => {
	responsive(options, (start) => {
		items.forEach((item) => {
			const itemOptions = item === container ? options : { ...options, ...convertDataParams(item) };
			const tween = tweens[item === container ? tweenName : resolveTween(item, tweenName)];
			const timeline = gsap.timeline({ paused: true }).add(tween(item, itemOptions));

			ScrollTrigger.create(playOnEnter(item, timeline, start, itemOptions));
		});
	});
};

export default individual;
