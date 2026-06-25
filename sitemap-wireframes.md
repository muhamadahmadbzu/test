# LocalScale Partners - Sitemap & Wireframe Architecture

## 1. COMPLETE SITEMAP

### Primary Navigation
- **Home** (`/`)
- **Services** (Dropdown)
  - Local SEO (`/services/local-seo`)
  - Google Ads / PPC (`/services/google-ads`)
  - Meta Ads / Social (`/services/meta-ads`)
  - Reputation Management (`/services/reputation-management`)
- **Case Studies** (`/case-studies`)
  - Single Case Study Template (`/case-studies/[industry]-[result]`)
- **About Us** (`/about`)
  - Our Team (`/about#team`)
  - Careers (`/careers`)
- **Resources** (Dropdown)
  - Blog (`/blog`)
  - Free Tools (`/tools` - e.g., ROI Calculator)
  - Guides (`/guides` - Gated Content)
- **Contact** (`/contact`)

### Secondary / Utility Pages
- **Thank You Pages** (Hidden from Nav)
  - Audit Request TY (`/thank-you/audit`)
  - Newsletter TY (`/thank-you/newsletter`)
- **Legal**
  - Privacy Policy (`/privacy-policy`)
  - Terms of Service (`/terms`)
- **System**
  - Search Results (`/search`)
  - 404 Page (`/404`)

---

## 2. WIREFRAME SPECIFICATIONS

### A. Homepage Wireframe

```text
+---------------------------------------------------------------+
|  LOGO      Nav Links (Services, Cases, About)   [CTA BUTTON]  |  <- Sticky Header
+---------------------------------------------------------------+
|                                                               |
|  [H1: DOMINATE LOCAL MARKET]                                  |
|  [Subhead: SEO + Ads Strategy]                                |
|  [Primary CTA] [Secondary CTA]                                |
|  [Trust Badges Row]                                           |
|                                                               |
|  [Right Side: Hero Image/Illustration of Growth Chart]        |
|                                                               |
+---------------------------------------------------------------+
|  [LOGO STRIP: "Trusted By" - Grayscale Carousel]              |
+---------------------------------------------------------------+
|                                                               |
|  [H2: IS YOUR BUSINESS INVISIBLE?]                            |
|  [3 Column Icon Grid: Pain Points]                            |
|  - Low Rankings                                               |
|  - Wasted Ad Spend                                            |
|  - No Leads                                                   |
|                                                               |
+---------------------------------------------------------------+
|                                                               |
|  [H2: THE LOCALSCALE METHOD]                                  |
|  [Left: Process Graphic/Steps]                                |
|  [Right: Text Explanation of 3-Step Process]                  |
|                                                               |
+---------------------------------------------------------------+
|                                                               |
|  [H2: REAL RESULTS]                                           |
|  [4 Stat Counters: Revenue, ROAS, Rankings, Clients]          |
|  [Testimonial Slider Below]                                   |
|                                                               |
+---------------------------------------------------------------+
|                                                               |
|  [H2: READY TO SCALE?]                                        |
|  [Background Color Block]                                     |
|  [Final Form: Name, Email, Phone, URL]                        |
|  [Submit Button]                                              |
|                                                               |
+---------------------------------------------------------------+
|  Footer (4 Columns: Info, Links, Services, Contact)           |
+---------------------------------------------------------------+
```

### B. Service Page Wireframe (Local SEO Example)

```text
+---------------------------------------------------------------+
|  HEADER (Same as Home)                                        |
+---------------------------------------------------------------+
|  BREADCRUMBS: Home > Services > Local SEO                     |
|                                                               |
|  [H1: OWN THE MAP PACK]                                       |
|  [Short Subhead]                                              |
|  [CTA: Get Audit]                                             |
|                                                               |
+---------------------------------------------------------------+
|  [Two Column Layout]                                          |
|                                                               |
|  [Main Content (70%)]             [Sidebar (30% - Sticky)]    |
|                                   - Mini Form                 |
|  [Intro Paragraph]                - Table of Contents         |
|                                   - Phone Number              |
|  [H2: Why Local SEO Matters]                                  |
|  [Stat/Image Block]                                           |
|                                                               |
|  [H2: Our Deliverables]                                       |
|  [Accordion/List Style]                                       |
|  - GMB Optimization                                           |
|  - Citations                                                  |
|  - On-Page                                                    |
|                                                               |
|  [H2: Case Study Highlight]                                   |
|  [Card: Before/After Stats]                                   |
|                                                               |
|  [H2: Frequently Asked Questions]                             |
|  [FAQ Accordion]                                              |
|                                                               |
+---------------------------------------------------------------+
|  [Bottom CTA Strip]                                           |
+---------------------------------------------------------------+
|  FOOTER                                                       |
+---------------------------------------------------------------+
```

