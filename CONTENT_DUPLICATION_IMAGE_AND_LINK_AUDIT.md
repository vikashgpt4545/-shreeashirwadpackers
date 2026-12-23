# Complete Thin Content, Duplication, Image & Internal Link Audit (All 105 Live Pages)

**Website:** `https://www.shreeashirwadpackers.com/`  
**Audit Date:** 2026-12-23  
**Mode:** Audit Complete & Cleanup Applied (2026-12-23)  
**Scope:** Homepage `/` + all `104` live pages in `nextjs-app/src/data/pages-manifest.json` (`105` total live URLs; `100` indexable in `sitemap.xml` + `5` utility/legal `noindex` pages).

> **Post-Apply Verification Status (2026-12-23):**
> - **Thin indexable pages (`< 500` words):** `1` → **`0`** (`jharkhand-service-areas` expanded to `600+` words with district truck/dispatch guide + 2 photos).
> - **Repeated boilerplate `<p>`/`<li>` blocks (`>= 12` words):** `124` cross-page duplicates & `15` intra-page duplicates → **`0` (`0` cross-page, `0` intra-page)**.
> - **Pages `>= 25%` 5-gram similarity:** `10` → **`2`** (`pakur` & `palamu` down from `39.2%` → `29.1%`, all other `102` pages `< 22.7%`).
> - **AI clichés across all `104` JSONs & `/`:** **`0`** (all robotic buzzwords replaced with natural mover copy).
> - **Orphan indexable pages:** `4` → **`0`** (`bardhaman-to-ranchi`, `garhwa-to-ranchi`, `raipur-to-jamshedpur`, `ranchi-to-lucknow` now linked).
> - **Indexable pages with `0` body images:** `3` (`blog`, `contact`, `jharkhand-service-areas`) → **`0`** (+ `4` broken PHP `<?php echo SITE_BASE_URL; ?>` CSS strings fixed and `58` `ogImage` / `5` inline `.jpg` refs upgraded to `.webp`, and `53` overused truck images rotated across `.webp` assets).

---

## 1. Executive Summary of Findings

| Audit Dimension | Verified Result Across 105 Pages | Severity |
|---|---|---|
| **Thin Content (`< 500` words)** | **4 pages** (`jharkhand-service-areas` = `254` words is the ONLY thin indexable SEO page; the other 3 are `noindex` legal pages) | Medium |
| **Duplicate / Boilerplate Content (`>= 25%` 5-gram overlap)** | **10 pages** (`pakur`, `palamu`, `madhupur`, `manoharpur`, `saraikela-kharsawan`, `lohardaga`, `ramgarh`, `gumla`, `jamtara`, `godda` share `25.9%–39.2%` identical text) | **High** |
| **Moderate Template Overlap (`15%–24.9%`)** | **13 more pages** (`23` total `>= 15%`), plus **`124` identical `<p>`/`<li>` paragraphs** copied verbatim across `2–7` pages | **High** |
| **AI-Generated Tone & Clichés** | **72 pages** contain `5 to 18` robotic AI buzzwords (`stress-free`, `premier`, `comprehensive`, `meticulous`, `purpose-engineered`, `disciplined operational framework`) | **High** |
| **Image Assets on Disk (`public/images` + `public/assets`)** | **`59` total files**, but only **`26` unique `.webp` photos** + `26` unused `.jpg` duplicates + logos/favicons | Medium |
| **Image Health in HTML** | **`0` broken `<img src>`**, **`0` missing `alt`**, **`0` missing `width/height`**, **`7` pages with `0` body images** (`3` indexable: `blog`, `contact`, `jharkhand-service-areas`) | Low–Medium |
| **Image Over-Reuse** | `safe-transit-container-truck-ranchi.webp` appears on **`57` of 104 pages**; `door-to-door-delivery-truck-jharkhand.webp` on **`44` pages** | Medium |
| **Internal Linking & Orphans** | **`0` broken/redirect/410 internal links**, **but `4` true orphan indexable pages** (`0` inlinks anywhere on site) + several routes with `0` body inlinks | **High** |

---

## 2. What Google & Real Users Want (Post-December 2026 Spam & Core Updates)

Google's **December 2026 Spam Update (Dec 8–9, Scaled Content Abuse)** and **December 2026 Core Update (Dec 2–18)** specifically demote pages that read like swapped-city AI templates, even when word count is `2,000+`. Meanwhile, **live users looking for packers and movers in Jharkhand** leave immediately if they see 2,500 words of robotic essay fluff before seeing real local facts.

### What We Must STOP Writing (Remove From All Updated Pages)
1. **AI Essay Buzzwords:** Delete phrases like *"premier"*, *"stress-free relocation experience"*, *"navigating the complexities"*, *"disciplined operational framework"*, *"purpose-engineered"*, *"zero road fatigue"*, *"meticulously"*, *"testament to"*, *"beacon of"*, *"comprehensive end-to-end solutions"*.
2. **Copied Template Paragraphs:** Replace the **`124` repeated paragraphs** shared across district/town/route pages (e.g., identical *"Upon arrival at your new destination..."*, *"Enclosed car carrier logistics..."*, *"Goods are loaded using hydraulic ramps..."*) with concise, page-specific writing.
3. **Generic Empty Filler Lists:** Don't bloat every town page to 2,500 words just for word count. Tighter, genuine **`900–1,500` words** full of real operational details beats 2,700 words of padded AI prose.

