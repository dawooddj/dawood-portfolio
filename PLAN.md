# Plan: Dawood Mehmood Personal Website (CV + Portfolio)

Status: **planning only. Nothing has been built yet.** All the content is in [CONTENT.md](CONTENT.md).

---

## 1. What the site must do
It has two audiences, so it does two jobs:
1. **Get hired**, by recruiters and agency clients looking for a WordPress or web engineer. They want projects, skills, experience and contact details.
2. **Support Master's applications**, for admissions staff in Europe. They want education, a credible career story and a downloadable academic CV.

One site can serve both with a single CV page that has two download buttons: **Professional CV** and **Academic CV**.

## 2. Proposed sitemap
| Page / section | Contents |
|---|---|
| **Home** (hero) | Photo, name, headline, a one-line value statement, buttons for "View work", "Download CV" and "Contact", and stats (years, sites shipped, countries) |
| **About** | Short story: CS graduate → developer → team lead → planning a Master's |
| **Experience** | Vertical timeline of the 7 roles, with verified titles and dates |
| **Projects** | 6–9 featured case studies (screenshot, role, stack, challenge, live link), filters (WordPress / Shopify / HubSpot / Custom), and an "All work" list |
| **Skills** | Grouped skill tags or cards (see CONTENT.md §5) |
| **Education & Certificates** | BS CS at KFUEIT, coursework highlights, certificates, student leadership |
| **CV / Resume** | An on-page CV and PDF downloads (professional and academic) |
| **Contact** | Email, LinkedIn, WhatsApp (optional), and a contact form |
| Later | Blog or notes (WordPress tips and security write-ups help SEO and show expertise) |

## 3. Choice: how to build it (decision needed)
| Option | Pros | Cons | Best if… |
|---|---|---|---|
| **A. Custom-coded WordPress theme** (ACF + custom Gutenberg blocks) | **The site itself is a portfolio piece.** It proves the exact skills you sell. Easy to add projects later. Ready for a blog | Needs PHP hosting and updates. More work | You mainly want WordPress and agency jobs ⭐ *recommended* |
| B. Static HTML / CSS / JS (or Tailwind) | Fastest load, free hosting, nothing to hack or maintain | Every edit means changing code. Shows less of your WordPress skill | You want it live quickly and cheaply |
| C. React / Next.js | Modern. Shows full-stack and React skills, which helps Master's applications | Heavier, slower to build, and not your main selling point | You want to move away from CMS work towards software engineering |

### ✅ Decided 2026-11-26: custom **block theme (Full Site Editing)**, using Nomads-style SCSS conventions
Changed from the classic/Timber plan on the same day. Nomads' **conventions** are still followed (tokens, the SCSS structure, the class-naming rule, the JSON content model), but all code is written fresh. Nomads is proprietary client code, so nothing is copied from it.

