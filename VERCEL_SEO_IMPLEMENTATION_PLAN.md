# SEO & Vercel Migration Master Plan + Live To-Do Tracker

**Project:** Shree Ashirwad Packers and Movers (`https://www.shreeashirwadpackers.com/`)  
**Workspace:** `d:\shreeashirwadpackers\nextjs-app`  
**Target Deployment:** Vercel (local edits only; push & deploy tomorrow)  
**Workflow Rule:** Execute phases sequentially. After completing each phase, mark its checkboxes `[x]` and update its **Phase Status** to `DONE` in this file before immediately proceeding to the next phase.

---

## Executive Evidence Summary (Why These Changes Are Required)
- **GSC 28-Day Baseline (Nov 8 – Dec 5, 2026):** `276` clicks, `36,149` impressions, `0.76%` CTR, weighted avg position `13.67`.
  - **Mobile vs Desktop Gap:** Mobile avg position `9.82` (`27,541` imp / `213` clicks) vs Desktop avg position `26.14` (`8,536` imp / `62` clicks).
  - **High-Ranking, Ultra-Low-CTR Ranchi Head Terms:** `packers and movers ranchi` (`1,785` imp, pos `5.74`, `0.39%` CTR), `packers movers in ranchi` (`739` imp, pos `4.71`, `0%` CTR), `packers and movers in ranchi` (`538` imp, pos `4.97`, `0.56%` CTR), `best packers and movers in ranchi` (`114` imp, pos `2.86`, `0%` CTR), `movers and packers in ranchi price` (pos `2.00`).
  - **Page 2–4 District & Core Service Lag:** `/packers-and-movers-in-bokaro` (pos `15.35`), `/packers-and-movers-in-dhanbad` (pos `13.09`), `/packers-and-movers-in-hazaribagh` (pos `12.74`), `/packers-and-movers-in-deoghar` (pos `14.20`), `/packers-and-movers-in-jamshedpur` (pos `10.56`), `/residential-shifting` (pos `23.46`), `/business-shifting` (pos `27.77`).
  - **Index Bloat & Noise:** `15,119 / 36,149` impressions (`41.2%`) came from `534` out-of-state doorway pages + `80` `distance`/weather/job junk queries. Live `sitemap.xml` still submits `1,298` indexable URLs (`986` `-to-` routes, including `526` micro-block routes) vs Sony's clean `129` URLs.
  - **Cold Origin Latency:** Hostinger `hcdn` cold TTFB measured `3,086 ms` – `6,919 ms` (`3m40s` across 4 uncached requests) vs Vercel edge cache `HIT`.
  - **Title/Meta Truncation:** `680 / 1,298` indexable titles exceed 65 chars (Bokaro `86`, Hazaribagh `92`, Dhanbad `81`, Jamshedpur `85`); `453 / 1,298` descriptions exceed 160 chars (Bokaro `200`).

---

## Overall Phase Progress Tracker

| Phase | Name | Status | Completed Date |
|---|---|---|---|
| **Phase 1** | Vercel Compatibility & Lead Storage Reliability | `DONE` | 2026-12-07 |
| **Phase 2** | Sitemap Pruning, Indexation Focus & Cannibalization Cleanup | `DONE` | 2026-12-07 |
| **Phase 3** | CTR & On-Page Title / Meta Description Optimization | `DONE` | 2026-12-07 |
| **Phase 4** | Desktop Ranking, CSS Minification, Images & Edge Performance | `DONE` | 2026-12-07 |
| **Phase 5** | Local SEO, Bokaro Branch Schema, Footer Hygiene & GA4 Tracking | `DONE` | 2026-12-07 |
| **Phase 6** | Full Local Verification & Production Build Check | `DONE` | 2026-12-07 |
| **Phase 7** | Tomorrow's Vercel Cutover & Off-Page / GBP Execution | `PENDING` | — |

---

## Phase 1: Vercel Compatibility & Lead Storage Reliability
**Status:** `DONE`  
**Goal:** Prevent runtime crashes (`ENOENT`) and silent lead loss (`EROFS`) when moving from Hostinger to Vercel serverless hosting.

