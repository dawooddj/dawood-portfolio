# Launch on dawoodmehmood.site

## Status

**Live since 28-11-2026** at <https://dawoodmehmood.site>.

| Item | State |
| --- | --- |
| Hosting | Hostinger Premium Web Hosting, in the client account that also owns the domain (the owner allows the portfolio there) |
| SSL | Lifetime certificate active; HTTP → HTTPS redirect on |
| `www` | 301 to `https://dawoodmehmood.site/` |
| CDN and server cache | On |
| Environment | `WP_ENVIRONMENT_TYPE` = `production`, debug off, own salts (not the local ones) |
| Checked | Home, About, Work, platform tabs, Contact, Blog, sitemap and robots.txt return 200; canonicals and `og:image` use the live domain; no `dawood.test` left |
| Google Search Console | Domain property verified by DNS TXT record (keep it); `sitemap_index.xml` read with status Success; indexing requested for home, About and Work (28-11-2026) |
| Bing Webmaster Tools | Imported from Search Console (verified through it); sitemap submitted; home, About and Work submitted for indexing (28-11-2026) |
| Still to do | LinkedIn, GitHub and FlowCV links, contact form test email |

Hostinger's bot protection answers headless browsers with 403, so `AUDIT_URL=… npm run audit` cannot
score the live site. Check it in a normal browser or with PageSpeed Insights instead.

## 1. How it was deployed

The site uses no hard-coded URLs: links, canonicals, the sitemap and the Person schema all follow
the WordPress Site Address, so the move from `http://dawood.test` is a normal WordPress migration.

1. Build the theme: `cd source/web/wp-content/themes/dawood && npm run build`.
2. Copy `source/web` to a staging folder **outside the user profile** (the Hostinger deploy refuses
   paths under it), leaving out `node_modules`, `ui-dev`, `ui/hot` and `debug.log`.
3. In the staged `wp-config.php`: new salts, `WP_ENVIRONMENT_TYPE` `production`, `WP_DEBUG` and
   `WP_DEBUG_LOG` false. The local file stays as it is.
4. Export the database with the live URL, without touching the local database:

   ```sh
   cd source
   MSYS_NO_PATHCONV=1 php vendor/wp-cli/wp-cli/php/boot-fs.php --path=web \
     search-replace "http://dawood.test" "https://dawoodmehmood.site" --all-tables --export=../dawood.sql
   ```

   The Contact Form 7 sender is `wordpress@dawoodmehmood.site` (it was `admin@dawood.test`).
   The admin password in the dump was replaced with a new random one; it is kept outside the repo.
5. Hostinger: create the website for the domain on the hosting plan, then run a **WordPress site
   import** (`hosting_deploy`, type `wordpress-site`) with the staged folder and the `.sql` dump.
6. Delete the staging folder and dump afterwards (they hold salts and password hashes).

## 2. Redeploying

- Theme or plugin code only: build, then deploy `wp-content/themes/dawood` as a WordPress theme
  (or upload the changed folder). The database is untouched.
- Content changed locally: repeat section 1. A site import overwrites the live database, so make
  any edits on the live site locally first, or they are lost.
- Small content changes without a site import: add a numbered function to
  `inc/migrations.php` (it runs once on the next page load and records its number in the
  `dawood_migration` option), mirror the change in `scripts/seed-content.php`, deploy the theme,
  open the site once, then clear the Hostinger cache. Migration 1 (29-11-2026) applied the
  "WordPress & Front-End Developer" positioning: tagline, SEO titles, contact page, Rex bullet
  and share card. Migration 2 sends contact form messages to dawoodmehmood8150@gmail.com;
  migration 3 renamed the form's "React / Next.js project" option. Migration 4 added the
  Site rescue page and the contact form's lead fields.

### Auto-deploy from GitHub (set up 31-12-2026)

Every push to `main` that changes the theme, `mu-plugins/dawood-data` or the MU loader runs
`.github/workflows/deploy.yml` on GitHub Actions:

1. `npm ci`, `npm run lint`, `npm run build` and `php -l` on every PHP file. Any failure stops the
   deploy before the server is touched.
2. Checks the live home page returns 200, so a site that's already broken isn't blamed on the deploy.
3. Copies the current live theme and mu-plugin to `~/deploy-backups/dawoodmehmood.site/previous/`
   (outside `public_html`).
4. `rsync --delete` of the theme (without `node_modules`, `ui-dev`, `ui/hot`) and of `dawood-data`.
   `secure-custom-fields/`, uploads, plugins and `wp-config.php` are never touched.
