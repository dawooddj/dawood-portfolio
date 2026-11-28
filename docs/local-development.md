# Local development

## Requirements
- Laragon with **PHP 8.4** and **MySQL** (Apache), auto virtual hosts on.
- Node 22 (see `.nvmrc`) and Composer 2.

## First-time setup
1. `composer install -d source` installs the free plugins into `source/web/wp-content` and WP-CLI into `source/vendor`.
2. `npm run packages:install` then `npm run packages:build`.
3. Start Laragon (**Start All**). The junction `C:\laragon\www\dawood` → `source\web` gives you **http://dawood.test**. If the host doesn't resolve, use Laragon → Menu → Apache → Reload, or restart Laragon.
4. `bash scripts/install-local.sh` creates the `dawood` database, installs WordPress, activates the theme and plugins, sets permalinks, creates the Home, Blog and Contact pages, and prints the admin login.

`source/web/wp-config.php` is git-ignored. It points to `root@127.0.0.1` with no password, and the database is `dawood`.

## Daily work
| Command (repo root) | What it does |
| --- | --- |
| `npm run local:dev` | Builds once (so editor styles exist), then runs the Vite dev server on `localhost:5173`. SCSS and JS hot-reload. PHP, HTML templates and theme.json changes trigger a full reload |
| `npm run packages:build` | Production build into `themes/dawood/ui/` |
| `npm run lint` / `npm run format` | ESLint / Prettier |

While the dev server runs, `ui/hot` exists and `inc/assets.php` loads the assets from Vite. Stop the server (Ctrl+C) and the file is removed, so the built files are used again. The block editor always uses the **built** CSS, so run a build after big SCSS changes if you're working in the editor.

WP-CLI: `php source/vendor/wp-cli/wp-cli/php/boot-fs.php --path=source/web <command>`

## Site Editor → files (important with a block theme)
Edits made in **Appearance → Editor** are saved to the database, not to `templates/` and `parts/`. After a visual edit:
1. Go to Appearance → Create Block Theme → **Save changes to theme**. This writes the change to the theme files.
2. Review the diff and commit.
3. Optionally, clear the customised version in the Site Editor (Templates → ⋮ → Reset) so the files are in charge again.

## SCF field groups
Field groups live in `mu-plugins/dawood-data/acf-json/`. Edit them in **Custom Fields → Field Groups** locally, and SCF rewrites the JSON. Commit the JSON. On a fresh database, the groups load from JSON automatically. "Sync" only appears when the database copy differs.

## Git (later)
`.gitignore` tracks only our code: the theme, the dawood-data mu-plugin and the loader, plus the root config. WordPress core, third-party plugins, uploads, `vendor/`, `node_modules/` and `ui/` stay out. Run `git init` in the repo root when you're ready.

## Seed content (local)
Fills the local site with the experience timeline, 6 **placeholder** projects (meta `_dawood_placeholder = 1`), 5 blog posts, pages (Home, About, Blog, Contact), the contact form and the Yoast SEO settings. Cover images are drawn with PHP GD, so nothing is downloaded. It's safe to run again, as it updates in place.

```bash
cd source
MSYS_NO_PATHCONV=1 php vendor/wp-cli/wp-cli/php/boot-fs.php --path=web eval-file ../scripts/seed-content.php
```

Content lives in `scripts/seed/content.php` (experience, projects) and `scripts/seed/posts.php` (articles).

> Git Bash rewrites arguments that look like paths (`/%postname%/` became `/C:/Program Files/Git/%postname%/`). Always set `MSYS_NO_PATHCONV=1` for WP-CLI commands with slashes.

## Performance notes
- Locally, each WordPress request takes about 3 s, because Laragon's PHP has **OPcache off** and Apache has **no gzip** (`mod_deflate` isn't loaded). Neither is a theme problem. In `C:\laragon\bin\php\php-8.4.*\php.ini`, un-comment `zend_extension=opcache` and `opcache.enable=1`, then restart Laragon.
- Lighthouse locally: accessibility 100 and SEO 100 on every page. Best practices is 79 only because of plain `http://`; it's 100 on HTTPS. Performance is 90–97 (mobile, simulated) with production-like gzip.

## Quality checks
Run them from the theme folder (`source/web/wp-content/themes/dawood`):

| Command | What it checks |
| --- | --- |
| `npm run lint` | ESLint (JS) + Stylelint (SCSS). Intentional exceptions carry a `stylelint-disable-line … -- reason` comment |
| `npm run audit` | Lighthouse on every page type (`scripts/audit.mjs`). Fails if accessibility or SEO drop below 100, or a best-practices check fails (HTTPS checks are ignored on `http://` locally) |
| `npm run test` | lint, then build, then audit. Run it before every push |

Options: `AUDIT_URL=https://dawoodmehmood.site npm run audit` checks the live site; `AUDIT_PERF=90` also enforces a performance minimum (only meaningful on production hosting).

OPcache was enabled on 2026-11-27 in `C:\laragon\bin\php\php-8.4.18-Win32-vs17-x64\php.ini` (backup: `php.ini.bak-before-opcache`).