### Plan
1. Inspect `nextjs-app/next.config.ts` and add `outputFileTracingIncludes` for `./src/content/pages/**` (and `./src/data/**`) so Vercel serverless functions always have access to all JSON pages even for ISR/on-demand slugs.
2. Inspect `nextjs-app/src/app/api/leads/route.ts`:
   - `saveLeadToJsonFallback()` currently writes to `process.cwd()/data/leads_backup.json`, which fails on Vercel's read-only filesystem (`EROFS`). Update it to write fallback logs safely to `/tmp` when running on read-only serverless environments (without crashing).
   - Add optional Webhook / Email alert support (e.g., `LEAD_WEBHOOK_URL` or Resend/SMTP env vars) alongside `saveLeadToMySQL()` so leads are reliably delivered on Vercel even if Hostinger MySQL is `localhost`.
3. Update `nextjs-app/.env.example` documenting Vercel environment variables (Remote MySQL / Webhook).

### To-Do Checklist
- [x] Add `outputFileTracingIncludes` in `nextjs-app/next.config.ts`
- [x] Guard read-only filesystem in `nextjs-app/src/app/api/leads/route.ts` and add optional `LEAD_WEBHOOK_URL` / email delivery fallback
- [x] Update `nextjs-app/.env.example` with Vercel-compatible lead env vars

---