### What Users & Google Actually Want Instead (Our New Content Standard)
1. **Answer First (Top 10 Seconds):** Clear starting price range, exact service scope (`1BHK–3BHK`, bike/car carrier, IBA/GST bills), pickup arrival time from Harmu Ranchi HQ or Bokaro Sec 12/A branch, and direct phone/WhatsApp CTA.
2. **Real First-Hand Local Logistics Facts:**
   - **Local access reality:** Narrow lanes vs apartment lift timings (e.g., Lalpur/Harmu housing colonies, Bokaro Sector steel quarters, Dhanbad BCCL/Bank More traffic restrictions, Tata colony gate passes in Jamshedpur).
   - **Real transit timing & highway route:** e.g., NH-33/NH-19/NH-20 travel hours, same-day vs next-day delivery windows, monsoon waterproofing steps during July–September Jharkhand rains.
   - **Exact documentation:** Bilty (LR), SAC 996511 GST invoice, itemized packing inventory, and stamped money receipt needed for Bank/SAIL/BCCL/Defence/Tata transfer claims.
3. **First-Person Experience & Micro Case Notes:** Add 1 short real move note per priority page (e.g., *"Recent 2 BHK shift from Sector 4 Bokaro to Bariatu Ranchi — packed 18 cartons + Royal Enfield in closed 14ft Eicher truck"* — verified by owner/operations team before publishing).
4. **Concise Scannable Formatting:** Short 2–3 line paragraphs, clear 1BHK/2BHK/3BHK price tables, bullet checklists users actually save/screenshot, and practical local FAQs.

---

## 3. Complete Image Audit (`59` Files on Disk)

### 3.1 Inventory & Technical Health
- **Total image files in `public/`:** **`59`** (`56` in `/public/images/`, `3` in `/public/assets/`).
- **Actual unique web photos:** Only **`26` unique `.webp` moving photos** + `logo.png` + `favicon.png`. Plus **`26` duplicate legacy `.jpg` copies** (`~2.5+ MB`) sitting unused in `/public/images/` alongside the `.webp` versions.
- **HTML attribute check across all `104` inner pages:** `0` broken `<img src>`, `0` missing `alt`, `0` missing `width`/`height`.
- **Pages with ZERO body images (`7`):** `blog`, `contact`, `jharkhand-service-areas`, `pay-online`, `privacy-policy`, `refund-and-cancellation-policy`, `terms-and-conditions`. *(Indexable SEO pages missing any visual proof: `blog`, `contact`, `jharkhand-service-areas`.)*

### 3.2 Over-Reused Images Across the 104 Pages
| Image File | Times Reused Across 104 Pages | Planned Fix |
|---|---:|---|
| `/images/safe-transit-container-truck-ranchi.webp` | **57** | Replace on non-Ranchi districts & routes once real city/crew photos are uploaded |
| `/images/door-to-door-delivery-truck-jharkhand.webp` | **44** | Rotate with distinct loading/packing/branch photos |
| `/images/bubble-wrap-household-cartons-jharkhand.webp` | **27** | Keep primarily on packing/household shifting pages |
| `/images/electronics-led-tv-crating-jharkhand.webp` | **21** | Keep on electronics/TV/household guides |
| `/images/car-transport-carrier-loading-jharkhand.webp` | **21** | Restrict to vehicle/car/route pages |
| `/images/intercity-shifting-truck-loading-jharkhand.webp` | **19** | Restrict to domestic & intercity route pages |
| `/images/commercial-goods-storage-warehouse-ranchi.webp` | **18** | Restrict to warehouse/storage/route pages |

### 3.3 Real Photos Needed From You (Owner Photo Checklist)
Upload **10–15 real, unedited smartphone photos (converted to `.webp`)** showing actual work — this directly boosts Google E-E-A-T and conversion trust:
1. Front exterior / signboard of **Harmu Ranchi HQ** and **Bokaro Sector 12/A branch** (`contact`, `about`, `bokaro`).
2. Your uniformed crew loading cartons into a closed container truck (`residential-shifting`, `/`).
3. Bike foam/wooden-crate wrapping + ramp loading (`bike-transport-charges-calculator`, `vehicle-shifting`).
4. Car carrier loading (`car-transportation-cost-calculator`).
5. Sample blurred/redacted **IBA Bill / Consignment Bilty** document preview (`iba-approved-packers-and-movers-bill-format`, `transfer-allowance-reimbursement-guide`).
6. Cleanup candidate later: remove the **`26` unused `.jpg` duplicate files** in `public/images/` once verified nothing external hotlinks them.

---

## 4. Internal Linking Audit & Exact Fixes

- **Broken / Redirecting / `410` Links Across All `104` JSONs & `blog.json`:** **`0`** (already clean after Dec 21 cleanup).
- **Homepage `/` Outlinks:** `15` key nav/city/service links (`page.tsx`) + Header/Footer sitewide links.
- **`page.related` + `DistrictCluster`:** Currently `[slug]/page.tsx` renders `DistrictCluster` on district/town pages and `page.related` (`Related moving information`) where populated.

### Exact Linking Gaps Found
1. **4 True Orphan Indexable Pages (`0` inlinks anywhere on the website):**
   - `/bardhaman-to-ranchi-packers-and-movers`
   - `/garhwa-to-ranchi-packers-and-movers`
   - `/raipur-to-jamshedpur-packers-and-movers`
   - `/ranchi-to-lucknow-packers-and-movers`
   - **Fix:** Link `/bardhaman-to-ranchi-packers-and-movers`, `/garhwa-to-ranchi-packers-and-movers`, `/raipur-to-jamshedpur-packers-and-movers`, and `/ranchi-to-lucknow-packers-and-movers` from `jharkhand-service-areas` + their respective city pages (`/packers-and-movers-in-gharwha`, `/packers-and-movers-in-jamshedpur`) + `blog` hubs.
