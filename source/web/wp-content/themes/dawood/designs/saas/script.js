// Pulseboard concept page: scroll reveals, sticky header, mobile menu, pricing toggle,
// and the glow that follows the pointer on bento tiles. No libraries.
(() => {
	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Stagger: number the revealing children of each group so CSS can delay them.
	document.querySelectorAll('[data-stagger]').forEach((group) => {
		group.querySelectorAll(':scope > [data-reveal]').forEach((el, i) => el.style.setProperty('--i', i));
	});

	const items = document.querySelectorAll('[data-reveal]');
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
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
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
	};
	toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
	menu.addEventListener('click', (e) => e.target.closest('a') && setMenu(false));
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape' && menu.classList.contains('is-open')) {
			setMenu(false);
			toggle.focus();
		}
	});

	// Monthly / yearly prices.
	const billing = document.querySelectorAll('[data-billing]');
	billing.forEach((btn) =>
		btn.addEventListener('click', () => {
			const period = btn.dataset.billing;
			billing.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
			document.querySelectorAll('[data-monthly]').forEach((price) => {
				price.textContent = price.dataset[period];
			});
		})
	);

	// Bento tiles: soft glow follows the pointer.
	if (!reduce) {
		document.querySelectorAll('.tile').forEach((tile) =>
			tile.addEventListener('pointermove', (e) => {
				const r = tile.getBoundingClientRect();
				tile.style.setProperty('--mx', `${e.clientX - r.left}px`);
				tile.style.setProperty('--my', `${e.clientY - r.top}px`);
			})
		);
	}
})();
