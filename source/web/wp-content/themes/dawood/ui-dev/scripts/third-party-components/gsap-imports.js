/**
 * The single place GSAP is imported and its plugins registered.
 * Everything else imports from '@@js/third-party-components/gsap-imports'.
 *
 * GSAP and all its plugins are free (including commercial use) since 3.13.
 * Add a plugin here only when a tween needs it, to keep the bundle small.
 * ScrollSmoother is deliberately not used: native scrolling is faster and more accessible.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';

gsap.registerPlugin(ScrollTrigger, SplitText);

export { gsap, ScrollTrigger, SplitText };
