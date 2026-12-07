/**
 * Magnetic buttons: core Button blocks lean towards the cursor and settle back when
 * it leaves. The wrapper (.wp-block-button) moves, so the link keeps its own CSS
 * hover "press" transform. Mouse screens only.
 */
import { gsap } from '@@js/third-party-components/gsap-imports';
import { $qall } from '@@js/utility-scripts/domHelpers';

const STRENGTH_X = 0.3;
const STRENGTH_Y = 0.4;

const initMagnetic = () => {
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

	$qall('.wp-block-button').forEach((button) => {
		const xTo = gsap.quickTo(button, 'x', { duration: 0.4, ease: 'power3' });
		const yTo = gsap.quickTo(button, 'y', { duration: 0.4, ease: 'power3' });

		button.addEventListener('pointermove', (event) => {
			const box = button.getBoundingClientRect();
			xTo((event.clientX - (box.left + box.width / 2)) * STRENGTH_X);
			yTo((event.clientY - (box.top + box.height / 2)) * STRENGTH_Y);
		});
		button.addEventListener('pointerleave', () => {
			xTo(0);
			yTo(0);
		});
	});
};

export default initMagnetic;
