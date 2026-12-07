/**
 * Light 3D tilt (no Three.js): inside project and post cards the mock-up image tilts
 * towards the cursor, and the hero avatar turns a little. Only the image moves, so the
 * card's own hover "lift" transform keeps working. Mouse screens only.
 */
import { gsap } from '@@js/third-party-components/gsap-imports';
import { $q, $qall } from '@@js/utility-scripts/domHelpers';

const tilt = (area, target, { max = 8, scale = 1.04 } = {}) => {
	gsap.set(target, { transformPerspective: 700, transformOrigin: '50% 50%' });
	const rotateX = gsap.quickTo(target, 'rotationX', { duration: 0.5, ease: 'power3' });
	const rotateY = gsap.quickTo(target, 'rotationY', { duration: 0.5, ease: 'power3' });
	const grow = gsap.quickTo(target, 'scale', { duration: 0.5, ease: 'power3' });

	area.addEventListener('pointermove', (event) => {
		const box = area.getBoundingClientRect();
		const x = (event.clientX - box.left) / box.width - 0.5;
		const y = (event.clientY - box.top) / box.height - 0.5;
		rotateY(x * max * 2);
		rotateX(-y * max * 2);
		grow(scale);
	});
	area.addEventListener('pointerleave', () => {
		rotateX(0);
		rotateY(0);
		grow(1);
	});
};

const initTilt = () => {
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

	$qall('.wp-block-post-template.is-layout-grid > li').forEach((card) => {
		const image = $q('.wp-block-post-featured-image img', card);
		if (image) tilt(card, image);
	});

	const avatar = $q('.bento .avatar');
	const portrait = avatar && $q('img', avatar);
	if (portrait) tilt(avatar, portrait, { max: 5, scale: 1.03 });
};

export default initTilt;
