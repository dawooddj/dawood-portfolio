/**
 * Work page 3D gallery loader. Builds the ring from the project cards the page already
 * shows (image, title, link), so the grid below stays the accessible, crawlable list.
 *
 * Three.js is its own chunk, downloaded only when all of these hold:
 * the page has .fx-gallery, the screen is ≥1024px with a mouse, WebGL works, and the
 * gallery is about to scroll into view. Otherwise the slot stays collapsed.
 * Never loaded with reduced motion (main.js).
 */
import { $q, $qall } from '@@js/utility-scripts/domHelpers';

const MIN_CARDS = 5;

const hasWebGL = () => {
	try {
		const canvas = document.createElement('canvas');
		return Boolean(window.WebGLRenderingContext && (canvas.getContext('webgl2') || canvas.getContext('webgl')));
	} catch {
		return false;
	}
};

const collectProjects = () =>
	$qall('.wp-block-query .wp-block-post')
		.map((card) => {
			const img = $q('.wp-block-post-featured-image img', card);
			const link = $q('.wp-block-post-title a', card);
			return img && link ? { image: img.getAttribute('src'), title: link.textContent.trim(), url: link.href } : null;
		})
		.filter(Boolean);

const initGallery3d = () => {
	const container = $q('.fx-gallery');
	if (!container) return;

	// The CSS reserves the gallery's height on wide mouse screens before any JS runs
	// (no layout shift). If the gallery can't run after all, give that space back.
	const items = collectProjects();
	const canRun =
		window.matchMedia('(min-width: 1024px) and (hover: hover) and (pointer: fine)').matches &&
		items.length >= MIN_CARDS &&
		hasWebGL();
	if (!canRun) {
		container.classList.add('is-off');
		return;
	}

	const label = document.createElement('p');
	label.className = 'fx-gallery-label';
	label.setAttribute('aria-hidden', 'true');
	label.textContent = 'Drag to spin · click a project to open it';
	container.append(label);
	container.classList.add('is-3d');

	const observer = new IntersectionObserver(
		([entry]) => {
			if (!entry.isIntersecting) return;
			observer.disconnect();
			import('./scene')
				.then(({ default: createGallery }) => createGallery(container, items))
				.catch((error) => {
					container.classList.remove('is-3d');
					console.error('[gallery3d]', error);
				});
		},
		{ rootMargin: '200px' }
	);
	observer.observe(container);
};

export default initGallery3d;
