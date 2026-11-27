/**
 * Tween registry. A tween is `(targets, options) => gsap tween/timeline`. It sets its own
 * start state and returns the animation. Types decide when it plays.
 * To add one: create the file, export it here, and use it as data-animation-tween="name"
 * or class anim-{kebab-name}.
 */
export { default as fadeUp } from './fadeUp';
export { default as fadeIn } from './fadeIn';
export { default as fadeInLeft } from './fadeInLeft';
export { default as fadeInRight } from './fadeInRight';
export { default as clipReveal } from './clipReveal';
export { default as splitText } from './splitText';