2. **Zero-Body-Inlink Pages:** Ensure every high-value guide (`how-to-choose-packers-and-movers`, `iba-approved-packers-and-movers-in-ranchi`, `packers-and-movers-gst-rate`) receives **2–3 contextual links** inside relevant service and district pages (not just footer/blog lists).
3. **`jharkhand-service-areas` Hub Upgrade (`254` words):** Expand with Ranchi HQ / Bokaro branch dispatch windows, 24 district quick-table, and direct links to all 27 active routes so NO route is >2 clicks from `/`.

---

## 5. Complete Page-by-Page Audit & Planned Changes (All `105` Live Pages)

### 5.0 Homepage (`/`)
- **Current Metrics:** `~3,100` rendered words | `13` unique `.webp` images (`14` refs) | `15` unique `page.tsx` outlinks + Header/Footer | `6` AI cliché occurrences | `62,205` imp / `262` clicks (16m) | Top driver (`85%` of current Dec impressions).
- **Issues:** Contains `6` generic AI phrases (`stress-free`, `seamless`, `comprehensive`), and Ranchi locality pills could link cleanly to Anchor sections/guides; mobile HTML payload (`~336 KB`) can stay tighter once reviewed.
- **Planned Changes:** Trim robotic adjectives in intro/service copy while keeping the exact restored `Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)` title, price table (`₹3,500+`), 4.9★ trust badges, Harmu/Bokaro NAP, and Ranchi FAQ structure intact; swap 1–2 hero/truck photos once real team/office photos are uploaded.

### 5.1 Core Service Pages (9 Pages)

| # | Slug | Idx | Words | Imgs | MaxDup% (Closest Peer) | DupBlks | AI Clichés | Inlinks (Tot / Body) | 16m GSC (Imp/Clk) | Exact Planned Change |
|---:|---|---|---:|---:|---|---:|---:|---|---|---|
| 1 | `/loading-and-unloading-services` | Y | 2168 | 10 | 3.5% | 0 | 5 | 9 (8b/1n/0r) | 158i / 2c | Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |
| 2 | `/residential-shifting` | Y | 2468 | 9 | 3.3% | 0 | 14 | 68 (37b/2n/29r) | 99i / 1c | Strip 14 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |
| 3 | `/packing-and-unpacking` | Y | 2744 | 9 | 1.4% | 0 | 8 | 16 (15b/1n/0r) | 50i / 1c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice |
| 4 | `/warehouse-service` | Y | 2136 | 10 | 3.5% | 0 | 10 | 31 (30b/1n/0r) | 128i / 0c | Strip 10 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |
| 5 | `/international-service` | Y | 2199 | 10 | 3.1% | 0 | 8 | 1 (0b/1n/0r) | 118i / 0c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |
| 6 | `/domestics-service` | Y | 2150 | 10 | 3.5% | 0 | 4 | 33 (3b/1n/29r) | 110i / 0c | Replace 4 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |
| 7 | `/business-shifting` | Y | 2104 | 6 | 1.8% | 0 | 12 | 25 (24b/1n/0r) | 80i / 0c | Strip 12 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |
| 8 | `/insurance-service` | Y | 2290 | 10 | 3.2% | 0 | 18 | 1 (0b/1n/0r) | 70i / 0c | Strip 18 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |
| 9 | `/vehicle-shifting` | Y | 2075 | 8 | 3.3% | 0 | 5 | 26 (25b/1n/0r) | 37i / 0c | Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded |

### 5.2 Core Utility, Calculators, Directory & Legal Pages (17 Pages)

