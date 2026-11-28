# Launch on dawooddev.com

The site uses no hard-coded URLs: links, canonicals, the sitemap and the Person schema all follow
the WordPress Site Address. Moving from `http://dawood.test` to `https://dawooddev.com` is a normal
WordPress migration.

## 1. Hosting and domain
1. Point dawooddev.com (and `www`) at the host; enable HTTPS (free SSL).
2. Pick one version (`https://dawooddev.com`, no `www`) and 301-redirect the other to it.

## 2. Move the site
1. Build the theme: `cd source/web/wp-content/themes/dawood && npm run build`.
2. Upload `wp-content/themes/dawood` (with `ui/`), `wp-content/mu-plugins` and the free plugins.
3. Export the database with **WP Migrate Lite**, find/replace `http://dawood.test` → `https://dawooddev.com`,
   import it on the server, and copy `wp-content/uploads`.
4. Settings → Reading: make sure **"Discourage search engines"** is OFF.
5. Settings → Permalinks: click Save once (refreshes the rewrite rules).

## 3. Check
- `AUDIT_URL=https://dawooddev.com npm run audit` (accessibility, SEO, best practices).
- https://dawooddev.com/sitemap_index.xml opens.
- Share the home URL in LinkedIn's Post Inspector to preview the share card.
- Google's Rich Results Test on the home and About pages: Person and ProfilePage are detected.

## 4. Search engines (name searches: "Dawood Mehmood")
1. Google Search Console: add the domain property, verify by DNS, submit `sitemap_index.xml`,
   then "Request indexing" for the home, About and Work pages.
2. Bing Webmaster Tools: import from Search Console.
3. Put `https://dawooddev.com` on LinkedIn (Contact info + Featured), GitHub profile website, the CV,
   and the email signature, with the same name and title everywhere.
