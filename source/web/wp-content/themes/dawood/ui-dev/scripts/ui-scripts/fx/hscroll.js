/**
 * Selected work: on wide mouse screens the section pins under the header and the
 * project cards slide sideways as you scroll. Smaller or touch screens keep the grid.
 * Markup: a section with class .fx-hscroll containing a Query Loop (patterns/home.php).
 */
import { gsap } from '@@js/third-party-components/gsap-imports';
import { $q, $qall } from '@@js/utility-scripts/domHelpers';

const headerOffset = () => {
	const header = $q('.site-header');
	const adminBar = $q('#wpadminbar');
	return (header?.offsetHeight ?? 0) + (adminBar?.offsetHeight ?? 0);
};

const initHscroll = () => {
	const mm = gsap.matchMedia();

	$qall('.fx-hscroll').forEach((section) => {
		const track = $q('.wp-block-post-template', section);
		if (!track || track.children.length < 4) return;

		mm.add('(min-width: 1024px) and (pointer: fine)', () => {
			section.classList.add('is-hscroll');

			const distance = () => Math.max(0, track.scrollWidth - track.clientWidth);

			gsap.to(track, {
				x: () => -distance(),
				ease: 'none',
				scrollTrigger: {
					trigger: section,
					start: () => `top ${headerOffset()}px`,
					end: () => `+=${distance()}`,
					pin: true,
					scrub: 0.6,
					invalidateOnRefresh: true,
				},
			});

			return () => section.classList.remove('is-hscroll');
		});
	});
};

export default initHscroll;
