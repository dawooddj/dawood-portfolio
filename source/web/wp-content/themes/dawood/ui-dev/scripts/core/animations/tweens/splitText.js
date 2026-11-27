import { gsap, SplitText } from '@@js/third-party-components/gsap-imports';

/**
 * Headings: each line slides up from behind a mask (SplitText `mask: 'lines'`).
 * The split is reverted afterwards so the heading is plain text again (selectable,
 * reflows on resize). Several targets play one after another, `stagger` apart.
 */
const splitOne = (element, options) => {
	gsap.set(element, { autoAlpha: 1 });

	const split = SplitText.create(element, { type: 'lines', mask: 'lines', linesClass: 'split-line' });

	return gsap.from(split.lines, {
		yPercent: 105,
		duration: options.duration,
		ease: 'power4.out',
		stagger: options.lineStagger ?? 0.08,
		onComplete: () => !options.playReverse && split.revert(),
	});
};

const splitText = (targets, options) => {
	const elements = gsap.utils.toArray(targets);
	const timeline = gsap.timeline({ delay: options.delay });

	elements.forEach((element, index) => {
		timeline.add(splitOne(element, options), index === 0 ? 0 : `<${options.stagger}`);
	});

	return timeline;
};

export default splitText;
