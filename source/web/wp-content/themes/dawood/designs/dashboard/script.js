// Tallywing concept dashboard: skeleton loading, count-ups, chart tooltips, collapsible sidebar,
// mobile drawer, notifications and a working checklist. Everything is fake data. No libraries.
(() => {
	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const app = document.querySelector('[data-app]');
	const live = document.querySelector('[data-live]');
	const say = (text) => {
		live.textContent = '';
		window.setTimeout(() => (live.textContent = text), 30);
	};

	/* ---------- Loading: skeletons for a moment, then content and charts ---------- */
	document.querySelectorAll('[data-card]').forEach((card, i) => card.style.setProperty('--i', i));
	document.querySelectorAll('.bars li').forEach((li, i) => li.style.setProperty('--b', i));

	const format = (value, el) => {
		const decimals = Number(el.dataset.decimals || 0);
		return (
			(el.dataset.prefix || '') +
			value.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) +
			(el.dataset.suffix || '')
		);
	};

	const countUp = () => {
		document.querySelectorAll('[data-count]').forEach((el) => {
			const target = Number(el.dataset.count);
			const start = performance.now();
			const duration = 1300;
			const tick = (now) => {
				const t = Math.min(1, (now - start) / duration);
				const eased = 1 - Math.pow(1 - t, 4);
				el.textContent = format(target * eased, el);
				if (t < 1) requestAnimationFrame(tick);
			};
			el.textContent = format(0, el);
			requestAnimationFrame(tick);
		});
	};

	if (reduce) {
		app.classList.add('is-ready');
	} else {
		window.setTimeout(() => {
			app.classList.add('is-ready');
			countUp();
		}, 850);
	}

	/* ---------- Card glow follows the pointer ---------- */
	if (!reduce) {
		document.querySelectorAll('.card').forEach((card) =>
			card.addEventListener('pointermove', (e) => {
				const r = card.getBoundingClientRect();
				card.style.setProperty('--mx', `${e.clientX - r.left}px`);
				card.style.setProperty('--my', `${e.clientY - r.top}px`);
			})
		);
	}

	/* ---------- Sidebar: collapse on desktop, drawer on smaller screens ---------- */
	const collapseBtn = document.querySelector('[data-collapse]');
	const drawerBtn = document.querySelector('[data-drawer-toggle]');
	const closeBtn = document.querySelector('[data-drawer-close]');
	const scrim = document.querySelector('[data-scrim]');
	const sidebar = document.querySelector('[data-sidebar]');
	const drawerQuery = window.matchMedia('(max-width: 1024px)');

	collapseBtn.addEventListener('click', () => {
		const collapsed = app.classList.toggle('is-collapsed');
		collapseBtn.setAttribute('aria-expanded', String(!collapsed));
		collapseBtn.querySelector('.sr-only').textContent = collapsed ? 'Expand sidebar' : 'Collapse sidebar';
	});

	const setDrawer = (open, focusBack = true) => {
		app.classList.toggle('is-drawer', open);
		drawerBtn.setAttribute('aria-expanded', String(open));
		scrim.hidden = !open;
		if (open) {
			window.setTimeout(() => sidebar.querySelector('.side-nav a').focus(), 60);
		} else if (focusBack && drawerQuery.matches) {
			drawerBtn.focus();
		}
	};

	drawerBtn.addEventListener('click', () => setDrawer(!app.classList.contains('is-drawer')));
	closeBtn.addEventListener('click', () => setDrawer(false));
	scrim.addEventListener('click', () => setDrawer(false));
	sidebar.addEventListener('click', (e) => {
		if (e.target.closest('a') && app.classList.contains('is-drawer')) setDrawer(false, false);
	});
	drawerQuery.addEventListener('change', () => app.classList.contains('is-drawer') && setDrawer(false, false));

	// Keep keyboard focus inside the open drawer.
	sidebar.addEventListener('keydown', (e) => {
		if (e.key !== 'Tab' || !app.classList.contains('is-drawer')) return;
		const focusable = [...sidebar.querySelectorAll('a, button')].filter((el) => el.offsetParent !== null);
		const first = focusable[0];
		const last = focusable[focusable.length - 1];
		if (e.shiftKey && document.activeElement === first) {
			e.preventDefault();
			last.focus();
		} else if (!e.shiftKey && document.activeElement === last) {
			e.preventDefault();
			first.focus();
		}
	});

	/* ---------- Notifications popover ---------- */
	const popBtn = document.querySelector('[data-pop-toggle]');
	const pop = document.querySelector('[data-popover]');
	const setPop = (open) => {
		pop.hidden = !open;
		popBtn.setAttribute('aria-expanded', String(open));
	};
	popBtn.addEventListener('click', (e) => {
		e.stopPropagation();
		setPop(pop.hidden);
	});
	document.addEventListener('click', (e) => {
		if (!pop.hidden && !pop.contains(e.target)) setPop(false);
	});
	document.querySelector('[data-mark-read]').addEventListener('click', () => {
		pop.querySelectorAll('.unread').forEach((li) => li.classList.remove('unread'));
		document.querySelector('[data-badge]').classList.add('is-cleared');
		document.querySelector('[data-unread-label]').textContent = 'none unread';
		say('All notifications marked as read');
	});

	/* ---------- Escape closes whatever is open ---------- */
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			if (!pop.hidden) {
				setPop(false);
				popBtn.focus();
			} else if (app.classList.contains('is-drawer')) {
				setDrawer(false);
			}
		}
		// "/" jumps to search, like most web apps.
		const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName);
		if (e.key === '/' && !typing) {
			e.preventDefault();
			document.getElementById('q').focus();
		}
	});

	document.querySelector('[data-search]').addEventListener('submit', (e) => {
		e.preventDefault();
		const q = document.getElementById('q').value.trim();
		if (q) say(`Search is not connected in this concept. You searched for ${q}.`);
	});

	/* ---------- Period switch (visual only) ---------- */
	const periodBtns = document.querySelectorAll('.seg button');
	periodBtns.forEach((btn) =>
		btn.addEventListener('click', () => periodBtns.forEach((b) => b.setAttribute('aria-pressed', String(b === btn))))
	);

	/* ---------- Cash-flow line chart: crosshair and tooltip ---------- */
	const chart = document.querySelector('[data-line-chart]');
	if (chart) {
		const plot = chart.querySelector('.plot');
		const months = chart.dataset.months.split(',');
		const rev = chart.dataset.rev.split(',').map(Number);
		const exp = chart.dataset.exp.split(',').map(Number);
		const max = Number(chart.dataset.max);
		const guide = chart.querySelector('[data-guide]');
		const tip = chart.querySelector('[data-tip]');
		const last = months.length - 1;
		const money = (k) => `$${k.toFixed(1)}k`;
		let index = last;

		const show = (i) => {
			index = Math.max(0, Math.min(last, i));
			const x = (index / last) * 100;
			plot.style.setProperty('--gx', `${x}%`);
			guide.style.setProperty('--ry', `${100 - (rev[index] / max) * 100}%`);
			guide.style.setProperty('--ey', `${100 - (exp[index] / max) * 100}%`);
			tip.classList.toggle('flip', x > 60);
			tip.querySelector('[data-tip-month]').textContent = `${months[index]} 2026`;
			tip.querySelector('[data-tip-rev]').textContent = money(rev[index]);
			tip.querySelector('[data-tip-exp]').textContent = money(exp[index]);
			tip.querySelector('[data-tip-net]').textContent = money(rev[index] - exp[index]);
			chart.classList.add('is-active');
		};
		const hide = () => chart.classList.remove('is-active');

		plot.addEventListener('pointermove', (e) => {
			const r = plot.getBoundingClientRect();
			show(Math.round(((e.clientX - r.left) / r.width) * last));
		});
		plot.addEventListener('pointerleave', hide);
		chart.addEventListener('focus', () => show(index));
		chart.addEventListener('blur', hide);
		chart.addEventListener('keydown', (e) => {
			if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
				e.preventDefault();
				show(index + (e.key === 'ArrowRight' ? 1 : -1));
				say(`${months[index]}: revenue ${money(rev[index])}, expenses ${money(exp[index])}`);
			}
		});

		document.querySelectorAll('[data-series-toggle]').forEach((btn) =>
			btn.addEventListener('click', () => {
				const on = btn.getAttribute('aria-pressed') !== 'true';
				btn.setAttribute('aria-pressed', String(on));
				chart.classList.toggle(`hide-${btn.dataset.seriesToggle}`, !on);
			})
		);
	}

	/* ---------- Donut: hover a slice or legend row ---------- */
	const donut = document.querySelector('[data-donut]');
	if (donut) {
		const label = donut.querySelector('[data-donut-label]');
		const value = donut.querySelector('[data-donut-value]');
		const arcs = donut.querySelectorAll('[data-seg]');
		const rows = document.querySelectorAll('[data-seg-key]');
		const pick = (i) => {
			donut.classList.toggle('has-focus', i !== null);
			arcs.forEach((a) => a.classList.toggle('is-on', a.dataset.seg === String(i)));
			rows.forEach((r) => r.classList.toggle('is-on', r.dataset.segKey === String(i)));
			if (i === null) {
				label.textContent = 'Total spent';
				value.textContent = '$43.2k';
			} else {
				const arc = arcs[i];
				label.textContent = rows[i].querySelector('span').textContent;
				value.textContent = `${arc.style.getPropertyValue('--p').trim()}%`;
			}
		};
		arcs.forEach((a) => {
			a.addEventListener('pointerenter', () => pick(Number(a.dataset.seg)));
			a.addEventListener('pointerleave', () => pick(null));
		});
		rows.forEach((r) => {
			r.addEventListener('pointerenter', () => pick(Number(r.dataset.segKey)));
			r.addEventListener('pointerleave', () => pick(null));
		});
	}

	/* ---------- Checklist ---------- */
	const tasks = document.querySelector('[data-tasks]');
	if (tasks) {
		const boxes = tasks.querySelectorAll('input[type="checkbox"]');
		const count = document.querySelector('[data-done-count]');
		const meter = document.querySelector('[data-task-meter]');
		const update = () => {
			const done = [...boxes].filter((b) => b.checked).length;
			count.textContent = done;
			meter.style.setProperty('--p', `${(done / boxes.length) * 100}%`);
		};
		boxes.forEach((b) => b.addEventListener('change', update));
		update();
	}
})();
