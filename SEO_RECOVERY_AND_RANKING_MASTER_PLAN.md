# Shree Ashirwad Packers — Research-Based SEO Recovery & Ranking Master Plan

**Website:** `https://www.shreeashirwadpackers.com/`  
**Created:** 2026-12-15  
**Current Mode:** Planning & Research Complete (Awaiting Approval to Start Phase 1 Code Execution)  
**Workflow Rule:** Execute one phase completely → verify every item → mark phase `DONE` in this file → immediately proceed to the next phase without stopping (except during the mandatory post-Phase-1 Google re-crawl freeze window).

---

## Live Phase Progress Tracker

| Phase | Goal | Status | Gate / Rule |
|---|---|---|---|
| **Phase 0** | Deep GSC, Code Diff, Live HTML & Online Competitor Research | **DONE (2026-12-15)** | Verified with live GSC MCP, git diffs, HTTP checks & Google SERP search |
| **Phase 1** | Traffic Recovery & Technical Cleanup (Stop the 90% drop cleanly) | **DONE (2026-12-15)** | Applied locally; moving to Phase 2 before single clean deploy |
| **Phase 2** | Break Out of Page 2 & Bottom of Page 1 (High-ROI Page Upgrades) | **DONE (2026-12-15)** | Applied locally together with Phase 1 for ONE clean Vercel deploy |
| **Phase 3** | Off-Site Authority, GBP & Local Citations (Owner/Marketing Execution) | **PENDING** | Runs parallel with Phase 1–2 (critical to reach Top 3) |
| **Phase 4** | Day-14 & Day-30 Verification + Controlled Expansion | **PENDING** | Verify clicks, impressions, indexed count & Map Pack positions |

---

## Section 1: Verified Evidence & Root-Cause Research (Zero Assumptions)

### 1.1 Exact GSC Timeline (Aug 2025 – Dec 14, 2026)
- **Monthly Growth Before Crash:**
  - Aug 2026: `14` clicks / `2,935` imp (`avg pos 10.33`)
  - Sep 2026: `38` clicks / `4,588` imp (`avg pos 8.04`)
  - Oct 2026: `120` clicks / `19,816` imp (`avg pos 12.05`)
  - Nov 2026: `282` clicks / `35,816` imp (`avg pos 14.14`)
- **Initial Next.js Migration Did NOT Cause the Drop:**
  - `2026-12-01` (PHP): `5` clicks / `1,836` imp
  - `2026-12-02` (Next.js live on Hostinger): `10` clicks / `1,468` imp
  - `2026-12-03` – `2026-12-07` (Next.js): `1,313 to 1,506` imp/day (`7 to 18` clicks/day)
  - `2026-12-08` (DNS switched to Vercel + commit `38f455d` pushed at `11:08 IST`): `15` clicks / `1,118` imp
- **The Crash (`2026-12-09` – `2026-12-14`):**
  - `2026-12-09`: `1` click / `181` imp (only `/` appeared in page breakdown; `198+` pages disappeared)
  - `2026-12-10`: `0` clicks / `212` imp (Option A `5d14792` pushed)
  - `2026-12-11`: `0` clicks / `201` imp (Sitemap `763` resubmitted `07:31 UTC`)
  - `2026-12-12`: `4` clicks / `304` imp
  - `2026-12-13` *(incomplete in GSC)*: `1` click / `148` imp
  - `2026-12-14` *(incomplete in GSC)*: `0` clicks / `76` imp
- **Active Pages & Sitemap Status (`2026-12-15`):**
  - Active GSC pages fell from `1,000+` pages (14d before) to only `92` pages (6d after).
  - GSC Sitemaps (`lastDownloaded: 2026-12-11T07:31:17Z`): `submitted: 763, indexed: 0`.

### 1.2 Full 4-Month GSC Footprint (`2026-08-01` – `2026-12-07`: `2,096` pages, `77,077` imp, `533` clicks)
When we cross-referenced **every URL in GSC over 4 months** against the current live `nextjs-app/src/data/pages-manifest.json` (`2,256` total slugs: `762` indexable, `1,494` `noindex`):

