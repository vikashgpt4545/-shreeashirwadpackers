# Ranchi and Jharkhand SEO master plan

**Website:** https://www.shreeashirwadpackers.com/  
**Prepared:** 21 December 2026  
**Status:** Implemented locally on 21 December 2026; production deployment and live verification remain pending.  
**Objective:** A useful, credible website focused on Ranchi and genuine Jharkhand service coverage, with clear page purposes, reliable enquiries and sustainable organic, local and AI-search visibility.

This is the single active SEO plan. It replaces `SEO_RECOVERY_AND_RANKING_MASTER_PLAN.md` and `VERCEL_SEO_IMPLEMENTATION_PLAN.md`. The historical `COMPLETE_SEO_AUDIT_REPORT.md` remains an audit record, not an implementation instruction. Older `.planning/` records describe previous work and must not be treated as current SEO requirements or deployment evidence. In particular, do not restore their old phone numbers, mass-page strategy, or claims that previous phases were completed live.

## Local implementation record — 21 December 2026

The local site now has 105 HTML pages: Home plus 104 content pages. The content manifest marks 99 content pages for indexing, so the sitemap should contain 100 URLs including Home. Five policy/utility pages remain available with noindex and are excluded from the sitemap. Two additional town pages, Chandil and Madhupur, were preserved after checking a longer Search Console window.

The local content inventory removed 205 former content files. Of those, 99 are represented by proposed equivalent-route redirects and 106 by retirement/Gone decisions in the original ledger. The combined legacy redirect data now has 273 mappings and the Gone list has 2,012 entries; these totals include earlier legacy URLs and should not be confused with the 205 removed current files. Legacy URLs remain a live-deployment verification task.

The common promotional block was removed from retained content. All links found in retained JSON content now target a retained URL: 1,064 valid internal links and zero links to redirect, Gone or unknown destinations in the final scan. The remaining content had no exact duplicate title, description or HTML body, and no page pair exceeded 45% in the five-word-shingle triage scan. These checks do not certify original reporting or business-specific evidence on every page. The user confirmed the Ranchi and Bokaro offices and service/approval categories; specific prices, delivery windows, case studies and move photos still require editorial verification before they can be presented as evidence.

The page renderer now limits service schema to relevant commercial pages, uses page-specific breadcrumbs where set, adds contextual links, removes meta-keyword stuffing and escapes JSON-LD. The sitemap no longer assigns a false universal modification date to every page. URL handling consolidates legacy variants and keeps Gone responses separate from redirect targets. The misleading tracking lookup and gallery filter controls were removed; the tracker now explains how to request an update. The quote form describes an enquiry, and the lead API returns an error if it cannot save or deliver a lead.

Validation: production build passed; ESLint passed; manifest/file, redirect/Gone destination and retained-content link checks passed. No production deployment or live post-deployment crawl was performed. Local changes should be reviewed with the diff and backed-up source before deployment.

## 1. How many pages will remain?

**Recommended target: 105 standalone HTML pages, of which 100 are intended to be indexable and 5 are utility/policy pages excluded from the sitemap.** This includes the homepage. The exact retained URLs are listed in Appendix A, and every current content URL is assigned a proposed action in Appendix B.

| Page group | Remaining pages | Intended indexable pages |
|---|---:|---:|
| Homepage, About, Contact, Gallery, Blog, Jharkhand service-area hub | 6 | 6 |
| Core service pages | 9 | 9 |
| Working calculators | 3 | 3 |
| Pricing resources | 3 | 3 |
| Practical guides | 12 | 12 |
| Specialist services | 9 | 9 |
| District hubs, excluding Ranchi which uses the homepage | 23 | 23 |
| Selected town pages with pre-drop clicks | 6 | 6 |
| Selected route corridors | 29 | 29 |
| Payment, tracking and three policy pages | 5 | 0 |
| **Total** | **105** | **100** |

The pre-implementation working copy contained 309 content files plus the homepage: 310 pages. The local implementation now retains 104 content URLs plus the homepage. The other 205 content URLs were consolidated or retired locally. It does not create new landing-page URLs. Redirects, error responses, XML files and images are not counted as remaining pages. Intended indexability is not a promise that Google will index all 100 pages.

**105 is a proposed architecture, not a Google-recommended number, a deletion quota, or a proven optimal count.** It assumes the business can substantiate every retained service, district and route. Before implementation, review longer-term performance, backlinks, actual enquiries and operating evidence. A page earning qualified enquiries or providing a distinct useful service may remain even if this increases the total. A retained page without genuine service evidence must be merged or retired even if this lowers the total. Update this document's count and ledger before any such change. Never discard useful pages simply to reach 105.

The live sitemap currently has 1,003 URLs. That is a sitemap count, not a verified count of all live pages. The new local sitemap is intended to expose 100 URLs and the local URL policy includes 2,012 Gone responses; these changes have not been deployed. Do not apply either the old cleanup or this new target in one unreviewed batch.

## 2. Verified baseline and what remains uncertain

Evidence was collected using the existing service account with Google's read-only Search Console scope, local content/code inspection, Git history and selected live HTTP checks. No credentials belong in this document or the website repository.

| Finalized Google Search data | 28 Nov–7 Dec 2026 | 10–19 Dec 2026 |
|---|---:|---:|
| Website clicks | 116 | 7 |
| Website impressions | 14,952 | 1,720 |
| Homepage impressions | 2,240 | 1,508 |
| Bike calculator impressions | 1,342 | 55 |
| Bokaro impressions | 111 | 2 |

The sharp decline starts on 9 December, overlapping both Google's 8–9 December spam update and site changes. Git's indexable-content counts are 1,298 on 2 December, 517 on 8 December, 762 on 10 December, 1,002 by 15 December, and 306 in the current uncommitted working copy. These exclude the homepage and are code states, not proof of exact deployment times.

The 781 pages switched to noindex in the 8 December commit previously contributed 2 clicks and 3,104 page-level impressions during 28 November–7 December. Thus their removal does not by itself explain the full click decline. Page-level impression sums and property-level impressions use different aggregation and must not be treated as interchangeable totals.

Google URL Inspection currently reports the homepage, bike calculator, Bokaro and Kanke as indexed with matching canonicals. The service-area hub is discovered but not indexed. Inspection describes Google's last known state, not a live rendering test. The Sitemaps API's `indexed: 0` field must not be interpreted as zero pages indexed; the inspected pages prove otherwise.

Content findings across 309 local files:

- No exactly identical full HTML bodies, titles or descriptions were found. This does not establish that the pages are meaningfully different.
- 204 pages contain the same opening sales phrase; 198 contain another repeated promotional sentence; 171 contain the phrase about verified cheap and affordable prices.
- Median extracted body length is approximately 2,201 words. The weakness is often repeated text and insufficient original value, not brevity.
- Five-word-shingle comparison flagged 25 page pairs above 45% Jaccard similarity. Jamshedpur/Raipur reverse-route pages scored approximately 69%. This is an audit triage method, not Google's threshold or a literal percentage of copied text.
- The live Kanke and Namkum pages also contain repeated introductory sales blocks. Namkum repeats a locality clause within the same paragraph.
- Current JSON-body internal-link checks found no unresolved internal page targets; every JSON body has one H1. Preserve these positives while rebuilding.

Not yet established: manual action status, security issue status, actual GBP rankings, complete backlink quality, all conversion outcomes, field Core Web Vitals, business certifications, actual fleet/branch arrangements, and URL-by-URL live behavior across the entire legacy estate. Do not claim these are verified or assign the whole loss to one cause.

## 3. Rules for retaining, merging and removing pages

### 3.1 A retained page must earn its own URL