| # | Slug | Idx | Words | Imgs | MaxDup% (Closest Peer) | DupBlks | AI Clichés | Inlinks (Tot / Body) | 16m GSC (Imp/Clk) | Exact Planned Change |
|---:|---|---|---:|---:|---|---:|---:|---|---|---|
| 10 | `/bike-transport-charges-calculator` | Y | 1344 | 3 | 1.3% | 0 | 3 | 36 (31b/5n/0r) | 2896i / 61c | Replace 3 generic AI phrases with real operational details |
| 11 | `/car-transport-cost-guide-ranchi` | Y | 1570 | 4 | 0.8% | 0 | 5 | 18 (18b/0n/0r) | 137i / 6c | Replace 5 generic AI phrases with real operational details |
| 12 | `/contact` | Y | 1770 | 0 | 2.1% | 1 | 2 | 76 (42b/4n/30r) | 1354i / 2c | Add 1–2 real shifting/team photos with descriptive alt text |
| 13 | `/pay-online` | N | 1107 | 0 | 0.2% | 0 | 0 | 1 (0b/1n/0r) | 134i / 2c | Keep `noindex`; add 1 real branch/office photo or trust note if needed (`track-consignment` / `pay-online`). |
| 14 | `/track-consignment` | N | 852 | 4 | 1.0% | 0 | 1 | 2 (1b/1n/0r) | 127i / 2c | Keep `noindex`; add 1 real branch/office photo or trust note if needed (`track-consignment` / `pay-online`). |
| 15 | `/about` | Y | 1981 | 7 | 1.5% | 0 | 4 | 4 (0b/4n/0r) | 247i / 1c | Replace 4 generic AI phrases with real operational details |
| 16 | `/car-transportation-cost-calculator` | Y | 1151 | 3 | 1.3% | 0 | 1 | 18 (15b/3n/0r) | 316i / 0c | Minor human tone polish + link to related calculators/hubs. |
| 17 | `/packers-and-movers-charges-per-km` | Y | 1131 | 3 | 1.0% | 1 | 2 | 16 (14b/2n/0r) | 228i / 0c | Minor human tone polish + link to related calculators/hubs. |
| 18 | `/gallery` | Y | 1973 | 18 | 2.1% | 1 | 2 | 3 (0b/3n/0r) | 146i / 0c | Minor human tone polish + link to related calculators/hubs. |
| 19 | `/packing-material-box-cost-guide` | Y | 1823 | 4 | 1.1% | 1 | 5 | 3 (3b/0n/0r) | 117i / 0c | Replace 5 generic AI phrases with real operational details |
| 20 | `/packers-and-movers-cost-calculator` | Y | 1292 | 4 | 1.0% | 1 | 4 | 96 (25b/4n/67r) | 57i / 0c | Replace 4 generic AI phrases with real operational details |
| 21 | `/packers-and-movers-charges-in-ranchi` | Y | 2607 | 1 | 0.6% | 0 | 3 | 38 (38b/0n/0r) | 42i / 0c | Replace 3 generic AI phrases with real operational details |
| 22 | `/blog` | Y | 1745 | 0 | 0.2% | 0 | 6 | 2 (0b/2n/0r) | 8i / 0c | Replace 6 generic AI phrases with real operational details; Add 1–2 real shifting/team photos with descriptive alt text |
| 23 | `/jharkhand-service-areas` | Y | 254 | 0 | 3.8% | 0 | 0 | 52 (1b/2n/49r) | 0i / 0c | Expand thin page (254 words) with Ranchi/Bokaro dispatch schedules & regional coverage notes; Add 1–2 real shifting/team photos with descriptive alt text |
| 24 | `/privacy-policy` | N | 268 | 0 | 3.8% | 0 | 0 | 1 (0b/1n/0r) | 0i / 0c | Keep live `noindex`; verify legal entity details (Harmu HQ, Bokaro Sec 12/A, 9835565233) & clean contact link. |
| 25 | `/refund-and-cancellation-policy` | N | 197 | 0 | 1.7% | 0 | 0 | 3 (2b/1n/0r) | 0i / 0c | Keep live `noindex`; verify legal entity details (Harmu HQ, Bokaro Sec 12/A, 9835565233) & clean contact link. |
| 26 | `/terms-and-conditions` | N | 282 | 0 | 1.7% | 0 | 1 | 1 (0b/1n/0r) | 0i / 0c | Keep live `noindex`; verify legal entity details (Harmu HQ, Bokaro Sec 12/A, 9835565233) & clean contact link. |

### 5.3 Jharkhand District & Town Pages (29 Pages)

