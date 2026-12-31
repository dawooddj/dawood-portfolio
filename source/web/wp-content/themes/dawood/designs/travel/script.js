// Azuline concept page: eased scroll reveals, sticky header, mobile menu, the pinned
// horizontal destinations row, the suites photo stage and two demo forms. No libraries.
(() => {
	const reduceQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
	const reduce = reduceQuery.matches;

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
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.1 }
		);
		items.forEach((el) => io.observe(el));
	}

	// Horizontal destinations. Pinned (sticky + translateX) on wide screens with motion allowed;
	// otherwise the row stays a native swipeable strip with scroll-snap.
	const section = document.querySelector('[data-hscroll]');
	const viewport = section.querySelector('[data-viewport]');
	const track = section.querySelector('[data-track]');
	const cards = [...track.children];
	const count = section.querySelector('[data-count]');
	const bar = section.querySelector('[data-progress]');
	const wide = window.matchMedia('(min-width: 900px)');
	const total = cards.length - 1; // the last card is the "more to come" card
	let distance = 0;

	const setMeter = (p) => {
		const n = Math.min(total, Math.max(1, Math.round(p * (total - 1)) + 1));
		count.textContent = String(n).padStart(2, '0');
		bar.style.setProperty('--p', String(Math.max(1 / total, p)));
	};

	const layout = () => {
		const pin = wide.matches && !reduceQuery.matches;
		section.classList.toggle('is-pinned', pin);
		if (!pin) {
			section.style.height = '';
			track.style.removeProperty('--x');
			return;
		}
		distance = Math.max(0, track.scrollWidth - viewport.clientWidth);
		section.style.height = `${distance + window.innerHeight}px`;
	};

	const updatePinned = () => {
		const rect = section.getBoundingClientRect();
		const p = distance ? Math.min(1, Math.max(0, -rect.top / distance)) : 0;
		track.style.setProperty('--x', `${(-p * distance).toFixed(1)}px`);
		// Each photo drifts a little inside its card for depth.
		const vw = window.innerWidth;
		cards.forEach((card) => {
			const img = card.querySelector('img');
			if (!img) return;
			const r = card.getBoundingClientRect();
			const offset = (r.left + r.width / 2 - vw / 2) / vw;
			img.style.setProperty('--ix', `${(-offset * r.width * 0.12).toFixed(1)}px`);
		});
		setMeter(p);
	};

	viewport.addEventListener(
		'scroll',
		() => {
			if (section.classList.contains('is-pinned')) return;
			const max = viewport.scrollWidth - viewport.clientWidth;
			setMeter(max ? viewport.scrollLeft / max : 0);
		},
		{ passive: true }
	);

	// Header state and the pinned row share one rAF-throttled scroll handler.
	const header = document.querySelector('[data-header]');
	let ticking = false;
	const update = () => {
		ticking = false;
		header.classList.toggle('is-scrolled', window.scrollY > 40);
		if (section.classList.contains('is-pinned')) updatePinned();
	};
	const onScroll = () => {
		if (!ticking) {
			ticking = true;
			requestAnimationFrame(update);
		}
	};
	const onResize = () => {
		layout();
		onScroll();
	};

	layout();
	update();
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onResize);
	window.addEventListener('load', onResize);
	wide.addEventListener('change', onResize);
	reduceQuery.addEventListener('change', onResize);

	// Mobile menu.
	const toggle = document.querySelector('[data-menu-toggle]');
	const menu = document.getElementById('menu');
	const setMenu = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		menu.classList.toggle('is-open', open);
		header.classList.toggle('menu-open', open);
		document.body.style.overflow = open ? 'hidden' : '';
	};
	toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
	menu.addEventListener('click', (e) => e.target.closest('a') && setMenu(false));
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape' && menu.classList.contains('is-open')) {
			setMenu(false);
			toggle.focus();
		}
	});
	window.matchMedia('(min-width: 861px)').addEventListener('change', (m) => m.matches && setMenu(false));

	// Suites: hovering or focusing a suite swaps the large photo.
	const stage = [...document.querySelectorAll('.suite-stage img')];
	const suites = [...document.querySelectorAll('[data-suite]')];
	const show = (suite) => {
		const i = Number(suite.dataset.suite);
		suites.forEach((s) => s.classList.toggle('is-active', s === suite));
		stage.forEach((img, n) => img.classList.toggle('is-active', n === i));
	};
	suites.forEach((s) => {
		s.addEventListener('pointerenter', () => show(s));
		s.addEventListener('focusin', () => show(s));
	});

	// Booking bar: a demo, so it only answers in words.
	const iso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
	const booking = document.querySelector('[data-booking]');
	const checkIn = booking.elements.checkin;
	const checkOut = booking.elements.checkout;
	const today = new Date();
	checkIn.min = iso(today);
	checkOut.min = iso(new Date(today.getFullYear(), today.getMonth(), today.getDate() + 1));
	checkIn.addEventListener('change', () => {
		if (!checkIn.value) return;
		const next = new Date(`${checkIn.value}T12:00:00`);
		next.setDate(next.getDate() + 1);
		checkOut.min = iso(next);
		if (!checkOut.value || checkOut.value <= checkIn.value) checkOut.value = '';
	});
	booking.addEventListener('submit', (e) => {
		e.preventDefault();
		const msg = booking.querySelector('[data-booking-msg]');
		const where = booking.elements.where.value;
		if (!checkIn.value || !checkOut.value) {
			msg.textContent = 'Pick a check-in and check-out date to see available rooms.';
			(checkIn.value ? checkOut : checkIn).focus();
			return;
		}
		const nights = Math.round((new Date(checkOut.value) - new Date(checkIn.value)) / 86400000);
		msg.textContent = `Good news: ${where} has rooms for those ${nights} night${nights === 1 ? '' : 's'}. This is a concept design, so nothing was booked.`;
	});

	// Newsletter.
	const news = document.querySelector('[data-news-form]');
	news.addEventListener('submit', (e) => {
		e.preventDefault();
		const msg = news.querySelector('[data-news-msg]');
		const email = news.elements.email;
		if (!email.checkValidity()) {
			msg.textContent = 'Please enter a valid email address.';
			email.focus();
			return;
		}
		msg.textContent = 'Thank you. Your first postcard arrives in spring. (Concept design: nothing was sent.)';
		news.reset();
	});
})();
