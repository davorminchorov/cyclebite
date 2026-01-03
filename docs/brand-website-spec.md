# CycleBite Brand Website Specification

This document defines the requirements, structure, and strategy for the CycleBite marketing website.

---

## 1. Overview

### 1.1 Purpose

The CycleBite brand website serves as the primary marketing and conversion vehicle for the SaaS platform. It targets food service professionals who are frustrated with spreadsheet-based cycle menu management and are actively seeking a better solution.

### 1.2 Domain Architecture

| Property | Domain | Purpose |
|----------|--------|---------|
| Marketing Site | `cyclebite.com` | Conversion, SEO, public docs |
| Application | `app.cyclebite.com` | SaaS product |
| Documentation | `cyclebite.com/docs` | Public help docs |
| Changelog | `cyclebite.com/changelog` | Product updates |

**Note:** Domain not yet secured. Final domain to be confirmed.

### 1.3 Target Audience Profile

| Attribute | Description |
|-----------|-------------|
| **Awareness Level** | Problem-aware - they know spreadsheet menus are painful |
| **Current Solution** | Spreadsheets (Excel/Google Sheets) |
| **Competition** | Primary competition is the status quo, not other SaaS |
| **Decision Process** | Single decision-maker (no committee approval needed) |
| **Verticals** | Institutional, meal prep, corporate catering (addressed equally) |

---

## 2. Strategic Positioning

### 2.1 Core Message

**Pain-focused positioning:** Lead with the frustration of spreadsheet-based menu management.

Primary headline direction: *"Stop wrestling with spreadsheet menus"*

### 2.2 Value Proposition Pillars

1. **Time Savings** - "Save 5+ hours per week on menu planning"
2. **Error Reduction** - "90% fewer menu errors and conflicts"
3. **Team Productivity** - "Manage 3x more menus with the same team"

Use these metrics contextually throughout the site. They must be defensible based on real product capabilities.

### 2.3 Competitive Frame

Position against spreadsheets and manual processes, not other software vendors. Messaging should contrast:

| Spreadsheet Pain | CycleBite Solution |
|-----------------|-------------------|
| Version confusion | Single source of truth |
| Manual copy-paste | Automated rotation |
| No approval workflow | Built-in review process |
| Disconnected from customers | Integrated CRM and ordering |

---

## 3. Site Architecture

### 3.1 Page Structure

**Launch Pages:**

| Page | Path | Purpose |
|------|------|---------|
| Homepage | `/` | Primary conversion page |
| Features | `/features` | Capability overview |
| Pricing | `/pricing` | Transparent pricing |
| About | `/about` | Origin story and trust |
| Contact | `/contact` | Email + calendar booking |
| Privacy Policy | `/privacy` | Legal requirement |
| Terms of Service | `/terms` | Legal requirement |
| Help Docs | `/docs` | Public knowledge base |
| Changelog | `/changelog` | Product updates |

**Post-Launch (Not in Initial Scope):**
- Use case pages by vertical
- Integrations page
- Blog/content hub
- Security/trust page

### 3.2 Navigation Structure

**Header Navigation:**
```
Logo | Features | Pricing | Docs | [Login] | [Start Free Trial]
```

**Navigation Behavior:**
- `Login` links to `app.cyclebite.com/login`
- `Start Free Trial` opens signup flow
- For authenticated users: Replace `Start Free Trial` with `Go to Dashboard`

**Footer:**
```
Logo | Copyright 2026 CycleBite | Privacy | Terms
```

Minimal footer - no social links, no newsletter signup.

---

## 4. Page Specifications

### 4.1 Homepage

**Hero Section:**
- Pain-focused headline (spreadsheet frustration theme)
- Brief subheadline with outcome promise
- Primary CTA: "Start Free Trial"
- Secondary CTA: "See How It Works"
- Product screenshot/mockup prominently displayed

**Social Proof Section:**
- Outcome metrics (time saved, error reduction, productivity)
- No customer testimonials at launch (use metrics instead)

**Feature Overview:**
- Brief introduction to four capabilities
- 1-2 sentences each with supporting visual
- Links to Features page for detail

**Final CTA Section:**
- Reiterate value proposition
- "Start Free Trial" button
- No-risk messaging (30-day trial, full access)

### 4.2 Features Page

**Organization:** By capability (not by role or workflow)

**Sections:**

1. **Menu Builder**
   - 2-3 sentences describing the capability
   - Product screenshot
   - Key benefits bullet points

