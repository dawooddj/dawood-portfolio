# Portfolio projects

The showcase lives in `scripts/seed/projects.php`. Mock-ups are generated from the live sites:

    node scripts/mockups/capture.mjs [slug]   # screenshots -> scripts/mockups/raw/
    python scripts/mockups/compose.py         # mock-ups    -> scripts/seed/mockups/
    cd source && MSYS_NO_PATHCONV=1 php vendor/wp-cli/wp-cli/php/boot-fs.php --path=web eval-file ../scripts/seed-content.php

To add a project: add it to `scripts/mockups/sites.json` and `scripts/seed/projects.php`, then run the three commands.
Your own screenshot instead of a capture: save it as `scripts/mockups/raw/{slug}-desktop.png` (1440x900),
`-full.png` and `-mobile.png`, then run compose.py.

Categories on the site: Elementor + Figma, Custom WordPress, Shopify, HubSpot, Webflow, Squarespace.
The agency a project was built at is not shown anywhere on the project pages (your decision, 2026-11-27).

| Category | Projects | Check |
|----------|----------|-------|
| Custom WordPress (4) | Radstone Group, Warburg Pincus Europe, Nomad Foods, CMU Nerds | OK to name Warburg Pincus and Nomad Foods publicly? |
| Elementor + Figma (13) | Netcrawler, Cossins, My Personal Recruiter, Swank Development, Hebel RAAC, Safe Chimney, Landlord Certificate London, Il Porcino, Gates Wildlife Control, Aspen Woods Clinic, Five Star Leak Detection, Inventory People, Crossway Globals | Safe Chimney (now Next.js), Cossins and Inventory People (no WordPress found on the live site): still your build? Crossway: desktop blocked by Cloudflare, send a screenshot. |
| Shopify (6) | The Wheelhouse, Crysma Watches, Abbas Carpets, Araamco, Watershed Home, K9 Connoisseur | |
| HubSpot (2) | RHR International, Vircho | |
| Webflow (4) | Savvly, Fitmatch, MacroHabits, MD Exam | |
| Squarespace (1) | Revero | Live site now Webflow/Astro: still your build? |

Case study text describes each site and your part in general terms only (no invented numbers).
Add real results (speed scores, launch dates, what you solved) and I'll put them in.
