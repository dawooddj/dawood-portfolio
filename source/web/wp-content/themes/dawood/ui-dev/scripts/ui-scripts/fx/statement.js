/**
 * Statement: each word goes from faint to full ink as the paragraph scrolls through.
 * Markup: a paragraph with class .fx-words (patterns/home.php).
 */
import { gsap, SplitText } from '@@js/third-party-components/gsap-imports';
import { $qall } from '@@js/utility-scripts/domHelpers';

const initStatement = () => {
	$qall('.fx-words').forEach((paragraph) => {
		const split = SplitText.create(paragraph, { type: 'words', aria: 'none' });

		gsap.fromTo(
			split.words,
			{ opacity: 0.55 },
			{
				opacity: 1,
				ease: 'none',
				stagger: 0.1,
				scrollTrigger: { trigger: paragraph, start: 'top 85%', end: 'bottom 50%', scrub: true },
			}
		);
	});
};

export default initStatement;