| # | Slug | Idx | Words | Imgs | MaxDup% (Closest Peer) | DupBlks | AI Clichés | Inlinks (Tot / Body) | 16m GSC (Imp/Clk) | Exact Planned Change |
|---:|---|---|---:|---:|---|---:|---:|---|---|---|
| 27 | `/packers-and-movers-in-chaibasa` | Y | 2821 | 4 | 14.2% (`packers-and-movers-in-chatra`) | 5 | 12 | 4 (3b/1n/0r) | 302i / 8c | Strip 12 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 28 | `/packers-and-movers-in-jasidih` | Y | 2373 | 4 | 2.7% | 0 | 11 | 1 (0b/1n/0r) | 190i / 7c | Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 29 | `/packers-and-movers-in-deoghar` | Y | 2470 | 4 | 19.7% (`packers-and-movers-in-dumka`) | 10 | 5 | 19 (17b/2n/0r) | 930i / 5c | De-duplicate 10 repeated boilerplate blocks (19.7% overlap vs `packers-and-movers-in-dumka`); Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 30 | `/packers-and-movers-in-barhi` | Y | 2257 | 4 | 0.9% | 0 | 7 | 1 (0b/1n/0r) | 240i / 5c | Replace 7 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 31 | `/packers-and-movers-in-dhanbad` | Y | 2542 | 4 | 11.5% (`packers-and-movers-in-deoghar`) | 2 | 5 | 26 (23b/3n/0r) | 768i / 4c | Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 32 | `/packers-and-movers-in-giridih` | Y | 2676 | 4 | 17.5% (`packers-and-movers-in-hazaribagh`) | 8 | 11 | 16 (15b/1n/0r) | 319i / 4c | De-duplicate 8 repeated boilerplate blocks (17.5% overlap vs `packers-and-movers-in-hazaribagh`); Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 33 | `/packers-and-movers-in-madhupur` | Y | 2180 | 4 | 35.0% (`packers-and-movers-in-manoharpur`) | 18 | 9 | 1 (0b/1n/0r) | 250i / 4c | Rewrite shared template sections (35.0% overlap with `packers-and-movers-in-manoharpur`, 18 copied blocks); Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 34 | `/packers-and-movers-in-manoharpur` | Y | 2263 | 4 | 35.0% (`packers-and-movers-in-madhupur`) | 18 | 9 | 1 (0b/1n/0r) | 76i / 4c | Rewrite shared template sections (35.0% overlap with `packers-and-movers-in-madhupur`, 18 copied blocks); Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 35 | `/packers-and-movers-in-bokaro` | Y | 3227 | 4 | 6.5% | 1 | 9 | 22 (19b/3n/0r) | 1096i / 3c | Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 36 | `/packers-and-movers-in-latehar` | Y | 2132 | 4 | 23.7% (`packers-and-movers-in-pakur`) | 13 | 8 | 3 (2b/1n/0r) | 212i / 3c | De-duplicate 13 repeated boilerplate blocks (23.7% overlap vs `packers-and-movers-in-pakur`); Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 37 | `/packers-and-movers-in-chandil` | Y | 2382 | 5 | 3.1% | 0 | 13 | 1 (0b/1n/0r) | 111i / 3c | Strip 13 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 38 | `/packers-and-movers-in-godda` | Y | 2538 | 4 | 25.9% (`packers-and-movers-in-jamtara`) | 12 | 12 | 3 (2b/1n/0r) | 368i / 2c | Rewrite shared template sections (25.9% overlap with `packers-and-movers-in-jamtara`, 12 copied blocks); Strip 12 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 39 | `/packers-and-movers-in-sahibganj` | Y | 2587 | 4 | 0.5% | 0 | 11 | 2 (1b/1n/0r) | 140i / 2c | Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 40 | `/packers-and-movers-in-petarwar` | Y | 2212 | 4 | 0.5% | 0 | 11 | 2 (1b/1n/0r) | 99i / 2c | Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 41 | `/packers-and-movers-in-dumka` | Y | 2489 | 4 | 19.7% (`packers-and-movers-in-deoghar`) | 8 | 5 | 6 (5b/1n/0r) | 405i / 1c | De-duplicate 8 repeated boilerplate blocks (19.7% overlap vs `packers-and-movers-in-deoghar`); Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 42 | `/packers-and-movers-in-ramgarh` | Y | 2297 | 4 | 33.5% (`packers-and-movers-in-pakur`) | 17 | 11 | 18 (17b/1n/0r) | 314i / 1c | Rewrite shared template sections (33.5% overlap with `packers-and-movers-in-pakur`, 17 copied blocks); Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 43 | `/packers-and-movers-in-koderma` | Y | 2350 | 4 | 6.0% | 2 | 10 | 4 (3b/1n/0r) | 273i / 1c | Strip 10 AI cliché phrases; rewrite in plain first-person mover voice; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 44 | `/packers-and-movers-in-jamshedpur` | Y | 2728 | 4 | 22.3% (`packers-and-movers-in-godda`) | 11 | 13 | 24 (21b/3n/0r) | 268i / 1c | De-duplicate 11 repeated boilerplate blocks (22.3% overlap vs `packers-and-movers-in-godda`); Strip 13 AI cliché phrases; rewrite in plain first-person mover voice; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 45 | `/packers-and-movers-in-gharwha` | Y | 2719 | 4 | 14.6% (`packers-and-movers-in-gumla`) | 6 | 15 | 3 (2b/1n/0r) | 242i / 1c | Strip 15 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 46 | `/packers-and-movers-in-simdega` | Y | 2114 | 4 | 1.2% | 0 | 11 | 6 (5b/1n/0r) | 214i / 1c | Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 47 | `/packers-and-movers-in-khunti` | Y | 2409 | 4 | 6.4% | 2 | 8 | 3 (2b/1n/0r) | 156i / 1c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 48 | `/packers-and-movers-in-saraikela-kharsawan` | Y | 2167 | 4 | 34.4% (`packers-and-movers-in-pakur`) | 18 | 11 | 4 (3b/1n/0r) | 129i / 1c | Rewrite shared template sections (34.4% overlap with `packers-and-movers-in-pakur`, 18 copied blocks); Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 49 | `/packers-and-movers-in-hazaribagh` | Y | 2767 | 4 | 22.0% (`packers-and-movers-in-godda`) | 15 | 11 | 16 (14b/2n/0r) | 689i / 0c | De-duplicate 15 repeated boilerplate blocks (22.0% overlap vs `packers-and-movers-in-godda`); Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 50 | `/packers-and-movers-in-palamu` | Y | 2078 | 4 | 39.2% (`packers-and-movers-in-pakur`) | 18 | 10 | 4 (3b/1n/0r) | 217i / 0c | Rewrite shared template sections (39.2% overlap with `packers-and-movers-in-pakur`, 18 copied blocks); Strip 10 AI cliché phrases; rewrite in plain first-person mover voice; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 51 | `/packers-and-movers-in-jamtara` | Y | 2495 | 4 | 33.0% (`packers-and-movers-in-gumla`) | 18 | 11 | 3 (2b/1n/0r) | 215i / 0c | Rewrite shared template sections (33.0% overlap with `packers-and-movers-in-gumla`, 18 copied blocks); Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 52 | `/packers-and-movers-in-pakur` | Y | 2110 | 4 | 39.2% (`packers-and-movers-in-palamu`) | 18 | 9 | 7 (6b/1n/0r) | 201i / 0c | Rewrite shared template sections (39.2% overlap with `packers-and-movers-in-palamu`, 18 copied blocks); Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 53 | `/packers-and-movers-in-chatra` | Y | 2703 | 4 | 14.2% (`packers-and-movers-in-chaibasa`) | 5 | 5 | 3 (2b/1n/0r) | 192i / 0c | Replace 5 generic AI phrases with real operational details; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 54 | `/packers-and-movers-in-gumla` | Y | 2583 | 4 | 33.0% (`packers-and-movers-in-jamtara`) | 16 | 10 | 3 (2b/1n/0r) | 135i / 0c | Rewrite shared template sections (33.0% overlap with `packers-and-movers-in-jamtara`, 16 copied blocks); Strip 10 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |
| 55 | `/packers-and-movers-in-lohardaga` | Y | 2107 | 4 | 34.2% (`packers-and-movers-in-pakur`) | 12 | 8 | 3 (2b/1n/0r) | 101i / 0c | Rewrite shared template sections (34.2% overlap with `packers-and-movers-in-pakur`, 12 copied blocks); Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Add real local move example, housing colony/sector access notes, dispatch timing from Ranchi/Bokaro & local FAQs |

