# Conventions

## Design (approved 2026-11-26): Bento + neobrutalism
- **Palette** (theme.json): paper `#fffbf2`, ink `#121212`, cobalt `#3a3af5` (white text), and light tile colours sun, coral, mint, lilac, sky, lime (ink text).
- **Tiles**: Group → Styles → *Tile* = 3px ink border, `radius(base)`, hard offset shadow. Give a tile a palette background and the roles inside re-theme automatically (`core/_surfaces.scss`).
- **Shadows**: `shadow(hard-sm | hard | hard-lg)`. The colour follows `--surface-shadow` (sun on ink surfaces).
- **Type**: Bricolage Grotesque (headings, 800), Instrument Sans (body), JetBrains Mono (labels, dates, chips). Self-hosted in `assets/fonts` (`npm run assets`).
- **Vectors**: logo `assets/brand/logo.svg` (drawn with strokes, no font) is rendered by the `dawood/logo` block. Illustrations are in `assets/illustrations`. Tech logos come from Simple Icons (CC0) in `assets/icons/tech`.
- **Blocks**: `dawood/logo`, `dawood/tech-stack`, `dawood/experience`, `dawood/project-meta`, `dawood/hero`. **Patterns**: `dawood/home` (bento), `dawood/about`, `dawood/featured-projects`.
- **Performance rules**: built CSS is inlined in `<head>` (`inc/assets.php`, falls back to a link above 60 KB). GSAP is a separate chunk loaded at idle (`main.js`) and never downloaded with reduced motion. Never animate above-the-fold content (it holds the LCP).
- **Accessibility rules**: one stretched link per card (the title), decorative images `alt=""`, visible focus (ink outline + sun halo), `aria-current` on the header links (`inc/setup.php`). Check contrast before adding a new tile colour.

## Design tokens
`theme.json` is the **single source** for spacing, font sizes, colours, radius, speed and line height. SCSS never repeats the values. It reads the CSS variables WordPress generates, through the helpers in `ui-dev/scss/abstracts/_tokens.scss`:

| Helper | Example | Output |
| --- | --- | --- |
| `space($step)` | `space(40)` | `var(--wp--preset--spacing--40)` |
| `fs($size)` | `fs(2xl)` | `var(--wp--preset--font-size--2-xl)` |
| `color($name)` | `color(accent)` | `var(--wp--preset--color--accent)` |
| `radius($name)` | `radius(lg)` | `var(--wp--custom--radius--lg)` |
| `speed()`, `lh()`, `font()`, `shadow()` | `speed(fast)` | `var(--wp--custom--speed--fast)` |

- Spacing scale (Nomads): `4 8 10 14 16 20 24 32 40 56 64 80 100 120 160 200 240`. Steps from 56 up are fluid (`clamp`).
- Font sizes: `xs sm base md lg xl 2xl 3xl 4xl 5xl`. Sizes from `md` up are fluid.
- Breakpoints: `@include up(md)` / `@include down(md)`, with `sm 576`, `md 782`, `lg 1024`, `xl 1280`, `xxl 1440`.
- An unknown token fails the build with a clear error, by design.

To change a value, edit `theme.json`. The editor, the front end and the SCSS all follow.

### Semantic tokens (prefer these in components), adopted from LLF
| Kind | Use | Source |
| --- | --- | --- |
| Type roles | `@include type(display \| title-lg \| title-md \| title-sm \| title-xs \| lead \| body \| label \| caption)`: size + line height + tracking + weight + family | `theme.json` `custom.type` (sizes); `abstracts/_mixins.scss` (character) |
| Fluid spacing | `space(gap)`, `space(section-sm \| section-md \| section-lg)`; also selectable in the editor's spacing controls | `theme.json` `spacingSizes` (LLF fluid formula, 480→1200px viewport, rem + vw so it respects zoom) |
| Colour roles | `role(bg \| fg \| muted \| border \| accent \| accent-fg \| card)` | `core/_surfaces.scss` |
| Surfaces | Group → Styles → Surface: Subtle / Inverse / Accent re-themes every role inside the section | `inc/setup.php` + `core/_surfaces.scss` |
| Derived colours | `fade(role(accent), 0.45)`, `shift(color(accent), 0.18)` → OKLCH relative colours | `abstracts/_tokens.scss` |

Rule: components use `role()`, never `color()`. Only `core/_surfaces.scss` maps palette → roles.