| Layer | Choice |
|---|---|
| Theme `dawood` | A **block theme**: `theme.json` (v3), `templates/*.html`, `parts/header.html` and `parts/footer.html`, and `patterns/*.php` for ready-made sections. PHP 8.x. **No Timber/Twig** (block themes use HTML templates) |
| Design tokens | **`theme.json` is the single source.** Spacing presets use the Nomads scale (`4, 8, 16, 24, 32, 40, 56, 64, 80, 120, 160, 240`). Font sizes are `xs…5xl`, made fluid with `clamp`. Colour palette, radius, shadow, and the content and wide widths also live here. WordPress outputs them as CSS variables such as `--wp--preset--spacing--40` |
| SCSS | Still Vite + Sass, as in Nomads. `abstracts/` holds helper functions and mixins that **read the theme.json variables** (e.g. `space(40)`, `fs(lg)`, breakpoints) instead of duplicating the values. `core/` holds the reset, fonts, global styles and the core-block style overrides. Each custom block and part gets its own `.scss` file |
| Frontend build | Vite + Sass + ESLint/Prettier: `npm run dev` / `npm run build`. Front-end CSS and editor CSS are built separately |
| Class naming | Nomads rule: short child classes nested in the module, no BEM `__` or `--` (WordPress's own `wp-block-*` classes stay as they are) |
| Bootstrap | **Dropped.** Layout comes from core Group, Row, Stack, Grid and Columns blocks, plus the theme.json layout widths and a few small SCSS helpers. Bootstrap's grid would clash with block layout |
| Core blocks used | Navigation, Site Logo, **Query Loop** (lists Projects and blog posts natively, with no plugin), Post Template, Featured Image, Post Terms, Pagination, Buttons, Image, Group/Grid |
| Custom blocks | **SCF (ACF-style) blocks** registered from `block.json`, rendered with a plain PHP `render.php`. Used only where core blocks fall short (see the list below) |
| Block styles & variations | Custom styles for core blocks (e.g. Button "outline", Group "card", Heading "eyebrow"), plus section style variations defined in theme.json |
| Content model | A must-use plugin `dawood-data` holding the SCF JSON (field groups, post types, taxonomies, options page) and the block registration. This keeps the data in place if the theme ever changes |
| Page builder | **No Elementor.** Only the block editor and the Site Editor |
| Animation | Small amounts of CSS and vanilla JS. GSAP or Splide only if the design needs them |

**Working rule for a block theme + Git:** once a template is edited in the Site Editor, WordPress saves it to the database, not to the file. After any visual edit, export it back to the theme files with the free **Create Block Theme** plugin (local only) and commit. On the live site, template editing is locked so the files stay the source of truth.

**Content types**
- `project` custom post type (the portfolio), with taxonomies `platform` (WordPress / Shopify / HubSpot / Custom) and `project-type`. Fields: live URL, client, role, stack, challenge, screenshots, featured flag.
- `experience` custom post type, or a repeater on an options page. Fields: company, title, dates, location, remote flag, bullet points, verified flag.
- Blog: the built-in `post`.
- Options page: contact details, social links, CV PDF uploads (professional and academic), and the stats.

**Templates (HTML):** `front-page`, `page`, `single` (blog post), `single-project`, `archive-project`, `home` (blog index), `archive`, `search`, `404`. **Parts:** header, footer.

**Custom SCF blocks (first set):** Hero · Stats · Experience timeline · Project meta (role, stack, live link, on the single project page) · Skills · Education & certificates · CV download (reads the options page) · Contact details. The project grid and blog listing use **core Query Loop** with our block styles. "Media + text" and "rich text" use core blocks, so no custom blocks are needed for them.

**Patterns:** home sections (Hero, About, Featured work, Timeline, Skills, CTA) built from core and custom blocks, so a page can be assembled by inserting patterns.

**Plugins: free only (decided 2026-11-26). Nothing paid or licensed is taken from Nomads.**

| Need | Free plugin / library |
|---|---|
| Custom fields, blocks, repeaters, options page | **Secure Custom Fields** (WordPress.org; free and includes the ACF Pro features; same `acf_*` API). The free ACF plugin can't make blocks |
| Twig templating | Timber 2 (open-source Composer library) |
| Contact form | Contact Form 7 or Fluent Forms (free) |
| SEO | Yoast SEO (free) or Rank Math (free) |
| Duplicate pages/posts | Yoast Duplicate Post (free) |
| Moving the database to the live site | WP Migrate Lite (free) |
| Caching | LiteSpeed Cache (free; works on Hostinger) |
| Icons | Inline SVG, or Font Awesome **Free** / Lucide. Nomads uses a paid Font Awesome Pro kit, so we don't use it |
| Scroll animation | **GSAP 3.15 + ScrollTrigger + SplitText** (free). Added 2026-11-26 as an LLF-style animation system: see docs/animations.md |
| Sliders (only if needed) | Splide (free) |

**Not used** (from Nomads; paid or not needed): ACF Pro, Yoast Premium, WP Migrate Pro, SearchWP, Relevanssi, FileBird, Ninja Forms and its add-ons, WPBakery (js_composer), WPO365 and its add-ons, Post SMTP, Disable Gutenberg, TinyMCE Advanced, flipbook, the iCIMS import, the RSG tracking and cookie plugins, and the Font Awesome Pro kit.

**Repo layout (Nomads-style)**
```
Dawood web portfolio/                 ← the Git repo root (pushed later)
  package.json                        root scripts: local:dev, packages:build
  source/composer.json                free plugins via wpackagist (SCF, CF7, Yoast…)
  source/web/                         WordPress core (git-ignored)
    wp-content/themes/dawood/
      theme.json  style.css  functions.php
      templates/  parts/  patterns/  styles/ (style variations)
      blocks/<name>/  block.json  render.php  style.scss
      ui-dev/ (scss, scripts)  →  ui/ (built by Vite)
      inc/ (setup, enqueue, block styles)
    wp-content/mu-plugins/dawood-data/
      acf-json/ (field groups, post types, taxonomies, options)   src/
  docs/                               README, local setup, conventions
```
**✅ Local (decided):** the code lives **in this folder**, and Laragon serves it through a folder link (junction) `C:\laragon\www\dawood` → `source\web`, so the site runs at **http://dawood.test**. The database lives in Laragon's MySQL. `.gitignore` excludes WordPress core, uploads, `node_modules`, `vendor` and the built files, so only our own code goes to Git.

## 4. Design direction (decide later)
- **Clean and professional:** a light theme, one accent colour and plenty of white space. Safest for recruiters and universities.
- **Developer and dark:** a dark theme with code-style touches and subtle animation. Stands out to agencies.
- Either way: works well on phones, fast (good Core Web Vitals scores), accessible, and with a light/dark toggle.

## 5. Domain & hosting
- **Decided (2026-11-28): https://dawoodmehmood.site** is the live domain (registered on Hostinger; replaces the earlier dawooddev.com choice). **Launched 2026-11-28**; status and redeploy steps: docs/launch.md.
- Hostinger is connected to this workspace, so domain, DNS, hosting and deploys can all be handled there once you decide.

## 6. Fix these before publishing
The website, CV and experience letters must match. Universities and visa officers compare them.
1. **Experience dates and titles:** BrandJaws, CMUNerds (Team Lead/PM or Managing Director?), OOP Technologies and DevDimension conflict between the CV and the letters (CONTENT.md §3).
2. **The DevDimension date** "24/07/2025 – 01/08/2025" is probably a typo. What are the real dates?
3. **The headline numbers:** 4+ years, and is it 150+ or 100+ websites?
4. **Which client sites to name:** check each one is live and not under an NDA.
5. **Fix the CV PDF first:** remove the home address, correct the dates, fix the typos ("Desiging", "Wordpress"), and group the skills.
6. **Phone number:** show it publicly, or email and LinkedIn only?

## 7. Build phases (when you're ready)
| Phase | Work | Output |
|---|---|---|
| 0. Decide | Answer §3, §4, §5 and §6 | Locked decisions |
| 1. Content | Final bio, choose featured projects, take screenshots, write 2–3 lines per project, export the corrected CV PDFs | A complete content pack |
| 2. Design | Wireframe, colours, fonts, a Figma mock-up (optional; Figma is connected) | Approved look |
| 3. Build | Theme or site, all sections, contact form, CV downloads | Working site on localhost (Laragon is installed) |
| 4. Polish | SEO meta tags, Open Graph image, schema (Person), favicon, image optimisation, accessibility check, Lighthouse 90+ | Production-ready |
| 5. Launch ✅ (2026-11-28) | Domain, SSL, deploy, Google Search Console, add the link to the CV and LinkedIn | Live site |

## 8. Questions for you
1. ~~Main goal~~ **Decided: both.**
2. ~~Build approach~~ **Decided: custom WordPress block theme, using Nomads-style SCSS conventions; no Bootstrap; local in this folder, served by Laragon at dawood.test (§3).**
3. Style: **clean/light** or **developer/dark**? (Deciding later.)
3b. ~~Custom-fields plugin~~ **Decided: free only, using Secure Custom Fields.**
4. ~~Domain~~ **Decided: dawoodmehmood.site.**
5. The conflicts in §6: which dates and titles are correct?