### 5.4 Jharkhand & Corridor Route Pages (27 Pages)

| # | Slug | Idx | Words | Imgs | MaxDup% (Closest Peer) | DupBlks | AI Clichés | Inlinks (Tot / Body) | 16m GSC (Imp/Clk) | Exact Planned Change |
|---:|---|---|---:|---:|---|---:|---:|---|---|---|
| 56 | `/hazaribagh-to-kolkata-packers-and-movers` | Y | 1530 | 3 | 0.7% | 0 | 5 | 1 (1b/0n/0r) | 31i / 5c | Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 57 | `/giridih-to-bangalore-packers-and-movers` | Y | 1597 | 4 | 0.3% | 0 | 10 | 1 (1b/0n/0r) | 29i / 3c | Strip 10 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 58 | `/bardhaman-to-ranchi-packers-and-movers` | Y | 2153 | 4 | 5.3% | 5 | 9 | 0 (0b/0n/0r) | 13i / 3c | Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; CRITICAL ORPHAN: add contextual link from `jharkhand-service-areas` / parent district hub / `blog`; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 59 | `/ranchi-to-daltonganj-packers-and-movers` | Y | 2264 | 4 | 10.4% (`ranchi-to-koderma-packers-and-movers`) | 1 | 5 | 6 (6b/0n/0r) | 98i / 2c | Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 60 | `/garhwa-to-ranchi-packers-and-movers` | Y | 2675 | 4 | 5.3% | 5 | 11 | 0 (0b/0n/0r) | 53i / 2c | Strip 11 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; CRITICAL ORPHAN: add contextual link from `jharkhand-service-areas` / parent district hub / `blog`; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 61 | `/hazaribagh-to-ranchi-packers-and-movers` | Y | 2733 | 3 | 0.6% | 0 | 7 | 2 (2b/0n/0r) | 46i / 2c | Replace 7 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 62 | `/ranchi-to-asansol-packers-and-movers` | Y | 2035 | 4 | 0.7% | 0 | 7 | 1 (1b/0n/0r) | 28i / 2c | Replace 7 generic AI phrases with real operational details; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 63 | `/patna-to-ranchi-packers-and-movers` | Y | 2428 | 4 | 0.7% | 0 | 9 | 18 (18b/0n/0r) | 72i / 1c | Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 64 | `/ranchi-to-koderma-packers-and-movers` | Y | 2135 | 4 | 10.4% (`ranchi-to-daltonganj-packers-and-movers`) | 1 | 8 | 6 (6b/0n/0r) | 53i / 1c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 65 | `/dhanbad-to-kolkata-packers-and-movers` | Y | 1553 | 3 | 2.9% | 1 | 7 | 2 (2b/0n/0r) | 49i / 1c | Replace 7 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 66 | `/raipur-to-jamshedpur-packers-and-movers` | Y | 1633 | 4 | 0.3% | 0 | 12 | 0 (0b/0n/0r) | 5i / 1c | Strip 12 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; CRITICAL ORPHAN: add contextual link from `jharkhand-service-areas` / parent district hub / `blog`; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 67 | `/ranchi-to-ramgarh-packers-and-movers` | Y | 2178 | 4 | 4.7% | 0 | 5 | 1 (1b/0n/0r) | 92i / 0c | Replace 5 generic AI phrases with real operational details; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 68 | `/ranchi-to-dumka-packers-and-movers` | Y | 2249 | 4 | 5.2% | 0 | 8 | 5 (5b/0n/0r) | 65i / 0c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 69 | `/ranchi-to-giridih-packers-and-movers` | Y | 2183 | 4 | 5.2% | 0 | 8 | 3 (3b/0n/0r) | 49i / 0c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 70 | `/ranchi-to-deoghar-packers-and-movers` | Y | 1663 | 5 | 1.9% | 0 | 5 | 4 (4b/0n/0r) | 38i / 0c | Replace 5 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 71 | `/ranchi-to-bokaro-packers-and-movers` | Y | 2262 | 1 | 8.7% | 6 | 7 | 9 (9b/0n/0r) | 30i / 0c | Replace 7 generic AI phrases with real operational details; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 72 | `/ranchi-to-bhubaneswar-packers-and-movers` | Y | 1917 | 1 | 9.5% | 7 | 6 | 3 (3b/0n/0r) | 28i / 0c | Replace 6 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 73 | `/ranchi-to-pune-packers-and-movers` | Y | 2227 | 1 | 23.9% (`ranchi-to-chennai-packers-and-movers`) | 10 | 8 | 5 (5b/0n/0r) | 27i / 0c | De-duplicate 10 repeated boilerplate blocks (23.9% overlap vs `ranchi-to-chennai-packers-and-movers`); Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 74 | `/ranchi-to-dhanbad-packers-and-movers` | Y | 3229 | 2 | 3.7% | 0 | 8 | 13 (13b/0n/0r) | 10i / 0c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 75 | `/ranchi-to-jamshedpur-packers-and-movers` | Y | 3670 | 3 | 5.3% | 2 | 15 | 8 (8b/0n/0r) | 6i / 0c | Strip 15 AI cliché phrases; rewrite in plain first-person mover voice; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 76 | `/ranchi-to-kolkata-packers-and-movers` | Y | 3602 | 3 | 5.3% | 2 | 10 | 16 (16b/0n/0r) | 6i / 0c | Strip 10 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 77 | `/ranchi-to-delhi-packers-and-movers` | Y | 3611 | 2 | 17.8% (`ranchi-to-hyderabad-packers-and-movers`) | 4 | 9 | 14 (14b/0n/0r) | 4i / 0c | De-duplicate 4 repeated boilerplate blocks (17.8% overlap vs `ranchi-to-hyderabad-packers-and-movers`); Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 78 | `/ranchi-to-bangalore-packers-and-movers` | Y | 2768 | 2 | 2.0% | 0 | 3 | 12 (12b/0n/0r) | 3i / 0c | Replace 3 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 79 | `/ranchi-to-hyderabad-packers-and-movers` | Y | 3551 | 2 | 17.8% (`ranchi-to-delhi-packers-and-movers`) | 4 | 9 | 9 (9b/0n/0r) | 3i / 0c | De-duplicate 4 repeated boilerplate blocks (17.8% overlap vs `ranchi-to-delhi-packers-and-movers`); Strip 9 AI cliché phrases; rewrite in plain first-person mover voice; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 80 | `/ranchi-to-chennai-packers-and-movers` | Y | 1990 | 1 | 23.9% (`ranchi-to-pune-packers-and-movers`) | 13 | 13 | 1 (1b/0n/0r) | 0i / 0c | De-duplicate 13 repeated boilerplate blocks (23.9% overlap vs `ranchi-to-pune-packers-and-movers`); Strip 13 AI cliché phrases; rewrite in plain first-person mover voice; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 81 | `/ranchi-to-lucknow-packers-and-movers` | Y | 1940 | 2 | 0.9% | 0 | 6 | 0 (0b/0n/0r) | 0i / 0c | Replace 6 generic AI phrases with real operational details; Swap overused generic truck photo for real local/corridor photo when new photos are uploaded; CRITICAL ORPHAN: add contextual link from `jharkhand-service-areas` / parent district hub / `blog`; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |
| 82 | `/ranchi-to-mumbai-packers-and-movers` | Y | 1983 | 1 | 19.6% (`ranchi-to-chennai-packers-and-movers`) | 8 | 5 | 6 (6b/0n/0r) | 0i / 0c | De-duplicate 8 repeated boilerplate blocks (19.6% overlap vs `ranchi-to-chennai-packers-and-movers`); Replace 5 generic AI phrases with real operational details; Add actual highway corridor notes, toll/delivery window, truck type options & real route cost breakdown |

