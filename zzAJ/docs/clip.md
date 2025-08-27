# Pentacost SEO Platform

#penta

#SEO

#projects

---

## Project Description


1. Product Overview
    - **Goal:** a freemium SEO platform with a powerful free single-page audit (lead magnet) and paid tiers that unlock full-site coverage, accessibility summaries, security checks, automation, and white-labelable reports.
    - **Core principles**
      **Clarity > noise**: concise scores, percentile context, color cues, and brief explanations under each metric.
* **Sampling-smart crawling**: predictable costs while covering key templates/sections.
* **Entitlement-driven UI**: features unlock per website based on Square subscription state.
* **Data flywheel**: every audit populates benchmarks → stronger percentiles → higher urgency and conversions.
2. Tiering & Feature Matrix
   Free (Lead Magnet)
* **Single-page audit** (any URL; one at a time; unlimited runs with rate limits).
* **Scores**: on-page SEO, basic performance (lab), basic accessibility flags, security basics (HTTPS present, redirect).
* **Percentiles** (global initially): badge per metric (e.g., “Bottom 10%”), color: Red (<25th), Amber (25–59th), Green (≥60th).
* **Metric formatting**: round to 2 decimals; convert ms → seconds when helpful.
* **Short explanations** under each metric (“A 30% improvement in this usually correlates with better conversion rates.”).
* **Email capture required** to view/download the report; no login needed.
* **Admin tokens**: unlimited internal testing.

⠀Basic — **$49/mo per website**
* **Full site crawl** up to **500 URLs** via sitemap(s) + bounded crawl fallback.
* **Page-by-page SEO scoring** with CSV/PDF exports.
* **Monthly automated report (PDF)** + dashboard **PDF viewer**.
* **Top errors with locations**: page-level and selector hints for key issues.
* **10 most recent education posts** surfaced in dashboard “Learn” section.

⠀Pro — (suggest **$99–$149/mo** per website)
Everything in Basic, plus:
* **Larger crawl cap**: up to **2,500 URLs**.
* **Accessibility (keyboard) overview**: automated tab traversal (focus traps, invisible focus, unreachable controls) with **summary by template**; no element-by-element map (upsell consulting).
* **Content analysis**: keyword extraction, density, heading structure checks, duplicate titles/meta.
* **White-label PDF** (agency-friendly).
* **Consulting option**: up to **10 pages reviewed/fixed** per month (configurable add-on).

⠀Enterprise — (custom)
Everything in Pro, plus:
* **Huge crawl cap**: up to **25,000 URLs** (use credits/overage for >25k).
* **Security suite** (automated): SSL/TLS config, expiry, chain, protocol/cipher sanity; **security headers** audit (CSP, HSTS, X-Frame-Options, Referrer-Policy, Permissions-Policy).
* **Optional active vuln scanning** (opt-in, scope-limited, consented, low-and-slow; expect false positives → flag as “needs review”).

⠀True **penetration testing** is **not** automated; sell as separate service/partner.
* **Team features**: multi-user, RBAC, API access.
* **Priority support** + dedicated account manager.

⠀
#3. Crawl & Discovery Strategy
**Order of discovery**
1 Parse **all** sitemaps (sitemap.xml, sitemap_index.xml, nested, .gz), harvest <loc>, <lastmod>.
2 If missing/insufficient, run a **bounded crawl** seeded from root with:
* **Domain + path constraints**
* **Max depth**
* **Politeness** (robots.txt, rate limits, concurrency caps, retries, back-off)
* **Canonical dedupe & URL normalization**

⠀**Over-limit sampling** (when discovered URLs > plan cap)
* **By section (path buckets)**: /blog/, /category/, /product/, /docs/.
* **By template**: detect via DOM signatures / structural features; sample N per template.
* **By freshness**: prefer latest per <lastmod>/RSS.
* **Always include key templates**: home, hub/category, article/product, search, conversion/checkout (if permitted).

