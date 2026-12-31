// Hardline concept page: scroll reveals, sticky header, mobile menu, timetable tabs,
// count-up stats and the free-pass form. Marquees are pure CSS. No libraries.
(() => {
	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Stagger: number the revealing children of each group so CSS can delay them.
	document.querySelectorAll('[data-stagger]').forEach((group) => {
		group.querySelectorAll(':scope > [data-reveal]').forEach((el, i) => el.style.setProperty('--i', i));
	});

	// Count-up numbers, run once when their stat scrolls into view.
	const countUp = (el) => {
		const end = parseFloat(el.dataset.count);
		const decimals = parseInt(el.dataset.decimals || '0', 10);
		const fmt = (n) => n.toLocaleString('en-GB', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
		const start = performance.now();
		const dur = 1400;
		const tick = (now) => {
			const t = Math.min((now - start) / dur, 1);
			el.textContent = fmt(end * (1 - Math.pow(1 - t, 3)));
			if (t < 1) requestAnimationFrame(tick);
		};
		requestAnimationFrame(tick);
	};

	const items = document.querySelectorAll('[data-reveal]');
	if (reduce || !('IntersectionObserver' in window)) {
		items.forEach((el) => el.classList.add('is-in'));
	} else {
		const io = new IntersectionObserver(
			(entries) => {
				entries.forEach((e) => {
					if (!e.isIntersecting) return;
					e.target.classList.add('is-in');
					e.target.querySelectorAll('[data-count]').forEach(countUp);
					io.unobserve(e.target);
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

	// Timetable tabs: click or arrow keys, with roving tabindex. Opens on today's day.
	const tabs = [...document.querySelectorAll('[data-tabs] [role="tab"]')];
	const select = (tab, focus) => {
		tabs.forEach((t) => {
			const on = t === tab;
			t.setAttribute('aria-selected', String(on));
			t.tabIndex = on ? 0 : -1;
			const panel = document.getElementById(t.getAttribute('aria-controls'));
			panel.hidden = !on;
			panel.classList.toggle('is-shown', on);
		});
		if (focus) tab.focus();
	};
	if (tabs.length) {
		tabs.forEach((tab, i) => {
			tab.addEventListener('click', () => select(tab));
			tab.addEventListener('keydown', (e) => {
				let next = null;
				if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
				if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
				if (e.key === 'Home') next = tabs[0];
				if (e.key === 'End') next = tabs[tabs.length - 1];
				if (next) {
					e.preventDefault();
					select(next, true);
				}
			});
		});
		const today = (new Date().getDay() + 6) % 7; // Monday = 0
		select(tabs[today] || tabs[0]);
		document.querySelectorAll('.tt-panel').forEach((p) => p.classList.remove('is-shown'));
	}

	// Free-pass form: concept only, nothing is sent.
	const form = document.querySelector('[data-trial-form]');
	if (form) {
		const msg = form.querySelector('[data-form-msg]');
		form.addEventListener('submit', (e) => {
			e.preventDefault();
			const name = form.elements.name;
			const email = form.elements.email;
			let bad = null;
			[name, email].forEach((f) => {
				const ok = f.value.trim() !== '' && f.checkValidity();
				f.setAttribute('aria-invalid', String(!ok));
				if (!ok && !bad) bad = f;
			});
			if (bad) {
				msg.textContent = 'Please add your first name and a valid email.';
				bad.focus();
				return;
			}
			msg.textContent = `You're in, ${name.value.trim()}. In a real launch your 7-day pass would land in your inbox now.`;
			form.reset();
			[name, email].forEach((f) => f.removeAttribute('aria-invalid'));
		});
	}
})();