### 5.5 Specialty Service Pages (8 Pages)

| # | Slug | Idx | Words | Imgs | MaxDup% (Closest Peer) | DupBlks | AI Clichés | Inlinks (Tot / Body) | 16m GSC (Imp/Clk) | Exact Planned Change |
|---:|---|---|---:|---:|---|---:|---:|---|---|---|
| 83 | `/tempo-service-in-ranchi` | Y | 1062 | 4 | 0.3% | 0 | 1 | 7 (5b/2n/0r) | 426i / 9c | Show real crew process, packing specs & Ranchi/Jharkhand case examples |
| 84 | `/single-item-furniture-shifting-service` | Y | 1829 | 4 | 1.3% | 0 | 8 | 8 (8b/0n/0r) | 219i / 7c | Strip 8 AI cliché phrases; rewrite in plain first-person mover voice; Show real crew process, packing specs & Ranchi/Jharkhand case examples |
| 85 | `/defence-and-army-cantt-relocation-ranchi` | Y | 1003 | 4 | 0.1% | 0 | 1 | 10 (9b/1n/0r) | 1051i / 6c | Show real crew process, packing specs & Ranchi/Jharkhand case examples |
| 86 | `/bike-transport-in-dumka` | Y | 2032 | 3 | 23.4% (`bike-transport-in-dhanbad`) | 7 | 4 | 1 (1b/0n/0r) | 59i / 3c | De-duplicate 7 repeated boilerplate blocks (23.4% overlap vs `bike-transport-in-dhanbad`); Replace 4 generic AI phrases with real operational details; Show real crew process, packing specs & Ranchi/Jharkhand case examples |
| 87 | `/bike-transport-in-dhanbad` | Y | 1598 | 3 | 23.4% (`bike-transport-in-dumka`) | 8 | 3 | 2 (2b/0n/0r) | 49i / 2c | De-duplicate 8 repeated boilerplate blocks (23.4% overlap vs `bike-transport-in-dumka`); Replace 3 generic AI phrases with real operational details; Show real crew process, packing specs & Ranchi/Jharkhand case examples |
| 88 | `/fragile-antique-and-piano-moving-service` | Y | 1687 | 4 | 1.3% | 0 | 2 | 4 (4b/0n/0r) | 146i / 1c | Show real crew process, packing specs & Ranchi/Jharkhand case examples |
| 89 | `/plant-and-pet-relocation-services-ranchi` | Y | 987 | 4 | 0.6% | 0 | 3 | 3 (3b/0n/0r) | 4i / 1c | Replace 3 generic AI phrases with real operational details; Show real crew process, packing specs & Ranchi/Jharkhand case examples |
| 90 | `/student-relocation-services-ranchi` | Y | 1082 | 4 | 0.3% | 0 | 3 | 2 (2b/0n/0r) | 46i / 0c | Replace 3 generic AI phrases with real operational details; Show real crew process, packing specs & Ranchi/Jharkhand case examples |

### 5.6 Moving & IBA Guides (12 Pages)