2. **Customer CRM**
   - 2-3 sentences describing the capability
   - Product screenshot
   - Key benefits bullet points

3. **Ordering System**
   - 2-3 sentences describing the capability
   - Product screenshot
   - Key benefits bullet points

4. **Reports & Analytics**
   - 2-3 sentences describing the capability
   - Product screenshot
   - Key benefits bullet points

Each section: Brief overview only. No dedicated sub-pages at launch.

### 4.3 Pricing Page

**Model:** Single plan with usage-based pricing

**Structure:**
- Clear explanation of what's included (full access)
- Usage-based pricing explanation (scales with customer count)
- Transparent pricing table/calculator
- 30-day free trial callout
- FAQ section addressing common questions

**Key Messages:**
- All features included at every level
- Pay only for what you use
- No long-term contracts required
- 30-day free trial with full access

### 4.4 About Page

**Focus:** Product origin story

**Content:**
- How the problem was discovered
- Why CycleBite was built
- Vision for food service menu management
- Contact information

**Tone:** Authentic, relatable, demonstrates deep understanding of the problem space.

### 4.5 Contact Page

**Available Channels:**
- Email contact form
- Calendar booking for calls (Calendly or similar integration)

**Not Included:**
- Live chat
- Phone number
- Social media links

### 4.6 Help Docs (`/docs`)

**Scope:** Public-facing knowledge base

**Content:**
- Getting started guides
- Feature documentation
- FAQ
- Best practices

**Purpose:** Pre-signup discovery, SEO value, trust building

### 4.7 Changelog (`/changelog`)

**Format:** Chronological product updates

**Content per Entry:**
- Date
- Update title
- Brief description of changes
- Category tags (New, Improved, Fixed)

---

## 5. Conversion Strategy

### 5.1 Primary CTA: Start Free Trial

**Trial Terms:**
- 30 days
- Full access (no feature restrictions)
- No credit card required upfront

**Signup Flow:**
1. User clicks "Start Free Trial"
2. Signup form appears (email + password only)
3. Submit redirects to `app.cyclebite.com` for onboarding
4. Full 6-step onboarding wizard runs in-app

**Form Fields (on marketing site):**
- Email address
- Password
- Submit button

All other onboarding data collected in-app.

### 5.2 Secondary CTAs

| CTA | Usage Context |
|-----|---------------|
| See How It Works | Hero section alternative |
| View Pricing | Feature page footer |
| Book a Call | Contact page, pricing page |
| Read Docs | Header navigation |

### 5.3 Smart CTA Behavior

When a user is authenticated (detected via cookie/auth state):
- Replace "Start Free Trial" with "Go to Dashboard"
- Link to `app.cyclebite.com/dashboard`

---

## 6. Design Requirements

### 6.1 Visual System

**Approach:** Identical to the SaaS application

Use the design system defined in `brand-design-system.md`:
- Same color palette (primary green, secondary amber, cool gray neutrals)
- Same typography (Inter, JetBrains Mono)
- Same spacing scale
- Same component styles
- Same dark mode support

**Rationale:** Seamless visual transition from marketing to app.

### 6.2 Imagery Strategy

**Primary:** Product screenshots and UI mockups

**Secondary:** Minimal supporting illustrations

**Avoid:**
- Stock photography
- Custom illustrations (at launch)
- Lifestyle imagery

**Focus:** Let the product interface speak for itself.

### 6.3 Responsive Design

**Priority:** Mobile-first (critical importance)

**Breakpoints:** Follow existing design system

**Requirements:**
- All pages fully functional on mobile
- Touch-friendly tap targets
- Mobile-optimized navigation (hamburger menu)
- Fast load times on mobile networks

---

## 7. Technical Requirements

### 7.1 Technology Stack

| Component | Technology |
|-----------|------------|
| Framework | Next.js (same as app) |
| Styling | Tailwind CSS v4 |
| Hosting | Vercel |
| Analytics | Plausible or Fathom (privacy-focused) |
| Forms | Native or simple form handler |
| Calendar | Calendly embed (or similar) |

**Rationale:** Consistent with app for shared component library and unified tooling.

### 7.2 Performance Requirements

| Metric | Target |
|--------|--------|
| Largest Contentful Paint | < 2.5s |
| First Input Delay | < 100ms |
| Cumulative Layout Shift | < 0.1 |
| Lighthouse Performance | > 90 |

### 7.3 SEO Requirements

**Priority:** Critical (primary acquisition channel)

