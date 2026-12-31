// Morrow Vale concept page: word-by-word text reveals, scroll reveals, sticky header,
// mobile menu and a custom cursor for mouse users. No libraries.
(() => {
	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	// Split headings into words, each inside its own mask. Inline elements (like <em>) are kept;
	// the inline hero image is treated as one "word". Skipped under reduced motion.
	const split = (root) => {
		let n = 0;
		const wrap = (node, cls) => {
			const outer = document.createElement('span');
			outer.className = 'w' + (cls ? ' ' + cls : '');
			const inner = document.createElement('span');
			inner.className = 'wi';
			inner.style.setProperty('--wi', n++);
			outer.append(inner);
			inner.append(node);
			return outer;
		};
		const walk = (el) => {
			[...el.childNodes].forEach((node) => {
				if (node.nodeType === Node.TEXT_NODE) {
					const frag = document.createDocumentFragment();
					node.textContent.split(/(\s+)/).forEach((part) => {
						if (!part) return;
						frag.append(/^\s+$/.test(part) ? document.createTextNode(' ') : wrap(document.createTextNode(part)));
					});
					node.replaceWith(frag);
				} else if (node.nodeType === Node.ELEMENT_NODE) {
					if (node.classList.contains('h-img')) node.replaceWith(wrap(node.cloneNode(true), 'h-wrap'));
					else walk(node);
				}
			});
		};
		walk(root);
	};

	const splits = document.querySelectorAll('[data-split]');
	if (!reduce) splits.forEach(split);

	// Stagger groups.
	document.querySelectorAll('[data-stagger]').forEach((group) => {
		group.querySelectorAll(':scope > [data-reveal]').forEach((el, i) => el.style.setProperty('--i', i));
	});

	const items = document.querySelectorAll('[data-reveal], [data-split]');
	if (reduce || !('IntersectionObserver' in window)) {
		items.forEach((el) => el.classList.add('is-in'));
	} else {
		const io = new IntersectionObserver(
			(entries) => {
				entries.forEach((e) => {
					if (e.isIntersecting) {
						e.target.classList.add('is-in');
						io.unobserve(e.target);
					}
				});
			},
			{ rootMargin: '0px 0px -6% 0px', threshold: 0.1 }
		);
		items.forEach((el) => io.observe(el));
	}

	// Header gets a background once the page scrolls.
	const header = document.querySelector('[data-header]');
	const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
	onScroll();
	window.addEventListener('scroll', onScroll, { passive: true });

	// Mobile menu.
	const toggle = document.querySelector('[data-menu-toggle]');
	const menu = document.getElementById('menu');
	const setMenu = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		menu.classList.toggle('is-open', open);
		if (open) header.classList.add('is-scrolled');
		else onScroll();
	};
	toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
	menu.addEventListener('click', (e) => e.target.closest('a') && setMenu(false));
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape' && menu.classList.contains('is-open')) {
			setMenu(false);
			toggle.focus();
		}
	});

	// Custom cursor: a dot that tracks the pointer and a ring that follows with easing.
	// Only for a mouse or trackpad, never with reduced motion. The native cursor is hidden
	// only while the custom one is showing, and comes back on the first key press.
	if (!finePointer || reduce) return;

	const root = document.documentElement;
	const dot = document.createElement('div');
	const ring = document.createElement('div');
	dot.className = 'cursor-dot';
	ring.className = 'cursor-ring';
	ring.innerHTML = '<span>View</span>';
	[dot, ring].forEach((el) => el.setAttribute('aria-hidden', 'true'));
	document.body.append(dot, ring);
	root.classList.add('has-cursor');

	let x = -100;
	let y = -100;
	let rx = x;
	let ry = y;
	let raf = 0;

	const loop = () => {
		rx += (x - rx) * 0.18;
		ry += (y - ry) * 0.18;
		ring.style.transform = `translate3d(${rx}px, ${ry}px, 0)`;
		raf = Math.abs(x - rx) + Math.abs(y - ry) > 0.1 ? requestAnimationFrame(loop) : 0;
	};

	document.addEventListener('pointermove', (e) => {
		if (e.pointerType !== 'mouse') return;
		x = e.clientX;
		y = e.clientY;
		if (!root.classList.contains('cursor-on')) {
			rx = x;
			ry = y;
			root.classList.add('cursor-on');
		}
		dot.style.transform = `translate3d(${x}px, ${y}px, 0)`;
		if (!raf) raf = requestAnimationFrame(loop);

		const target = e.target instanceof Element ? e.target : null;
		const view = target && target.closest('[data-cursor="view"]');
		const hover = !view && target && target.closest('a, button, [data-cursor="hover"]');
		root.classList.toggle('cursor-view', Boolean(view));
		root.classList.toggle('cursor-hover', Boolean(hover));
		root.classList.toggle('cursor-dark', Boolean(target && target.closest('.services, .site-footer')));
	});

	const hide = () => root.classList.remove('cursor-on', 'cursor-view', 'cursor-hover');
	document.documentElement.addEventListener('pointerleave', hide);
	window.addEventListener('blur', hide);
	document.addEventListener('keydown', hide);
})();