Each retained commercial page must have a distinct customer task; truthful service availability; useful price or quotation conditions; practical process and limitations; and specific evidence or operational detail the business can stand behind. A locality list and a replaced city name are insufficient.

Shared navigation, contact details, legal wording and concise standard process explanations are acceptable. The objective is to remove substantially duplicate main content and redundant search intent, not to make every sentence on the site different. No automated tool can guarantee zero semantic duplication or a future Google classification.

For every candidate, check:

1. Longer-term GSC query/page performance, including the available pre-drop months, India/mobile segments, branded versus non-branded queries and seasonal variation.
2. Actual enquiries, completed moves and whether the relevant service/route exists. A single click is supporting evidence, not proof of business value.
3. Legitimate inbound links and existing customer/bookmark use. A traffic-free new page is not automatically bad.
4. Whether another page answers the same task better, and whether the replacement can actually preserve the original user's purpose.
5. Whether original evidence can realistically be produced. If not, do not pad the page to reach a word count.

### 3.2 What each ledger action means

- **KEEP / REWRITE:** preserve the existing URL; replace repetitive sections with useful original material; pass the quality gate before publishing the rewrite.
- **UTILITY / NOINDEX:** keep a functioning customer resource, but exclude it from the XML sitemap. This is an editorial choice, not a claim that policy pages damage SEO. Noindex is not a privacy control.
- **MERGE / REVIEW:** a proposed successor is identified. Move useful information, resolve factual contradictions, make the successor satisfy the old task, then use a permanent redirect. If equivalence fails, retain a genuinely useful page or retire it with no redirect.
- **RETIRE / REVIEW:** no suitably specific replacement is identified. Review demand, operations, links and leads before removal; if the page cannot earn retention, return a genuine 404 or 410. Do not automatically redirect it to Home, a district or the domestic-services page.

All merge/retire decisions are proposals. No indexability switch or HTTP removal should be inferred as already implemented. Use one-hop permanent redirects (301 or framework-standard 308); do not add an extra redirect merely to change 308 to 301. Keep useful migration redirects for at least a year and preferably as long as legacy visits/links continue. [Google URL-migration guidance](https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes)

### 3.3 Legacy pages outside the 309-file inventory

Before implementation, build the full URL universe from the live sitemap, crawls, GSC page exports, server logs, previous 2,256-entry manifest, 272 existing redirect mappings and 1,808 Gone candidates. Deduplicate normalized URLs while retaining each original URL variant for testing. Do not add these source counts together: they overlap.

Append a legacy disposition table to this same document before rollout. Record old URL, live status, current canonical, traffic/leads/links, business relevance, action, replacement where equivalent, and verification result. Appendix B covers the current 309 files only; it is not a complete live-site removal authorization. Audit all 78 existing homepage redirect mappings individually. Sister-domain paths also need equivalent-path mapping where such content existed; unrelated paths should not all funnel to the homepage.

## 4. Ranchi-first architecture and query ownership

| Customer intent | Primary page | Boundary preventing overlap |
|---|---|---|
| Packers and movers in Ranchi | `/` | Main local booking page; no second generic Ranchi landing page |
| Coverage across Jharkhand | `/jharkhand-service-areas` | Clear coverage directory and dispatch explanation, not another copy of Home |
| Packers and movers in Bokaro, Dhanbad, etc. | Relevant district URL | Real local service details; no invented branch |
| Home shifting service | `/residential-shifting` | Inventory, packing, access, inclusions and booking; not a second general moving guide |
| Ranchi shifting prices | `/packers-and-movers-charges-in-ranchi` | Actual representative estimates and conditions |
| Calculate a moving estimate | Relevant calculator | Working interactive estimate and visible method; not a static sales form |
| Small-item/furniture move | `/single-item-furniture-shifting-service` | One combined small-load service, including appropriate luggage cases |
| Moving preparation | `/complete-guide-home-shifting-ranchi` | Preparation timeline and practical checklist; refers to services for booking |
| IBA-related mover selection | `/iba-approved-packers-and-movers-in-ranchi` | Verified provider status and customer eligibility, not unsubstantiated approval claims |
| Reimbursement document format | `/iba-approved-packers-and-movers-bill-format` | Redacted, explained document examples; distinct from choosing the provider |
| A specific intercity corridor | Selected existing route URL | One page per corridor by default; separate directional information within it |

Keep existing successful slugs even when imperfectly spelled, such as `/packers-and-movers-in-gharwha`, unless a separately justified migration is worth the risk. Correct visible spelling without automatically changing URLs. Similarly, retaining an inbound route slug does not prevent a page from explaining both directions. Combine opposite directions only if the service is genuinely available both ways and the replacement preserves direction-specific booking information.

The four retained town pages—Barhi, Jasidih, Manoharpur and Petarwar—each had two clicks in the checked pre-drop period. They are provisional exceptions to district consolidation, not proven superior towns. Other town pages must be reconsidered if longer-term leads or distinct operational evidence justify retention. Selected routes combine Ranchi/Jharkhand business priorities with observed click evidence; selection is editorial, not a claim that all 29 are ranking winners.

## 5. Content production requirements

### 5.1 Homepage: Ranchi

Make the opening explain who the business is, what it moves, where dispatch occurs, what happens after an enquiry, and what is included in a quotation. Show verified address/contact information, a genuine team or operation photograph, a usable enquiry path, concise service choices, price assumptions and links to detailed resources. Add actual Ranchi moves with month, approximate area, inventory, access constraint, solution and outcome; remove customer identifiers unless publication is authorized.

Replace repeated best/top/cheap/near-me variants with natural language. Do not imply 100% damage-free performance or reimbursement acceptance unless an enforceable, accurately explained policy supports the statement. Preserve useful ranking titles initially; only change a title for a concrete relevance, accuracy or clarity issue and record the date. This is not a mass title-rewriting exercise.

### 5.2 District and town pages

Each page should answer where the crew comes from, whether there is a staffed office, what can be booked, coverage limits, actual pickup scheduling, truck/access constraints, price factors and how a quote is confirmed. Include local work evidence or a documented operational procedure that is truly specific to that area. Label a service area as a service area, not a branch or verified hub if no office exists.

Do not copy arbitrary geographical descriptions, population facts, highway histories or government-employer names just to look local. The owner should verify practical details. If the 23 proposed district pages cannot pass this standard, combine the unsupported districts into a useful service-area directory instead of keeping thin pages for all districts.

### 5.3 Route pages

Specify pickup/delivery endpoints, available shared versus dedicated transport, transfer arrangements, dispatch lead time, realistic delivery windows, inventory/access surcharges, what is excluded and responsibilities at delivery. Add a dated actual quotation example or move record with its assumptions. A claim about owned containers, two drivers, daily departure or live tracking must match actual operations.

Resolve the Ranchi–Delhi 1,180/1,240 km discrepancy by specifying endpoints and verifying the route. Do not choose one number without checking. Avoid fake route expertise, unverified toll totals and guaranteed travel times. Preserve any useful guide material in a distinct planning section of the selected route page before redirecting the overlapping guide.

### 5.4 Services, guides and pricing

Service pages need scope, exclusions, handling process, customer responsibilities, quote inputs, examples and a relevant booking action. The proposed international, pet, piano/antique, storage and insurance services are conditional on actual capability; describe a partner arrangement accurately rather than implying everything is in-house.

Guides need a named actual author/reviewer, a customer question, practical steps, original experience where relevant, primary sources for rules, an honest review date, and a next step. Dates should change after substantive review, not automatically every build. Tax, insurance, railway and employer-reimbursement statements require current authoritative sources and qualified business review; no blanket tax rate or universal acceptance promise.

Keep a separate car-cost guide because it had six pre-drop clicks and addresses planning questions beyond the calculator. Explain calculation methods inside calculators instead of maintaining redundant generic calculation articles. Distinguish the general moving guide from the downloadable checklist: one teaches the process; the other supplies a genuinely usable checklist/printable resource.

