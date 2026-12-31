// Vesperine concept page: scroll reveals, parallax photos, sticky header, mobile menu,
// menu tabs and the demo reservation form. No libraries.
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

	// Header and parallax share one rAF-throttled scroll handler.
	const header = document.querySelector('[data-header]');
	const layers = reduce ? [] : [...document.querySelectorAll('[data-parallax]')];
	const heroCopy = reduce ? null : document.querySelector('.hero-copy');
	let ticking = false;

	const update = () => {
		ticking = false;
		const vh = window.innerHeight;
		header.classList.toggle('is-scrolled', window.scrollY > 40);

		layers.forEach((img) => {
			const box = img.parentElement.getBoundingClientRect();
			if (box.bottom < -100 || box.top > vh + 100) return;
			// -1 when the box is below the viewport centre, +1 when above: the photo drifts slower than the page.
			const progress = (box.top + box.height / 2 - vh / 2) / (vh / 2 + box.height / 2);
			const shift = -Math.max(-1, Math.min(1, progress)) * parseFloat(img.dataset.parallax) * box.height * 0.5;
			img.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0)`;
		});

		if (heroCopy) {
			const y = Math.min(window.scrollY, vh);
			heroCopy.style.transform = `translate3d(0, ${(y * 0.35).toFixed(1)}px, 0)`;
			heroCopy.style.opacity = String(Math.max(0, 1 - y / (vh * 0.7)));
		}
	};

	const onScroll = () => {
		if (!ticking) {
			ticking = true;
			requestAnimationFrame(update);
		}
	};
	update();
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);

	// Mobile menu.
	const toggle = document.querySelector('[data-menu-toggle]');
	const menu = document.getElementById('menu');
	const setMenu = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		menu.classList.toggle('is-open', open);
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
	window.matchMedia('(min-width: 901px)').addEventListener('change', (m) => m.matches && setMenu(false));

	// Menu tabs (WAI-ARIA tabs pattern: arrow keys, Home and End).
	const tabs = [...document.querySelectorAll('[role="tab"]')];
	const select = (tab, focus) => {
		tabs.forEach((t) => {
			const on = t === tab;
			t.setAttribute('aria-selected', String(on));
			t.tabIndex = on ? 0 : -1;
			const panel = document.getElementById(t.getAttribute('aria-controls'));
			panel.hidden = !on;
			panel.classList.toggle('is-active', on);
		});
		if (focus) tab.focus();
	};
	tabs.forEach((tab, i) => {
		tab.addEventListener('click', () => select(tab));
		tab.addEventListener('keydown', (e) => {
			const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 };
			if (!(e.key in keys)) return;
			e.preventDefault();
			select(tabs[(keys[e.key] + tabs.length) % tabs.length], true);
		});
	});
	if (tabs.length) select(tabs[0]);

	// Reservation form: a demo, so it only shows a confirmation.
	const form = document.querySelector('[data-reserve-form]');
	const confirm = document.querySelector('[data-confirm]');
	const error = document.querySelector('[data-form-error]');
	const date = form.elements.date;
	const today = new Date();
	const iso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
	date.min = iso(today);
	date.max = iso(new Date(today.getFullYear(), today.getMonth(), today.getDate() + 60));

	form.addEventListener('submit', (e) => {
		e.preventDefault();
		const missing = [...form.querySelectorAll('[required]')].filter((f) => !f.value.trim() || !f.checkValidity());
		form.querySelectorAll('[required]').forEach((f) => f.setAttribute('aria-invalid', String(missing.includes(f))));
		if (missing.length) {
			error.textContent = `Please check: ${missing.map((f) => form.querySelector(`label[for="${f.id}"]`).textContent.toLowerCase()).join(', ')}.`;
			error.hidden = false;
			missing[0].focus();
			return;
		}
		error.hidden = true;
		const when = new Date(`${date.value}T12:00:00`).toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long' });
		const guests = form.elements.guests.value;
		const name = form.elements.name.value.trim().split(' ')[0];
		confirm.querySelector('[data-confirm-name]').textContent = `, ${name}`;
		confirm.querySelector('[data-confirm-text]').textContent =
			`We have a table for ${guests} on ${when} at ${form.elements.time.value}. A confirmation email would be on its way now.`;
		form.hidden = true;
		confirm.hidden = false;
		confirm.focus();
	});

	confirm.querySelector('[data-reset]').addEventListener('click', () => {
		form.reset();
		form.querySelectorAll('[aria-invalid]').forEach((f) => f.removeAttribute('aria-invalid'));
		confirm.hidden = true;
		form.hidden = false;
		date.focus();
	});
})();