**Technical SEO:**
- Semantic HTML structure
- Proper heading hierarchy
- Meta titles and descriptions for all pages
- Open Graph tags for social sharing
- Structured data (Organization, WebSite, FAQPage)
- XML sitemap
- robots.txt
- Canonical URLs

**Content SEO:**
- Natural keyword integration (no forced phrases)
- Descriptive alt text for images
- Internal linking strategy
- Fast page load times

### 7.4 Analytics Implementation

**Platform:** Plausible, Fathom, or similar privacy-focused analytics

**Tracked Events:**
- Page views
- CTA clicks (Start Trial, Book Call, etc.)
- Signup form submissions
- Outbound link clicks

**Not Tracked:**
- Personal information
- Cookies that require consent banners
- Marketing/retargeting pixels

### 7.5 Accessibility Requirements

Follow design system accessibility guidelines:
- WCAG 2.1 AA compliance
- Proper color contrast ratios
- Keyboard navigation support
- Screen reader compatibility
- Focus indicators on all interactive elements

---

## 8. Content Guidelines

### 8.1 Voice and Tone

Follow brand voice from `brand-design-system.md`:
- Clear and direct, not corporate jargon
- Helpful and instructive, not condescending
- Confident but not boastful
- Warm but professional

### 8.2 Writing Style

- Use active voice
- Keep sentences concise
- Lead with benefits, not features
- Avoid food puns

### 8.3 Content Principles

| Do | Don't |
|----|-------|
| Speak to spreadsheet pain | Mention competitors by name |
| Quantify outcomes | Make unsubstantiated claims |
| Show the actual product | Use generic stock imagery |
| Keep copy concise | Overwhelm with feature lists |
| Address single decision-maker | Create "convince your boss" content |

---

## 9. Integration Points

### 9.1 Application Handoff

| Trigger | Destination |
|---------|-------------|
| Start Free Trial (submit) | `app.cyclebite.com/signup?source=marketing` |
| Login click | `app.cyclebite.com/login` |
| Go to Dashboard | `app.cyclebite.com/dashboard` |
| Docs deep links | May link to in-app contextual help |

### 9.2 Auth State Detection

Marketing site should detect if user is authenticated:
- Check for auth cookie/token from app subdomain
- Swap CTA buttons accordingly
- Do not require authentication to view any marketing page

### 9.3 Email Capture

**Contact Form:**
- Simple form submission
- Store in marketing database or CRM
- Send confirmation email

**Trial Signup:**
- Data sent to app for account creation
- Marketing site does not store account credentials

---

## 10. Launch Checklist

### 10.1 Pre-Launch

- [ ] Domain secured and configured
- [ ] SSL certificate active
- [ ] All pages complete and reviewed
- [ ] Mobile testing complete
- [ ] Cross-browser testing complete
- [ ] Analytics configured
- [ ] Forms tested
- [ ] Calendar integration working
- [ ] Legal pages reviewed
- [ ] SEO fundamentals in place
- [ ] Performance targets met
- [ ] Accessibility audit passed

### 10.2 Launch

- [ ] DNS propagation complete
- [ ] Redirects configured (www → non-www or vice versa)
- [ ] Search Console configured
- [ ] Sitemap submitted
- [ ] Analytics tracking verified

### 10.3 Post-Launch

- [ ] Monitor Core Web Vitals
- [ ] Track conversion rates
- [ ] Gather user feedback
- [ ] Iterate on messaging based on data

---

## 11. Future Considerations

### 11.1 Post-MVP Additions (Not in Initial Scope)

- Blog/content marketing hub
- Use case pages by vertical
- Customer testimonials section
- Video content (explainer, demos)
- Interactive ROI calculator
- Live chat support
- Newsletter signup
- Social media presence

### 11.2 Internationalization

- English only at launch
- Architecture should support future i18n
- Content structure ready for translation

---

## 12. Success Metrics

### 12.1 Primary KPIs

| Metric | Target |
|--------|--------|
| Trial signup conversion rate | > 3% of visitors |
| Docs engagement | > 10% of visitors |
| Bounce rate | < 50% |
| Average session duration | > 2 minutes |

### 12.2 SEO Metrics

| Metric | Target |
|--------|--------|
| Organic traffic growth | Month-over-month increase |
| Keyword rankings | Top 10 for core terms |
| Domain authority | Growing baseline |

---

*Document Version: 1.0*
*Last Updated: 2026-01-04*
