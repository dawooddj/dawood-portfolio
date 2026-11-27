# Dawood Mehmood: personal website

A CV and portfolio site built as a custom **WordPress block theme**, following the conventions of the Nomads Foods project (Vite + SCSS tokens, a separate data mu-plugin, short class names). It uses **free plugins only**.

- Plan and decisions: [PLAN.md](PLAN.md)
- Site content (public-safe): [CONTENT.md](CONTENT.md)
- Local setup: [docs/local-development.md](docs/local-development.md)
- Code conventions: [docs/conventions.md](docs/conventions.md)

## Quick start

```sh
composer install -d source        # free plugins + WP-CLI
npm run packages:install          # theme build tools
npm run packages:build            # build CSS/JS into the theme's ui/
bash scripts/install-local.sh     # with Laragon running: DB, WordPress, theme, plugins
npm run local:dev                 # Vite dev server + live reload
```

The site runs at **http://dawood.test**: Laragon serves `source/web` through the junction `C:\laragon\www\dawood`.

## Repository map

| Path | Responsibility |
| --- | --- |
| `source/web/wp-content/themes/dawood` | Block theme: `theme.json` (tokens), `templates/`, `parts/`, `patterns/`, `blocks/` (custom SCF blocks), `ui-dev/` (SCSS/JS source), `ui/` (built, git-ignored) |
| `source/web/wp-content/mu-plugins/dawood-data` | Content model: Projects and Experience post types, the Platform taxonomy, the Site settings options page, SCF field groups in `acf-json/` |
| `source/web/wp-content/mu-plugins/00-dawood-loader.php` | Loads Secure Custom Fields and dawood-data (mu-plugin folders aren't auto-loaded) |
| `source/composer.json` | Free plugins from wpackagist, plus WP-CLI |
| `package.json` | Repo-level scripts that call into the theme |
| `scripts/install-local.sh` | One-time local install |

## Plugins (all free)

| Plugin | Purpose |
| --- | --- |
| Secure Custom Fields (mu-plugin) | Fields, custom blocks, repeaters, options page |
| Contact Form 7 | Contact form |
| Yoast SEO | SEO metadata, sitemap |
| Yoast Duplicate Post | Clone pages and projects |
| WP Migrate Lite | Push and pull the database between local and live |
| Create Block Theme (dev only) | Export Site Editor changes back to theme files |