5. Runs `wp option get dawood_migration` over SSH. Loading WordPress fires `init`, which applies
   any new numbered migration even when pages are cached. Then it flushes the caches.
6. Checks the main pages return 200 and a made-up URL returns 404.

It can also be started by hand: GitHub → Actions → "Deploy to dawoodmehmood.site" → Run workflow.

**If it fails with `Live site before deploy: 000` or `ssh: ... Network is unreachable`:** Hostinger
didn't answer that GitHub runner's IP at all (seen in runs #3 to #5 on 31-12-2026; the site was fine
from elsewhere). Nothing was uploaded. Open the run → Re-run jobs → Re-run failed jobs; a new
runner gets a different IP. The re-run of #5 passed first time.

**Rollback:** GitHub → Actions → "Roll back dawoodmehmood.site" → Run workflow. It puts back the
code the last deploy replaced. Migrations already applied to the database are not undone.

**Access:**

- The repo secret `HOSTINGER_SSH_KEY` holds the private half of a key used only by GitHub
  ("github-actions-deploy dawoodmehmood.site").
- Its public half is an SSH login key on the Hostinger account, named `github-actions-deploy`.
  The key reaches the **whole hosting account**, client sites included, because Hostinger can't
  limit a key to one folder. To cut it off, delete that key in hPanel → Advanced → SSH Access
  and remove the secret.
- Server: `srv870.hstgr.io`, port 65002, user `u193833587`. The workflow pins the server's host
  key; if Hostinger ever moves the account, update the line in both workflow files.

Content made in WP Admin on the live site is not touched. Content made locally still needs a
migration (see above) or a full site import (section 1).

### Code-only redeploy through the File Manager (used 07-12-2026 and 08-12-2026)

Use this only if GitHub Actions is down.

1. `npm run packages:build`, then zip the *contents* of `wp-content/themes/dawood` (without
   `node_modules`, `ui-dev`, `ui/hot`) and of `wp-content/mu-plugins/dawood-data`.
2. hPanel → File Manager → upload each zip next to its folder, select it, **Extract** with the
   existing folder's name (`dawood`, `dawood-data`) and tick **Overwrite existing files**.
3. Move both zips to the Trash bin, open the site once, run the checks in section 3.

### 08-12-2026: database error, then a backup restore

- Before the 07-12 upload nobody checked the live site. Afterwards every page returned
  "Error establishing a database connection". The upload does not touch `wp-config.php` or the
  database; the password in `public_html/wp-config.php` no longer matched the database user
  (the file was last saved on 02-12, the day of the wp-config mix-up with `public_html/designed/`).
- The fix was a full Hostinger backup restore of dawoodmehmood.site. **A restore also rolls the
  theme and mu-plugin files back**, so the new code and images disappeared and the code-only
  redeploy above had to be repeated.
- Rules from this:
  - Check the live site returns 200 **before** uploading, so a broken state isn't blamed on
    the deploy.
  - After any backup restore, redeploy the latest theme and mu-plugin and compare a few files
    with local (`sha1sum` of `style.css` and the files in `ui/assets/`).
  - Database `u193833587_rZJy4`, user `u193833587_q6s5A5z`. hPanel lists it as "Not assigned";
    that is normal.

## Contact form email

The form sends from `wordpress@dawoodmehmood.site` through Hostinger's PHP mail. The domain has
no mailbox, so DNS has only SPF (`v=spf1 include:_spf.mail.hostinger.com ~all`) and DMARC
(`v=DMARC1; p=none`), added 29-11-2026; there is no DKIM. Gmail put the first test in spam, so
the inbox has a filter on that sender: never send to spam, star it. Tested 29-11-2026: delivered.

## 3. Check after every deploy

- <https://dawoodmehmood.site/sitemap_index.xml> opens.
- Settings → Reading: **"Discourage search engines"** is OFF.
- Share the home URL in LinkedIn's Post Inspector to preview the share card.
- Google's Rich Results Test on the home and About pages: Person and ProfilePage are detected.

## 4. Search engines (name searches: "Dawood Mehmood")

1. Google Search Console: add the domain property, verify by DNS, submit `sitemap_index.xml`,
   then "Request indexing" for the home, About and Work pages.
2. Bing Webmaster Tools: import from Search Console (done 28-11-2026).
3. Put `https://dawoodmehmood.site` on LinkedIn (Contact info + Featured), GitHub profile website, the CV,
   and the email signature, with the same name and title everywhere.
