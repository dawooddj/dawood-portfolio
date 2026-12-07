/**
 * Hero headline: letters near the cursor thin out (Bricolage is a variable font,
 * weight 200–800) and fill back in as it moves away.
 *
 * - Each letter keeps the width it has at full weight, so lines never re-wrap.
 * - The headline is only split on the visitor's first hover: that happens after the
 *   page has painted (it is the LCP element), so loading speed is not affected.
 * - Mouse screens only. Never loaded with reduced motion.
 */
import { gsap, SplitText } from '@@js/third-party-components/gsap-imports';
import { $q, debounce } from '@@js/utility-scripts/domHelpers';

const FULL = 800;
const THIN = 260;
const RADIUS = 170; // px of cursor influence

const initHeroType = () => {
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

	const heading = $q('.bento .intro h1');
	if (!heading) return;

	const start = () => {
		const split = SplitText.create(heading, { type: 'words,chars', aria: 'auto' });
		const letters = split.chars.filter((char) => !char.closest('.name'));

		const lockWidths = () => {
			letters.forEach((char) => {
				char.style.width = '';
			});
			letters.forEach((char) => {
				char.style.width = `${char.getBoundingClientRect().width}px`;
				char.style.textAlign = 'center';
			});
		};
		lockWidths();
		window.addEventListener('resize', debounce(lockWidths, 200));

		const setWeight = letters.map((char) => gsap.quickTo(char, 'fontWeight', { duration: 0.45, ease: 'power2.out' }));

		let frame = 0;
		heading.addEventListener('pointermove', (event) => {
			cancelAnimationFrame(frame);
			frame = requestAnimationFrame(() => {
				letters.forEach((char, index) => {
					const box = char.getBoundingClientRect();
					const distance = Math.hypot(event.clientX - (box.left + box.width / 2), event.clientY - (box.top + box.height / 2));
					const pull = Math.max(0, 1 - distance / RADIUS);
					setWeight[index](FULL - pull * (FULL - THIN));
				});
			});
		});
		heading.addEventListener('pointerleave', () => {
			cancelAnimationFrame(frame);
			setWeight.forEach((set) => set(FULL));
		});
	};

	heading.addEventListener('pointerenter', start, { once: true });
};

export default initHeroType;