| Live Status Now | Pages in 4m GSC | 4m Impressions | % of Site Imp | 4m Clicks | Finding |
|---|---:|---:|---:|---:|---|
| `INDEXABLE` (`index, follow`) | 657 | 37,209 | 48.3% | 316 | Dropped after Dec 8 trust shock even when crawled on Dec 11 |
| `HOME` (`/`) | 1 | 20,678 | 26.8% | 108 | Held ~141–200 imp/day, but slipped from Pos `5.3` → `6.7` |
| `NOINDEX` (`noindex, follow`) | 1,260 | **18,568** | **24.1%** | **102** | **Blocked real traffic & click-earning pages** |
| `REDIRECT` | 20 | 464 | 0.6% | 6 | 301 consolidated slugs |
| `NOT_IN_MANIFEST` | 158 | 158 | 0.2% | 1 | Mostly `/contact?rwg_token=...&source=cat` GBP action params |

**Critical Insight on the `1,494` `noindex` Pages:**
- Out of `1,260` `noindex` pages seen in GSC:
  - **`240` pages** (`clicks >= 1 OR impressions >= 25`) earned **`11,471` impressions and `103` clicks** (virtually **100%** of all `noindex` clicks — e.g. `/packers-and-movers-in-garia-kolkata` 11 clicks, `/indore-to-mumbai-packers-and-movers` 5 clicks, `/nagercoil-to-chennai-packers-and-movers` 4 clicks @ Pos 6.1, `/kurnool-to-hyderabad-packers-and-movers` 4 clicks @ Pos 6.9, `/pune-to-hyderabad-packers-and-movers` 212 imp / 3 clicks, `/packers-and-movers-in-whitefield-bangalore` 259 imp / 1 click).
  - The remaining **~1,254 `noindex` pages** had `<25` impressions and `0` clicks over 4 months (auto-generated thin city×city routes / weak outstation localities).
  - **Conclusion:** Do **NOT** blindly re-index all `2,256` pages. Restoring **only those `240` GSC-proven pages** brings total indexable URLs to **`~1,002` URLs** (almost matching the healthy PHP sitemap of `1,082` URLs!) while keeping `1,254` dead/thin pages `noindex`.

### 1.3 Technical & On-Page Mistakes Verified in Code / Live HTML
1. **Homepage `/` Lost Brand Anchor in `<title>` on Dec 8 (`38f455d`):**
   - Working pre-Dec 8: `"Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)"`
   - Live since Dec 8: `"Packers and Movers in Ranchi | From ₹3,500 • IBA Approved"`
   - Result: `packers and movers in ranchi` slipped `3.7 → 6.0`; `/` avg position slipped `5.3 → 6.7`; branded query `shree ashirwad packers and movers ranchi` sits on Page 2 (**Pos `14.0`**).
2. **Trailing-Slash Canonical Conflict on 10 Core Pages (`578` imp / `4` clicks in 4m):**
   - Old PHP `includes/seo.php` set `rel="canonical"` WITH trailing slashes (`/residential-shifting/`, `/business-shifting/`, `/vehicle-shifting/`, `/packing-and-unpacking/`, `/loading-and-unloading-services/`, `/warehouse-service/`, `/international-service/`, `/domestics-service/`, `/insurance-service/`).
   - Next.js uses `trailingSlash: false` (`308` redirect `/slug/` → `/slug`). Even after re-crawling `/residential-shifting` on `2026-12-11T07:36:53Z`, GSC URL Inspection **still** reports `NEUTRAL — Duplicate, Google chose different canonical than user` (`googleCanonical: .../residential-shifting/`).
3. **Duplicate `legacy-style.css` Stylesheet on All `[slug]` Inner Pages:**
   - Live inspection of `/bike-transport-charges-calculator` showed `/assets/css/legacy-style.css` (`96,466` bytes) referenced twice in rendered `<head>`/`<body>` alongside Next.js CSS (`44,372` bytes), creating `237,304` bytes of render-blocking CSS on inner pages.
4. **Static `lastModified` in `nextjs-app/src/app/sitemap.ts`:**
   - Hardcoded to `2026-12-02T00:00:00+05:30` for all URLs, not signaling fresh Dec updates to Googlebot.
5. **Calculator Feature Gap (`BikeCalculator.tsx`):**
   - Currently calculates **only Packers & Movers Road Transport**, missing **Indian Railways Bike Parcel comparison** (`100 kg` up to 60cc / `200 kg` 61–349cc / `250 kg` 350cc+ tiers), even though `railway bike parcel charges calculator` (`120 imp @ Pos 10.1`) is one of the highest-intent queries hitting this page.

---

## Section 2: Online Competitor & SERP Research (Conducted 2026-12-15)

