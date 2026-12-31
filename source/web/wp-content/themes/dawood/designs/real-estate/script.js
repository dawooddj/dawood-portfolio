// Alder & Stone concept page: slide-up reveals, sticky header, mobile menu, saved homes,
// the neighbourhood photo switcher and the two demo forms. No libraries.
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

	// Header gets a hairline and shadow once the page scrolls.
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

	// Save (heart) buttons on listings.
	document.querySelectorAll('.l-save').forEach((btn) =>
		btn.addEventListener('click', () => btn.setAttribute('aria-pressed', String(btn.getAttribute('aria-pressed') !== 'true')))
	);

	// Neighbourhoods: hovering, focusing or tapping a row swaps the photo.
	const areaImg = document.querySelector('[data-area-img]');
	const areaBtns = document.querySelectorAll('[data-areas] button');
	let swapTimer;
	const showArea = (btn) => {
		if (btn.getAttribute('aria-pressed') === 'true') return;
		areaBtns.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
		clearTimeout(swapTimer);
		if (reduce) {
			areaImg.src = btn.dataset.img;
			areaImg.alt = btn.dataset.alt;
			return;
		}
		areaImg.classList.add('is-swapping');
		swapTimer = setTimeout(() => {
			areaImg.src = btn.dataset.img;
			areaImg.alt = btn.dataset.alt;
			const done = () => areaImg.classList.remove('is-swapping');
			areaImg.complete ? done() : areaImg.addEventListener('load', done, { once: true });
		}, 250);
	};
	areaBtns.forEach((btn) => {
		btn.addEventListener('click', () => showArea(btn));
		btn.addEventListener('focus', () => showArea(btn));
		btn.addEventListener('pointerenter', (e) => e.pointerType === 'mouse' && showArea(btn));
	});

	// Search: a demo, so it only reports what would be shown.
	const search = document.querySelector('[data-search]');
	const searchMsg = document.querySelector('[data-search-msg]');
	search.addEventListener('submit', (e) => {
		e.preventDefault();
		const loc = search.elements.location.value;
		const type = search.elements.type.value.toLowerCase();
		const area = loc === 'Any area' ? 'Bayhaven' : loc;
		const kind = type.startsWith('any') ? 'homes' : `${type}s`;
		const n = 6 + ((loc.length * 7 + type.length * 3) % 23);
		searchMsg.textContent = `${n} ${kind} for sale in ${area}. This is a demo, so no results page opens.`;
	});

	// Valuation form: nothing is sent, it only says thank you.
	const val = document.querySelector('[data-val]');
	const valMsg = document.querySelector('[data-val-msg]');
	val.addEventListener('submit', (e) => {
		e.preventDefault();
		const { address, email } = val.elements;
		const bad = [address, email].find((f) => !f.value.trim() || !f.checkValidity());
		if (bad) {
			valMsg.classList.add('is-error');
			valMsg.textContent = bad === address ? 'Please enter the property address.' : 'Please enter a valid email address.';
			bad.focus();
			return;
		}
		valMsg.classList.remove('is-error');
		valMsg.textContent = 'Thank you. Clara will send your valuation within 48 hours.';
		val.reset();
	});
})();
