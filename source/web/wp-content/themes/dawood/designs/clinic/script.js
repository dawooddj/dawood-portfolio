// Meadowcare concept page: gentle fade-ins, sticky header, mobile menu and the
// appointment form (nothing is sent: it only shows a confirmation). No libraries.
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
			{ rootMargin: '0px 0px -6% 0px', threshold: 0.1 }
		);
		items.forEach((el) => io.observe(el));
	}

	// Header shadow once the page scrolls.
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

	// Appointment form: earliest date is today; show a friendly confirmation instead of sending.
	const form = document.querySelector('[data-book]');
	if (!form) return;
	const date = form.querySelector('input[type="date"]');
	const today = new Date();
	const iso = (d) => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
	date.min = iso(today);

	const error = form.querySelector('[data-form-error]');
	const done = form.querySelector('[data-form-done]');
	const required = form.querySelectorAll('[required]');

	required.forEach((field) =>
		field.addEventListener('input', () => field.value.trim() && field.removeAttribute('aria-invalid'))
	);

	form.addEventListener('submit', (e) => {
		e.preventDefault();
		let firstBad = null;
		required.forEach((field) => {
			const bad = !field.value.trim();
			if (bad) field.setAttribute('aria-invalid', 'true');
			else field.removeAttribute('aria-invalid');
			if (bad && !firstBad) firstBad = field;
		});
		if (firstBad) {
			error.hidden = false;
			firstBad.focus();
			return;
		}
		error.hidden = true;

		const name = form.elements.name.value.trim().split(/\s+/)[0];
		const when = new Date(`${form.elements.date.value}T12:00:00`).toLocaleDateString('en-US', {
			weekday: 'long',
			month: 'long',
			day: 'numeric',
		});
		const time = form.elements.time.value.toLowerCase();
		done.querySelector('[data-done-name]').textContent = name;
		done.querySelector('[data-done-text]').textContent =
			`We've noted ${form.elements.service.value.toLowerCase()} on ${when}, ${time}. We'll call ${form.elements.phone.value.trim()} within one working hour to confirm.`;
		done.hidden = false;
		done.focus();
	});

	form.querySelector('[data-form-reset]').addEventListener('click', () => {
		form.reset();
		done.hidden = true;
		form.elements.name.focus();
	});
})();