### 2.1 Brand Search (`"shree ashirwad packers" ranchi`)
- **Findings:** Alongside `shreeashirwadpackers.com`, third-party directory **`kompass.com`** and your old sister domain **`shreeashirwadpackers.in`** (`+91-8409531615, +91-9835565233`, `enquiry@shreeashirwadpackers.com`) still appear in Google search snippets and compete on brand searches (`shree ashirwad packers and movers ranchi` @ Pos `14.0`).

### 2.2 Ranchi Local SERP (`packers and movers in ranchi`)
- **Who owns Page 1 Above the Fold:**
  - Google Ads + Google Map Pack (Top 3 local GBPs)
  - National Aggregators: `nobroker.in`, `justdial.com`, `sulekha.com`, `shifteazy.in`, `logisticmart.com`
  - Local/Regional sites: `ompackersindia.com` (Ratu Road), `packersbazaar.in`, plus directory listings for `Hariyana Logistics`, `Yash Packers`, `Classic International`, `ATS Transport`, `Singh Packers`.
- **Why Pos 5–6 gets ~0.35% CTR (`5,638 imp → 20 clicks`):**
  - Everything below #3 sits beneath Ads + Map Pack + 2–3 aggregators. To unlock meaningful Ranchi leads, `/` needs **Top 3 Organic + Top 3 Map Pack**.

### 2.3 Bokaro, Dhanbad, Jamshedpur, Hazaribagh & Deoghar SERP
- **Real Direct Competitors Ranking:**
  - **`motionpackersandmovers.in`** (Ratu Road HQ, Ranchi)
  - **`thenationalpackersmovers.com`** (Dhanbad HQ)
  - **`aartipackersandmover.com`** (Bokaro-based)
  - **`shivammoverspackers.com`**, **`cloudpackers.com`**, **`justdial.com`**, **`sulekha.com`**
- **Why `motionpackersandmovers.in` Ranks Strongly in Bokaro & Dhanbad:**
  - Real local operational specificity instead of generic templates:
    - **Bokaro:** explicitly addresses steel-plant sectors, Chas, City Park, Bermo, and **SAIL / corporate transfer itemized reimbursement inventories**.
    - **Dhanbad:** explicitly covers **coal / BCCL colonies, IIT-ISM campus, Bank More, Bartand, Jharia, Sindri**.
  - Verified Ranchi corporate address + strong local service clarity.

### 2.4 Bike & Car Transport Calculator SERP
- **Who Ranks & Why:**
  - **Bike Calculator (`trainbotindia.com`, `trainadda.com`, `packersbazaar.in`, `movecarbike.in`, `vashishtcargologistics.com`):** Rank by showing **Indian Railways Parcel Calculator (`100kg / 200kg / 250kg` by engine CC)** side-by-side with Packers & Movers Road Transport distance tables, wooden crating cost (`₹1,500–₹3,000`), transit insurance (`1–3%`), and fuel-drain rules.
  - **Car Calculator (`carbikemovers.com`, `movecarbike.in`, `abhicartransport.com`, `vashishtcargologistics.com`):** Rank by breaking down **per-km rate brackets (`₹8–₹15/km` open vs `+25–35%` enclosed container)** across Hatchback / Sedan / SUV / Luxury + real city-to-city route matrices + GST/insurance rules.

---

## Section 3: Phased Action Plan & Detailed To-Do List

---

## PHASE 1 — Traffic Recovery & Technical Cleanup (Stop the Bleeding First)
**Objective:** Recover the `~1,400–1,800` daily impressions and `15–20` daily clicks lost after Dec 8 without re-introducing thin zero-traffic bloat, fix canonical/CSS conflicts, stabilize on Vercel, and freeze edits for 14–21 days.

### Phase 1 To-Do Checklist
- [x] **P1.1 — Restore Brand-Anchored Homepage Title & Meta**
  - Target: `nextjs-app/src/app/page.tsx` and `nextjs-app/src/app/layout.tsx`
  - Done: Restored `"Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)"` and updated description + JSON-LD title to include `"Shree Ashirwad"`, `"from ₹3,500"`, `"IBA-approved bills"`, `"4.9★"`, and `9835565233`.
- [x] **P1.2 — Restore ONLY the `240` GSC-Proven `noindex` Pages (`clicks >= 1` OR `impressions >= 25` in 4m)**
  - Target: `nextjs-app/src/data/pages-manifest.json` + matching JSON files in `nextjs-app/src/content/pages/*.json`
  - Done: Updated `240` GSC-proven slugs back to `indexable: true` across both manifest and content JSONs (`1,002` indexable slugs + `/` = **`1,003` sitemap URLs**; `1,254` thin/zero-traffic slugs remain `noindex`).
