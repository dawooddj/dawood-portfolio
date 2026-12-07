/**
 * Skills band: each row loops sideways (alternate rows in opposite directions) and
 * speeds up with scroll velocity. A Pause button stops it (WCAG 2.2.2), and it is
 * paused while off screen. Markup: .fx-marquee with .marquee-row lists (patterns/home.php).
 */
import { gsap, ScrollTrigger } from '@@js/third-party-components/gsap-imports';
import { $qall } from '@@js/utility-scripts/domHelpers';

const initMarquee = () => {
	$qall('.fx-marquee').forEach((band) => {
		const rows = $qall('.marquee-row', band);
		if (!rows.length) return;

		band.classList.add('is-running');

		const loops = rows.map((row, index) => {
			// A copy of the chips makes the loop seamless; it is hidden from screen readers.
			[...row.children].forEach((chip) => {
				const copy = chip.cloneNode(true);
				copy.setAttribute('aria-hidden', 'true');
				row.append(copy);
			});

			const leftwards = index % 2 === 0;
			return gsap.fromTo(
				row,
				{ xPercent: leftwards ? 0 : -50 },
				{ xPercent: leftwards ? -50 : 0, duration: 45, ease: 'none', repeat: -1 }
			);
		});

		let paused = false;
		const toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.className = 'marquee-toggle';
		toggle.textContent = 'Pause';
		toggle.addEventListener('click', () => {
			paused = !paused;
			toggle.textContent = paused ? 'Play' : 'Pause';
			toggle.setAttribute('aria-pressed', String(paused));
			loops.forEach((loop) => (paused ? loop.pause() : loop.play()));
		});
		band.append(toggle);

		ScrollTrigger.create({
			trigger: band,
			start: 'top bottom',
			end: 'bottom top',
			onToggle: ({ isActive }) => {
				if (!paused) loops.forEach((loop) => (isActive ? loop.play() : loop.pause()));
			},
			onUpdate: (self) => {
				if (paused) return;
				const boost = Math.min(Math.abs(self.getVelocity()) / 250, 6);
				loops.forEach((loop) => {
					gsap.killTweensOf(loop);
					loop.timeScale(1 + boost);
					gsap.to(loop, { timeScale: 1, duration: 1, ease: 'power2.out' });
				});
			},
		});
	});
};

export default initMarquee;
