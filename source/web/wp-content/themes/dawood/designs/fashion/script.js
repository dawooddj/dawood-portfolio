// Halden concept page: scroll reveals and image wipes, sticky header, mobile menu,
// quick add to bag, wishlist hearts and the newsletter form. No libraries.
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
		// A fully clipped mask never counts as visible, so masks are watched through their parent.
		const targets = new Map();
		items.forEach((el) => {
			const watch = el.classList.contains('mask') ? el.parentElement : el;
			if (!targets.has(watch)) targets.set(watch, []);
			targets.get(watch).push(el);
		});
		const io = new IntersectionObserver(
			(entries) => {
				entries.forEach((e) => {
					if (e.isIntersecting) {
						targets.get(e.target).forEach((el) => el.classList.add('is-in'));
						io.unobserve(e.target);
					}
				});
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
		);
		targets.forEach((_, watch) => io.observe(watch));
	}

	// Header shows a hairline once the page scrolls.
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

	// Quick add: bump the bag count and show a short message.
	const bag = document.querySelector('[data-bag]');
	const count = document.querySelector('[data-bag-count]');
	const toast = document.querySelector('[data-toast]');
	let toastTimer;
	document.querySelectorAll('[data-add]').forEach((btn) => {
		const label = btn.innerHTML;
		btn.addEventListener('click', () => {
			count.textContent = String(Number(count.textContent) + 1);
			bag.classList.remove('bump');
			void bag.offsetWidth;
			bag.classList.add('bump');
			btn.classList.add('is-added');
			btn.innerHTML = 'Added <span aria-hidden="true">&#10003;</span>';
			setTimeout(() => {
				btn.classList.remove('is-added');
				btn.innerHTML = label;
			}, 1600);
			toast.textContent = `${btn.dataset.add} added to your bag.`;
			toast.classList.add('is-on');
			clearTimeout(toastTimer);
			toastTimer = setTimeout(() => toast.classList.remove('is-on'), 2600);
		});
	});

	// Wishlist hearts.
	document.querySelectorAll('.p-wish').forEach((btn) =>
		btn.addEventListener('click', () => btn.setAttribute('aria-pressed', String(btn.getAttribute('aria-pressed') !== 'true')))
	);

	// Newsletter: nothing is sent, it only says thank you.
	const form = document.querySelector('[data-news]');
	const msg = document.querySelector('[data-news-msg]');
	form.addEventListener('submit', (e) => {
		e.preventDefault();
		const email = form.elements.email;
		if (!email.value.trim() || !email.checkValidity()) {
			msg.classList.add('is-error');
			msg.textContent = 'Please enter a valid email address.';
			email.focus();
			return;
		}
		msg.classList.remove('is-error');
		msg.textContent = 'Thank you. Your 10% code is on its way.';
		form.reset();
	});
})();