### C. Case Study Page Wireframe

```text
+---------------------------------------------------------------+
|  HEADER                                                       |
+---------------------------------------------------------------+
|  [Hero Section with Client Logo Background]                   |
|  [H1: How We Generated 300 Leads for HVAC Co in 90 Days]      |
|  [Tags: #LocalSEO #GoogleAds #HVAC]                           |
+---------------------------------------------------------------+
|                                                               |
|  [The Challenge (Text Block)]                                 |
|                                                               |
|  [The Solution (Bullet Points + Screenshots of Ads/Dash)]     |
|                                                               |
|  [The Results (Big Bold Numbers)]                             |
|  +----------------+  +----------------+  +----------------+   |
|  | +150% Calls    |  | $45 CPA        |  | 5x ROAS        |   |
|  +----------------+  +----------------+  +----------------+   |
|                                                               |
|  [Client Quote Video or Text]                                 |
|                                                               |
|  [CTA: Want Similar Results?]                                 |
|                                                               |
+---------------------------------------------------------------+
|  [Related Case Studies Grid (3 Items)]                        |
+---------------------------------------------------------------+
|  FOOTER                                                       |
+---------------------------------------------------------------+
```

### D. Contact Page Wireframe

```text
+---------------------------------------------------------------+
|  HEADER                                                       |
+---------------------------------------------------------------+
|  [H1: LET'S BUILD YOUR GROWTH ENGINE]                         |
+---------------------------------------------------------------+
|                                                               |
|  [Two Column Layout]                                          |
|                                                               |
|  [Left: Contact Info]             [Right: Main Form]          |
|  - Phone Number (Clickable)       - Name                      |
|  - Email (Clickable)              - Company                   |
|  - Address (Map Embed)            - Website URL               |
|  - Office Hours                   - Budget Dropdown           |
|                                   - Goal Selection            |
|                                   - Message                   |
|                                   [SUBMIT BUTTON]             |
|                                                               |
+---------------------------------------------------------------+
|  [FAQ Section: "How fast can we start?", "What are costs?"]   |
+---------------------------------------------------------------+
|  FOOTER                                                       |
+---------------------------------------------------------------+
```

---

## 3. CONVERSION FUNNEL VISUALIZATION

### Top of Funnel (TOFU) - Awareness
- **Entry Points:** 
  - Blog Posts ("How to...", "Best X in Y City")
  - Organic Social
  - Display Retargeting
- **Goal:** Capture Email / Awareness
- **CTA:** Download Guide, Read Case Study

### Middle of Funnel (MOFU) - Consideration
- **Entry Points:** 
  - Service Pages
  - Case Study Pages
  - Webinar Registrations
- **Goal:** Book Meeting
- **CTA:** Get Free Audit, View Pricing, Strategy Call

### Bottom of Funnel (BOFU) - Decision
- **Entry Points:** 
  - Contact Page
  - Thank You Pages (Post-Download)
  - Direct Traffic
- **Goal:** Signed Contract
- **CTA:** Schedule Onboarding, Sign Proposal

---

## 4. EEAT OPTIMIZATION CHECKLIST (Content Level)

### Experience
- [ ] Include specific client names and industries in case studies.
- [ ] Show "Before and After" screenshots of actual dashboards.
- [ ] Mention years in business prominently.

### Expertise
- [ ] Author Bios on all blog posts with credentials.
- [ ] Link to speaker profiles/conference appearances.
- [ ] Detailed "Methodology" pages explaining the 'How'.

### Authoritativeness
- [ ] Acquire backlinks from local chambers of commerce.
- [ ] Get featured in local news (HARO/Connectively).
- [ ] List awards and certifications (Google Premier, etc.).

### Trustworthiness
- [ ] Physical address visible on footer and contact page.
- [ ] Real phone number with click-to-call.
- [ ] Privacy Policy and Terms clearly linked.
- [ ] SSL Certificate active.
- [ ] Real team photos (no stock photos for team section).
