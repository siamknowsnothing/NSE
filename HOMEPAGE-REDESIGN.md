# NS Ecological Services: Blue & Green Redesign (Master Brief v2)

Read this whole file before doing anything. It replaces the earlier design direction (dark green / DM Sans) with the client-approved **Blue & Green: Clean, Fresh & Credible** direction.

Visual reference: `design-reference.png` in the repo root (the approved homepage mock). Match its layout, proportions, colour use, type scale, curved shapes and card style as closely as practical, but **use the real company photos and the real logo, never the mock's AI imagery or mock logo.**

---

## 0. Ground rules (non-negotiable)

**Stack stays exactly as it is.** PHP 8 + MySQL on WebX shared hosting, plain HTML/CSS/vanilla JS, /admin/ CMS. No React, no Next.js, no Firebase, no Composer, no npm build step. Files must upload to WebX as-is.

**Git**
- Create a branch `redesign-v2` from `redesign`, and a tag `before-v2`.
- Commit only on `redesign-v2`. Never push, merge or touch `main`.

**Keep everything working.** Every page, URL, .htaccess redirect, form, Inbox, admin tab, upload and DB table keeps working.

**Security unchanged.** CSRF, PDO prepared statements, `e()` escaping, upload checks, login lockout, blocked `app/` and `database/`.

**CMS-editable.** Every new text, image and video is editable in admin, with defaults in `database/seed.sql`, plus a migration file if the schema changes.

**Facts only.** Use only facts in CONTENT.md, the CMS or the company profile PDF. Never invent numbers, reviews, certifications, history or partnerships. If something is missing, leave a clearly marked CMS placeholder that's hidden on the public site until it's filled.

**Content visible by default.** Animation is only an enhancement. With JS off, reduced motion, in print or in a full-page screenshot, everything must show.

**Images**
- No stock image showing branded clothing, a logo, or readable brand text.
- No Western-model stock.
- Real company photos come first.

**Working style.** Test at 390 / 768 / 1024 / 1440 in Chromium + WebKit with full-page screenshots, fix, re-test, and commit after each section. If I'm away, don't ask questions: decide, and log every decision in `REDESIGN-NOTES.md`.

**Skills:** ui-ux-pro-max, design-taste-frontend (DESIGN_VARIANCE 6, MOTION_INTENSITY 4, VISUAL_DENSITY 4), frontend-design, redesign-existing-projects, impeccable (layout → typeset → audit → polish), find-animation-opportunities, emil-design-eng, animate, review-animations, web-design-guidelines, accessibility, break-ui, cro, copy-editing, seo, schema, core-web-vitals, performance, Playwright MCP + webapp-testing, web-quality-audit. If one isn't installed, continue and note it.

---

## 1. Design system (build this FIRST, as CSS custom properties, used site-wide)

