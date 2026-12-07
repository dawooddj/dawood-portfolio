# Animations (GSAP)

The scroll-animation system follows the LLF/RSG pattern: animation **containers** and **items** in the markup, **types** that decide what triggers the animation, and **tweens** that decide how it moves. GSAP, ScrollTrigger and SplitText are free (including for commercial use).

Code: `themes/dawood/ui-dev/scripts/core/animations/`

```
core/animations/
  initialiseAnimations.js   finds containers, picks type + tween, parallax, fail-safe flag
  animationHelpers.js       defaults, data-gsap-* parsing, responsive start, clean-up
  markup.js                 reads type/tween from data attributes or anim-* classes
  types/                    individual · group · stagger · batch
  tweens/                   fadeUp · fadeIn · fadeInLeft · fadeInRight · clipReveal · splitText
third-party-components/gsap-imports.js   the only place GSAP is imported and its plugins registered
```

## Markup API

| What | Data attribute (PHP templates) | Class (editor: Advanced → Additional CSS class) |
| --- | --- | --- |
| Container | | `js-animate` |
| Independent nested container | | `js-animate-reset` |
| Item | | `js-animate-item` |
| Type | `data-animation-type="group"` | `anim-group` |
| Tween | `data-animation-tween="splitText"` | `anim-split-text` |
| Use direct children as items | | `anim-children` |
| Options | `data-gsap-duration="1.2"`, `data-gsap-start="top 70%"`, `data-gsap-start-ss="top 95%"`, `data-gsap-stagger="0.2"`, `data-gsap-y="60"`, `data-gsap-delay="0.3"`, `data-gsap-play-reverse="true"`, `data-gsap-markers-visible="true"` | |
| Parallax | `data-gsap-speed="0.2"` | `js-parallax` |

Items are chosen in this order: `.js-animate-item` inside the container, then the direct children (with `anim-children`), then the container itself.

**Types**
- `individual` (default): each item triggers itself. Items can override the tween and options.
- `group`: the container triggers one timeline. Items play in order, `stagger` seconds apart, each with its own tween. Used by the Hero.
- `stagger`: the container triggers one tween over all items.
- `batch`: items that enter together animate together. Best for card grids. Plays once.

**Tweens:** `fadeUp` (default), `fadeIn`, `fadeInLeft`, `fadeInRight`, `clipReveal` (images), `splitText` (headings: lines slide up behind a mask, then the text is restored to plain text).

## Examples

```php
<!-- PHP block template (Hero) -->
<section class="hero js-animate" data-animation-type="group">
	<h1 class="title js-animate-item" data-animation-tween="splitText">…</h1>
	<p class="intro js-animate-item">…</p>
	<figure class="media js-animate-item" data-animation-tween="clipReveal">…</figure>
</section>
```

```html
<!-- Block markup (templates/patterns): only classes are possible on core blocks -->
<!-- wp:post-template {"className":"js-animate anim-batch anim-children", …} -->
<!-- wp:heading {"className":"js-animate-item anim-split-text"} -->
```

In the editor: select a block → Advanced → Additional CSS class(es) → `js-animate anim-fade-up`.

## Safety rules (built in)
- **Reduced motion:** visitors who ask for less motion see no scroll animations, only the content.
- **No flash:** items are hidden by CSS before the JS runs (`core/_animations.scss`), but only when `html.js` is set by the inline head script.
- **Fail-safe:** if the script hasn't added `html.anim-ready` within 4 s (blocked, slow or broken), `html.anim-off` shows everything. Errors during set-up also add `anim-off`.
- **Editor:** nothing is hidden inside the block editor.
- **Responsive starts:** `start` on screens from 782px wide, `startSs` below that. Animations rebuild when the size category changes.
- **Clean-up:** transforms are cleared after an animation (unless `play-reverse` is on), so CSS hover effects keep working.

## Adding a tween
1. Create `tweens/myTween.js` exporting `(targets, options) => gsap.fromTo(…)`. Use `autoAlpha` so it reveals CSS-hidden items, and spread `...cleanUp(options)`.
2. Export it in `tweens/index.js`.
3. Use it as `data-animation-tween="myTween"` or class `anim-my-tween`.

Keep the motion subtle: fast loading and calm motion are part of the portfolio's pitch.

## Interaction effects (`ui-scripts/fx/`)

Started from `runUiScripts.js` (before the scroll animations), so they share the idle-loaded chunk and are never downloaded with reduced motion. Each script checks for its own markup and does nothing without it; every section still reads as plain content without JS.

| Effect | Script | Markup / styles |
| --- | --- | --- |
| Statement words fill on scroll | `statement.js` | paragraph `.fx-words` (home) |
| Pinned sideways "Selected work" (≥1024px, mouse) | `hscroll.js` | section `.fx-hscroll`; `.pin-spacer` width fix in `_fx.scss` |
| Project index with floating preview (mouse) | `projectIndex.js` | post template `.fx-index` with a hidden featured image |
| Timeline draws itself | `timeline.js` | `--line` and `.is-reached` in `blocks/experience/style.scss` |
| Skills band, velocity marquee + Pause button | `marquee.js` | `.fx-marquee` with `.marquee-row` lists |
| Magnetic buttons (mouse) | `magnetic.js` | moves `.wp-block-button`, so the link keeps its hover press |
| Smooth scroll, Lenis (mouse/trackpad only) | `smoothScroll.js` | `html.lenis` rules in `_fx.scss` |
| Hero letters thin near the cursor (mouse) | `heroType.js` | splits `.bento .intro h1` on first hover only (after LCP); widths are locked so lines never re-wrap |
| Custom cursor: dot → ring → "View" sticker (mouse) | `cursor.js` | `.fx-cursor` in `_fx.scss`; the system cursor stays visible |
| Page transitions | none (CSS) | cross-document View Transitions in `_fx.scss`, header stays still |
| 3D tilt on card images and the hero avatar (mouse) | `tilt.js` | moves only the image, so the card's hover lift still works |
| 3D project ring on the Work page (≥1024px, mouse, WebGL) | `gallery3d/index.js` → `gallery3d/scene.js` | slot `.fx-gallery` in `templates/archive-project.html`; height reserved in `_fx.scss` (no layout shift). Three.js is a separate chunk (~130 KB gzip) loaded only when the slot nears the viewport. Cards come from the grid below, which stays the accessible list. |
