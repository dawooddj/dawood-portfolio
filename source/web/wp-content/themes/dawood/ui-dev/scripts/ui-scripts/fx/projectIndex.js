/**
 * Project index: hovering a project name shows its mock-up in a tilted tile that
 * follows the cursor. Mouse screens only; the list works as plain links everywhere.
 * Markup: a Query Loop post template with class .fx-index whose items hold a
 * (hidden) featured image (patterns/home.php).
 */
import { gsap } from '@@js/third-party-components/gsap-imports';
import { $q, $qall } from '@@js/utility-scripts/domHelpers';

const initProjectIndex = () => {
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

	$qall('.fx-index').forEach((list) => {
		const preview = document.createElement('div');
		const image = document.createElement('img');
		preview.className = 'fx-preview';
		preview.setAttribute('aria-hidden', 'true');
		image.alt = '';
		image.decoding = 'async';
		preview.append(image);
		document.body.append(preview);

		gsap.set(preview, { xPercent: -50, yPercent: -115, autoAlpha: 0, scale: 0.85 });
		const xTo = gsap.quickTo(preview, 'x', { duration: 0.45, ease: 'power3' });
		const yTo = gsap.quickTo(preview, 'y', { duration: 0.45, ease: 'power3' });

		let current = null;
		let pointerX = 0;
		let pointerY = 0;

		const hide = () => {
			if (!current) return;
			current = null;
			gsap.to(preview, { autoAlpha: 0, scale: 0.85, duration: 0.2, overwrite: 'auto' });
		};
		const show = (item) => {
			if (item === current) return;
			const source = item && $q('.wp-block-post-featured-image img', item);
			if (!source) return hide();
			current = item;
			image.src = source.getAttribute('src');
			image.srcset = source.getAttribute('srcset') ?? '';
			image.sizes = '20rem';
			gsap.to(preview, { autoAlpha: 1, scale: 1, rotate: gsap.utils.random(-5, 5), duration: 0.3, ease: 'power2.out', overwrite: 'auto' });
		};
		const itemAt = (target) => {
			const item = target?.closest?.('li');
			return item && item.parentElement === list ? item : null;
		};

		list.addEventListener('pointerenter', (event) => {
			gsap.set(preview, { x: event.clientX, y: event.clientY });
		});
		list.addEventListener('pointermove', (event) => {
			pointerX = event.clientX;
			pointerY = event.clientY;
			xTo(pointerX);
			yTo(pointerY);
			show(itemAt(event.target));
		});
		list.addEventListener('pointerleave', hide);

		// Scrolling moves the list under a still pointer and fires no pointer events.
		window.addEventListener(
			'scroll',
			() => {
				if (current) show(itemAt(document.elementFromPoint(pointerX, pointerY)));
			},
			{ passive: true }
		);
	});
};

export default initProjectIndex;