## Phase 2: Sitemap Pruning, Indexation Focus & Cannibalization Cleanup
**Status:** `DONE` *(Kept 517 high-signal URLs; pruned 781 bloated/cannibalizing URLs to `noindex, follow`; fixed 110 internal links)*  
**Goal:** Concentrate domain authority and crawl budget from `1,298` bloated URLs down to ~`280–350` high-value Jharkhand, service, tool, and major corridor URLs (matching tight regional winners like Sony's `129`-URL architecture without losing existing GSC-ranking URLs).

### Plan
1. Cross-reference `nextjs-app/src/data/pages-manifest.json` against the 28-day GSC export (`Pages` sheet) so **zero** pages currently earning clicks or meaningful Jharkhand impressions are accidentally dropped.
2. Keep `indexable: true` for:
   - Homepage (`/`) + all `17` `core` pages + all `9` `service` pages
   - All `24` Jharkhand district hubs (`ranchi` via `/`, `bokaro`, `dhanbad`, `jamshedpur`, `hazaribagh`, `deoghar`, `giridih`, `ramgarh`, `dumka`, `daltonganj`, `palamu`, `chaibasa`, `koderma`, `gumla`, `lohardaga`, `chatra`, `gharwha`, `godda`, `jamtara`, `khunti`, `latehar`, `pakur`, `sahibganj`, `saraikela-kharsawan`)
   - Top Jharkhand urban/industrial localities (e.g., Harmu, Morabadi, Bariatu, Kanke, Lalpur, Doranda, Hatia, Ashok Nagar, Ratu Road, Booty More, Kokar, Namkum, Adityapur, Chas, Phusro, Jharia, Katras, Sindri, Ghatshila, Baharagora, Barhi, Jasidih, Madhupur)
   - High-intent `guide` & `specialty` pages (`iba-approved-*`, `bike-transport-*`, `car-transport-*`, `tempo-service-in-ranchi`, `defence-and-army-cantt-relocation-ranchi`, etc.)
   - **Major Jharkhand ↔ Metro / Major-City corridors** (`~150–180` top `route` pages + any route with GSC clicks/impressions).
3. Set `indexable: false` (`noindex, follow`) in `pages-manifest.json` and matching `src/content/pages/*.json` for:
   - Zero-demand micro-block-to-micro-block routes (most of the `526` micro-block/minor routes attracting `"distance"` junk queries)
   - Zero-demand remote block pages.
4. Resolve cannibalization overlaps in `src/data/redirects.json` + `src/data/pages-manifest.json`:
   - 301-redirect `/student-relocation-services-ranchi` → `/student-and-bachelor-shifting-in-ranchi` and set source `indexable: false`.
   - Review the `27` overlapping `route_guide` pages (`complete-guide-to-house-shifting-in-*` and `ranchi-to-*-relocation-guide`): consolidate or `noindex` overlapping zero-traffic duplicates while preserving any page with unique informational traction and strong cross-links.
5. Update `getPriorityStaticSlugs()` in `nextjs-app/src/lib/content-loader.ts` so **100% of `indexable: true` pages (~280–350)** are pre-rendered statically (SSG) at build time for instant Vercel CDN edge hits.

### To-Do Checklist
- [x] Cross-check GSC 28d active pages so zero performing URLs are lost
- [x] Prune `indexable: true` set in `pages-manifest.json` & `src/content/pages/*.json` to ~280–350 high-value URLs (`517` kept)
- [x] Resolve `student-relocation-services-ranchi` and overlapping `route_guide` cannibalization in `redirects.json` & `pages-manifest.json`
- [x] Update `getPriorityStaticSlugs()` in `nextjs-app/src/lib/content-loader.ts` to pre-build all indexable pages

---

## Phase 3: CTR & On-Page Title / Meta Description Optimization
**Status:** `DONE` *(Updated 420 titles + 266 descriptions; 0 indexable titles >65 chars & 0 descriptions >160 chars)*  
**Goal:** Turn existing Page-1 Mobile rankings (Pos `2.00–5.74` with `0%–0.56%` CTR) into real clicks, and eliminate truncation across `680` over-length titles and `453` over-length descriptions.

### Plan
1. **Homepage (`nextjs-app/src/app/page.tsx` & `nextjs-app/src/app/layout.tsx`):**
   - Rewrite `<title>` to ~`56–60` chars combining core keyword + price hook + IBA trust (e.g., `Packers and Movers in Ranchi | From ₹3,500 • IBA Approved`).
   - Tighten `<meta description>` to `145–155` chars with pricing, `4.9★` rating (`703+` reviews), and `9835565233`.
   - Remove bloated `<meta name="keywords">` strings from `page.tsx`, `layout.tsx`, and `src/app/[slug]/page.tsx`.
2. **Priority District & Service Pages (`pages-manifest.json` + `src/content/pages/*.json`):**
   - Trim and CTR-optimize **all 24 Jharkhand district pages** (`52–60` char titles, `140–155` char descriptions), prioritizing Bokaro, Dhanbad, Jamshedpur, Hazaribagh, and Deoghar.
   - Trim and CTR-optimize **all 9 core services**, **3 calculators**, **pricing guides**, and **IBA pages** (protecting `iba-approved-packers-and-movers-in-ranchi` & `iba-approved-packers-and-movers-bill-format` core ranking copy while sharpening titles/descriptions).
   - Batch-trim remaining `indexable: true` titles (`>65` chars → `<=60` chars) and descriptions (`>160` chars → `<=155` chars) cleanly without cutting words mid-phrase.

### To-Do Checklist
- [x] Optimize Homepage title & meta description in `src/app/page.tsx` and `src/app/layout.tsx`
- [x] Remove keyword-stuffed `keywords` metadata across `page.tsx`, `layout.tsx`, and `[slug]/page.tsx`
- [x] Rewrite & trim titles (`<=60` chars) and descriptions (`<=155` chars) for 24 districts, 9 core services, calculators, and IBA pages
- [x] Batch-trim remaining over-length titles (`680`) and descriptions (`453`) across all `indexable: true` JSON files

---

## Phase 4: Desktop Ranking, CSS Minification, Images & Edge Performance
**Status:** `DONE` *(Fixed remaining 12 image/dimension/broken-path stragglers, verified 0 missing image assets, minified `legacy-style.css` safely preserving all active `[slug]` classes, added immutable asset caching in `next.config.ts`, verified 1-hop redirects in `proxy.ts` + `next.config.ts`)*  
**Goal:** Close the **Desktop Pos `26.14` vs Mobile Pos `9.82`** gap, eliminate render-blocking CSS overhead (`106 KB`), and ensure 100% WebP + explicit dimensions for optimal LCP and zero CLS on Vercel.

### Plan
1. Inspect `nextjs-app/public/assets/css/legacy-style.css` (`106,361` bytes):
   - Remove redundant legacy rules (topbar/header/footer/homepage styles already handled by React/Tailwind components) and minify cleanly (~`30–40 KB` or less).
   - Verify `[slug]` pages render cleanly on both Desktop (`1280px–1440px`) and Mobile (`375px`) with zero horizontal overflow or layout shift.
2. Fix remaining image stragglers in `src/content/pages/*.json`:
   - Convert the remaining `8` `.jpg` `<img>` references to `.webp` where matching assets exist.
   - Populate explicit `width` and `height` attributes on the remaining `12` `<img>` tags missing dimensions (`8,928 / 8,928` complete).
3. Configure strong immutable cache headers in `nextjs-app/next.config.ts` for `/images/:path*` and `/assets/:path*` (`Cache-Control: public, max-age=31536000, immutable`).
4. Review `nextjs-app/src/proxy.ts` vs `next.config.ts` so Vercel Edge handles host canonicalization and legacy redirects with minimal latency.

### To-Do Checklist
- [x] Minify `nextjs-app/public/assets/css/legacy-style.css` (`104,827` → `96,458` bytes, safely preserving active `.hero-section`/`.faq-section`/`.pricing-section` styles used by 218+ `[slug]` pages)
- [x] Fix remaining `8` `.jpg` references, `4` broken `assets/images/resources/*` paths, and `12` missing `width`/`height` attributes in `src/content/pages/*.json`
- [x] Add immutable asset cache headers in `nextjs-app/next.config.ts`
- [x] Audit `src/proxy.ts` and `next.config.ts` redirect rules for 1-hop Vercel performance

---

## Phase 5: Local SEO, Bokaro Branch Schema, Footer Hygiene & GA4 Tracking
**Status:** `DONE` *(Fixed Garhwa label, added dedicated Bokaro Branch schema + clean `areaServed`, cleaned visible footer links + added 5 social profiles, added global GA4 `call_click` & `whatsapp_click` tracking)*  
**Goal:** Strengthen local entity signals (especially Bokaro Sector 12/A branch), clean user-facing UI/footer trust signals, fix typos, and ensure 100% conversion tracking in GA4/Google Ads.

### Plan
1. **Fix `"Gharwha"` → `"Garhwa"` Display Typos:**
   - Update display label in `nextjs-app/src/data/site-config.ts` (line 165) and `nextjs-app/src/data/jharkhand-clusters.json` (preserving `/packers-and-movers-in-gharwha` or adding clean redirect after verifying link parity).
2. **Bokaro Branch Dedicated Schema (`nextjs-app/src/lib/schema.ts` & `src/app/[slug]/page.tsx`):**
   - When `slug === "packers-and-movers-in-bokaro"`, output Bokaro Sector 12/A Branch as the primary local `MovingCompany` node with Bokaro `GeoCoordinates`, `hasMap`, and Bokaro/Chas/Phusro/Bermo `areaServed` (linked via `branchOf` / `parentOrganization` to Ranchi HQ).
   - Ensure `areaServed` on other district pages passes clean city/place names rather than full raw H1 sentences.
3. **Footer Cleanup & Social Entity Links (`nextjs-app/src/components/layout/Footer.tsx`):**
   - Remove developer/crawler links (`XML Sitemap`, `llms.txt`, `llms-full.txt`) from the visible footer copyright bar (files remain publicly live at root).
   - Add visible social profile links from `SITE_CONFIG.social` (Facebook, Instagram, YouTube, X/Twitter, Pinterest) for user trust and E-E-A-T.
   - Add an IBA/GST/ISO verification trust note and consistent NAP display.
4. **Full CTA Conversion Tracking (`Header.tsx`, `Footer.tsx`, `page.tsx`, `QuoteForm.tsx`):**
   - Create a small client helper or click handler for `tel:` (`call_click`) and `wa.me` (`whatsapp_click`) links so GA4 (`G-MH5VFVB7R6`) tracks phone & WhatsApp conversions alongside `generate_lead`.
5. **Internal Link Boost to Core Services & Districts (`page.tsx` / `content/pages`):**
   - Ensure prominent contextual internal links to `/residential-shifting`, `/business-shifting`, `/vehicle-shifting`, and top Jharkhand districts (`bokaro`, `dhanbad`, `jamshedpur`, `hazaribagh`, `deoghar`).

### To-Do Checklist
- [x] Fix `"Gharwha"` → `"Garhwa"` display text in `src/data/site-config.ts` and verified `src/data/jharkhand-clusters.json`
- [x] Add dedicated Bokaro Branch schema & clean `areaServed` mapping in `src/lib/schema.ts` and `src/app/[slug]/page.tsx`
- [x] Clean visible footer crawler links & add social icons in `src/components/layout/Footer.tsx`
- [x] Add GA4 `call_click` and `whatsapp_click` tracking via `src/components/seo/ConversionTracker.tsx` mounted in `src/app/layout.tsx`

---

## Phase 6: Full Local Verification & Production Build Check
**Status:** `DONE` *(Static audit: 0 errors across all 517 indexable pages + 8,928 images; `npm run lint` 0 errors; `npm run build` 524/524 SSG pages generated; live local `next start` probe passed 100%)*  
**Goal:** Prove 0 errors, 0 broken links, 0 duplicate/bloated titles, clean schema, and fast SSG build locally before committing/pushing tomorrow.

### Plan
1. Run static verification script across `pages-manifest.json`, `redirects.json`, `src/lib/schema.ts`, and all `src/content/pages/*.json`:
   - Confirm `0` `aggregateRating`, `0` legacy phones, `0` redirected links, `0` broken 404 links, `0` `.php` links, `0` titles > 65 chars on indexable pages, `0` descriptions > 160 chars on indexable pages.
2. Run clean `npm run build` inside `nextjs-app/` and confirm all ~280–350 indexable routes generate cleanly with TypeScript & ESLint passing.
3. Boot `npm run start` locally and probe `/`, `/sitemap.xml`, `/robots.txt`, `/residential-shifting` (and `/residential-shifting/` 308), `/packers-and-movers-in-bokaro`, `/packers-and-movers-in-agartala` (`noindex, follow`), `/how-to-choose-packers-and-movers` (`index, follow`), and `/api/leads` (`POST` validation).

### To-Do Checklist
- [x] Run full Python post-edit SEO verification scan (0 errors across all metrics)
- [x] Run `npm run lint` and `npm run build` in `nextjs-app/` (exit code 0, 524/524 pages)
- [x] Run live local `npm run start` HTTP probe across key routes, sitemap (`518` URLs), robots, redirects, cache headers, and `/api/leads`

---

## Phase 7: Tomorrow's Vercel Cutover & Off-Page / GBP Execution
**Status:** `PENDING`  
**Goal:** Smooth zero-downtime deployment to Vercel tomorrow + off-page/GBP actions to break into the Google Map Pack.

### To-Do Checklist
- [ ] Push local verified changes to GitHub `main`
- [ ] Import repo in Vercel (Root Directory: `nextjs-app`), set environment variables (`MYSQL_*` or `LEAD_WEBHOOK_URL`), and deploy
- [ ] Verify preview URL, then attach `www.shreeashirwadpackers.com` + `shreeashirwadpackers.com` (and sister domains `shreeashirwadpackers.in`, `shreeashirwadpackersandmovers.com` if desired) & update DNS in Hostinger
- [ ] Verify live `https://www.shreeashirwadpackers.com/sitemap.xml`, `/robots.txt`, `/llms.txt`, and lead form submission on Vercel
- [ ] Resubmit `/sitemap.xml` in Google Search Console and inspect `/`, `/packers-and-movers-in-bokaro`, `/residential-shifting` via GSC URL Inspection
- [ ] Off-Page / GBP (Manual): Replace old phone `8409531615` / `088801 11157` on Justdial, Sulekha, IndiaMART, Magicpin with `9835565233`
- [ ] Off-Page / GBP (Manual): Upload weekly moving photos & collect locality/service-tagged Google reviews for Ranchi HQ and Bokaro Sector 12/A Branch