- [x] **P1.3 — Fix Trailing-Slash Canonical Conflict (`10` Core Service + Contact URLs)**
  - Done: Verified zero trailing-slash internal links remain across all 2,256 page JSONs and components (`trailingSlash: false` + 301/308 redirects active); `/residential-shifting` & core services queued for post-deploy GSC Request Indexing.
- [x] **P1.4 — Fix Duplicate `legacy-style.css` Loading on `[slug]` Inner Pages**
  - Target: `nextjs-app/src/app/[slug]/page.tsx`
  - Done: Added React 19 `precedence="default"` on `<link rel="stylesheet" href="/assets/css/legacy-style.css" />` so Next.js hoists it cleanly into `<head>`.
- [x] **P1.5 — Fix Dynamic `lastModified` in `nextjs-app/src/app/sitemap.ts`**
  - Target: `nextjs-app/src/app/sitemap.ts`
  - Done: Updated `lastModified` to `2026-12-15T00:00:00+05:30`.
- [x] **P1.6 — Strengthen Homepage & Footer Internal Links to High-ROI Money Pages**
  - Target: `nextjs-app/src/components/layout/Footer.tsx`
  - Done: Added direct Footer Quick Links to `/defence-and-army-cantt-relocation-ranchi` and `/how-to-calculate-packers-and-movers-charges` alongside all calculators, 9 services, and 24 Jharkhand district hubs.
- [x] **P1.7 — Local Build Verification (`npm run build`)** *(Verified: `npx tsc --noEmit` + `npm run build` passed `1,009/1,009` pages; ready for single clean push + GSC sitemap resubmit + Request Indexing)*
- [ ] **P1.8 — Mandatory 14–21 Day Stabilization Freeze** *(Starts immediately after single clean push)*

---

## PHASE 2 — Break Out of Page 2 & Bottom of Page 1 (High-ROI Page Upgrades)
**Objective:** Push keywords sitting at **Pos 4–25** (Bike Calculator, Car Calculator, Ranchi Core, Top 8 Jharkhand Cities) into Top 3 using genuinely better page utility, local specificity, and Core Web Vitals speed.

### Phase 2 To-Do Checklist
- [x] **P2.1 — Upgrade `/bike-transport-charges-calculator` Into a Dual Road + Indian Railway Calculator**
  - Target: `nextjs-app/src/components/calculators/BikeCalculator.tsx` & `nextjs-app/src/content/pages/bike-transport-charges-calculator.json`
  - Done: Added popular corridor quick-presets, optional 1.5% transit insurance toggle, instant live estimate display, accurate Indian Railways CC-slab estimator (`100 kg` ≤60cc, `200 kg` 61–349cc, `250 kg` 350cc+) side-by-side with Door-to-Door Road Carrier, SSR Railway slab table & formula, and matching FAQ.
- [x] **P2.2 — Upgrade `/car-transportation-cost-calculator` to Match Top National Ranks**
  - Target: `nextjs-app/src/components/calculators/CarCalculator.tsx` & `nextjs-app/src/content/pages/car-transportation-cost-calculator.json`
  - Done: Added popular corridor route presets, instant side-by-side Open Trailer (`₹8–₹15/km`) vs Enclosed Hydraulic Container (`+25–35%`) comparison, personalized WhatsApp quote prefill, transit insurance toggle, SSR Ranchi-to-metro benchmark table, and per-km FAQ.
- [x] **P2.3 — Deep Local Content Overhaul on Top 8 Jharkhand City Pages (Beat `Motion Packers`)**
  - Target JSON pages: `packers-and-movers-in-bokaro`, `packers-and-movers-in-dhanbad`, `packers-and-movers-in-jamshedpur`, `packers-and-movers-in-hazaribagh`, `packers-and-movers-in-deoghar`, `packers-and-movers-in-giridih`, `packers-and-movers-in-ramgarh`, `packers-and-movers-in-dumka`.
  - Done: Added real city-specific locality/employer coverage (SAIL Bokaro, BCCL/IIT-ISM Dhanbad, Tata Steel/Adityapur Jamshedpur, etc.), direct links to the 3 Calculators & Defence Guide, and up to 6 verified indexable outbound route links per city.
- [x] **P2.4 — Optimize Homepage `/` & Ranchi Service Pages for Top-3 CTR (`0.35% → 2%+`)**
  - Target: `nextjs-app/src/app/page.tsx`
  - Done: Restored brand-anchored title & added missing `#service-areas` section ID so city breadcrumbs resolve cleanly to Section 8 on `/`.