### 5.5 Mandatory editorial acceptance gate

- [ ] A one-sentence purpose and primary intent are recorded for the page.
- [ ] Removing the location name does not make the main content interchangeable with another page.
- [ ] The page answers the customer's actual decision questions, including limitations and quote conditions.
- [ ] Claims, addresses, photos, case examples and service availability have a traceable factual basis.
- [ ] Repeated sales blocks and accidental repeated clauses are removed.
- [ ] Exact and near-duplicate scans are followed by human semantic review; flagged pairs are rewritten, differentiated or merged.
- [ ] Another page does not already satisfy the same task without a meaningful distinction.
- [ ] Titles, description, visible headings and schema tell the same factual story.
- [ ] Images are genuinely relevant; synthetic illustrations are not presented as photos of completed work.
- [ ] Forms, downloads, calculators, tracking and other promised functionality work.
- [ ] Natural internal links lead to the most useful next steps.

There is no minimum SEO word count and no promise that adding words will fix thin content. A concise complete answer is preferable to a long template. The quality review is grounded in originality, usefulness and reliability. [Google people-first content guidance](https://developers.google.com/search/docs/fundamentals/creating-helpful-content)

## 6. Internal linking plan

Use a browseable structure: Home → Jharkhand coverage → district → retained town or relevant route; Home → service → related guide/calculator. Existing flat URL paths can stay; directory changes are unnecessary to create a useful hierarchy.

| Page type | Required useful connections |
|---|---|
| Homepage | Service-area hub, main services, Ranchi pricing, calculators, Contact and selected important districts |
| Service-area hub | All retained district pages; clear labels distinguishing offices from service coverage |
| District hub | Parent coverage hub, relevant services, retained towns in that district, applicable routes and quotation/contact |
| Retained town | Its district, relevant service and directly useful guide/calculator; no statewide list of keyword anchors |
| Route | Relevant origin/destination district pages, domestic service, cost information and preparation checklist |
| Service | Applicable calculator/pricing, a practical guide, selected relevant locations and Contact |
| Guide | Related service and helpful next reading; link only where the user's next task benefits |
| Calculator | Methodology, corresponding service, price conditions and enquiry option |

Specific examples: Home → Ranchi charges → moving calculator → residential shifting; service-area hub → Hazaribagh → Barhi; Bokaro → Petarwar; Deoghar → Jasidih; Chaibasa → Manoharpur; a Delhi route page → moving checklist and domestic service.

Use concise descriptive anchors and varied natural wording, not repeated exact-match keywords everywhere. Do not add links solely to hit a link quota. After mergers update contextual links, menu/footer links, cluster data, breadcrumbs, schema URLs, sitemap references and `llms` files directly to final URLs. Aim for all retained indexable pages reachable within three ordinary clicks from Home, with zero orphan pages, broken links or links to retired URLs. Breadcrumb markup should match the actual visible hierarchy. Blog should be a curated directory of retained guides, not a giant unrelated keyword list.

## 7. Technical SEO and implementation work packages

These are future tasks, not edits performed by this plan.

| Area / current file | Planned work | Acceptance evidence |
|---|---|---|
| Content and manifest: `src/content/pages/`, `src/data/pages-manifest.json` | Align selected pages, indexability, titles and factual content | Exact inventory agreement; no missing files or duplicate intents |
| Canonicals and rendering: `src/app/[slug]/page.tsx`, `src/app/page.tsx`, layout | Preserve server-rendered primary content; unique accurate metadata; correct canonical per final page | Raw HTML and rendered sample agree; no contradictory headers |
| Redirects: `next.config.ts`, `src/proxy.ts`, redirect/Gone data | Resolve old extensions, prefixes, host variants, sister domains and proposed consolidations | No loops, conflicting rules, dead destinations or unrelated homepage redirects |
| Sitemap: `src/app/sitemap.ts` | Only final 200, canonical, intended-indexable URLs; truthful per-page modification dates | Target 100 entries for the current local inventory; sitemap fetch succeeds |
| Robots: `src/app/robots.ts` and headers | Allow intended public crawling; distinguish noindex from crawl blocking; check query-parameter variants | Google can crawl pages whose noindex/removal must be processed; no accidental block |
| Schemas: `src/lib/schema.ts` | Match visible business entities and page purposes; no generic service schema on every utility/legal/editorial page | Syntax validation plus factual/manual review |
| Internal links: Header, Footer, DistrictCluster and content | Rebuild links around retained pages and actual districts | Crawl confirms no orphan indexable pages or redirect links |
| Lead API and forms | Durable storage or verified delivery before claiming success; accurate CTA labels; accessible feedback | Controlled successful/failure tests and receipt verification, without sending real customer data |
| Calculators | Explain estimates, use verified pricing assumptions, correct boundaries, clear inclusions and tax/insurance treatment | Representative input tests and business-approved output examples |
| Legacy HTML interactions | Audit tracking form, gallery filters, inline handlers, FAQ controls and downloads | Browser functional tests during a later authorized implementation; not assumed broken merely from source |
| Images/fonts/CSS/JS | Responsive sizing, dimensions, efficient formats, below-fold lazy loading, lightweight above-fold layout, appropriate cache behavior | Mobile lab checks plus available field metrics |

Keep one canonical HTTPS host and consistent trailing-slash behavior. Canonical tags are signals, not a substitute for removing irrelevant pages. Do not canonicalize unrelated location pages to Home. Parameter versions should not create new indexable copies; noindex pages must remain crawlable for the directive to be seen. Avoid unnecessary URL renaming. [Google canonicalization guidance](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls)

Keep meaningful mobile and desktop content equivalent. Check image alt text, semantic headings, keyboard controls, labels, text contrast, tap targets and sticky call buttons that must not obscure content. Verify the initial HTML includes primary service information and links. Review unwanted script payload, duplicate legacy styling and calculator placement before content. Aim for field LCP ≤2.5 seconds, INP ≤200 ms and CLS ≤0.1 at the 75th percentile; lab scores cannot establish real-user success. If URL-level field data is unavailable, report that and use origin data/lab tests carefully. [Google Core Web Vitals guidance](https://developers.google.com/search/docs/appearance/core-web-vitals)

Use consistent organization IDs, an accurately described Ranchi business entity and a separate Bokaro entity only if the branch is genuine. Mark up service, breadcrumb, article, application or video information only where it is appropriate and visible. Keep utility/legal pages as their proper page types. Schema is not a ranking guarantee; do not manufacture self-serving review stars or promise FAQ/HowTo/speakable rich results. Check current feature eligibility at implementation. [Google LocalBusiness documentation](https://developers.google.com/search/docs/appearance/structured-data/local-business)

Do not spend recovery effort adding meta-keyword variations, changing sitemap priority values, stuffing image filenames or repeating geo meta tags. Those do not repair low-value main content.

## 8. Local SEO and business evidence

First verify a source-of-truth business record: legal/display name, primary phone, address and postcode, coordinates, staffed hours, website, real branches, registrations/certifications, fleet ownership versus contracted fleet, insurer/partner arrangements and actual service coverage. The owner confirmed Anandpuri Chowk as the Ranchi address; remaining stray Patel Chowk references should be reviewed for the correct context. Confirm that 9835565233 remains the intended public number; old notes contain a different number.

For Ranchi GBP and any genuinely eligible Bokaro profile: verify ownership, accurate real-world name, suitable primary/secondary categories, hours, address/service-area configuration, services, landing-page link, photographs and contact details. Do not invent offices or create a profile for every district. A district page does not require a separate GBP. Obtain owner input for real-world facts rather than guessing.

Ask actual customers for honest reviews without incentives or review gating; respond professionally. Link to the original review source, and date/check displayed rating totals instead of hardcoding unverified counts. Improve consistent listings on relevant reputable local/industry services and correct duplicates. Publish genuine local moving work and legitimate partnerships; avoid mass directory submissions, paid link schemes and fabricated press coverage. Audit suspicious links before making any disavow decision; unrelated referring URLs alone do not prove a penalty.

Measure local Maps visibility separately using fixed locations, devices and queries or suitable verified reporting. Search Console average position is not a Maps rank or a guarantee of position for everyone in Ranchi. Accurate business information and genuine reputation support local visibility; distance still varies by searcher. [Google local ranking guidance](https://support.google.com/business/answer/7091)

## 9. AI-search and answer usefulness

Prioritize the same truthful, crawlable pages used by customers. Give a short direct answer near the relevant heading, followed by practical detail, clear price assumptions, useful tables, original work evidence and sources for regulated or external claims. Keep the business identity, services and coverage consistent across visible text and structured data. Do not generate hundreds of question pages or separate bot-only content.

Google's generative search relies on core Search quality and retrieval systems. AI visibility is not a separate guaranteed ranking outcome, and no special file or schema substitutes for useful content. [Google AI-search guidance](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide)

Check robots and CDN/WAF behavior for legitimate discovery crawlers. For ChatGPT search, distinguish `OAI-SearchBot` from training-related `GPTBot`; search inclusion and training permissions are separate choices. Existing wildcard allowance may already allow search crawling, so an absent named rule alone is not evidence of blocking. Do not change the owner's training preference merely for SEO. [OpenAI crawler documentation](https://developers.openai.com/api/docs/bots)

Existing `llms.txt`/`llms-full.txt` can remain optional, concise public summaries if they are accurate, contain no private material and link only to retained pages. They are not an established Google ranking requirement and should not duplicate outdated claims. Measure identifiable AI referrals and resulting qualified enquiries, noting that not all AI visits are attributable. Use a small fixed set of customer questions for periodic manual citation checks; do not claim a universal AI rank.

Do not launch a parallel Hindi page network now. If real customer demand warrants professionally reviewed Hindi resources later, scope distinct equivalents, reciprocal language annotations and additional URL counts separately. English pages should not claim to be Hindi translations through incorrect language tags.

## 10. Measurement, rollout and rollback

| Phase | Work and owner | Exit criterion | Status |
|---|---|---|---|
| 0. Evidence reconciliation | SEO analyst + owner: full URL universe, longer-term GSC, deployment history, leads/links, business facts | Disposition ledger covers live and legacy URLs; protected performers identified | Not started beyond baseline audit |
| 1. Fix factual and functional priorities | Owner + editor + developer: business claims, contact consistency, form reliability, estimator labels | Verified facts and reliable customer journey; no unsupported promises | Planned |
| 2. Ranchi core | Editor + developer: Home, primary services, Ranchi prices, calculator and trust pages | Editorial gate and technical checks pass on a small coherent batch | Planned |
| 3. District content | Owner + editor: Bokaro, Dhanbad, Jamshedpur, Hazaribagh, Deoghar first; then other justified districts/towns | Specific service evidence, useful content and contextual links | Planned |
| 4. Routes and guides | Editor + SEO analyst: differentiate retained pages, merge relevant overlap, review retirements | Each successor satisfies its old user task; no traffic-based bulk purge | Planned |
| 5. Controlled deployment | Developer + analyst: final redirects, sitemap, metadata, schema, tracking checks per batch | Live verification matches approved plan; rollback is available | Planned |
| 6. Local/AI maintenance and monitoring | Owner + analyst | Reliable ongoing business information, outcome reporting and documented changes | Planned |

The sequence is a work plan, not a recovery timetable. Allow evidence to determine batch size and observation time. Start with a small related group (for example 5–10 rewritten pages), verify, then expand. Do not combine a hosting move, mass title edits and hundreds of removals in the same release. No need to wait a fixed number of days before fixing an objective error; also do not reverse the strategy because of one low-traffic day.

Before any deployment, record the exact code revision and modified URLs, retain old content/redirect configuration and freeze the measurement baseline. After deployment, verify HTTP status, final canonical, robots, sitemap membership, rendering, links and primary enquiry actions. Use URL Inspection on representative high-value URLs. Submit the revised sitemap once it accurately reflects the deployed site; repeated submission is not a quality fix. Do not use Google's restricted Indexing API for ordinary moving-service pages.

Weekly reporting should show comparable completed periods, data freshness, India/mobile splits, branded/non-branded performance, Ranchi commercial queries, district and route groups, retained guides/calculators, Google-selected canonicals and meaningful enquiries. Track call clicks, WhatsApp clicks and successful form submissions separately from verified leads and booked jobs. Deduplicate events and never put customer phone numbers, names or message contents into analytics event labels.

Rollback immediately for a verified technical regression such as accidental noindex on retained pages, widespread 5xx/404s, redirect loops or lost form delivery. Reassess editorial changes using a sufficient observation window and page-level evidence. Do not restore unsupported doorway content solely to recover an old impression total. Do not report a whole-site position improvement as success when weaker pages have simply disappeared.

Success means: useful and truthful retained pages; no unresolved unintended duplication; correct status/canonical/indexability; no broken or orphan indexable URLs; reliable conversions; and sustained improvement in relevant visibility and qualified enquiries. Top-three rankings, all 100 pages indexed, AI citations and a fixed recovery date cannot be guaranteed. Google says spam-related reassessment can take months. [Google spam-update guidance](https://developers.google.com/search/docs/ranking/spam-updates)

## 11. Completion checklist for later implementation

- [ ] Owner verifies business identity, address, approvals, operating capabilities and service coverage.
- [ ] Current and legacy URL inventories are reconciled; exceptions change the target count explicitly.
- [ ] Every retained URL passes editorial review and every merger has an equivalent ready destination.
- [ ] No new page is created just to target a town, synonym, direction or AI question.
- [ ] All planned internal linking is reflected in visible navigation/content and structured breadcrumbs.
- [ ] Primary content, meta directives and canonical signals are correct in initial and rendered HTML.
- [ ] Structured data is accurate, relevant and consistent with visible content.
- [ ] Mobile layouts, calculators, gallery controls, download/print flow and lead delivery are verified.
- [ ] Each removed URL returns the intended redirect, 404 or 410; no broad homepage catch-all.
- [ ] The final sitemap reflects actual live indexable pages, with accurate modification dates.
- [ ] GBP/citation facts match reality; no fake reviews, locations, photos or link schemes.
- [ ] Reporting separates organic Search, Maps, AI referrals and booked business outcomes.
- [ ] Status is marked deployed only after live verification; never solely because a local file changed.

## Appendix A. Exact proposed retained URLs

The following inventory is part of the plan, not a generated sitemap or a code change. All commercial pages are conditional on the factual and editorial gates above. Existing URLs are deliberately preserved.

### Core business and navigation (6)

- `/`
- `/about`
- `/contact`
- `/gallery`
- `/blog`
- `/jharkhand-service-areas`

### Core services (9)

- `/residential-shifting`
- `/business-shifting`
- `/vehicle-shifting`
- `/packing-and-unpacking`
- `/loading-and-unloading-services`
- `/warehouse-service`
- `/domestics-service`
- `/international-service`
- `/insurance-service`

### Calculators (3)

- `/bike-transport-charges-calculator`
- `/car-transportation-cost-calculator`
- `/packers-and-movers-cost-calculator`

### Pricing resources (3)

- `/packers-and-movers-charges-in-ranchi`
- `/packers-and-movers-charges-per-km`
- `/car-transport-cost-guide-ranchi`

### Practical guides (12)

- `/complete-guide-home-shifting-ranchi`
- `/how-to-choose-packers-and-movers`
- `/how-to-pack-electronics`
- `/how-to-pack-kitchen-for-moving`
- `/how-to-unpack-after-moving`
- `/iba-approved-packers-and-movers-bill-format`
- `/insurance-household-goods-transit-guide`
- `/moving-checklist-pdf-download`
- `/packers-and-movers-gst-rate`
- `/ranchi-neighbourhoods-guide`
- `/transfer-allowance-reimbursement-guide`
- `/packing-material-box-cost-guide`

### Specialist services (9)

- `/tempo-service-in-ranchi`
- `/student-relocation-services-ranchi`
- `/defence-and-army-cantt-relocation-ranchi`
- `/single-item-furniture-shifting-service`
- `/plant-and-pet-relocation-services-ranchi`
- `/bike-transport-in-dumka`
- `/bike-transport-in-dhanbad`
- `/fragile-antique-and-piano-moving-service`
- `/iba-approved-packers-and-movers-in-ranchi`

### District hubs excluding Ranchi homepage (23)

- `/packers-and-movers-in-bokaro`
- `/packers-and-movers-in-dhanbad`
- `/packers-and-movers-in-jamshedpur`
- `/packers-and-movers-in-deoghar`
- `/packers-and-movers-in-hazaribagh`
- `/packers-and-movers-in-giridih`
- `/packers-and-movers-in-chaibasa`
- `/packers-and-movers-in-simdega`
- `/packers-and-movers-in-khunti`
- `/packers-and-movers-in-ramgarh`
- `/packers-and-movers-in-saraikela-kharsawan`
- `/packers-and-movers-in-pakur`
- `/packers-and-movers-in-koderma`
- `/packers-and-movers-in-chatra`
- `/packers-and-movers-in-godda`
- `/packers-and-movers-in-latehar`
- `/packers-and-movers-in-palamu`
- `/packers-and-movers-in-dumka`
- `/packers-and-movers-in-gumla`
- `/packers-and-movers-in-jamtara`
- `/packers-and-movers-in-gharwha`
- `/packers-and-movers-in-lohardaga`
- `/packers-and-movers-in-sahibganj`

### Town pages with pre-drop click evidence (6)

- `/packers-and-movers-in-barhi`
- `/packers-and-movers-in-jasidih`
- `/packers-and-movers-in-manoharpur`
- `/packers-and-movers-in-petarwar`

- `/packers-and-movers-in-chandil`
- `/packers-and-movers-in-madhupur`

### Selected route corridors (29)

- `/ranchi-to-delhi-packers-and-movers`
- `/ranchi-to-kolkata-packers-and-movers`
- `/patna-to-ranchi-packers-and-movers`
- `/ranchi-to-bangalore-packers-and-movers`
- `/ranchi-to-mumbai-packers-and-movers`
- `/ranchi-to-pune-packers-and-movers`
- `/ranchi-to-hyderabad-packers-and-movers`
- `/ranchi-to-chennai-packers-and-movers`
- `/ranchi-to-bhubaneswar-packers-and-movers`
- `/ranchi-to-lucknow-packers-and-movers`
- `/ranchi-to-siliguri-relocation-guide`
- `/ranchi-to-bokaro-packers-and-movers`
- `/ranchi-to-dhanbad-packers-and-movers`
- `/ranchi-to-jamshedpur-packers-and-movers`
- `/ranchi-to-deoghar-packers-and-movers`
- `/ranchi-to-dumka-packers-and-movers`
- `/ranchi-to-giridih-packers-and-movers`
- `/ranchi-to-koderma-packers-and-movers`
- `/ranchi-to-ramgarh-packers-and-movers`
- `/ranchi-to-daltonganj-packers-and-movers`
- `/garhwa-to-ranchi-packers-and-movers`
- `/hazaribagh-to-ranchi-packers-and-movers`
- `/dhanbad-to-kolkata-packers-and-movers`
- `/hazaribagh-to-kolkata-packers-and-movers`
- `/raipur-to-jamshedpur-packers-and-movers`
- `/bardhaman-to-ranchi-packers-and-movers`
- `/giridih-to-bangalore-packers-and-movers`
- `/ranchi-to-asansol-packers-and-movers`
- `/ranchi-to-bhopal-relocation-guide`

### Utility and policy pages (noindex) (5)

- `/pay-online` ? customer-use page; planned noindex, excluded from sitemap
- `/track-consignment` ? customer-use page; planned noindex, excluded from sitemap
- `/privacy-policy` ? customer-use page; planned noindex, excluded from sitemap
- `/terms-and-conditions` ? customer-use page; planned noindex, excluded from sitemap
- `/refund-and-cancellation-policy` ? customer-use page; planned noindex, excluded from sitemap

## Appendix B. Disposition of every current content file

This table covers all 309 current JSON content files. The homepage is retained separately. KEEP means improve in place, not leave existing repetition untouched. MERGE requires factual equivalence and completed replacement content; RETIRE requires the business/performance review in section 3. Their URLs remain unchanged until a later implementation. Low clicks alone are not a removal reason.

Review abbreviations: **D** district/local coverage consolidation; **I** same customer intent; **C** same route corridor, direction-specific information preserved; **R** no specific retained replacement, full retention/removal review. All candidate mappings must be tested against longer-term lead and link evidence.

| Current URL | Proposed action | Candidate successor / reason |
|---|---|---|
| `/about` | KEEP / REWRITE | Core business and navigation |
| `/aligarh-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/asansol-to-deoghar-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/asansol-to-dhanbad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/asansol-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-asansol-packers-and-movers` ? C; require genuine service in both directions |
| `/bangalore-to-dhanbad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/bangalore-to-ramgarh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/bangalore-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-bangalore-packers-and-movers` ? C; require genuine service in both directions |
| `/bank-employee-transfer-packers-and-movers` | MERGE / REVIEW | `/transfer-allowance-reimbursement-guide` ? I/C; preserve original task and evidence first |
| `/bardhaman-to-ranchi-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/bareilly-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/bhavnagar-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/bike-transport-charges-calculator` | KEEP / REWRITE | Calculators |
| `/bike-transport-in-dhanbad` | KEEP / REWRITE | Specialist services |
| `/bike-transport-in-dumka` | KEEP / REWRITE | Specialist services |
| `/bike-transport-in-hazaribagh` | MERGE / REVIEW | `/packers-and-movers-in-hazaribagh` ? I/C; preserve original task and evidence first |
| `/bilaspur-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/blog` | KEEP / REWRITE | Core business and navigation |
| `/bokaro-to-dhanbad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/bokaro-to-giridih-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/bokaro-to-hazaribagh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/bokaro-to-ramgarh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/business-shifting` | KEEP / REWRITE | Core services |
| `/car-transport-cost-guide-ranchi` | KEEP / REWRITE | Pricing resources |
| `/car-transport-in-dhanbad` | MERGE / REVIEW | `/packers-and-movers-in-dhanbad` ? I/C; preserve original task and evidence first |
| `/car-transport-in-dumka` | MERGE / REVIEW | `/packers-and-movers-in-dumka` ? I/C; preserve original task and evidence first |
| `/car-transportation-cost-calculator` | KEEP / REWRITE | Calculators |
| `/chaibasa-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/chakradharpur-to-delhi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/chakradharpur-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/complete-guide-home-shifting-ranchi` | KEEP / REWRITE | Practical guides |
| `/contact` | KEEP / REWRITE | Core business and navigation |
| `/daltonganj-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-daltonganj-packers-and-movers` ? C; require genuine service in both directions |
| `/defence-and-army-cantt-relocation-ranchi` | KEEP / REWRITE | Specialist services |
| `/delhi-to-bokaro-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/delhi-to-hazaribagh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/delhi-to-jamshedpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/delhi-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-delhi-packers-and-movers` ? C; require genuine service in both directions |
| `/deoghar-to-asansol-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/deoghar-to-dumka-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/deoghar-to-jamshedpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-bangalore-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-bokaro-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-delhi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-giridih-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-hyderabad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-jamtara-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-kolkata-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/dhanbad-to-patna-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dhanbad-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-dhanbad-packers-and-movers` ? C; require genuine service in both directions |
| `/domestics-service` | KEEP / REWRITE | Core services |
| `/dumka-to-asansol-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dumka-to-dhanbad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dumka-to-kolkata-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dumka-to-patna-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/dumka-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-dumka-packers-and-movers` ? C; require genuine service in both directions |
| `/durg-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/fragile-antique-and-piano-moving-service` | KEEP / REWRITE | Specialist services |
| `/gallery` | KEEP / REWRITE | Core business and navigation |
| `/garhwa-to-ranchi-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/gaya-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/giridih-to-bangalore-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/giridih-to-deoghar-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/giridih-to-hazaribagh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/giridih-to-jamshedpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/giridih-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-giridih-packers-and-movers` ? C; require genuine service in both directions |
| `/greater-noida-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-delhi-packers-and-movers` ? I/C; preserve original task and evidence first |
| `/gumla-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/haldia-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/hazaribagh-to-bangalore-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/hazaribagh-to-bokaro-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/hazaribagh-to-delhi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/hazaribagh-to-dhanbad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/hazaribagh-to-kolkata-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/hazaribagh-to-ranchi-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/household-shifting-services-in-dhanbad` | MERGE / REVIEW | `/packers-and-movers-in-dhanbad` ? I/C; preserve original task and evidence first |
| `/how-much-packers-movers-charge-ranchi` | MERGE / REVIEW | `/packers-and-movers-charges-in-ranchi` ? I/C; preserve original task and evidence first |
| `/how-to-calculate-packers-and-movers-charges` | MERGE / REVIEW | `/packers-and-movers-cost-calculator` ? I/C; preserve original task and evidence first |
| `/how-to-choose-packers-and-movers` | KEEP / REWRITE | Practical guides |
| `/how-to-pack-electronics` | KEEP / REWRITE | Practical guides |
| `/how-to-pack-kitchen-for-moving` | KEEP / REWRITE | Practical guides |
| `/how-to-unpack-after-moving` | KEEP / REWRITE | Practical guides |
| `/iba-approved-packers-and-movers-bill-format` | KEEP / REWRITE | Practical guides |
| `/iba-approved-packers-and-movers-in-ranchi` | KEEP / REWRITE | Specialist services |
| `/indoor-plant-relocation-services` | MERGE / REVIEW | `/plant-and-pet-relocation-services-ranchi` ? I/C; preserve original task and evidence first |
| `/insurance-household-goods-transit-guide` | KEEP / REWRITE | Practical guides |
| `/insurance-service` | KEEP / REWRITE | Core services |
| `/international-service` | KEEP / REWRITE | Core services |
| `/interstate-bike-parcel-and-courier-service` | MERGE / REVIEW | `/vehicle-shifting` ? I/C; preserve original task and evidence first |
| `/jaipur-to-ranchi-transport-companies` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/jamshedpur-to-bangalore-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/jamshedpur-to-bhubaneswar-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/jamshedpur-to-deoghar-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/jamshedpur-to-patna-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/jamshedpur-to-raipur-packers-and-movers` | MERGE / REVIEW | `/raipur-to-jamshedpur-packers-and-movers` ? C; require genuine service in both directions |
| `/jamtara-to-dhanbad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/jharkhand-24-districts-coverage-guide` | MERGE / REVIEW | `/jharkhand-service-areas` ? I/C; preserve original task and evidence first |
| `/jharkhand-service-areas` | KEEP / REWRITE | Core business and navigation |
| `/jharsuguda-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kanpur-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kharagpur-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/koderma-to-bangalore-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/koderma-to-delhi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/koderma-to-hazaribagh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/koderma-to-patna-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kolkata-to-bokaro-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kolkata-to-chakradharpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kolkata-to-deoghar-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kolkata-to-dhanbad-packers-and-movers` | MERGE / REVIEW | `/dhanbad-to-kolkata-packers-and-movers` ? C; require genuine service in both directions |
| `/kolkata-to-dumka-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kolkata-to-hazaribagh-packers-and-movers` | MERGE / REVIEW | `/hazaribagh-to-kolkata-packers-and-movers` ? C; require genuine service in both directions |
| `/kolkata-to-jamshedpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kolkata-to-koderma-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/kolkata-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-kolkata-packers-and-movers` ? C; require genuine service in both directions |
| `/korba-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/loading-and-unloading-services` | KEEP / REWRITE | Core services |
| `/loading-unloading-labour-guide` | MERGE / REVIEW | `/loading-and-unloading-services` ? I/C; preserve original task and evidence first |
| `/lucknow-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-lucknow-packers-and-movers` ? C; require genuine service in both directions |
| `/ludhiana-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/luggage-courier-and-excess-baggage-service-in-ranchi` | MERGE / REVIEW | `/single-item-furniture-shifting-service` ? I/C; preserve original task and evidence first |
| `/luggage-delivery-and-baggage-transport` | MERGE / REVIEW | `/single-item-furniture-shifting-service` ? I/C; preserve original task and evidence first |
| `/moradabad-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/moving-checklist-pdf-download` | KEEP / REWRITE | Practical guides |
| `/mumbai-to-ranchi-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-mumbai-packers-and-movers` ? C; require genuine service in both directions |
| `/noida-to-bokaro-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ormanjhi-to-dhanbad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/packers-and-movers-charges-in-ranchi` | KEEP / REWRITE | Pricing resources |
| `/packers-and-movers-charges-per-km` | KEEP / REWRITE | Pricing resources |
| `/packers-and-movers-cost-calculator` | KEEP / REWRITE | Calculators |
| `/packers-and-movers-gst-rate` | KEEP / REWRITE | Practical guides |
| `/packers-and-movers-in-adityapur` | MERGE / REVIEW | `/packers-and-movers-in-saraikela-kharsawan` ? D; add substantive local service section first |
| `/packers-and-movers-in-bagodar` | MERGE / REVIEW | `/packers-and-movers-in-giridih` ? D; add substantive local service section first |
| `/packers-and-movers-in-baharagora` | MERGE / REVIEW | `/packers-and-movers-in-jamshedpur` ? D; add substantive local service section first |
| `/packers-and-movers-in-barharwa` | MERGE / REVIEW | `/packers-and-movers-in-sahibganj` ? D; add substantive local service section first |
| `/packers-and-movers-in-barhi` | KEEP / REWRITE | Town pages with pre-drop click evidence |
| `/packers-and-movers-in-barkagaon` | MERGE / REVIEW | `/packers-and-movers-in-hazaribagh` ? D; add substantive local service section first |
| `/packers-and-movers-in-barkatha` | MERGE / REVIEW | `/packers-and-movers-in-hazaribagh` ? D; add substantive local service section first |
| `/packers-and-movers-in-bengabad` | MERGE / REVIEW | `/packers-and-movers-in-giridih` ? D; add substantive local service section first |
| `/packers-and-movers-in-bermo` | MERGE / REVIEW | `/packers-and-movers-in-bokaro` ? D; add substantive local service section first |
| `/packers-and-movers-in-bero` | MERGE / REVIEW | `/` ? D; add substantive local service section first |
| `/packers-and-movers-in-birni` | MERGE / REVIEW | `/packers-and-movers-in-giridih` ? D; add substantive local service section first |
| `/packers-and-movers-in-bishnugarh` | MERGE / REVIEW | `/packers-and-movers-in-hazaribagh` ? D; add substantive local service section first |
| `/packers-and-movers-in-bishrampur` | MERGE / REVIEW | `/packers-and-movers-in-palamu` ? D; add substantive local service section first |
| `/packers-and-movers-in-bokaro` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-bundu` | MERGE / REVIEW | `/` ? D; add substantive local service section first |
| `/packers-and-movers-in-chaibasa` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-chakradharpur` | MERGE / REVIEW | `/packers-and-movers-in-chaibasa` ? D; add substantive local service section first |
| `/packers-and-movers-in-chandankiyari` | MERGE / REVIEW | `/packers-and-movers-in-bokaro` ? D; add substantive local service section first |
| `/packers-and-movers-in-chandil` | KEEP / REWRITE | Town pages with pre-drop click evidence |
| `/packers-and-movers-in-chandrapura` | MERGE / REVIEW | `/packers-and-movers-in-bokaro` ? D; add substantive local service section first |
| `/packers-and-movers-in-chanho` | MERGE / REVIEW | `/` ? D; add substantive local service section first |
| `/packers-and-movers-in-chas` | MERGE / REVIEW | `/packers-and-movers-in-bokaro` ? D; add substantive local service section first |
| `/packers-and-movers-in-chatra` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-chouparan` | MERGE / REVIEW | `/packers-and-movers-in-hazaribagh` ? D; add substantive local service section first |
| `/packers-and-movers-in-daltonganj` | MERGE / REVIEW | `/packers-and-movers-in-palamu` ? D; add substantive local service section first |
| `/packers-and-movers-in-deoghar` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-dhanbad` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-dhanwar` | MERGE / REVIEW | `/packers-and-movers-in-giridih` ? D; add substantive local service section first |
| `/packers-and-movers-in-domchanch` | MERGE / REVIEW | `/packers-and-movers-in-koderma` ? D; add substantive local service section first |
| `/packers-and-movers-in-dumka` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-gamharia` | MERGE / REVIEW | `/packers-and-movers-in-saraikela-kharsawan` ? D; add substantive local service section first |
| `/packers-and-movers-in-gharwha` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-ghatshila` | MERGE / REVIEW | `/packers-and-movers-in-jamshedpur` ? D; add substantive local service section first |
| `/packers-and-movers-in-giridih` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-godda` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-gomia` | MERGE / REVIEW | `/packers-and-movers-in-bokaro` ? D; add substantive local service section first |
| `/packers-and-movers-in-gumla` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-hariharganj` | MERGE / REVIEW | `/packers-and-movers-in-palamu` ? D; add substantive local service section first |
| `/packers-and-movers-in-hazaribagh` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-hussainabad` | MERGE / REVIEW | `/packers-and-movers-in-palamu` ? D; add substantive local service section first |
| `/packers-and-movers-in-ichak` | MERGE / REVIEW | `/packers-and-movers-in-hazaribagh` ? D; add substantive local service section first |
| `/packers-and-movers-in-jamshedpur` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-jamtara` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-jasidih` | KEEP / REWRITE | Town pages with pre-drop click evidence |
| `/packers-and-movers-in-jharia` | MERGE / REVIEW | `/packers-and-movers-in-dhanbad` ? D; add substantive local service section first |
| `/packers-and-movers-in-kanke` | MERGE / REVIEW | `/` ? D; add substantive local service section first |
| `/packers-and-movers-in-kathikund` | MERGE / REVIEW | `/packers-and-movers-in-dumka` ? D; add substantive local service section first |
| `/packers-and-movers-in-katras` | MERGE / REVIEW | `/packers-and-movers-in-dhanbad` ? D; add substantive local service section first |
| `/packers-and-movers-in-khorimahua` | MERGE / REVIEW | `/packers-and-movers-in-giridih` ? D; add substantive local service section first |
| `/packers-and-movers-in-khunti` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-koderma` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-kukru` | MERGE / REVIEW | `/packers-and-movers-in-saraikela-kharsawan` ? D; add substantive local service section first |
| `/packers-and-movers-in-kundahit` | MERGE / REVIEW | `/packers-and-movers-in-jamtara` ? D; add substantive local service section first |
| `/packers-and-movers-in-kurdeg` | MERGE / REVIEW | `/packers-and-movers-in-simdega` ? D; add substantive local service section first |
| `/packers-and-movers-in-kuru` | MERGE / REVIEW | `/packers-and-movers-in-lohardaga` ? D; add substantive local service section first |
| `/packers-and-movers-in-latehar` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-lesliganj` | MERGE / REVIEW | `/packers-and-movers-in-palamu` ? D; add substantive local service section first |
| `/packers-and-movers-in-lohardaga` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-madhupur` | KEEP / REWRITE | Town pages with pre-drop click evidence |
| `/packers-and-movers-in-mahagama` | MERGE / REVIEW | `/packers-and-movers-in-godda` ? D; add substantive local service section first |
| `/packers-and-movers-in-manoharpur` | KEEP / REWRITE | Town pages with pre-drop click evidence |
| `/packers-and-movers-in-markacho` | MERGE / REVIEW | `/packers-and-movers-in-koderma` ? D; add substantive local service section first |
| `/packers-and-movers-in-masalia` | MERGE / REVIEW | `/packers-and-movers-in-dumka` ? D; add substantive local service section first |
| `/packers-and-movers-in-musabani` | MERGE / REVIEW | `/packers-and-movers-in-jamshedpur` ? D; add substantive local service section first |
| `/packers-and-movers-in-nagar-untari` | MERGE / REVIEW | `/packers-and-movers-in-gharwha` ? D; add substantive local service section first |
| `/packers-and-movers-in-namkum` | MERGE / REVIEW | `/` ? D; add substantive local service section first |
| `/packers-and-movers-in-nirsa` | MERGE / REVIEW | `/packers-and-movers-in-dhanbad` ? D; add substantive local service section first |
| `/packers-and-movers-in-noamundi` | MERGE / REVIEW | `/packers-and-movers-in-chaibasa` ? D; add substantive local service section first |
| `/packers-and-movers-in-ormanjhi` | MERGE / REVIEW | `/` ? D; add substantive local service section first |
| `/packers-and-movers-in-pakur` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-pakuria` | MERGE / REVIEW | `/packers-and-movers-in-pakur` ? D; add substantive local service section first |
| `/packers-and-movers-in-palamu` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-patratu` | MERGE / REVIEW | `/packers-and-movers-in-ramgarh` ? D; add substantive local service section first |
| `/packers-and-movers-in-petarwar` | KEEP / REWRITE | Town pages with pre-drop click evidence |
| `/packers-and-movers-in-phusro` | MERGE / REVIEW | `/packers-and-movers-in-bokaro` ? D; add substantive local service section first |
| `/packers-and-movers-in-pirtand` | MERGE / REVIEW | `/packers-and-movers-in-giridih` ? D; add substantive local service section first |
| `/packers-and-movers-in-ramgarh` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-rehla` | MERGE / REVIEW | `/packers-and-movers-in-palamu` ? D; add substantive local service section first |
| `/packers-and-movers-in-sahibganj` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-saraikela-kharsawan` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-satbarwa` | MERGE / REVIEW | `/packers-and-movers-in-palamu` ? D; add substantive local service section first |
| `/packers-and-movers-in-shikaripara` | MERGE / REVIEW | `/packers-and-movers-in-dumka` ? D; add substantive local service section first |
| `/packers-and-movers-in-silli` | MERGE / REVIEW | `/` ? D; add substantive local service section first |
| `/packers-and-movers-in-simdega` | KEEP / REWRITE | District hubs excluding Ranchi homepage |
| `/packers-and-movers-in-sindri` | MERGE / REVIEW | `/packers-and-movers-in-dhanbad` ? D; add substantive local service section first |
| `/packers-and-movers-in-sisai` | MERGE / REVIEW | `/packers-and-movers-in-gumla` ? D; add substantive local service section first |
| `/packers-and-movers-in-tantnagar` | MERGE / REVIEW | `/packers-and-movers-in-chaibasa` ? D; add substantive local service section first |
| `/packers-and-movers-in-topchanchi` | MERGE / REVIEW | `/packers-and-movers-in-dhanbad` ? D; add substantive local service section first |
| `/packers-and-movers-in-torpa` | MERGE / REVIEW | `/packers-and-movers-in-khunti` ? D; add substantive local service section first |
| `/packers-and-movers-palamu-to-ranchi` | MERGE / REVIEW | `/ranchi-to-daltonganj-packers-and-movers` ? I/C; preserve original task and evidence first |
| `/packing-and-unpacking` | KEEP / REWRITE | Core services |
| `/packing-material-box-cost-guide` | KEEP / REWRITE | Practical guides |
| `/pakur-to-kolkata-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/panipat-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/patna-to-bokaro-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/patna-to-hazaribagh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/patna-to-jamtara-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/patna-to-ranchi-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/pay-online` | UTILITY / NOINDEX | Keep functioning; exclude from sitemap |
| `/pet-relocation-guide` | MERGE / REVIEW | `/plant-and-pet-relocation-services-ranchi` ? I/C; preserve original task and evidence first |
| `/plant-and-pet-relocation-services-ranchi` | KEEP / REWRITE | Specialist services |
| `/privacy-policy` | UTILITY / NOINDEX | Keep functioning; exclude from sitemap |
| `/purnia-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/railway-employee-transfer-relocation-services` | MERGE / REVIEW | `/transfer-allowance-reimbursement-guide` ? I/C; preserve original task and evidence first |
| `/raipur-to-jamshedpur-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/rajkot-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ramgarh-to-chaibasa-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ramgarh-to-hazaribagh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-neighbourhoods-guide` | KEEP / REWRITE | Practical guides |
| `/ranchi-to-ahmedabad-relocation-guide` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-asansol-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-balasore-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-bangalore-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-bardhaman-packers-and-movers` | MERGE / REVIEW | `/bardhaman-to-ranchi-packers-and-movers` ? C; require genuine service in both directions |
| `/ranchi-to-bareilly-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-begusarai-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-bhavnagar-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-bhopal-relocation-guide` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-bhubaneswar-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-bhubaneswar-relocation-guide` | MERGE / REVIEW | `/ranchi-to-bhubaneswar-packers-and-movers` ? I/C; preserve original task and evidence first |
| `/ranchi-to-bilaspur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-bokaro-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-chandigarh-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-chennai-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-daltonganj-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-delhi-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-delhi-shifting-guide` | MERGE / REVIEW | `/ranchi-to-delhi-packers-and-movers` ? I/C; preserve original task and evidence first |
| `/ranchi-to-deoghar-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-dhanbad-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-dumka-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-garhwa-packers-and-movers` | MERGE / REVIEW | `/garhwa-to-ranchi-packers-and-movers` ? C; require genuine service in both directions |
| `/ranchi-to-gaya-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-giridih-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-haldia-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-hubli-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-hyderabad-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-jaipur-relocation-guide` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-jamshedpur-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-kanpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-kharagpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-koderma-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-kolkata-movers-guide` | MERGE / REVIEW | `/ranchi-to-kolkata-packers-and-movers` ? I/C; preserve original task and evidence first |
| `/ranchi-to-kolkata-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-korba-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-lucknow-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-malda-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-meerut-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-moradabad-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-mumbai-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-muzaffarpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-nagpur-relocation-guide` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-noida-relocation-guide` | MERGE / REVIEW | `/ranchi-to-delhi-packers-and-movers` ? I/C; preserve original task and evidence first |
| `/ranchi-to-patna-packers-and-movers` | MERGE / REVIEW | `/patna-to-ranchi-packers-and-movers` ? C; require genuine service in both directions |
| `/ranchi-to-prayagraj-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-pune-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-purnia-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-raipur-relocation-guide` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-ramgarh-packers-and-movers` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-rourkela-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-sambalpur-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-saraikela-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-siliguri-packers-and-movers` | MERGE / REVIEW | `/ranchi-to-siliguri-relocation-guide` ? I/C; preserve original task and evidence first |
| `/ranchi-to-siliguri-relocation-guide` | KEEP / REWRITE | Selected route corridors |
| `/ranchi-to-varanasi-relocation-guide` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/ranchi-to-visakhapatnam-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/refund-and-cancellation-policy` | UTILITY / NOINDEX | Keep functioning; exclude from sitemap |
| `/residential-shifting` | KEEP / REWRITE | Core services |
| `/rourkela-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/single-item-and-luggage-transport-ranchi` | MERGE / REVIEW | `/single-item-furniture-shifting-service` ? I/C; preserve original task and evidence first |
| `/single-item-furniture-shifting-service` | KEEP / REWRITE | Specialist services |
| `/sonipat-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/student-relocation-services-ranchi` | KEEP / REWRITE | Specialist services |
| `/tempo-service-in-ranchi` | KEEP / REWRITE | Specialist services |
| `/terms-and-conditions` | UTILITY / NOINDEX | Keep functioning; exclude from sitemap |
| `/track-consignment` | UTILITY / NOINDEX | Keep functioning; exclude from sitemap |
| `/transfer-allowance-reimbursement-guide` | KEEP / REWRITE | Practical guides |
| `/varanasi-to-ranchi-packers-and-movers` | RETIRE / REVIEW | R; retain if distinct business value is substantiated; otherwise 404/410, no forced redirect |
| `/vehicle-shifting` | KEEP / REWRITE | Core services |
| `/warehouse-service` | KEEP / REWRITE | Core services |

**Ledger reconciliation:** 99 retained indexable content URLs + 5 retained utility URLs + 99 merger candidates + 106 retirement candidates = 309 current content URLs. Add the retained homepage: 105 locally retained pages, 100 intended indexable. Merger and retirement dispositions total 205.

### Appendix B safeguards

- A district successor must genuinely cover the town or service being merged. Put that information on the page before redirecting. A generic city name alone is insufficient.
- Ranchi-neighborhood consolidation into Home is allowed only where the homepage meaningfully serves that local moving task; do not hide useful local details inside an unrelated generic sales paragraph.
- The Noida/Greater Noida to Delhi-NCR mapping is conditional on clear NCR pickup/delivery coverage. Palamu to Daltonganj requires explicit regional coverage; if it is not equivalent, reject the mapping.
- The bank/railway employee transfers to reimbursement guide mapping requires retaining useful employee-specific booking and documentation information. If a service page and a guide serve distinct tasks, preserve the service page and revise the count instead.
- Dhanbad car/household and Dumka car sections must include actual service details, not links alone. The retained bike-specific pages must remain differentiated from district pages.
- Retained general home-shifting, checklist, insurance-service/guide, IBA provider/bill-format, pricing/calculator and specialist/general service pairs need distinct intents. Consolidate further if editors cannot establish the distinction.
- No existing specialty, route or town page with useful customer demand should be destroyed because it missed the proposed shortlist. Inspect queries and enquiries before accepting retirement.

## Appendix C. Execution handoff

The plan was subsequently implemented locally in application code, content JSON, metadata, redirects, robots, sitemap and internal links. No credentials, Google account permissions, GBP settings or live site configuration were changed. The two prior root-level SEO plan documents were removed after this replacement passed inventory validation. Historical audit and project reference files are retained. Future work must record planned, locally implemented, deployed and live-verified status separately in this document.
