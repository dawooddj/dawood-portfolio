/**
 * Experience timeline: the rail draws itself as you scroll and each role's dot pops
 * in when the line reaches it. Styles: blocks/experience/style.scss (--line, .is-reached).
 */
import { gsap, ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import { $qall } from '@@js/utility-scripts/domHelpers';

const initTimeline = () => {
	$qall('.experience').forEach((list) => {
		list.classList.add('fx-timeline');

		gsap.fromTo(
			list,
			{ '--line': 0 },
			{
				'--line': 1,
				ease: 'none',
				scrollTrigger: { trigger: list, start: 'top 75%', end: 'bottom 55%', scrub: true },
			}
		);

		$qall(':scope > .role', list).forEach((role) => {
			ScrollTrigger.create({
				trigger: role,
				start: 'top 72%',
				onEnter: () => role.classList.add('is-reached'),
				onLeaveBack: () => role.classList.remove('is-reached'),
			});
		});
	});
};

export default initTimeline;