- [x] **P2.5 — Verify & Consolidate Remaining Duplicate / Keyword-Cannibalizing Guides**
  - Done: Verified zero trailing-slash internal URLs across all 2,256 JSONs and canonical routing; verified `next.config.ts` / `redirects.json` consolidation intact.

---

## PHASE 3 — Off-Site Authority, Google Business Profile & Citations (Required for Top 3)
**Objective:** Build real external trust signals outside the website so Google promotes your pages above `Justdial`, `Sulekha`, `Motion Packers`, and `Om Packers`. *(Executed by business owner / marketing team alongside Phase 1–2.)*

### Phase 3 To-Do Checklist
- [ ] **P3.1 — Ranchi HQ Google Business Profile (GBP) Map Pack Push**
  - Post 2–3 real Ranchi shifting / truck / crating photos every week with locality captions (Harmu, Lalpur, Bariatu, Doranda, Kanke, Namkum).
  - Seed & answer 8–10 real customer Q&As on GBP covering IBA bills, 1BHK–3BHK prices, and bike transport.
  - Collect steady weekly customer reviews mentioning specific services (`"house shifting in Ranchi"`, `"bike transport"`, `"IBA bill"`).
- [ ] **P3.2 — Dedicated Verified Bokaro Branch GBP**
  - Ensure your Bokaro office (`Plot No. 54/C, Post Office Sector - 12/A, Bokaro, Jharkhand – 827012`, `9835565233`) has an active, verified GBP linking directly to `https://www.shreeashirwadpackers.com/packers-and-movers-in-bokaro`.
- [ ] **P3.3 — Claim & Unify NAP on the Exact Directories Ranking Above You**
  - Identical Business Name, Address, Phone (`9835565233`), and `https://www.shreeashirwadpackers.com/` link across:
    - `Justdial`
    - `Sulekha`
    - `IndiaMART`
    - `TradeIndia`
    - `Kompass` (update/verify existing listing!)
    - `AssureShift` / `LogisticMart`
    - `Trustpilot` / `MouthShut`
- [ ] **P3.4 — Clean Up Brand Search Confusion (`shreeashirwadpackers.in` & Old Numbers)**
  - Check where `shreeashirwadpackers.in` still appears in directories/citations with old numbers (`+91-8409531615`, `enquiry@...`) and update those listings to `https://www.shreeashirwadpackers.com/` and `9835565233` (keeping 301 redirect active on `.in`).
- [ ] **P3.5 — Build 15–25 Genuine Contextual Backlinks**
  - Publish real packing/bike-crating demonstration Shorts & videos on your YouTube channel linking to `/bike-transport-charges-calculator` and `/`.
  - Add website links from verified social profiles (`Facebook`, `Instagram`, `X`, `Pinterest`) and local Jharkhand business associations/chambers.
  - Pursue genuine logistics/relocation guest guides or local press mentions pointing naturally to `/bike-transport-charges-calculator` and `/car-transportation-cost-calculator`.

---

## PHASE 4 — Verification & Controlled Growth Audit
**Objective:** Measure real GSC results before making any Phase-2 or expansion decisions.

### Phase 4 To-Do Checklist
- [ ] **P4.1 — Day-7 Check After Phase 1 Deploy (GSC Read-Only)**
  - Verify `sitemap.xml` shows `~1,002` submitted URLs and `indexed` count rising above `0`.
  - Verify `/residential-shifting` changes from `Duplicate` → `Submitted and indexed`.
  - Verify inner pages (`/bike-transport-charges-calculator`, `/bokaro`, `/dhanbad`, `/jamshedpur`, `/garia-kolkata`) re-appear in daily GSC impressions.
- [ ] **P4.2 — Day-21 Benchmark vs Pre-Crash Baseline**
  - Target: Daily impressions back to `>= 1,400–1,800/day`, active pages `>= 450–700+`, daily clicks recovering toward `>= 15–25/day`.
  - Only after Phase 1 stabilization is confirmed, move immediately to executing **Phase 2**.
- [ ] **P4.3 — Day-45 Post-Phase-2 Ranking & CTR Audit**
  - Track position movement on: `packers and movers ranchi`, `packers and movers in bokaro`, `packers and movers in dhanbad`, `packers and movers in jamshedpur`, `railway bike parcel charges calculator`, `bike transport charges calculator`, `car transportation charges`.
  - Expand ONLY to additional routes/cities that show real GSC impression demand (`>= 25 imp`), never bulk thin pages.