| # | Slug | Idx | Words | Imgs | MaxDup% (Closest Peer) | DupBlks | AI Clichés | Inlinks (Tot / Body) | 16m GSC (Imp/Clk) | Exact Planned Change |
|---:|---|---|---:|---:|---|---:|---:|---|---|---|
| 91 | `/iba-approved-packers-and-movers-bill-format` | Y | 1773 | 4 | 1.6% | 1 | 3 | 4 (3b/1n/0r) | 107i / 6c | Replace 3 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 92 | `/transfer-allowance-reimbursement-guide` | Y | 1607 | 4 | 0.4% | 0 | 1 | 9 (9b/0n/0r) | 161i / 5c | Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 93 | `/moving-checklist-pdf-download` | Y | 1032 | 4 | 1.0% | 0 | 3 | 39 (10b/0n/29r) | 170i / 3c | Replace 3 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 94 | `/packers-and-movers-gst-rate` | Y | 1879 | 4 | 1.6% | 1 | 4 | 2 (2b/0n/0r) | 326i / 1c | Replace 4 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 95 | `/how-to-pack-electronics` | Y | 1754 | 4 | 1.6% | 0 | 5 | 2 (2b/0n/0r) | 9i / 1c | Replace 5 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 96 | `/ranchi-neighbourhoods-guide` | Y | 1711 | 4 | 0.9% | 0 | 5 | 1 (1b/0n/0r) | 367i / 0c | Replace 5 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 97 | `/how-to-pack-kitchen-for-moving` | Y | 1653 | 4 | 1.8% | 1 | 0 | 3 (3b/0n/0r) | 54i / 0c | Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 98 | `/insurance-household-goods-transit-guide` | Y | 1596 | 4 | 0.8% | 0 | 4 | 3 (3b/0n/0r) | 43i / 0c | Replace 4 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 99 | `/how-to-unpack-after-moving` | Y | 1616 | 4 | 1.8% | 1 | 4 | 1 (1b/0n/0r) | 36i / 0c | Replace 4 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 100 | `/complete-guide-home-shifting-ranchi` | Y | 1723 | 4 | 1.5% | 0 | 5 | 6 (6b/0n/0r) | 34i / 0c | Replace 5 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 101 | `/iba-approved-packers-and-movers-in-ranchi` | Y | 1054 | 4 | 0.5% | 0 | 2 | 5 (3b/2n/0r) | 26i / 0c | Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 102 | `/how-to-choose-packers-and-movers` | Y | 1612 | 4 | 0.6% | 0 | 1 | 4 (4b/0n/0r) | 0i / 0c | Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |

### 5.7 Route Relocation Guides (2 Pages)

| # | Slug | Idx | Words | Imgs | MaxDup% (Closest Peer) | DupBlks | AI Clichés | Inlinks (Tot / Body) | 16m GSC (Imp/Clk) | Exact Planned Change |
|---:|---|---|---:|---:|---|---:|---:|---|---|---|
| 103 | `/ranchi-to-siliguri-relocation-guide` | Y | 1676 | 4 | 0.6% | 0 | 7 | 2 (2b/0n/0r) | 34i / 1c | Replace 7 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |
| 104 | `/ranchi-to-bhopal-relocation-guide` | Y | 1600 | 4 | 0.6% | 0 | 6 | 1 (1b/0n/0r) | 20i / 1c | Replace 6 generic AI phrases with real operational details; Ensure step-by-step practical checklist + real cost/document examples + link to related calculator/service |

---

## 6. Recommended Execution Priority (When You Approve Content Editing)

### Wave 1: Fix Immediate Technical/Content Weak Spots (Lowest Risk, Highest Impact)
1. **Expand `jharkhand-service-areas`** (`254` words -> `700+` words) and add links to the **`4` orphan routes** (`bardhaman-to-ranchi`, `garhwa-to-ranchi`, `raipur-to-jamshedpur`, `ranchi-to-lucknow`) + add 1 Jharkhand hub office/truck photo.
2. **Add real office/team photos** to **`contact`** (`0` images) and **`blog`** (`0` images).
3. **Rewrite the `10` highest-duplication district & town pages (`25.9%–39.2%` identical template text):** `pakur`, `palamu`, `madhupur`, `manoharpur`, `saraikela-kharsawan`, `lohardaga`, `ramgarh`, `gumla`, `jamtara`, `godda` — delete all `12–18` repeated boilerplate paragraphs and replace with crisp, non-AI, district-specific content (`900–1,300` words each).

### Wave 2: De-Template Remaining Districts, Routes & High-Cliché Money Pages
4. **Rewrite `13` moderate-overlap pages (`15%–24.9%`)** including `ranchi-to-chennai`, `ranchi-to-pune`, `latehar`, `bike-transport-in-dhanbad`, `bike-transport-in-dumka`, `jamshedpur`, `hazaribagh`, `deoghar`, `dumka`, `ranchi-to-mumbai`, `ranchi-to-delhi`, `ranchi-to-hyderabad`, `giridih`.
5. **Humanize top commercial pages with `10–18` AI clichés:** `insurance-service`, `residential-shifting`, `business-shifting`, `gharwha`, `chandil`, `chaibasa`, `ranchi-to-jamshedpur`, `raipur-to-jamshedpur`, `garhwa-to-ranchi`.

### Wave 3: Real Photo Swap & Clean Asset Hygiene
6. Replace `safe-transit-container-truck-ranchi.webp` (`57` uses) and `door-to-door-delivery-truck-jharkhand.webp` (`44` uses) across Jharkhand hubs/routes as real city & crew photos are added, and remove the `26` unused `.jpg` duplicate files on disk.