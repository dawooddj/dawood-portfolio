/**
 * Custom cursor: a small ink dot that follows the mouse. It becomes a ring over links
 * and buttons, and a sun-yellow "View" sticker over project and post cards. The
 * system cursor stays visible underneath, so nothing is lost if the script fails.
 * Mouse screens only. Never loaded with reduced motion.
 */
import { gsap } from '@@js/third-party-components/gsap-imports';

const CARD = '.wp-block-post';
const INTERACTIVE = 'a, button, [role="button"], summary, label, select';
const TEXT_ENTRY = 'input, textarea, [contenteditable="true"]';

const initCursor = () => {
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

	const cursor = document.createElement('div');
	const label = document.createElement('span');
	cursor.className = 'fx-cursor';
	cursor.setAttribute('aria-hidden', 'true');
	label.textContent = 'View';
	cursor.append(label);
	document.body.append(cursor);

	gsap.set(cursor, { xPercent: -50, yPercent: -50, autoAlpha: 0 });
	const xTo = gsap.quickTo(cursor, 'x', { duration: 0.25, ease: 'power3' });
	const yTo = gsap.quickTo(cursor, 'y', { duration: 0.25, ease: 'power3' });

	let shown = false;
	window.addEventListener(
		'pointermove',
		(event) => {
			if (event.pointerType !== 'mouse') return;
			if (!shown) {
				gsap.set(cursor, { x: event.clientX, y: event.clientY });
				gsap.to(cursor, { autoAlpha: 1, duration: 0.2 });
				shown = true;
			}
			xTo(event.clientX);
			yTo(event.clientY);
		},
		{ passive: true }
	);

	document.documentElement.addEventListener('pointerleave', () => {
		gsap.to(cursor, { autoAlpha: 0, duration: 0.2 });
		shown = false;
	});

	document.addEventListener('pointerover', (event) => {
		const target = event.target instanceof Element ? event.target : null;
		if (!target) return;

		const inIndex = Boolean(target.closest('.fx-index'));
		const onCard = !inIndex && Boolean(target.closest(CARD));
		cursor.classList.toggle('is-card', onCard);
		cursor.classList.toggle('is-link', !onCard && Boolean(target.closest(INTERACTIVE)));
		cursor.classList.toggle('is-hidden', Boolean(target.closest(TEXT_ENTRY)));
	});
};

export default initCursor;
