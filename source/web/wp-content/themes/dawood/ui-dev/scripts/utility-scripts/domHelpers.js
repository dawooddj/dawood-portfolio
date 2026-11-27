export const $q = (selector, scope = document) => scope.querySelector(selector);

export const $qall = (selector, scope = document) => [...scope.querySelectorAll(selector)];

export const debounce = (callback, wait = 100) => {
	let timer;
	return (...args) => {
		clearTimeout(timer);
		timer = setTimeout(() => callback(...args), wait);
	};
};

/** 'split-text' → 'splitText' */
export const camelize = (value) => value.replace(/-([a-z0-9])/g, (_, char) => char.toUpperCase());

/** Data-attribute strings → numbers / booleans where they look like one. */
export const parseValue = (value) => {
	if (value === 'true') return true;
	if (value === 'false') return false;
	if (value !== '' && !Number.isNaN(Number(value))) return Number(value);
	return value;
};