### Modern CSS in use
- **Container queries** for reusable blocks and cards: `@include container(name)` on the block, `@include cq(md, name) { … }` inside it, `cqi` units for sizes. Viewport `up()`/`down()` only for page-level parts (header, navigation).
- **Logical properties**: `margin-block`, `padding-inline`, `inline-size`, `inset-block-start`, `border-block-end` (RTL-ready).
- **Intrinsic grid**: `@include auto-grid(18rem)`, or the core Grid layout with a minimum column width.
- **`:has()`**, **`clamp()`**, **OKLCH relative colours**.
- **Not yet: cascade layers.** WordPress core and global styles are unlayered, and unlayered CSS beats any layer, so our overrides would lose.

## Class naming (Nomads rule)
- Scope styles to the module and use **short child classes**: `.hero { .title {} .actions {} }` with `class="title"`.
- **No BEM** `__` or `--` in our own markup. State and modifiers are separate classes: `.hero.has-media`.
- Keep WordPress classes as they are (`wp-block-*`, `is-style-*`, `alignwide`, `wp-element-button`).
- When renaming a class, update the PHP/HTML, SCSS and JS together.

## SCSS layout
```
ui-dev/scss/
  abstracts/   tokens, breakpoints, mixins (no CSS output). Import with @use 'abstracts' as *;
  core/        reset, fonts, global, utilities, core-block tweaks, block-style CSS
  parts/       header, footer
  _blocks.scss one @use per custom block (styles live in blocks/<name>/style.scss)
  main.scss    front end + editor
  editor.scss  editor-only
```
Use Sass modules (`@use`), not `@import`.

## JavaScript (LLF/RSG structure)
```
ui-dev/scripts/
  main.js                    entry: imports SCSS, starts media state + UI scripts
  siteVars.js                shared runtime state (breakpoints mirror the SCSS)
  core/animations/           GSAP animation system (docs/animations.md)
  third-party-components/    gsap-imports.js: the only place GSAP is imported
  ui-scripts/runUiScripts.js one import + one call per UI script
  utility-scripts/           domHelpers ($q, $qall, debounce), mediaState (html classes)
```
Import with the aliases `@@js/…`, `@@uiDev/…`, `@@blocks/…`, `@@nm/…` (vite.config.mjs and jsconfig.json).

## Layout
No Bootstrap. Use core **Group / Row / Stack / Grid / Columns** blocks and the `contentSize` (760px) and `wideSize` (1280px) widths. Templates follow the pattern: `main` uses the default layout, and content wrappers use the **constrained** layout so `alignwide` and `alignfull` work.

## Adding a custom block
1. `blocks/<name>/block.json`: `"name": "dawood/<name>"`, `"category": "dawood"`, `"acf": { "mode": "preview", "renderTemplate": "render.php" }`.
2. `blocks/<name>/render.php`: read fields with `get_field()`, escape everything, wrap the output in `get_block_wrapper_attributes()`, and show `dawood_block_placeholder()` in the editor when it's empty.
3. `blocks/<name>/style.scss`, plus one line in `ui-dev/scss/_blocks.scss`.
4. Field group: create it in the admin with the location **Block is equal to dawood/<name>**, and the JSON is saved to `dawood-data/acf-json/`. Or write the JSON by hand, using `group_dawood_block_<name>.json` and field keys `field_dawood_<name>_<field>`.

Blocks register themselves (`inc/blocks.php` globs `blocks/*/block.json`). Prefer core blocks and Query Loop when they can do the job.

## Content model (dawood-data)
| Type | Notes |
| --- | --- |
| `project` (public, archive at `/work/`) | Title, content (case study), excerpt (card summary), featured image, fields: live URL, client, built at, role, year, stack, challenge, gallery, featured |
| `platform` taxonomy | WordPress / Shopify / HubSpot / Webflow / Squarespace / Custom |
| `experience` (not public) | Title = job title, content = bullet points, fields: company, URL, location, work mode, type, start/end dates, current, verified (internal) |
| Options: Site settings | Email, phone, location, LinkedIn, GitHub, CV PDFs (professional and academic), headline stats |

Experience dates must match the experience letters (see CONTENT.md §3).

## Plugins
Free only. Add them through `source/composer.json` (`wpackagist-plugin/<slug>`), never by uploading. Don't add Elementor, page builders or paid add-ons.