### Colour tokens
| Token | Hex | Use |
|---|---|---|
| `--navy` | `#082C4C` | Large headings, important text, footer |
| `--blue` | `#0F4C81` | Brand accents, links, icons, secondary buttons |
| `--green` | `#16A34A` | Primary buttons, highlights, active nav underline |
| `--green-dark` | `#15803D` | Primary button hover and **white-text buttons** (check AA contrast; use this if `#16A34A` + white fails for small text) |
| `--sky` | `#F0F7FF` | Hero and alternate light sections |
| `--mint` | `#E6F4EA` | Soft green sections |
| `--teal` | `#0E5560` (approx. the mock's card overlay, fine-tune to taste) | Service card caption panels |
| `--white` | `#FFFFFF` | Cards |
| `--whatsapp` | one WhatsApp green token, white text, AA contrast | All WhatsApp buttons |

Retire the old dark-green palette everywhere. Keep the logo's own colours untouched.

### Typography
- **Headings:** an editorial serif. Pick DM Serif Display, Fraunces or Lora, whichever matches the mock best. Use it only for H1/H2/large numbers.
- **Body/UI:** Inter or Manrope.
- **Bangla:** Hind Siliguri or Noto Sans Bengali (all Bangla text, e.g. pest names).
- Self-host or Google Fonts with `font-display: swap`. Preload only the hero heading font.
- **Scale:** hero H1 clamp(2.5rem → 4.5rem), section H2 clamp(1.9rem → 3rem). Uppercase eyebrow labels at 0.8rem with letter-spacing and a short green rule before them (as in the mock). Body 1rem–1.125rem, line-height 1.6.
- Don't overuse bold.

### Shapes and texture
- Curved green and blue "wave" shapes as **inline SVG** (no images): behind the hero photo, at section transitions, and at the bottom-left of the hero.
- A very faint contour-line texture (SVG, ~4–6% opacity) in the hero only.
- Radius: 16–20px for images/cards, 10px for buttons.
- Shadows soft and minimal.
- **Avoid:** glassmorphism, floating random circles, heavy gradients, decoration on every section.

### Components (reusable PHP partials)
Header, mobile nav, buttons (primary / secondary / WhatsApp / call), eyebrow label, section header (eyebrow + serif H2 + side paragraph, as in the mock's "Our Services" row), service card, stat item, step, photo grid, CTA band, form, footer, mobile bottom contact bar. **Apply them to ALL pages, not just Home**, so the inner pages don't look like a different site.

---

## 2. Homepage structure (top to bottom)

### A. Header (sticky)
- **Left:** the real logo + "NS Ecological Services" + small descriptor "Pest Control & Cleaning Solutions".
- **Right:** Home · Services ▾ (Pest control, Treatments, Cleaning) · About · Company Profile · Contact · [📞 Call us] (outline) · [WhatsApp] (filled).
- Active page gets a green underline.
- Subtle bottom border; adds a soft shadow after scrolling.
- Mobile: hamburger with a full-height panel, with Call + WhatsApp at the bottom of the panel.
- Keep the existing mobile bottom contact bar (<768px).

### B. Hero (the most important section)
**Left**
- Eyebrow: PEST CONTROL & CLEANING SERVICES
- H1 (serif): **Cleaner Spaces, Healthier People**
- Text: "Professional pest control and industrial cleaning solutions for factories, offices, and homes across Bangladesh."
- Buttons: [Request a Free Inspection →] (green, links to #inspection) · [Explore Services] (outline, links to #services)
- Trust row of 3 items with icons and thin separators, **real data only**:
  1. 🏭 **28+** Factories Served (from the clients count in the DB)
  2. 🛡 **Government-Approved** Licence (tooltip or link to the licence on Company Profile)
  3. 📍 **Dhaka & Chattogram**: 2 offices

  ⚠️ Do NOT show "5.0★ Client Reviews". It was removed because 5 hand-picked testimonials look like a fake Google rating. Keep the CMS toggle for a real rating later.

**Right**
- A large real photo (or the hero video, see §4) inside a curved mask: a green wave sweeping behind it on the left edge and bottom, like the mock.
- Default photo: `factory-sewing-floor-spraying` or `team-spraying-outdoor-factory-lane`. Pick whichever crops best into the curved frame.

**Background:** soft sky→white gradient, the faint contour texture, and a wave transition into the next section.

**Mobile:** text first, then the photo/video (shorter, 4:3), with the trust row as a 1-column or 3-up compact list. No horizontal overflow.

### C. Our Services (`#services`)
- Section header in the mock's layout: eyebrow "OUR SERVICES" + serif H2 "Comprehensive cleaning and pest control solutions." on the left; on the right, a thin divider and "We provide reliable, safe and eco-friendly services to keep your spaces clean, healthy and pest-free."
- **3 premium cards** (photo on top, teal caption panel overlapping the bottom, icon, title, one-line text, round arrow button; the whole card is clickable; on hover the image zooms slightly and the arrow slides):
  1. **Pest Control Services:** "Cockroach, rodent, termite, mosquito and other pest treatments." Real photo: `fogging-sewing-floor-jinnat-apparels` (or `canteen-spraying-food-area` if signage permission isn't confirmed). Links to /pest-control.
  2. **Industrial Cleaning:** "Professional cleaning for factories, warehouses and large facilities." Photo: real if available, otherwise neutral stock with no faces or brands. Links to /cleaning-service#industrial.
  3. **General Cleaning:** "Home, office and commercial cleaning." Neutral stock (hands/equipment, no faces). Links to /cleaning-service.
- Below: a small text link row: "Also: Termite · Fumigation · Water tank cleaning · Carpet & sofa · All 13 treatments →"

### D. Trusted-by strip (NEW)
- A slow marquee of client names from the DB (same data as Company Profile), with the heading "Trusted by 28+ garment & textile factories".
- Pauses on hover; static with reduced motion.

### E. Why Choose Us (mint background)
- Asymmetric layout: on one side a real photo (`team-two-technicians-with-equipment`, portrait); on the other, 5 points with icons:
  - Trained, uniformed professionals
  - Safe and effective methods (safe for people, pets and food areas)
  - Industrial experience (garment & textile factories)
  - Clear, transparent pricing: a quote before we start
  - Reliable service and follow-up: if the problem comes back, so do we
- All claims come from existing copy.

### F. How We Work (white)
- 4 steps: **Inspect → Plan → Treat → Prevent**. Big serif numbers (01–04), title, one line each, joined by a thin connecting line on desktop; vertical with a left line on mobile.

### G. Our Work / Projects (sky background)
- An editorial asymmetric grid of 6–8 real photos (one large and several small), with accurate captions and the existing lightbox.
- If short work videos exist (see §4), one tile can be a muted looping clip.
- Link: "See more on Facebook →" (the Facebook URL from Settings).

### H. What clients say
- The existing CMS reviews: names/roles as stored. No star rating unless a real source exists. Cards or a slider; readable on mobile.

### I. About / Company intro (white)
- Image + text: a short intro from CONTENT.md, licence badges (Govt-approved · Trade Licence TRAD/DNCC/001732/2026), proprietor name, and buttons [Company Profile] [Download PDF].

### J. FAQ (NEW, helps SEO)
- 5–6 questions answered only from existing content (e.g. "Is your treatment safe for workers, children and pets?", "Do you work after factory shifts?", "Which areas do you cover?", "Do you give a quote before starting?", "Do you come back if pests return?").
- Accordion, CMS-editable, with FAQPage schema.

### K. Request a Free Site Inspection (`#inspection`, soft blue-green background)
- H2 "Request a Free Site Inspection", text "Tell us about your space and we'll get back to you with a clear quote."
- The existing form and backend. Fields: Name*, Phone*, Service*, Preferred date (**optional**), Preferred time (optional). Button: **Book Now**.
- Beside it: a WhatsApp card ("Prefer WhatsApp? Chat with us"), the call number, and the office hours if the CMS has them.

### L. Footer (deep navy `--navy`)
- Logo, a short description, licence line, Services links, Contact (email, phones), both office addresses, Facebook, © 2026 NS Ecological Services, Privacy, and Admin (small).
- Wave shape at the top edge.

---

## 3. Inner pages (same design system, so the whole site matches)
- **Pest control, Treatments index + each treatment, Cleaning, About, Company Profile, Contact, 404, Privacy:** re-skin with the new tokens, fonts, header/footer, section headers, cards, CTA band and form. Keep all their current content, layout improvements and fixes from the earlier rounds (real-photo heroes, pest close-up badges, Bangla labels, client list, licence badges, etc.).
- Inner-page hero: a smaller version of the home hero (sky background, eyebrow, serif H1, text, buttons, real photo in a curved frame on the right, wave at the bottom).
- **Admin:** update only the colours, fonts and logo to match. No layout rework.

---

## 4. Video (hero + "Our work")
The client will supply short work videos. They go in `assets/video/`, and the hero video is chosen in admin → Settings (field: hero media = photo | video).

**Where**
- **Hero:** the video plays **inside the curved photo frame on the right**, not full-screen behind the text, so the headline stays readable and the design matches the mock.
- **"Our work":** optionally 1–2 tiles are short looping clips.

**How (must follow)**
- `<video autoplay muted loop playsinline preload="metadata" poster="…">` with an MP4 (H.264) source + a WebM source. No audio track.
- Clip: 8–15 s, seamless loop, 1280×720 (hero) / 640×360 (tiles), about 2–4 MB max for the hero, and slowed or calm footage (fogging, a technician walking an aisle).
- **Always show the poster image first.** Only start the video if:
  - `prefers-reduced-motion` is not set
  - Save-Data is off
  - the connection isn't 2g/slow-2g (Network Information API when available)

  Otherwise keep the poster.
- Load the video lazily (only set its `src` once the hero is in view and the page has loaded) so it doesn't hurt LCP. The LCP element must be the poster image.
- **A visible pause/play button** on the hero video (WCAG 2.2.2: moving content longer than 5 s must be pausable). The tiles pause when off-screen.
- Mobile (<768px): show the poster image by default, with an optional tap-to-play.
- Admin: allow MP4/WebM uploads up to 15 MB (check the real MIME type, random filename, stored in uploads/ with no PHP execution). Note in REDESIGN-NOTES.md that WebX's `upload_max_filesize`/`post_max_size` may need raising in DirectAdmin's PHP settings.
- Until the client's videos arrive, ship with the photo and leave the video slot empty (the photo shows).

---

## 5. Motion
- **Library:** vanilla CSS + IntersectionObserver by default. Use GSAP **only** if it clearly adds value, and only self-hosted (`assets/js/vendor/gsap.min.js`, core + ScrollTrigger at most), no CDN dependency, no build step.
- **Allowed:**
  - hero entrance: eyebrow → H1 → text → buttons stagger, about 600 ms total; the photo frame reveals with a mask wipe
  - wave shapes drifting very slowly (CSS, 20 s+)
  - section fade/slide-up on first view
  - card hover: image zoom 1.04 + arrow slide
  - button hover/press states
  - stats count up once
- **Not allowed:** scroll-jacking, parallax on text, animating every element, anything that delays reading.
- **Reduced motion:** all of it off, with content shown in its final state.

---

## 6. Extra improvements (do these too)
1. **Service-specific WhatsApp messages:** every WhatsApp button pre-fills the context ("…I need pest control for my factory", "…cockroach treatment", and so on).
2. **Sticky "Request inspection" button** on long inner pages (desktop sidebar / mobile bottom bar already handle this, so make sure it's consistent).
3. **Breadcrumbs** on inner pages (with BreadcrumbList schema).
4. **Accessibility:** a skip link, visible focus states in brand blue, 44px tap targets, all contrast AA (check the green buttons with white text), alt text on every photo, and the lightbox fully keyboard accessible.
5. **Performance budget (mobile):** LCP < 2.5 s, CLS < 0.05, total homepage weight < 1.5 MB before any video plays; WebP images with width/height set; only the hero image is preloaded.
6. **SEO:** keep the brand-search titles ("NS Ecological Services | Pest Control & Cleaning in Dhaka & Chattogram, Bangladesh"), meta descriptions, Organization/LocalBusiness schema with both offices, Service + FAQPage schema, an OG image (a real photo, 1200×630), sitemap.xml and robots.txt.
7. **Analytics-ready:** add an empty CMS field for a Google Analytics 4 ID (the script loads only when it's filled) and track clicks on Call, WhatsApp and form submit as events. Update the Privacy page to mention analytics cookies when it's enabled.
8. **Print styles** for Company Profile (clean, no nav/video), so the client can print it.

---

## 7. Content rules
- **Keep:** the real logo, phones, email, both addresses, licence text, services, treatments, client list, reviews and real photos.
- **Don't invent:** stats, reviews, ratings, certifications, approvals, history, partnerships or client logos.
- **Photo signage:** photos showing "JINNAT APPARELS" / "ABA Fashions" signs stay flagged until the client confirms permission. Prefer photos without readable signage for the hero and service cards.

---

## 8. Order of work
1. Branch + tag. Save the mock as `design-reference.png` if it isn't there.
2. Design system (tokens, fonts, components) → screenshot a style-guide page at `/admin/style-guide` (admin-only, noindex).
3. Home, section by section A→L (test + commit after each).
4. Inner pages (§3).
5. Video plumbing (§4) with the photo fallback.
6. Extras (§6).
7. Final QA (§9).

## 9. Final QA
- Every page at 390/768/1024/1440, Chromium + WebKit, with full-page screenshots in `redesign-v2-screenshots/` (before/after).
- **Nav, dropdowns and mobile menu:** keyboard + touch.
- **Links:** tel: and WhatsApp links (with pre-fill), every internal link, and the old WordPress 301s.
- **Forms:** submit → Inbox and email; validation; CSRF; and the optional date.
- **Admin:** edit text and swap an image and the hero media → shows on the site.
- **Errors:** no console or PHP errors/warnings, and no horizontal overflow.
- **Reduced motion, JS disabled, Save-Data:** content is fully visible and the video doesn't autoplay.
- **Lighthouse mobile** on Home, a treatment page and Company Profile: target 90+ in every category.
- Compare the homepage side by side with `design-reference.png` and list any intentional differences (real logo, real photos, no rating badge).
- Update `REDESIGN-NOTES.md`:
  - what changed and every decision made
  - skipped items
  - scores
  - "Content needed from client": videos, proprietor photo/message, licence scans, client logos + permission, signage permission, real cleaning photos, year founded, team size, office hours