⠀**Avoid waste**
* Reject known duplicates (querystrings/UTMs), parameter rules, canonical mismatch.
* Detect and **skip loops** (calendar, filters).
* Store **engine_version** on audits for reproducibility.

⠀
#4. Keyboard Navigation Overview (Pro+)
**Automate with Playwright**
* Simulate **Tab/Shift-Tab** traversal.
* Detect **focus traps**, **off-screen focus**, elements with tabindex misused, missing **visible focus styles**, modal focus locking/restore, presence of **skip links**.

⠀**Output**
* **Overall accessibility score (keyboard subset)**.
* **Template-level** findings (“Issues seen on /blog/*”).
* **Top 5 concrete recommendations** (e.g., add visible focus ring to .btn, ensure dialog traps focus).

⠀**Consulting upsell**
* Offer a **deep walkthrough** with DOM-level mapping and remediation plan as a separate engagement.

⠀
#5. Scoring, Percentiles, and Color Rules
**Scoring**
* Compute per-metric **score_component (0–100)**; combine with transparent weights to form **page score**; roll up to **site score** (weighted by template coverage).
* Show **trend sparkline** over last N runs.

⠀**Percentiles**
* **Badges** like “Bottom 10%” or “Top 25%”.
* **Colors**: Red <25th, Amber 25–59th, Green ≥60th.
* Start **global**; graduate to **cohorts** (CMS, industry, site size) after N≥500 per cohort.

⠀**Metric display rules**
* Round to **2 decimals**.
* Convert **ms → seconds** when relevant.
* **Plain-English blurb** under each metric (what it measures; why it matters; typical impact).

⠀
#6. Data Model (Relational)
**users**
 id, email(unique, lowercase), password_hash/null (magic link ok), created_at, is_verified, marketing_opt_in
**websites**
 id, user_id (owner), domain, display_name, created_at, status (active|paused|archived)
**users_websites** *(optional for sharing)*
 user_id, website_id, role (owner|editor|viewer)
**subscriptions**
 id, website_id, plan (free|basic|pro|enterprise), provider (square), provider_sub_id, status (active|past_due|canceled), current_period_end, created_at, updated_at
**entitlements** *(materialized from plan → feature map)*
 website_id, feature_key, value (bool/int/json)
**audits**
 id, website_id (nullable for free no-login), url, audit_type (single_page|site_crawl|template_sample), started_at, finished_at, status, engine_version, cohort_key (nullable)
**metrics**
 id, audit_id, url, metric_key, value_numeric, unit (s|count|bool), score_component (0–100), details_json
**percentile_stats**
 metric_key, cohort_key (nullable), p1, p5, p10, p25, p40, p50, p60, p75, p90, p95, updated_at
**events**
 id, type (audit.created|audit.completed|square.subscription_updated|...), payload_json, created_at
**reports**
 id, website_id, audit_id, report_type (pdf|csv), path, created_at
**Free, no-login**: create a shadow user on email submit or store email on audits. On sign-up, **merge** shadow data to the real user and relate by domain/email.

**Saved for later**
[5:05](https://pentecostai.slack.com/archives/D088K22N8BS/p1755727530168109)
#7. Entitlements & Feature Gating
**Suggested feature map**
* crawl_limit: 0 (Free), 500 (Basic), 2500 (Pro), 25000 (Ent)
* pdf_reports: F, T, T, T
* white_label_pdf: F, F, T, T
* accessibility_overview: F, F, T, T
* security_headers_check: F, F, T, T
* ssl_tls_check: F, F, T, T
* vuln_active_scan: F, F, F, Opt-in T (Ent + consent)
* api_access: F, F, F, T
* consulting_pages_included: 0, 0, 10, 10 (or separate SKU)

⠀**Runtime check (server)**
entitlements = get_entitlements(website_id)  # materialized per subscription
def can(feature_key): return bool(entitlements.get(feature_key))

if not can("pdf_reports"):
return render_locked("PDF reports", required_plan="Basic")
**Color + percentile utilities**
def percentile_for(metric_key, value, cohort_key=None):
stats = fetch_stats(metric_key, cohort_key) or fetch_stats(metric_key, None)
return interpolate(stats, value)  # returns 0..100

def color_for(p):
if p < 25: return "red"
if p < 60: return "amber"
return "green"

#8. Square Integration & Subscription Lifecycle
**Flow**
**1** **Free audit**: email gate → create audits + metrics (link to domain; website_id null or temp).
**2** **Sign-up**: user adds website → launches **Square subscription** (one **subscription per website**).
**3** **Webhooks** (subscription.created|updated|canceled|payment_failed):
* Verify signature.
* Upsert into subscriptions by provider_sub_id.
* Recompute entitlements for website_id.
* Insert events for audit trail.
**4** **UI gating**: dashboard requests pass user_id + website_id; server fetches entitlements to render/unlock sections.

⠀**Edge cases**
* **Past_due**: soft-lock (read-only reports; no new crawls) + banner CTA to update payment.
* **Canceled**: lock paid sections; retain data; reactivation path.
* **Upgrade**: apply new entitlements immediately.
* **Downgrade**: keep higher limits until current_period_end, then recompute.

⠀
#9. Multi-Website Dashboard (Tabs)
**UX**
* Top-level tabs: **one per website** (domain label, status badge).
* “Add Website” → new Square subscription flow; on success, create website + subscription.
* Each tab scopes all data (audits/reports/entitlements) to its **website_id**.

⠀**Permissions**
* Optional team sharing via users_websites with roles.

⠀
#10. Dashboard IA & UX
**Sections (cards)**
* **Overview**: site score + percentile bands; trend sparkline; last crawl; Run Crawl button (if entitled).
* **On-Page SEO**: titles/meta/H1, word count, duplicates; per-template rollup; CSV/PDF.
* **Performance**: TTFB, LCP, CLS (lab), per-metric percentiles; recommendations.
* **Accessibility (Pro+)**: keyboard overview, top issues, affected templates.
* **Security (Pro+/Ent)**: SSL/TLS, headers, exposure checks; vuln scan status (Ent opt-in).
* **Reports**: PDF viewer (latest + history).
* **Learn**: 10 most recent posts (curated feed).
* **Billing**: current plan, status, period end; upgrade/downgrade/cancel.

⠀**Locked states**
* Show **upgrade tile** with short value prop + plan comparison when feature is gated.

⠀**Visual language**
* Percentile **badges** + **color chips** (red/amber/green), always paired with text for accessibility.
* **Tooltips** for metric explanations.

⠀
#11. Reporting
* **Monthly automatic PDF** per website (Basic+).
* **White-label** toggle (Pro/Ent).
* Include: executive summary, scores, percentiles, top issues, per-template rollups, progress vs last month, recommended actions.
* **Downloads** and **in-dashboard viewer**; keep history in reports.

⠀
#12. Data Pipeline for Percentiles
**Nightly job**
1 Aggregate recent metrics by metric_key (and cohort_key when available).
2 Compute distribution cut points (p1, p5, p10, p25, p40, p50, p60, p75, p90, p95).
3 Store in percentile_stats.
4 At render time, interpolate percentile for a given metric value; choose cohort stats first, fallback to global.

⠀**Cohort derivation (optional, later)**
* Detect **CMS** (WP/Shopify), **site size** (pages), **industry** (keyword heuristics), and store as cohort_key.

⠀
#13. Tech Stack Suggestions
* **Backend**: Python (FastAPI) or Node (NestJS).
* **Crawling/Headless**: Python (httpx, asyncio), Playwright (for performance lab + keyboard traversal).
* **Queue**: Redis + RQ/Celery (Py) or BullMQ (Node).
* **DB**: Postgres (primary), S3/Blob for PDFs.
* **PDF**: HTML→PDF (Chromium).
* **Auth**: email+password or magic links; JWT sessions.
* **Billing**: Square Subscriptions + Webhooks.
* **Front-end**: React + Tailwind; component library (e.g., shadcn/ui).
* **Monitoring**: Sentry, Prom metrics, Grafana, uptime checks.
* **Infra**: Docker, k8s or ECS/Fargate; rate-limited egress.

⠀
#14. Compliance & Consent (Important)
* **Email capture**: consent checkbox (“Send my report & occasional tips. Unsubscribe anytime.”).
* **Double opt-in** recommended.
* **Every email** must include unsubscribe and respect local laws (CAN-SPAM/GDPR/CCPA).
* **No scraping/emailing employees** without consent.

⠀
#15. Delivery Roadmap (Phased)
**Phase 1 — MVP (4–6 weeks)**
* Free single-page audit (email gate), admin tokens, basic metrics & explanations, 2-decimal rounding & seconds conversion, DB schemas, minimal dashboard with report view, percentiles (global) using initial baseline from early audits, Square integration (single website), entitlements gating for Basic, monthly PDF.

⠀**Phase 2 — Pro features (4–6 weeks)**
* Crawl engine with sitemap priority + bounded crawl fallback; caps (500/2,500).
* Sampling by section/template/freshness.
* Accessibility keyboard overview (Playwright).
* Content analysis module; white-label PDFs; consulting add-on plumbing.
* “Learn” feed; per-template rollups.

⠀**Phase 3 — Enterprise & Scale (6–8 weeks)**
* Security headers + SSL/TLS checks; optional active vuln scans with consent flow.
* Multi-user roles, API access; very large crawls (25k) with credits/overages.
* Cohort-aware percentiles; trend analytics; advanced scheduling.

⠀**Phase 4 — Polish & GTM**
* Report polish, tutorials, onboarding flows, benchmarks-driven email sequences, social content pipeline, agency reseller mode.

⠀*(Time ranges are rough to help prioritize; adjust to team velocity.)*

#16. Complexity & Effort Guide
* Free single-page audit: **Low**
* Crawl + sampling + per-page scoring: **Medium**
* Percentiles pipeline & cohorts: **Medium**
* Keyboard overview automation: **Medium–High**
* PDF generation & viewer (white-label): **Low–Medium**
* Square billing, webhooks, entitlements: **Medium**
* Security headers/SSL checks: **Low**
* Active vuln scans (opt-in): **High** (scope/legal/FP handling)
* Multi-website tabs & RBAC: **Medium**

⠀
#17. Example Copy & Micro-UX
**Metric explainer (under LCP):**
 “Largest Contentful Paint (seconds). Measures how quickly the main content appears. Sites in the **top 40%** typically see better engagement. Improving this by **30%** often correlates with higher conversions.”
**Locked card CTA:**
 “**Accessibility (Pro)** — Get a keyboard navigation overview and prioritized fixes. **Upgrade to Pro** to unlock.”
**Percentile badge:**
 “**Bottom 10%**” (red chip) — add tooltip “Compared to similar sites in our dataset.”

#18. Safeguards & Politeness
* Respect robots.txt.
* Use site-owner consent for aggressive scans.
* Rate-limit concurrency; exponential back-off on 429/5xx.
* Timeouts, circuit breakers, and crawl budget settings per plan.

⠀
#19. Optional Add-Ons (Future Revenue)
* **Done-for-you fixes** (per issue or per page).
* **Quarterly strategy review** call.
* **Competitor monitoring** (N competitor domains, monthly diffs).
* **Field data integrations** (CrUX API when/if appropriate and compliant).

⠀
#20. Acceptance Criteria (MVP Snapshot)
* Free user enters email + URL → sees single-page report with scores, percentiles, color cues, and explanations; receives PDF via email.
* Admin can run unlimited tests.
* A paid Basic subscription (per website) unlocks crawl up to 500 URLs, monthly PDF, and dashboard viewer.
* Square webhook updates DB; entitlements update instantly; gating reflected in UI.
* Percentiles render from nightly percentile_stats table.
* Multi-site tabs appear when user has ≥2 websites; each tab respects that website’s subscription.


---
---

![](image.png)


