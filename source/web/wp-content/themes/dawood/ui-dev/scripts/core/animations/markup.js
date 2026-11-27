/**
 * Reads the animation type and tween from markup: a data attribute, or an `anim-*` class.
 * Classes matter because core blocks in the editor can only get extra CSS classes,
 * not data attributes (Block → Advanced → Additional CSS class(es)).
 */
import * as tweens from '@@js/core/animations/tweens';
import { camelize } from '@@js/utility-scripts/domHelpers';

export const DEFAULT_TYPE = 'individual';
export const DEFAULT_TWEEN = 'fadeUp';

/** Value from data-{dataKey}, or the first `anim-*` class that names a key in `known`. */
export const fromMarkup = (element, dataKey, known) => {
	if (element.dataset[dataKey]) {
		return element.dataset[dataKey];
	}

	const match = [...element.classList]
		.filter((name) => name.startsWith('anim-'))
		.map((name) => camelize(name.slice(5)))
		.find((name) => Object.hasOwn(known, name));

	return match ?? null;
};

export const resolveTween = (element, fallback = DEFAULT_TWEEN) => {
	const name = fromMarkup(element, 'animationTween', tweens) ?? fallback;

	if (!tweens[name]) {
		console.info(`[animations] Unknown tween "${name}", using ${DEFAULT_TWEEN}.`);
		return DEFAULT_TWEEN;
	}

	return name;
};
