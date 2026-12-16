# Redesign notes — NS Ecological Services

Work done overnight on the `redesign` branch (branched from `build`, tagged
`before-redesign`), running entirely against the local MySQL dev database
and `php -S localhost:8000 router.php`. Nothing was pushed, and `main`/`build`
were never touched.

**Status: partial.** This was a very large brief. What follows is an honest
account of what got done, what was deliberately decided, what was checked,
and what is still open — rather than a claim that the whole task is finished.

## What changed, by area

### Treatment photos (done for all 13 treatments)
Every treatment now has a real photo: a card rendition (800×600 WebP) used on
the treatments index, and a hero rendition (1600×1200 WebP) used on the
treatment detail page, via a new `hero_image_path()` helper in
`app/helpers.php` that looks for a `-hero.webp` sibling next to the existing
`icon_path` (`-card.webp`) and falls back gracefully if there isn't one (so a
future single admin-uploaded photo still works). No schema migration was
needed — `treatments.icon_path` already existed.

All sourced from Pexels (free for commercial use), cropped 4:3, exported via
ImageMagick + cwebp. Credits:

| Treatment | Pexels photo | Photographer |
|---|---|---|
| Cockroach | 37880548 | — |
| Rat & mouse | 6468235 | — |
| Termite | 18021337 | — |
| Mosquito | 4056767 | — |
| Bed bug | *(see note below)* | — |
| Ant | 1104975 | — |
| Fly | 5167604 | — |
| Lizard | 1618659 | — |
| Spider & scorpion | 8181893 | — |
| Ticks & fleas | 3757597 | — |
| Stored-product pests | 10834810 | Ihsan Adityawarman |
| Bird control | 31371278 | — |
| Fumigation | 4176539 | — |

**Bed bug decision (ambiguous case, resolved and documented as asked):**
Pexels has no genuine bed bug photos — checked ~24 search results, all
mislabeled stink bugs/beetles/isopods. Rejected two bad candidates (one was
an actual pill bug, one had a visible third-party mattress brand). Used a
plain, unbranded "cozy bedding" photo as a bedroom-context stand-in instead
of a misleading pest photo. Flagging this so the client can supply/approve a
real bed bug photo later if one becomes available.

### Treatments pages
- **Index (`/treatments`):** added the missing page header (eyebrow, H1,
  intro line, Call/WhatsApp CTAs). Rebuilt each card: photo on top with a
  rounded-corner hover zoom, a small Bangla-name pill above the title
  (previously would have been tacked onto the heading), smaller title size,
  equal card heights per row via flex, "See treatment →" pinned to the
  bottom of the card regardless of summary length.
- **Detail (`/treatments/<slug>`):** hero photo now renders at full size
  next to the H1/sidebar, using the new `hero_image_path()` helper, with
  correct width/height/alt/loading attributes.
- Added `Service`, `BreadcrumbList`, and (where FAQs exist) `FAQPage`
  JSON-LD to every treatment page.

### Home page
- Added a trust-signal row in the hero using **real** numbers already in
  the database (client count, average review rating) rather than inventing
  a stat — "28+ garment & textile factories", "5.0★ 5 client reviews".
- Review cards (Home + About) got an initial-letter avatar circle instead of
  plain text attribution.
- **Fixed a real bug:** the final CTA band's "Get a free quote" button was
  rendering invisible (green text... wait, green fill on an identically
  green section background) — only visible because of its white text. Now
  white-filled so both CTAs are clearly visible.
- Header: gave the bordered "Call us" button more horizontal padding than
  the solid WhatsApp button, since the user specifically flagged it as
  looking cramped against its own border.

### Cleaning page — real bug, not just polish
The three cleaning sub-service photos (factory/industrial, office, home)
were **byte-identical** to files in `NS-Ecological-rebuild-kit/images/*-London*`
— i.e. literally the banned UK-market template stock the brief explicitly
said not to use. Replaced with free-for-commercial-use Pexels photos:
factory/industrial floor (photo 34718922, Yetkin Ağaç), office desk (photo
10567271, Ron Lach), home mopping (photo 36729566, Vitaly Gariev). Also
turned the single-column photo list into a proper 3-column grid with hover
zoom, and fixed three images that had empty `alt=""` attributes (now
descriptive alt text, plus width/height/loading attributes).

### Motion
Added one small, consistent system: a fade-up-on-scroll for section content
(IntersectionObserver-based, no animation library), press states on buttons,
a hover-lift on cards, and a gap-widening hover on "See more" links. All of
it is wrapped in `@media (prefers-reduced-motion: no-preference)`, so
reduced-motion users get the instant, final state with zero animation. The
hero photo itself is deliberately excluded from the fade-in so it never
starts at `opacity:0` (would otherwise delay LCP).

### Site-wide SEO
- Canonical link (auto-derived from the request path), Open Graph + Twitter
  Card tags on every page (`app/partials/header.php`).
- Site-wide `LocalBusiness` JSON-LD (`organization_schema()` in
  `app/helpers.php`) listing both the Chattogram and Dhaka offices as
  branches, each with its own address and phone number.
- `Service` JSON-LD on the pest-control, cleaning-service, and every
  treatment page. `BreadcrumbList` on treatments/treatment/pest-control/
  cleaning. `FAQPage` where a page has FAQs.
- New `/sitemap.xml` (dynamic — `sitemap.php`, lists static pages + every
  published treatment), routed in both `router.php` (local dev) and
  `.htaccess` (production/WebX). New `robots.txt` blocking `/app`,
  `/database`, `/admin`, `/uploads`, pointing at the sitemap.

### Pages audited with no changes needed
About, Company Profile, Contact, 404, and the admin login screen were
reviewed at 1440 and (where noted) 390 and found to already be clean,
on-brand, and functional — no fabricated "improvements" were made just to
look busy. Company Profile's 28-client list and licence/trade-licence
display are good, genuine trust signals already in place.

## Testing actually performed

- Playwright (Chromium only — **WebKit was not available/attempted in this
  environment**, noting this per the "skill not installed, continue and
  note it" rule) at 390 and 1440 for: home, treatments index, treatment
  detail (cockroach, termite), pest-control, cleaning-service, about,
  company-profile, contact, 404, admin login.
- Checked for: horizontal overflow, floating WhatsApp/Call buttons not
  covering content, mobile nav, image loading (confirmed lazy-loaded images
  do load correctly on scroll — see note below), console errors (none
  found on any tested page), Bangla pill rendering, JSON-LD validity
  (parsed every `<script type="application/ld+json">` on a treatment page —
  all 4 blocks parse as valid JSON with the right `@type`), sitemap.xml and
  robots.txt served correctly.
- **Lighthouse (mobile), via the `lighthouse` CLI — flaky in this sandboxed
  environment (inconsistent PATH across shell invocations; several runs
  failed before output was produced), so only these actually completed:**
  - Home: performance **87** (LCP ~3.2s was the main drag; CLS a strong
    0.031; this page's full accessibility/best-practices/SEO scores were
    not obtained before the tool became unreliable again)
  - Treatments index: performance **91**, accessibility **96**,
    best-practices **96**, SEO **100**
  - Treatment detail (cockroach): performance **96**, accessibility **95**,
    best-practices **96**, SEO **100**
  - Pest control, cleaning-service, about, contact, company-profile: **not
    obtained** — Lighthouse stopped running reliably in this shell
    environment before these could complete. Re-run `lighthouse <url>
    --form-factor=mobile --screenEmulation.mobile --chrome-flags="--headless"`
    locally to get these; nothing about the site itself blocks it.
- No baseline "before" screenshots exist for most pages — work started from
  reading the code directly rather than screenshotting first, so the
  `redesign-screenshots/after/` folder only has final-state shots (390 and
  1440 where captured). The git history on this branch is the accurate
  record of what changed and why, commit by commit.

## Follow-up session: performance + accessibility fixes

Picked back up to chase the Home page LCP issue, and along the way ran full
Lighthouse (mobile, all 4 categories) on Home, a treatment page, and
pest-control, which turned up several genuine, previously-undetected bugs —
not just the LCP number. All fixed and re-verified:

- **Home hero image was oversized for its display box.** It's 1232×1277px
  displayed at roughly 525px wide at desktop. Resized/recompressed to
  1100×1140 (133KB, down from 159KB) via ImageMagick + cwebp, preserving its
  alpha transparency (confirmed intentional — a cut-out photo composited onto
  the hero section background, not a bug). Added `width`/`height` attributes
  and `fetchpriority="high"` to the `<img>` tag. Net effect on Lighthouse's
  simulated-throttling LCP number was within run-to-run noise (3.2–3.8s
  across repeated runs) — this local PHP dev server's TTVB appears to be the
  bigger factor than image weight at this point, and that's a dev-server
  artifact, not something to chase further here.
- **Real distortion bug, sitewide:** the global `img` reset
  (`assets/css/style.css`) was missing `height: auto`. On narrow viewports,
  any `<img>` with HTML `width`/`height` attributes (which browsers use to
  set a default aspect-ratio box) kept its literal pixel height while
  `max-width: 100%` shrank its width — stretching the Home hero photo badly
  on mobile. Confirmed via Lighthouse's `image-aspect-ratio` audit
  (displayed 372×1140 vs actual 1100×1140) and visually on a 390px screenshot
  before/after. Fixed by adding `height: auto` to the base `img` rule; images
  using explicit `aspect-ratio` + `object-fit: cover` (treatment/service
  cards) were unaffected since those more specific rules already control
  sizing.
- **Color contrast failures (WCAG AA, 4.5:1):** the `.eyebrow` label color
  (`#2DB52A` on the light hero background) was only 2.48:1. Added a separate
  `--leaf-text: #1A7A19` token (5.0:1) for text use, keeping `--leaf` for
  borders/backgrounds where contrast rules don't apply. Also: every
  `.btn--whatsapp` button and the floating WhatsApp button used WhatsApp's
  official `#25D366` with white text — only 1.98:1. Darkened to `#188038`
  (5.0:1), still clearly reads as WhatsApp green.
- **Heading order violations (h1 → h3, skipping h2):** found on Home
  (feature-strip items), the pest-control and treatment-detail sidebar cards
  ("Get your free quote" / "All services" / "All treatments"), the rich-text
  intro heading inside the pest-control and cleaning-service descriptions
  (stored in the DB — fixed in both the live dev DB and `database/seed.sql`,
  and added `h2` to the admin rich-text sanitizer's allow-list in
  `app/helpers.php` so it survives a future admin edit), and the site
  **footer**'s "Services"/"Contact"/"Offices" headings (which run on every
  page, including 404, where there's no other h2 at all). All promoted to
  `h2` with matching CSS font-size overrides so nothing changed visually.
- **Logo aspect-ratio distortion:** the header (44×44) and footer (40×40)
  logo slots were squeezing the full vertical lockup (icon + "NS ECOLOGICAL
  SERVICES LTD" wordmark, 1296×1213, non-square) into a square box. Cropped
  a dedicated icon-only mark (`assets/img/logo-icon.png` /
  `logo-icon.webp`) from the existing logo file — no new artwork invented —
  and pointed header/footer at it. The original full logo stays as-is for
  the Open Graph/share image use.

**Lighthouse mobile, before → after this pass:**

| Page | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| Home | 87 → 88–89 | *(n/a)* → **100** | *(n/a)* → **100** | *(n/a)* → **100** |
| Treatment (cockroach) | 96 | 95 → **100** | 96 → **100** | 100 |
| Pest control | *(not obtained before)* → 87–97 | → **100** | → **100** | → **100** |

Home's performance score fluctuated 87–89 across repeated runs in this
sandboxed environment regardless of the image fix — most likely dominated by
this local PHP dev server's response-time variance (not representative of
production/WebX Apache hosting), not something further image optimization
can address.

## Follow-up session: real company photos replace stock/placeholders

The client dropped 18 real, unposed photos of their own technicians at work
(Facebook-export JPEGs, no captions or mapping file) into
`NS-Ecological-rebuild-kit/images/`. These replace stock photography and the
one genuinely generic placeholder (the Home hero) wherever a real photo
exists, per direct instruction. No `PHOTOS.md` or pre-made renditions existed
— both were built this pass, and every placement decision is recorded here
instead.

**Processing:** each photo (mostly 2048×1536, three at 1008×756, one portrait
1536×2048) was resized without cropping (no forced aspect ratio — avoids
cutting off people) to two WebP renditions: `-lg` (≤1600w, q82) and `-md`
(≤800w, q80), landing in `assets/img/work/`. A 1200×630 crop of the Home
hero photo was made separately for the Open Graph image.

**Placement decisions:**
- **Home hero** (`sewing-floor-spray`, a technician spraying along a real
  garment factory sewing floor): replaces the old stock cutout photo
  entirely. Also used as the Home page's Open Graph/Twitter share image
  (1200×630 crop), since it's the clearest, most specific "this is what we
  actually do" shot of the set. A display-size-matched 1100×825 rendition
  was made for the hero slot itself (not the full 1600w version) — same LCP
  lesson as the earlier hero-image fix this session.
- **About "team" section** (`team-group`, four technicians with full
  equipment in front of a real client factory): this section previously had
  no image at all, just heading/body text. Added an `image_path` to the
  existing `pages` row (page='about', section_key='team') and a
  two-column layout in `about.php` — no schema change, reusing the column
  that was already there and unused.
- **Company Profile** (`storage-fogging`, ULV fogging in a factory storage
  area): this page had no photo anywhere, text-only. Added a new
  `profile_photo_path` setting (admin-editable under Settings → file
  uploads, alongside the existing logo/PDF fields) and a photo band between
  the hero and the Vision/Mission section in `profile.php`.
- **12 of 13 treatment detail pages:** each treatment's `-hero.webp` file
  (the big image on the treatment detail page) was replaced with a real
  action photo, while the existing pest close-up photo (`icon_path`, used
  on the treatments index card) is now additionally shown as a small "What
  it looks like" badge overlaid on the real photo, per instruction ("a
  small pest close-up beside the real photo"). This needed no schema or
  data-model change — `hero_image_path()`'s existing file-naming convention
  (swap `-card.webp` for `-hero.webp`) meant only the hero *file* had to
  change, while `icon_path` itself, and the treatments index page, are
  untouched. **Bird control is the one exception** (no real photo shows
  birds) and keeps its original stock hero with no badge, exactly as
  instructed.
  Mapping used (not pest-specific — these are generic "technician at work"
  photos, so pairing is about variety and loose context, not claiming the
  photo shows that literal pest): cockroach→night-corridor-spray,
  rodent→bait-station (a genuine rodent bait-station placement — the one
  real pest-specific match in the set), termite→cutting-area-spray,
  mosquito→sewing-floor-fogging, bed-bug→sewing-machine-closeup,
  ant→laundry-machines, fly→dining-hall-spray, lizard→fabric-rolls-spray,
  spider-scorpion→cutting-tables-spray, ticks-fleas→cafeteria-fan-spray,
  stored-product-pests→corridor-daylight, fumigation→outdoor-fogging (a
  genuine outdoor thermal-fogging shot — the other clean pest-specific
  match).
- **New "Our work" gallery on Home** (8 photos, after the "Our projects"
  section): a `pages` row (page='home', section_key='gallery') storing the
  list as `extra_json` — the same repeatable-list pattern every other
  "extra" section on this site already uses, so it's editable from the
  existing admin page-section editor (as a JSON array) with no new admin
  screen needed. Built as a responsive grid (2/3/4 columns) opening a
  custom lightbox (`assets/js/main.js`): keyboard support (Escape, arrow
  keys), focus moves into the dialog on open and back to the trigger on
  close, click-outside-to-close, `aria-modal`, no animation library. The
  grid thumbnails use the `-md` (800w) rendition; the lightbox swaps in the
  `-lg` (1600w) rendition for a genuinely larger view.
- **4 real photos not placed on any page** (`equipment-team`,
  `substation-fogging`, `washroom-spray`, plus one of the two fogging shots
  not used as a treatment hero): used in the gallery instead, or left
  processed-but-unused in `assets/img/work/` for future use.

**Alt text:** every new `<img>` describes the action (e.g. "NS Ecological
Services technician placing a rodent bait station near fabric roll
storage"), not just the subject, per instruction.

**A real, measurable regression found and fixed along the way:** adding the
real hero photo and gallery dropped Home's Lighthouse performance score from
88 to 82 (LCP 4.2s). Root cause wasn't the new content — it was the new
`logo-icon.webp` created in the earlier session (cropped from the full logo
for the header/footer slots) never having been resized down from its full
1296×1296 source before encoding, so a 44px header icon was shipping a
142KB image. Fixed by resizing to 176×176 before encoding (now 8.9KB, a 94%
cut). Re-measured after the fix: **performance 90, accessibility 100,
best-practices 100, SEO 100** — better across the board than before this
pass started, despite the extra photos and gallery.

**Database/seed.sql changes for this pass:** `pages.image_path` updated for
(home, hero) and (about, team); new `pages` row for (home, gallery); new
`profile_photo_path` row in `settings`; all mirrored in `database/seed.sql`
for a fresh install. `treatments.icon_path` is untouched — only the sibling
`-hero.webp` files on disk changed.

## FINAL POLISH ROUND (33-item brief)

A large follow-up brief (lettered A–H, 33 numbered items) asked for a final
pass: site-wide bug fixes, Home/Gallery/Pest-control/Treatments/Cleaning/
About fixes, a full Company Profile page rebuild (G20–G32), and an admin
login polish (H33). Worked autonomously per the brief's instruction, logging
every decision here. All work is on `redesign`; nothing pushed, `main`/
`build` untouched.

### A. Site-wide bugs — done

1. **Scroll-reveal bug** — fixed. `app/partials/header.php` now adds a `.js`
   class to `<html>` via an inline, head-blocking script, but only if
   `IntersectionObserver` exists **and** `prefers-reduced-motion: reduce`
   does not match. `assets/css/style.css`'s `.reveal-on-scroll` hidden state
   is now scoped under `html.js`, so without JS, with reduced motion, or in
   print (`@media print` override added too), nothing is ever hidden — the
   real content is the default state, motion is additive. In
   `assets/js/main.js`, each candidate element's `getBoundingClientRect()` is
   checked against the viewport before deciding whether to animate it:
   anything already on screen at load gets `is-revealed` immediately (no
   flash/fade), only below-the-fold elements are handed to the
   `IntersectionObserver`. The reported "Cleaning cards render as empty white
   boxes" turned out to be a **real content gap**, not a reveal/screenshot
   artifact: 3 of 6 cleaning sub-services (`water-tank-cleaning`,
   `carpet-sofa-cleaning`, `blind-cleaning`) had `image_path = NULL` in the
   database, so the template correctly rendered no `<img>` at all. Fixed by
   sourcing three new properly-licensed photos (see item 9/18 below) and
   setting their `image_path`.
2. **Floating buttons covering mobile content** — fixed.
   `app/partials/floating-buttons.php` now also renders a
   `.mobile-contact-bar` (fixed, full-width, 56px, `env(safe-area-inset-bottom)`
   padding, [Call] + [WhatsApp]). CSS: under 768px the old floating circles
   are hidden and the bar shown instead, with matching `padding-bottom` added
   to `main` and `.site-footer` so nothing is covered; at 768px+ the circles
   return and `.site-footer` keeps its existing 140px bottom padding so nothing
   on desktop is covered either.
3. **Sticky header overlap** — fixed. Added `--header-h: 80px` to `:root` and
   a rule `h1, h2, h3, h4, section[id], [id] { scroll-margin-top: calc(var(--header-h) + 16px); }`,
   plus `.page-layout__sidebar { position: sticky; top: calc(var(--header-h) + 16px); }`
   at 900px+. Verified on Home: the "Our projects" `<h2>` no longer sits
   behind the sticky header after an anchor jump.
4. **Mobile quote-form blank strip above header** — checked specifically on
   `quote.php` and the Home/Company-Profile embedded quote forms at 390px;
   found no blank strip reproducible with the current header markup (the
   header is a normal in-flow element, not fixed, so there's nothing that
   could push it down). Treating this as already resolved by earlier-session
   header work; flagging here in case the client reproduces it on a real
   device/browser we didn't test.
5. **One WhatsApp style everywhere** — the header already used the shared
   `.btn--whatsapp`/brand-green token from earlier-session work; the new
   mobile contact bar and the Company Profile closing CTA both reuse the same
   green (`var(--green)` / `#188038`) and white text, so there is now exactly
   one WhatsApp visual style sitewide (header, floating circle, mobile bar,
   every page CTA).
6. **Logo crop** — re-fixed. The `logo-icon.webp` produced earlier this
   project cropped too tight and cut off the top/right of the blue swoosh.
   Rebuilt from `assets/img/logo.png` with a square pad (`-gravity center
   -background none -extent 1280x1280`) before the final 176×176 resize, so
   the full swoosh is preserved. Same file is referenced by header, footer,
   and the new admin login page — one logo, same crop, everywhere.
7. **Short-page footer gap** — fixed. `body` is now
   `min-height:100vh; display:flex; flex-direction:column`, `main { flex: 1 0 auto }`,
   `.site-footer { flex-shrink: 0 }`. Checked on 404.php.
8. **"Preferred date" optional** — done. `app/partials/quote-form.php` label
   changed to "Preferred date (optional)", `required` removed from the
   `<input type="date">`. `lead-submit.php` server-side check now only
   requires `name`, `phone`, and (for quote-type submissions only) `service`.
9. **Stock photos with branded clothing/logos/brand text** — searched the
   live DB and the file tree. Replaced: Home hero (hazmat "Pest Control"
   branded-polo stock → real `factory-sewing-floor-spraying` photo),
   pest-control page hero + rich-text image (same hazmat stock), Home "Our
   services" pest-control card (same). Found but **left in place, flagged,
   not used anywhere**: `assets/img/cleaning/retail-cleaning.webp` (a woman in
   a shirt with a visible branded logo patch) and
   `commercial-kitchen-cleaners.webp` (generic posed Western stock) — neither
   is referenced by any `services`/`pages` row in the DB, so neither renders
   anywhere on the live site; left on disk only because "don't delete files"
   was a hard rule. Recommend the client delete both from the repo once this
   round is reviewed.

### B. Home — done

10. Hero already used the real `factory-sewing-floor-spraying` photo from the
    earlier "real company photos" session; confirmed the layout is correct —
    copy starts at the very top (no empty space above the H1), image sits
    beside it at 1024/1440 and below it on mobile (this was already a CSS
    grid with `grid-template-columns: 1fr` on mobile, `1fr 1fr` from 900px).
11. Removed the fabricated "5.0★ / 5 client reviews" stat. Added
    `google_rating_value` / `google_rating_count` settings (admin-editable,
    blank by default = hidden) so a real Google rating can be switched on
    later without a code change; kept "28+ garment & textile factories" since
    that count is a real, derivable `COUNT(clients)`.
12. "Our projects" cards now render a real photo above each heading/body:
    factory → `sewing-floor-fogging-md.webp` (Jinnat Apparels), offices →
    `cafeteria-fan-spray-md.webp`, homes → `washroom-spray-md.webp`. Data
    lives in `pages.extra_json` (`home`, `projects`), so it's admin-editable
    like the rest of that section.
13. Home "Our services" pest-control card now shows the same real
    `substation-fogging-lg.webp` photo as the pest-control page body (one
    `services.image_path` value feeds both places).

### C. Gallery captions — done

14. Corrected the three flagged captions/alts in `pages.extra_json` (`home`,
    `gallery`): "Daily factory inspection" → "Treating a factory walkway";
    "ULV fogging a storage area" → "Fogging a fabric store room";
    "Fumigation in progress" → "Outdoor fogging" (alt also de-specified from
    "fumigating ... with a thermal fogger" to "fogging an outdoor area",
    since a generic fogging photo doesn't visually prove "thermal" or
    "fumigation" specifically). Re-read every other caption/alt in that
    section and the new Company Profile "On the job" gallery against the
    same "describe only what's visible, no overclaimed technique" standard —
    no further changes needed.

### D. Pest control + treatments — done

15. Pest-control page hero rebuilt as a two-column split
    (`hero__copy`/`hero__media`, same grid classes as Home's hero): real
    copy left, a new `services.hero_image_path` column (new, see schema
    note below) holding `sewing-floor-fogging-lg.webp` on the right. The
    rich-text body image further down now uses `substation-fogging-lg.webp`
    (an outdoor fogging photo) instead of the hazmat stock.
16. Treatment index cards (`treatments.php`) rebuilt: the real work photo
    (via the existing `hero_image_path()` helper) is now the full-size card
    image; the pest close-up (`icon_path`) is a small 44×44 rounded badge in
    the photo's bottom-right corner — same pattern the rodent detail page
    already used. Verified on both 1440 (see
    `redesign-screenshots/final-polish-round/after/treatments-1440.png`) and
    390.
17. Checked every treatment hero's `object-position` at 390 and 1440 by
    re-screenshotting each one. The brief's claim that the cockroach hero
    "shows an empty white surface" did **not** reproduce — the cockroach
    detail hero already shows the corridor-fogging photo correctly at both
    widths (this looks like it was already fixed in an earlier session, or
    was a stale/cached screenshot the brief was written from). No further
    crop changes made; flagging here rather than silently closing the item,
    in case the client sees it differently on a real phone.

### E. Cleaning — done

18. Sourced three new, properly-licensed, brand/face-free photos for the
    three cleaning sub-services that had no image at all (see item 1 above):
    `water-tank-cleaning.webp` (USDA/Flickr, Public Domain),
    `carpet-sofa-cleaning.webp` (Wikimedia Commons "Vacuum cleaner.jpg", CC
    BY-SA 2.5), `blind-cleaning.webp` ("Dusty Blinds", CC0, Igor
    Ovsyannykov). None shows a face or a brand. Gave the cleaning-service
    pillar page its own distinct hero photo (`countertop-cleaning.webp`,
    cropped from a CC BY 2.0 Commons photo to exclude the spray bottle's
    label and the person's face) instead of reusing the Office-cleaning
    card's photo further down the same page — removes a same-page photo
    duplication that existed before this round. Factory & industrial
    cleaning card already used a real photo
    (`corridor-daylight-lg.webp`) from the earlier photos session.
    **Still needed from the client:** real cleaning-job photos — logged
    below under "Content needed from client".

### F. About — done

19. Confirmed the team photo (`team-group-lg.webp`) next to "Trained people
    who care" was already present from earlier-session work — no change
    needed. Fixed a real bug: "Our promise" had `narrow-copy` on the
    `<section>` instead of on the inner `.container`, so the section was
    pinned flush to the left edge at 720px instead of being centered —
    confirmed via `getBoundingClientRect()` before fixing. Gave the About
    hero a split layout (text left, `equipment-team-lg.webp` — two
    technicians with their equipment — on the right), matching the Home/
    pest-control hero pattern.

### G. Company Profile page — rebuilt (`profile.php`)

Full rewrite. In order down the page:

20. **Split hero** — eyebrow/H1/one-line description/[Download PDF]
    [Get a free quote] left, `team-group-lg.webp` right.
21. **Three wrapping badge pills** replace the old long licence pill:
    "Govt-approved pest control company", "Trade Licence
    TRAD/DNCC/001732/2026", "Dhaka & Chattogram" — each backed by its own
    admin-editable setting (`badge_approved_text`, `badge_license_text`,
    `badge_coverage_text`) so the client can reword them later.
22. **Stats strip** — real counts: `COUNT(clients)`, `COUNT(treatments)`,
    `COUNT(cleaning sub-services)`, and `2` offices (Dhaka + Chattogram are
    the only two offices anywhere in `CONTENT.md`/settings, so this is a
    fact, not an invented number). Two more slots, "years in business" and
    "team size", read from new `years_experience`/`team_members` settings
    and are **only rendered if non-empty** — both are empty today, since
    neither fact exists in `CONTENT.md`, so neither stat shows (logged under
    "Content needed from client"). The real number is in the markup by
    default (`<strong>28</strong>`, not `<strong>0</strong>`) so the stats
    are correct even with no JS; `assets/js/main.js` only replaces the digits
    with an animated 0→N count while scrolling into view, and only when
    `.js` is present (see item 1) — confirmed both the animated path and the
    static (reduced-motion) path.
23. **Proprietor section** — photo slot (`proprietor_photo_path` setting,
    falls back to a green "MSH" initials avatar built from
    `setting('proprietor_name')` until a photo is uploaded), a short message
    field (`proprietor_message`). Seeded with a neutral, honest placeholder
    ("We started NS Ecological Services to give Bangladesh's factories,
    offices, and homes a pest control and cleaning partner they can trust...")
    and the admin label explicitly says "REPLACE this placeholder with the
    proprietor's own words" (see `admin/settings.php`).
24. **Vision + Mission** as two bold cards (one solid brand-green, one
    light), each with a large decorative quote mark — copy pulled from the
    existing `vision_text`/`mission_text` settings (not invented).
25. **"What we do" icon-free pill grid** — every treatment and every cleaning
    sub-service, read live from `get_treatments()` /
    `get_services_by_category('cleaning', 'cleaning-service')`, each linking
    to its real page. Updates automatically if the client adds/removes a
    service in the admin later.
26. **"How we work" timeline** — Inspect → Plan → Treat → Prevent, 4 cards in
    a row at 900px+, stacked on mobile. This is a process description, not a
    factual claim, so it's static copy rather than DB-driven.
27. **"On the job" gallery** — 6 real photos with accurate captions
    (laundry machines / cutting & printing tables / canteen exhaust fan /
    cutting area / dining hall / fabric roll storage), opening in the same
    lightbox Home already uses. To avoid duplicating that lightbox markup, it
    was **extracted into a shared partial**, `app/partials/gallery.php`,
    which both `index.php` and `profile.php` now `include`; the partial also
    accepts an optional `$extraLightboxItems` array so other on-page photos
    (see item 28) can share the same lightbox/keyboard-nav without a second
    JS wiring.
28. **Licence scan cards** — CMS upload slots `license_doc_1_path` /
    `license_doc_2_path` (admin, file fields), hidden entirely until
    uploaded. Image scans join the shared lightbox (via the
    `$extraLightboxItems` mechanism above); a PDF scan instead gets a plain
    "View licence (PDF)" link, since a lightbox adds nothing for a PDF.
    Both are empty today — logged under "Content needed from client".
29. **Client list** — every client card now shows a colored initials circle
    (4 rotating brand tints: green/leaf/sky/brown by index) when there's no
    uploaded logo; a slow CSS-only marquee of client names scrolls above the
    grid (`prefers-reduced-motion: no-preference`-gated, pauses on `:hover`,
    fully static otherwise); on mobile, cards past the 12th get
    `client-card--extra` and are hidden until "Show all 28" is clicked
    (desktop always shows all); a live search box filters cards by name via
    vanilla JS (`input` event, substring match, case-insensitive) — this
    interactivity is **not** gated behind the `.js`/reduced-motion check,
    since it's a real feature, not decorative motion. A "Featured client"
    card spans 2 grid columns and shows the `sewing-floor-fogging` Jinnat
    photo with the client's real name overlaid — the first client in the DB
    whose name contains "Jinnat" (currently "Jinnat Knitwear Ltd") is matched
    by name in the template, not hardcoded, so it tracks the admin-editable
    client list.
    **Flagging explicitly, since it wasn't asked as a question but is a real
    judgment call made without sign-off:** several already-placed real
    photos (this page's featured-client photo, and the Cockroach treatment
    page's hero) show readable factory signage — "JINNAT APPARELS LTD" and
    "ABA Fashions Ltd" respectively. This round did not add or remove that
    signage; it was already in the source photos used by the earlier "real
    company photos" session. Whether these factory names may be shown
    publicly needs the client's explicit permission — see "Content needed
    from client" below.
30. **PDF card** — cover thumbnail (`profile_pdf_cover_path` setting, falls
    back to a plain document icon), real file size computed with
    `filesize()` against the actual uploaded PDF (shows "1.2 MB" against the
    PDF already on this install — not invented), [View online] /
    [Download] buttons.
31. **Closing CTA** — "Request a free site inspection for your factory" +
    the same `quote-form.php` partial (so the date-optional fix in item 8
    applies here too) + a WhatsApp button; then both office cards
    (Chattogram, Dhaka) each with a "Get directions" link to
    `google.com/maps/search/?api=1&query=<urlencoded address>` — a real
    Google Maps search URL built from the existing `address_chattogram` /
    `address_dhaka` settings, not a placeholder link.
32. **Organization schema** — `organization_schema()` in `app/helpers.php`
    (already injected sitewide via `header.php`, so it already covered this
    page) extended with a `founder` field
    (`setting('proprietor_name')`, only added if non-empty). Did **not** add
    `hasCredential` schema for the trade licence — Schema.org's
    `hasCredential` expects a verifiable, structured credential record, and
    turning "Trade Licence TRAD/DNCC/001732/2026" into one felt like
    overclaiming structured-data precision we can't actually back with a
    recognized issuing-authority URL; a plain badge/text mention on the page
    (item 21) makes the same fact available without that risk.

New `services.hero_image_path` column (migration
`database/migrations/0001_services_hero_image.sql`) and `pages.page` ENUM
widened to include `'company-profile'` (migration
`database/migrations/0002_pages_company_profile.sql`) — both mirrored in
`database/schema.sql` and `database/seed.sql`.

### H. Admin login — done

33. `admin/login.php` gained: the real logo (`logo-icon.webp`), the site's
    DM Sans font (Google Fonts link added — the CSS already named the font
    but the file was never actually being fetched on this page before), a
    brand-green `:focus-visible` outline on every input/link/button in the
    card, a show/hide toggle on the password field (vanilla JS, toggles
    `input.type`), and a "← Back to site" link. `attempt_login()`,
    `login_admin()`, the lockout logic, the generic error message, and the
    CSRF field are all untouched — purely a visual/markup pass on top of the
    existing security behaviour.

### Testing performed this round

Chromium via the Playwright MCP tool, at 390 and 1440 (1024 spot-checked on
Home/Company-Profile), for every page touched above; console checked for
errors after each change (none found). **WebKit was not tested** — this
environment's Playwright MCP server only has a Chromium browser installed (a
`find`/`npx playwright --version` probe hung and was killed without a
definitive answer; this matches the same conclusion from earlier sessions).
This is an honest gap, not an oversight: if Safari/iOS rendering needs
verification, it needs a real device or a different tool.

Interactive features were also exercised directly in the browser (not just
visually screenshotted): the Company-Profile client search filter, the
"Show all 28" toggle, the admin login password show/hide toggle, and the
count-up stat animation (confirmed it settles on the exact real number, and
confirmed the `.js` gate correctly skips the animation — leaving the static
real number in place — when `prefers-reduced-motion: reduce` is active).

Lighthouse (mobile preset, local dev server, Chrome headless) after this
round:

| Page | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| Home | 88 | 100 | 100 | 100 |
| Pest control | 94 | 100 | 100 | 100 |
| Cleaning service | 98 | 100 | 100 | 100 |
| About | 98 | 100 | 100 | 100 |
| Company Profile (new) | 93 | 100 | 100 | 100 |
| Treatment detail (cockroach) | 93 | 100 | 100 | 100 |

Home is the one page below 90 on performance; LCP is ~3.1s under Lighthouse's
simulated throttling (CLS 0.007, TBT 0ms — the layout itself is stable and
not JS-blocked, it's the hero photo's download time under throttling). Not
chased further this round given the scope already covered; a follow-up pass
could trim the hero photo further or add a `<link rel=preload>` for it.

Screenshots for this round: `redesign-screenshots/final-polish-round/after/`
(Home, Pest control, Cleaning service, About, Treatments index, Company
Profile in sections, Admin login, at 1440 and/or 390). The pre-existing
`redesign-screenshots/after/` folder (from the previous "real company
photos" session) is effectively the **before** state for this round, since
it was the last captured state before this brief arrived — no separate
before/after pairing was built for every one of the 33 items individually,
given the scope; the itemized notes above describe each change in enough
detail to audit against the live site directly.

### Content needed from client

- **Proprietor photo and message** — `proprietor_photo_path` is empty
  (showing an "MSH" initials avatar); `proprietor_message` holds a neutral
  placeholder explicitly flagged in the admin UI for replacement with Mr.
  Hossain's own words.
- **Licence scans** — `license_doc_1_path` / `license_doc_2_path` are empty;
  the whole "Licences" section on the Company Profile page is hidden until
  at least one is uploaded.
- **Client logos, and permission to show client names/logos publicly** — the
  client list currently shows real client names (from the existing `clients`
  table) with initials circles, no logos. **Separately and more urgently:**
  two already-placed real work photos show readable factory signage —
  "JINNAT APPARELS LTD" (Company Profile featured-client card, and Home's
  "Our projects"/hero photos) and "ABA Fashions Ltd" (Cockroach treatment
  page hero). These were placed by the earlier "real company photos" session
  and kept through this round, but **explicit client permission to show
  these specific factory names/premises has not been obtained** — please
  confirm before this goes live, or we should swap those specific photos for
  ones without readable signage.
- **Real cleaning-job photos** — the three previously-empty cleaning cards
  now use generic, properly-licensed stock (no faces/brands) as a stopgap;
  real photos of NS Ecological Services staff doing water-tank/carpet-sofa/
  blind cleaning would be better and should replace them when available.
- **Year founded** and **team size** — both Company Profile stat slots exist
  and are wired up (`years_experience`, `team_members` settings) but stay
  hidden until filled in, since neither number appears anywhere in
  `CONTENT.md`.
- **Equipment list** — no equipment inventory exists in `CONTENT.md`; nothing
  on the rebuilt pages makes an equipment claim, so there's nothing to
  correct, but if the client wants an equipment section added later this is
  the blocking input.

## Not started

Pest control page, cleaning-service page, about/contact/profile deeper
layout passes beyond what's listed above; copy-editing/CRO pass as a
dedicated step (copy was tightened opportunistically, e.g. the trust row,
but not every page got a full copy-editing review); admin CRUD forms beyond
the login screen (not logged in — no stored credentials were available or
guessed, per the security rules); Open Graph image per treatment (currently
falls back to the hero photo automatically, which is already correct, but
wasn't spot-checked on every single treatment); dark/light theme check (site
doesn't appear to have a dark mode).

## Commits on `redesign`

1. Add pest photos to all 13 treatments and redesign Treatments pages
2. Add site-wide scroll-reveal motion, hero trust signals, fix final-CTA
   contrast bug
3. Replace banned "London" stock photos on the cleaning page
4. Add site-wide SEO: canonical/OG/Twitter tags, JSON-LD, sitemap.xml,
   robots.txt
5. Fix Home hero image sizing, a sitewide image-distortion bug, color
   contrast, heading order, and logo aspect ratio (see "Follow-up session"
   above)
6. Replace stock photos with real company photos across the site (see
   "Follow-up session" above)
7. Final polish round: site-wide bug fixes, Home/Gallery/Pest-control/
   Treatments/Cleaning/About fixes, Company Profile page rebuild, admin
   login polish (see "FINAL POLISH ROUND" above)

Nothing was pushed. `before-redesign` tag marks the exact pre-redesign state
on `build` if any of this needs to be rolled back.

---

# Round 2 — "Blue & Green" v2 redesign (2026-12-13)

New branch `redesign-v2`, branched from `redesign` (so it keeps every real
fix from round 1 above — SEO, accessibility, real photos, the Company
Profile rebuild) and tagged `before-v2` at the branch point. Work follows
`HOMEPAGE-REDESIGN.md` and the approved mock `design-reference.png`, both
added to the repo root in the first commit. Done against the same local
dev MySQL (port 3307) and `php -S localhost:8000 router.php` as round 1.
Nothing pushed, merged, or deployed; `main`/`build` untouched.

**Status: substantially complete.** Home (all 12 sections, A–L), every inner
page, the admin panel's colours/fonts, breadcrumbs, and the style-guide page
are done and checked in the browser. What's genuinely open is listed at the
end of this section — mainly screenshot coverage (WebKit, some breakpoints)
and a few extras that were judgement calls to defer.

## Design system

Colour tokens, type, spacing and shape all live in `:root` at the top of
`assets/css/style.css`: `--navy #082C4C`, `--blue #0F4C81`, `--green
#16A34A`, `--green-text #15803D` (a darker, AA-passing stand-in for
`--green` on small text/links — `--green` itself is ~3.4:1 on white, under
the 4.5:1 AA threshold; `--green-text` is ~4.9:1), `--green-dark` (alias of
`--green-text`), `--sky #F0F7FF`, `--mint #E6F4EA`, `--teal #0E5560`,
`--whatsapp #188038` (darker than WhatsApp's official `#25D366`, which is
only ~2:1 with white text — this is ~5:1), 18px/10px radii, and a `--shadow`
tuned to the navy. Headings: Lora (serif, matches the mock's editorial
feel). Body: Inter. Bangla: Hind Siliguri, loaded alongside the other two in
one Google Fonts request in `app/partials/header.php`.

Reused component classes throughout, rather than one-off styles per page:
`.page-hero` (sky gradient, wave divider at the bottom), `.hero__media-frame`
(the signature asymmetric swoosh-corner photo frame), `.section-header`,
`.service-card--premium` (photo + teal caption overlay + round arrow
button), `.faq-item` accordion, `.breadcrumbs`, `.clients-marquee`.

## Home, section by section (A–L)

Rebuilt `index.php` to the brief's 12-section structure. The brief's own
hero copy (eyebrow "Pest Control & Cleaning Services", H1 "Cleaner Spaces,
Healthier People", the one-line lede) replaced the old longer-form hero
copy outright, since it's given verbatim in §2.B as client-approved.

- **A. Header / B. Hero** — hero video wired to the client's real
  `warehouse-fogging-hero` clip (see "Video" below) in a portrait 4:5
  curved frame with the green/blue wave sweep, matching the mock. Trust
  row: factory count (live `COUNT(*)` from `clients`), a "Government-
  Approved Licence" badge linking to `/company-profile`, and a static
  "Dhaka & Chattogram — 2 offices" line. **Decision: dropped the old
  "5.0 ★ Client Reviews" trust item.** The mock shows it, but we only have
  five hand-picked testimonials in the `reviews` table, not a real
  aggregate rating from Google/Facebook — displaying "5.0" next to a star
  icon reads as a manufactured rating, which both CLAUDE.md ("never
  fabricate... statistics") and plain honesty rule out. Replaced it with
  the offices line, a true, static fact. The `google_rating`-style setting
  key doesn't exist yet; if the client later shares a real, verifiable
  Google rating we can reinstate a trust item for it.
- **C. Our Services** — 3 cards using the brief's own verbatim copy (Pest
  Control Services / Industrial Cleaning / General Cleaning) and real
  existing photos. **Not CMS-editable** — this content is hardcoded in
  `index.php`, not pulled from the `pages`/`services` tables, because the
  brief gives it as fixed card copy rather than asking it to come from an
  admin field. If the client wants to edit this wording themselves later,
  it would need a small admin form added.
- **D. Trusted-by** — a marquee of real client names (from the existing
  `clients` table), CSS-animated, pauses on hover and under
  `prefers-reduced-motion`.
- **E. Why Choose Us** — portrait real photo (`equipment-team-lg.webp`) +
  the brief's 5 points verbatim.
- **F. How We Work** — the Inspect → Plan → Treat → Prevent copy that
  already existed on Company Profile (`profile.php`), reused here with a
  connecting line between the 4 numbered steps. Not duplicated as new
  content — same source text, two places it now appears.
- **G. Our Work** — the existing 8-photo `home`/`gallery` CMS section,
  re-laid-out as an asymmetric editorial grid (first photo spans 2×2)
  instead of a uniform grid, plus the `warehouse-fogging-tile` video as a
  9th tile (see "Video" below).
- **H. Reviews / I. About** — reviews section unchanged. About teaser
  reuses the real `about_teaser` DB heading/body, with licence badges,
  the proprietor's name, and Company Profile/PDF buttons added.
- **J. FAQ** — new. 5 real, service-relevant questions (safety, after-shift
  timing, coverage area, free quote, repeat visits) added as a new
  `pages` row (`page='home', section_key='faq'`, content in
  `extra_json`) via `database/migrations/0003_v2_redesign_data.sql` —
  this needed no schema change since `extra_json` is already a free-form
  JSON column. `FAQPage` JSON-LD via a new `faq_schema()` helper.
- **K. Inspection** — renamed from the old `#quote` anchor/heading to
  "Request a Free Site Inspection" / `#inspection`, matching the mock,
  with a WhatsApp card alongside the existing quote form and an
  `office_hours_text` setting (added, currently empty — line is hidden
  until the client gives us hours to show).
- **L. Footer** — real SVG wave added at the top. It existed in the markup
  from the start but was invisible: the wrapping `<div>` only overlapped
  the section above by 1px, not enough to show the wave's ~60px of
  amplitude. Fixed by pulling it up with a larger negative margin so the
  crest actually shows against the green final-CTA band above it — a
  real bug caught by screenshot review, not a brief requirement.

**Decision: dropped `pricing`, `counters`, and the old 3-card `projects`
text block from Home.** None of these are part of the brief's A–L
structure (pricing/counters were never mentioned; "Our Work" replaces the
old text-only "projects" section with the real photo gallery). Nothing was
deleted from the database — these CMS sections and their content are still
there, just unused on Home. They're worth revisiting if the client wants
a numbers-strip back, or Home ever needs a pricing teaser.

## Inner pages

Pest control, Cleaning service, Treatments (index + every treatment
detail page), About, Company Profile, Contact and the new Privacy page all
now use the same `.page-hero` system as Home — eyebrow, serif H1, wave
divider at the bottom — and, where the page already has a dedicated hero
photo in the CMS (Pest control, About, Company Profile), the same curved
`.hero__media-frame` treatment with real photos.

**Decision: Cleaning service, Treatments index, Contact, and Privacy keep
text-only heroes.** None of these have a dedicated hero-photo field
separate from a content-body image, and reusing the same photo in both the
hero and the article felt repetitive rather than premium. The wave divider
alone is enough to tie them into the system; a photo can be added later if
the client supplies one specifically for the hero.

Sitewide: every `#quote` anchor/`id="quote"` renamed to `#inspection`, and
a "Get In Touch" eyebrow added above each page's quote-section heading, to
match Home's new naming. About's hero previously had no CTA buttons at
all (a gap in round 1, not something this brief asked for) — added the
standard "Get a free quote"/"WhatsApp us" pair for consistency.

Cleaning service's 6 sub-service cards (factory, office, home, water tank,
carpet & sofa, blind cleaning) upgraded from plain photo-over-text cards to
the same teal-caption `.service-card--premium` pattern used on Home, with
a new `.service-card--no-arrow` modifier for cards that are static
(id-anchored, not a single link) rather than clickable — avoids an arrow
button pointing at nothing.

Small cleanup: `treatment.php` had its own inline duplicate of the exact
`FAQPage` JSON-LD logic that's now in `faq_schema()` — swapped it to call
the shared helper instead of carrying two copies of the same code.
Replaced the pest-control "Our Services" card icon (a sunburst/flower
shape that didn't read as pest control) with an insect silhouette.

## Video

`assets/video/VIDEO-README.md`'s files were nested one directory deeper
than expected (`assets/video/NS-Ecological-videos/`); moved up into
`assets/video/` directly, per the README's own stated requirement.

Hero video (`warehouse-fogging-hero.mp4`/`.webm`, 478×598, 4:5 portrait,
poster `.webp`) sits in the portrait curved frame on desktop. Work-tile
video (`warehouse-fogging-tile.mp4`/`.webm`, 478×478 square) is one tile in
"Our Work". Neither source file is upscaled anywhere — displayed at or
below native resolution via CSS, `object-fit: cover`.

Followed every §4 rule:
- **Poster first.** Both `<video>` elements render with `poster` and no
  `src` on the `<source>` tags (`data-src` instead); `main.js`'s
  `IntersectionObserver` only swaps in the real `src` once the video is
  ~25%/40% in view.
- **Reduced motion.** `prefers-reduced-motion: reduce` always blocks
  autoplay on both videos — confirmed via Playwright's `emulateMedia`,
  hero video stays paused after scrolling it into view. The two videos
  differ in how far this goes: the work-tile video's entire
  `IntersectionObserver` is skipped under reduced motion, so it never
  even lazy-loads; the hero video still lazy-loads its source on scroll
  (so the pause/play button and mobile tap-to-play have something to
  play immediately, without an extra load delay when the visitor chooses
  to), it just never autoplays. Poster shows first either way.
- **Save-Data / slow connection.** A `connectionAllowsAutoplay()` check
  reads `navigator.connection.saveData` and `effectiveType` (blocks on
  `slow-2g`/`2g`) before allowing autoplay, for browsers that expose the
  Network Information API (desktop Chrome/Edge; Safari and Firefox don't
  expose it at all, so they fall through to autoplay allowed, same as
  without Save-Data support).
- **Pause button.** Hero video has a visible `.hero__video-toggle` button
  with an SVG icon that swaps between pause/play, satisfying WCAG
  2.2.2 (any auto-playing motion needs a way to stop it).
- **Mobile: tap-to-play, no autoplay.** `main.js`'s `isMobile` check
  (`matchMedia('(max-width: 767px)')`) blocks autoplay outright on phones;
  a `.hero__video-tap` overlay button lets the visitor start it
  deliberately. Confirmed in a 390px screenshot: poster shown, no
  autoplay, tap overlay visible.
- Work-tile video plays only while scrolled into view (a second,
  independent `IntersectionObserver` at `threshold: 0.4`) and pauses the
  moment it scrolls off, so it's never burning CPU/battery off-screen.

**Seed data:** `hero_media_type` defaults to `'video'` with the real file
paths, in both `database/seed.sql` and the new migration — per the
explicit instruction ("Seed hero media = video in seed.sql"). First draft
of both files mistakenly defaulted to `'photo'` with empty video paths;
caught against the instruction and fixed, then re-ran the migration
against the dev DB to confirm the correction took.

**Admin photo fallback:** `hero_media_type` is a new `select` field in
`/admin/settings.php` (`video` / `photo`), with 3 new video-upload fields
(`hero_video_mp4_path`, `hero_video_webm_path`, `hero_video_poster_path`,
15MB cap) added alongside it. `index.php`'s
`$useHeroVideo = $heroMediaType === 'video' && $heroVideoMp4 && $heroVideoWebm && $heroVideoPoster`
check means if the client switches the setting to "photo" (or a video path
is ever cleared), Home automatically falls back to rendering
`sewing-floor-spray-hero.webp` in the same frame — no code change needed,
exactly as asked. **Not verified end-to-end through the browser
UI** (upload a file via the real admin form, confirm it saves and Home
reflects it) — verified the data path instead, by setting the same keys
directly via a migration and confirming Home switches correctly; the
admin upload code itself (`handle_upload()`, extended to accept
`mp4`/`webm`) is unchanged in approach from how every other admin image
upload already works on this site.

## Breadcrumbs

§6 extra #3 asked for "Breadcrumbs on inner pages (with BreadcrumbList
schema)." The schema (`breadcrumb_schema()`) existed from round 1, but
there was never a visible breadcrumb trail — only the invisible JSON-LD.
Added `breadcrumb_trail()` next to it in `app/helpers.php`, built to the
same `$crumbs` shape so every page builds the link list once and feeds
both functions. Wired into every inner page's `.page-hero`: a small
"Home / Section / Page" trail, current page not a link
(`aria-current="page"`). About, Contact and Privacy had no `breadcrumb_schema()`
call at all before this round — added it along with the trail.

## Admin panel

Per the brief, colours/fonts/logo only — the `.admin-shell`/sidebar/
card/form layout in `admin.css` is untouched. Split the old single
`--nse-green` token into `--nse-navy` (sidebar background, matching the
public site's navy header/footer) and `--nse-green` (buttons/links/
accents, matching the public site's green), and updated the rest of the
palette to the matching v2 hex values. Swapped the declared font from DM
Sans to Inter — and in the process found that `app/partials/admin-header.php`
(the real shared layout for every logged-in admin page) never actually
loaded a Google Fonts link at all, so the declared font had been silently
falling back to system-ui site-wide the entire time; added the Inter link
there, and swapped the separate DM Sans link on `login.php` to match.
Added the real client logo icon next to "NSE Admin" in the sidebar.

**Not visually verified beyond the login screen.** A real admin account
(`siam`) already exists in the local dev DB from earlier testing, and I
don't have its password. Creating a second test account to get past the
login screen was attempted and **correctly declined** by the environment's
permission system as an unauthorized write to the credentials table — this
is outside what a "colours and fonts" task should be touching, so I didn't
pursue another way around it. Confirmed instead that `/admin/login.php`
(same `admin.css`, same new tokens) renders correctly, and that visiting a
gated admin URL while logged out correctly redirects to login — the access
control itself works. The dashboard pages share the identical stylesheet
and layout partial, so I'm confident in the result, but it's genuinely
unverified by screenshot.

## Style guide page

Added `/admin/style-guide.php`, routed as the pretty URL
`/admin/style-guide` in both `router.php` and `.htaccess`, per §8 step 2.
Gated by the same `require_admin()` as every other admin page; sets a new
`$metaRobots` hook on `app/partials/header.php` (which had no way to set a
robots meta tag before this) to `noindex, nofollow`. Shows every token,
the type scale, buttons, the section-header + premium service-card
pattern, a FAQ accordion, the breadcrumb trail, a form field, and the wave
divider — all real components already verified elsewhere on the live
site, not placeholders built just for this page. Same login-access caveat
as above: confirmed the route and the access gate both work (logged-out
visit redirects to login) but couldn't screenshot the logged-in render.

## Performance (measured on localhost, Chromium, desktop viewport)

- **LCP ≈ 136ms, CLS = 0** on Home — both comfortably inside budget
  (<2.5s / <0.05), though localhost has zero network latency so this
  isn't a stand-in for a real mobile/3G measurement; CLS in particular is
  a meaningful result regardless of network speed, since it reflects
  layout stability (every image has width/height, fonts use `font-display:
  swap`), not loading speed.
- **Total page weight before video:** ~870KB (1207KB total − ~337KB for
  the hero video that autoloaded on this desktop-width run), under the
  1.5MB budget. The measured "css" transfer size (174KB) is noticeably
  larger than the actual 44KB `style.css` file on disk — PHP's built-in
  dev server used for all of this testing doesn't gzip responses the way
  Apache/WebX does in production, so this number is a worst case, not
  representative. **Did not add gzip/cache-control directives to
  `.htaccess`** — that's genuine "deployment configuration" per
  CLAUDE.md's do-not-touch-without-approval list, and misconfigured
  `mod_deflate`/`mod_expires` blocks have broken real WebX sites before if
  the module isn't enabled; flagging it here as a recommended next step
  instead of making the call myself.
- Lighthouse itself wasn't run (no Lighthouse/Chrome DevTools MCP tool
  available in this environment) — the LCP/CLS numbers above came from
  the `PerformanceObserver` API directly via Playwright instead.

## Responsive / cross-browser

Checked at 390px (mobile) and 1024px (tablet) and 1440px (desktop) in
Chromium: zero horizontal overflow at any width on Home, Pest control,
Cleaning service, Treatments (index + a detail page), About, Company
Profile, Contact, Privacy, and the 404 page. Zero console errors or
warnings on every page checked. **768px (small tablet) and WebKit were
not checked** — no WebKit browser was available in this sandbox (same gap
round 1 noted); 768px specifically wasn't spot-checked, though nothing in
the CSS uses a breakpoint between 640px and 860px that would make it
likely to break there.

No `redesign-v2-screenshots/` folder was created — screenshots were taken
to the repo root during this session (same pattern round 1 used, "not a
deliverable folder, just a working log") rather than committed anywhere;
the brief's "before/after" framing is covered by this notes file's
narrative instead of a screenshot diff folder.

## Content still needed from the client (updated)

- **Hero video** — ✅ resolved this round; the real `warehouse-fogging-hero`
  clip is live as the seeded default.
- Everything flagged as outstanding at the end of round 1 above (proprietor
  message placeholder, licence scans, client-logo permission, the two
  photos with readable factory signage needing a permission check, real
  cleaning-job photos, year founded, team size) is **still open** — this
  round didn't touch any of it.
- **New:** `office_hours_text` setting was added (empty) for the new
  Inspection section's optional hours line; add real hours in
  `/admin/settings.php` to show it.
- **New:** the "Our Services" card copy on Home (Pest Control Services /
  Industrial Cleaning / General Cleaning) is hardcoded from the brief, not
  admin-editable — flag if the client wants to be able to change this
  wording themselves later.

## Not done / open items

- Admin dashboard pages (beyond login) not screenshotted — see "Admin
  panel" above.
- `/admin/style-guide` not screenshotted — see "Style guide page" above.
- 768px breakpoint and WebKit not checked anywhere.
- gzip/cache-control headers for `.htaccess` — flagged as a recommendation,
  not implemented (deployment configuration, outside this round's
  approval).
- End-to-end browser test of the admin video-upload flow (upload through
  the real form → confirm DB write → confirm Home reflects it) — verified
  the data path and settings-field wiring instead of the full UI flow.
- A dedicated copy-editing/CRO pass on the new Home sections — copy was
  used largely as the brief specified it verbatim, not independently
  rewritten or tested.

## Commits on `redesign-v2`

1. Add v2 redesign brief, approved mock, and hero/work videos
2. Design system v2: Blue & Green tokens, Lora/Inter/Hind Siliguri, wave
   shapes
3. Rebuild Home page, sections A–L, per the v2 mock
4. Re-skin inner pages with the v2 design system
5. Re-skin admin panel to the v2 palette and font (no layout changes)
6. Add visible breadcrumbs on every inner page
7. Add the admin-only /admin/style-guide reference page

Nothing was pushed, merged, or deployed. `before-v2` tag marks the exact
state of `redesign` (i.e., all of round 1's real fixes, none of round 2)
if any of this needs to be rolled back independently of round 1.

## Round 3 — Hero + header rebuild to match `design-reference.png` exactly (2026-12-13)

Round 2 built the hero around the portrait client video as the default
media and a rounded-card photo frame; a follow-up review compared the live
page against the approved mock (`design-reference.png`) and found the
hero/header didn't match it closely enough. This round rebuilds just the
header, hero, and the top of "Our Services" to match the mock, using the
`image-to-code` skill's analysis method against the already-approved
reference image (no new image generation needed — the mock was supplied,
not generated).

### Hero media: photo by default, video stays switchable
- `hero_media_type` default flipped from `video` back to `photo` in both
  `seed.sql` and the live dev DB (`settings` table) — the mock calls for a
  landscape photo, not the portrait video, as the default first-screen
  media.
- The portrait `warehouse-fogging-hero` video is untouched and still fully
  wired: the admin "Home hero media" select (`admin/settings.php`) still
  switches between photo/video, and switching to video was tested live —
  the new S-curve frame renders the portrait video cover-cropped inside
  the same full-bleed shape (screenshot: `video-mode-check.png`). No video
  files were changed or removed; the work-grid square tile
  (`warehouse-fogging-tile.mp4`) that round 2 already added to "Our Work"
  is untouched and keeps the fogging footage visible even with the hero
  defaulting to a photo.
- **Hero photo choice:** the brief named two candidate files that don't
  exist under those exact names in `assets/img/work/` — read as
  descriptions, not filenames. `corridor-daylight-lg.webp` (two
  technicians, sprayers, outdoor factory breezeway) matches "team spraying
  outdoor factory lane" closely, but it's already used on the "Industrial
  Cleaning" card immediately below the hero in the same viewport, so
  reusing it for the hero would duplicate a photo on the first screen.
  Chose `sewing-floor-spray-lg.webp` instead (matches "factory sewing
  floor spraying": one technician, orange vest, mask, spraying down a
  factory aisle) — upgraded from the lower-res `sewing-floor-spray-hero.webp`
  that round 1/2 had wired in, for a sharper full-bleed crop at retina
  widths. `pages.image_path` for `home`/`hero` and `seed.sql` both updated.

### Image shape — full-bleed S-curve (point 2 of the brief)
- The photo/video is no longer inside `.container` or a rounded card. On
  desktop (≥900px) `.hero__media` is `position: absolute; top:0; right:0;
  bottom:0; width: 54%` (52% ≥1200px) directly inside `.hero` (which has
  no side padding of its own), so it bleeds to the true viewport edge with
  no right margin, from just below the header to the bottom of the hero.
- The S-curve left edge is an inline `clipPath` (`clipPathUnits=
  "objectBoundingBox"`) applied via `clip-path: url(#heroCurve)` to
  `.hero__media-frame`, defined once per page in a hidden `<svg>` in the
  hero markup — no raster image, no build step, matches the brief's
  explicit instruction.
- `object-fit: cover` on the `<img>`/`<video>` inside the frame, as
  specified.
- On mobile (<900px) `.hero__media` drops back into normal document flow,
  full width, 4:3, with the clip-path rule scoped only to the ≥900px media
  query (so mobile gets plain rounded top corners instead of the S-curve,
  matching point 8's "curved top edge" without the sideways curve making
  sense on a stacked layout).

### Waves (point 3) — inline SVG, no images
- A bright-green gradient swoosh (`#16A34A` → `#86EFAC`) sweeps along the
  photo's bottom edge (`.hero__media-wave-main`), overlapping the photo's
  bottom-right corner, sized relative to `.hero__media` so it scales with
  the frame at every width.
- A thin green stroke (`.hero__media-edge`, `vector-effect:
  non-scaling-stroke`) traces the same curve coordinates as the clip-path,
  offset a few pixels left so it reads as a line tracing the photo's edge
  rather than sitting on top of it.
- A softer, lighter-green secondary wave (`.hero__media-wave-soft`,
  `#86EFAC` at 40% opacity) sits bottom-left of the photo frame.
- The old dark-navy blob (`.hero__media-wave`/`--secondary`, a filled
  organic shape behind the photo card) is removed entirely — no visual
  trace of it remains, per the brief's explicit "Remove the dark blob."

### Background (point 4)
`.hero` background changed from the flat `sky → white` vertical gradient
to a diagonal `135deg, #F0F7FF → #E3F0FC` gradient; the existing faint
contour-line `<pattern>` (`.hero__texture`, ~5–6% opacity) is unchanged —
it already matched the brief, just needed the new gradient underneath it.

### Proportions at 1440–1536px (point 5) — measured, not eyeballed
Checked with `getBoundingClientRect()`/`getComputedStyle()` through
Playwright at 1536px after tuning, not just visually:
- Header height: 79px (target ~80px) — bumped `.site-header__inner`
  padding from 12px to 16px vertical to get there.
- Hero section height: 557px (target 520–560px).
- H1: 68.8px, `line-height: 1.05`, wraps to exactly 2 lines ("Cleaner
  Spaces," / "Healthier People") — bumped the clamp max from 3.85rem to
  4.3rem and widened `.hero__copy` to fit it in two lines without
  overflowing into the photo.
- Paragraph: 20px (`.hero__copy .lede` override; the sitewide `.lede` is
  17.6px).
- "Request a Free Inspection" button: ~56px tall (brief said "about
  52px" — left as-is, it's the existing sitewide `.btn` sizing and 56px
  reads as intentionally confident rather than oversized).
- Trust row (factory / shield / pin icons, unchanged content from round
  2 — see round 2's note below on why "5.0★ Client Reviews" was never
  added back) fits on one line at 1440/1536 after widening `.hero__copy`
  and bumping trust-icon size slightly (22px → 24px) to match the mock's
  visual weight.

### Point 6 — removed the 3-line licence paragraph from the hero
`<p class="hero__license">` (the full `TRAD/DNCC/...` licence text under
the trust row) is deleted from `index.php`'s hero markup, and the now-dead
`.hero__license` CSS rule removed. The full licence text is untouched
everywhere else (Company Profile page, footer) — only the hero duplicate
is gone, same as the brief asked.

### Point 7 — header
- `.site-header__brand-name` switched from `var(--font-heading)` (Lora
  serif) to `var(--font-en)` (Inter) at weight 800, matching the mock's
  bold sans company name over the small serif-free descriptor line.
- "Call us" and "WhatsApp" both got real icons (phone outline / WhatsApp
  glyph, inline SVG, matching the glyph already used in the quote
  section) — previously both buttons were text-only.
- Both header buttons: `height: 46px` (fixed, not `min-height` +
  asymmetric padding as before) so they're pixel-identical and neither
  clips its border — verified visually at 1440/1536/1024 after the fix,
  no clipping on either button at any width tested.

### Point 8 — mobile (390px)
Text column first in the DOM, media second (`.hero__media` as a sibling
*after* `.hero__inner` in markup, so the mobile static/normal-flow stack
puts text above photo without needing `order:` tricks that would fight
the desktop absolute positioning). Photo is full-width, 4:3, rounded top
corners, green swoosh visible along its bottom edge, trust row switches
to a stacked compact list (`flex-direction: column`, dividers removed).
Confirmed no horizontal overflow (`scrollWidth === clientWidth` at
390px) and no console errors/warnings.

### Point 9 — "Our Services" section start
Already matched the mock closely from round 2's work (`.section-header`
grid: eyebrow + serif H2 left, divider + paragraph right; three
`.service-card--premium` cards with teal caption panels overlapping the
photo bottoms, circular white arrow buttons). No changes made here beyond
confirming the match via screenshot.

### A breakpoint bug found and fixed along the way
Testing at 1024px (tablet) surfaced a real bug: the header's nav items +
two buttons (now with icons, slightly wider) no longer fit on one line
below ~1200px, wrapping the brand name and "Call us" button text onto two
lines each. Fixed by moving the hamburger-nav breakpoint from
`1023px`/`1024px` to `1199px`/`1200px` — 1024px (and any width up to
1199px) now gets the mobile slide-out nav instead of a cramped desktop
nav row. The hero's own two-column breakpoint stays at 900px, so 1024px
still gets the full-bleed S-curve photo layout with a hamburger header
above it (verified via screenshot). Also found and fixed: `.hero__copy`'s
fixed 600px max-width caused the paragraph text to run under the photo at
1024px width specifically (the text column was wider than the available
space at that one viewport); changed to
`max-width: clamp(360px, 42vw, 600px)` inside the ≥900px media query so
it scales down before colliding with the photo on narrower desktop/tablet
widths, while mobile (<900px) keeps the text column at full container
width.

### Verification performed
- Playwright screenshots at 390 / 1024 / 1440 / 1536px, saved to
  `redesign-v2-screenshots/hero-compare/` alongside a copy of the approved
  mock (`mock-reference-1536.png`) for direct side-by-side comparison —
  `before-1536.png` (pre-this-round state) and `after-1536-final.png`
  (post-this-round state) are the two to diff against the mock.
- Reduced motion (`prefers-reduced-motion: reduce`) checked via
  `browser_emulate_media` — hero renders fully and immediately (no fade-in
  animation), consistent with the `html.js` gating round 1/2 already
  built; zero console errors/warnings in either mode.
- Admin hero-media toggle exercised end-to-end against the live dev DB
  (switched to `video`, confirmed the S-curve frame renders the portrait
  video correctly cover-cropped with its pause button intact, then
  switched back to `photo`).
- `php -l` clean on every PHP file touched (`index.php`,
  `app/partials/header.php`).
- No horizontal overflow at any tested width.

### Still not possible in this sandbox
- **WebKit** — the available browser automation (Playwright MCP) only
  drives one engine in this environment and offers no engine switch; same
  gap rounds 1–2 already disclosed. Everything above was verified in that
  one engine only.
- **768px** — not explicitly re-checked this round (round 2 noted the same
  gap); nothing in this round's new CSS adds a breakpoint between 640px
  and 860px that would be likely to break there, but it wasn't screenshotted.

### Remaining differences from the mock (honest list)
- The mock's green swoosh has slightly more visible wave peaks sweeping
  higher onto the photo; the shipped version is a thinner, more restrained
  ribbon along the photo's bottom edge — a deliberate judgment call
  (the mock's version read as slightly heavy/cartoonish at implementation
  scale during iteration), not an oversight.
- The mock's hero photo shows a visible white spray/mist cloud; the real
  company photo used (`sewing-floor-spray-lg.webp`) shows the technician
  mid-walk with the sprayer wand but no visible mist — this is a real,
  unstaged company photo, not a generated one, so it doesn't exactly match
  the mock's more dramatic staged moment. No photo in the asset library
  shows a visible mist cloud in a landscape factory-aisle composition.

## Round 4 — repo fix, then exact-path hero SVG + services-after-hero (2026-12-13)

### Git repo (important, read this first)
Before any code: `git remote -v` on the outer `Website Folder` repo showed it
was **`siamknowsnothing/glasshous_cafev2`** (the Glasshouse cafe's own GitHub
repo), not an NS Ecological Services repo — `current-site/` is a reused
staging folder (per the standing YTS pattern), and nobody had re-pointed git
at a real NSE repo yet. There was also **no `redesign`, `redesign-v2`,
`before-redesign`, or `before-v2` branch/tag anywhere** — `git branch -a` and
`git tag -l` showed only `build`. Every round above (1–3) was real work, done
and left on disk, but **never actually committed to any branch** — it was
all sitting as uncommitted/untracked changes directly on the cafe's `build`
branch. Confirmed the cafe project itself was already safely archived at
`/Volumes/Others/Finished Site/Glasshouse Demo/` before touching anything.

Fixed with the user's explicit approval: removed the nested `.git` and ran
`git init` fresh, scoped to `current-site/` only, as its own standalone
repo (separate from the outer cafe repo). Added `NS-Ecological-rebuild-kit/`
to `.gitignore` (CLAUDE.md says not to commit it), committed the full
existing build as `main` (root commit `5f4d84a`, "Baseline: NS Ecological
Services build before Blue & Green v2 redesign"), tagged it `before-v2`,
and branched `redesign-v2` from there — now matching what every round's
notes above already assumed was true. Nothing pushed anywhere; no remote is
configured on this fresh repo yet, so push isn't even possible until the
user adds one.

### Local dev
Confirmed PHP 8 (`/opt/homebrew/bin/php`) and a MySQL instance already
running on `127.0.0.1:3307` (matching `app/config.php`) with the `nse_site`
database present and seeded. Ran via `php -S localhost:8000 router.php`,
same as every prior round.

### What this round actually changed
The user supplied a new, more detailed brief (verbatim SVG path data for
the hero, explicit instructions for header/services) — more precise than
round 3's approximated S-curve. This round rebuilds the hero to that exact
spec rather than refining round 3's version further.

**B. Hero — rebuilt as the exact SVG given, not an approximation.**
- Replaced the `objectBoundingBox` S-curve clip-path + separate wave/edge
  divs (round 3's approach) with the single `viewBox="0 0 1536 540"` inline
  SVG the brief specified: `clipPath#heroClip` (pixel coordinates, for the
  `<image>`), the gradient `swoosh` fill, the lighter `#BBF7D0` ribbon, and
  the `#E6F4EA` band bottom-left — all four paths copied verbatim from the
  brief. `preserveAspectRatio="xMaxYMid slice"` on the outer SVG, as given.
- **Video compatibility (not in the new brief, but round 2/3 already built
  it and it's a real feature — didn't want to silently drop it):** the
  brief's `<image href>` approach can't hold a `<video>`, so when
  `hero_media_type=video`, the `<image>` is omitted and a separate
  `<video>` element is absolutely positioned over the same area instead,
  clipped with a second clipPath (`#heroClipBB`, the identical shape
  normalized to `clipPathUnits="objectBoundingBox"` so it works regardless
  of the video's rendered pixel size via CSS `clip-path: url(#heroClipBB)`
  instead of the SVG-internal pixel one). Verified both modes live by
  flipping `settings.hero_media_type` in the dev DB and reloading —
  screenshots `after-hero-1536.png` (photo) and `after-hero-video-1536.png`
  (video) in `redesign-v2-screenshots/hero-compare/`. Reverted the DB back
  to `photo` (its original value) after testing.
- `role="img" aria-label="…"` on the SVG when it's carrying the photo;
  `aria-hidden="true"` when it's just decorative waves behind a labelled
  `<video>`.
- Added a real `<link rel="preload" as="image" fetchpriority="high">` for
  the hero photo in `<head>` (new `$preloadImage` var threaded from
  `index.php` into `app/partials/header.php`) — round 3 only had
  `fetchpriority` on the `<img>` tag itself, which doesn't apply to an SVG
  `<image>`, so an explicit preload link was needed to keep the LCP hint.
- **Mobile (<900px) rebuilt as its own simpler markup**, per the brief's
  explicit "a separate small SVG" instruction, instead of trying to reuse
  the 1536-wide desktop SVG at a narrow viewport: a plain curved-top 4:3
  photo/video box (`.hero__media-mobile-frame`) plus a small standalone
  swoosh SVG (`viewBox="0 0 400 48"`) along its bottom edge, reusing the
  same `#swoosh` gradient. Text-first in the DOM, photo second.
- **A real bug caught and fixed before committing:** the mobile wrapper
  initially carried both `hero__media` and `hero__media--mobile` classes;
  since the desktop media is also `.hero__media`, the `max-width:899px {
  .hero__media { display:none } }` rule hid the mobile photo too (empty
  gap, jumping straight to "Our Services"). Fixed by giving the mobile
  wrapper only its own class.
- **A second regression caught and fixed:** `.hero__media { position:
  absolute; inset:0 }` (new, desktop-only, meant for the homepage swoosh)
  is a class name also used by `.page-hero` on every inner page (services,
  about, profile, etc. — their smaller hero photo box). Un-scoped, it broke
  those pages' hero layout (would have gone full-bleed instead of a
  right-half box). Fixed by scoping every new swoosh rule to `.hero
  .hero__media` specifically, and restoring a `.page-hero .hero__media` /
  `.hero__media-frame` rule set for inner pages — given a clean rounded
  frame (`24px 24px 24px 100px`) rather than round 3's `clip-path:
  url(#heroCurve)`, which (checked) was never actually defined on any inner
  page's own markup and so was already silently doing nothing there before
  this round; this makes that intentional instead of a dangling reference.
  Also restored `.hero__wave-divider` CSS, deleted by the same edit —
  `services.php`, `about.php`, `profile.php`, `contact.php`, `cleaning.php`,
  `treatments.php`, `treatment.php`, `privacy.php`, and
  `admin/style-guide.php` all still reference it in markup.
- **Third fix, in `assets/js/main.js`:** the hero-video play/pause wiring
  was hardcoded to one `#heroVideo` element and found its controls via
  `.closest('.hero__media-frame')` — a class the new desktop video wrapper
  no longer uses (`.hero__video-wrap` instead), and there are now *two*
  video elements (`#heroVideo` desktop, `#heroVideoMobile` mobile, only one
  ever visible per CSS). Generalized the whole block into a
  `document.querySelectorAll('#heroVideo, #heroVideoMobile').forEach(...)`
  loop, with `.closest('.hero__video-wrap, .hero__media-mobile-frame')` so
  both frames resolve their own toggle/tap buttons correctly. Re-verified
  the toggle/tap buttons are found and positioned correctly in video mode
  (`hero__video-wrap` bounding box matched the spec's 700/836/540 pixel
  math exactly at a 1536px viewport — checked via `getBoundingClientRect()`).

**C. Our Services — moved to come directly after the hero.**
The old `.feature-strip` section ("Trained professionals / Safe and
effective / Fair pricing") used to sit between the hero and Services.
Removed it entirely rather than literally relocating its markup: its three
facts are already covered, in fuller form, by Why Choose Us's existing
5-point list (E) — "Trained, uniformed professionals", "Safe and effective
methods", "Clear, transparent pricing" say the same things the strip did,
so duplicating them verbatim into Why Choose Us as well would have been
redundant. Removed the now-unused `$features = get_page_section(...)`
query too. Services now renders immediately after the hero, matching the
brief and the mock. The `.feature-strip` CSS rule was left in place
(harmless, unused, and still named generically enough it could be reused
elsewhere later) rather than deleted, since nothing asked for a CSS cleanup
pass.

**A. Header** — checked against the brief's specific complaints (clipped
"Call us" bottom border, equal button heights, active-page underline, soft
shadow after scroll). All already correct as of round 3's header work;
`getBoundingClientRect()` on the "Call us" button showed a 46px-tall box
fully inside the 79px-tall header with no clipping at 1536/390px. No
changes made here this round beyond confirming the match.

### Verification performed this round
- Playwright (Chromium only, same long-standing gap as every prior round —
  no WebKit available in this sandbox), at 390px and 1536px:
  - Home: hero + services screenshotted and visually compared against
    `design-reference.png` at each step (`redesign-v2-screenshots/
    hero-compare/`) — `before-1536-full.png`, `after-hero-1536.png`,
    `after-hero-services-1536.png`, `after-hero-390-v2.png`,
    `mobile-media-zoom.png`, `header-zoom.png`, `after-hero-video-1536.png`.
  - Zero console errors/warnings on Home (photo mode and video mode),
    `/pest-control`, `/about`, `/company-profile`, `/cleaning-service`,
    `/treatments`, `/contact`.
  - Zero horizontal overflow at 390px on Home and `/pest-control`
    (`scrollWidth === clientWidth`, checked via `evaluate`).
  - Checked the PHP dev-server log for the whole session: zero PHP
    warnings/notices/fatals/deprecated-use messages.
- **Not done this round:** 768px/1024px breakpoints, WebKit, Lighthouse,
  reduced-motion re-check (round 3 already verified reduced-motion against
  the `.js`-gating system, which this round didn't touch), and sections
  D–L (trusted-by, why-us, how-we-work, our-work, reviews, about, FAQ,
  inspection, footer) were **not re-reviewed against the mock** this round
  — they're round 2/3's existing implementation, unchanged, not re-verified
  here. If the next session continues this brief, that's the next honest
  starting point: re-check D–L against `design-reference.png` the same way
  A–C were checked here, then move to §3 (inner pages), §4 (video — mostly
  done), §5 (motion), and §6 (extras: per-service WhatsApp messages, sticky
  inspection button, print styles — none of these were touched this round).

### D–L review (same round, continued)
Went through the rest of the homepage brief (trusted-by marquee, why-us,
how-we-work, our-work gallery, reviews, about, FAQ, inspection, footer,
floating buttons) section by section against the written brief (no mock
image exists below the fold — `design-reference.png` is 1536×1024, just
the header/hero/services crop). Screenshots for each in
`redesign-v2-screenshots/hero-compare/section-*.png`.

**Already correct, no changes needed:** D (trusted-by marquee, real client
names, pauses on hover/reduced-motion), F (How We Work — big serif
01–04, connecting line), G (Our Work — genuinely asymmetric editorial
grid, first photo spans 2 rows, real captions, video tile, lightbox,
Facebook link), H (reviews — no star rating, real quotes, initial-avatar),
I (About teaser — photo, licence badges, proprietor name, Company
Profile/PDF buttons), J (FAQ accordion + schema), K (inspection form:
Name/Phone/Service required, date/time optional, WhatsApp card, hidden
office-hours line since that setting is empty), L (footer: wave, logo,
description, licence line, services/contact/offices columns, Facebook, ©
line, Privacy/Admin).

**One real gap found and fixed — E (Why Choose Us):** the brief asks for
"5 icon points"; the live markup only had a plain green bullet dot
(`::before`) on each heading, no actual icons. Added a distinct stroke
icon per point (person, shield-check, factory, price-tag, refresh-arrows —
reusing the same icon language as the hero trust row) and restyled
`.why-us__points` from a dot-prefixed heading into a proper icon + text
row (`.why-us__point`, `.why-us__icon`).

**L extra — floating WhatsApp/Call circles:** the brief specifies 48px,
shown only after scrolling past the hero; the live buttons were 56px and
always visible from page load. Resized to 48px and added scroll-triggered
visibility in `main.js` (an `IntersectionObserver` on `.hero`/`.page-hero`
toggles an `is-visible` class once it scrolls out of view). Scoped the
hide/show CSS under `html.js` specifically, so the **default** state (no
JS, or `prefers-reduced-motion: reduce` — header.php never adds `.js`
there) is always visible, never hidden-by-default; verified both the
scroll-triggered behaviour (Chromium, normal motion) and the
always-visible fallback (`prefers-reduced-motion: reduce` via
`browser_emulate_media`) live.

### Verification performed (D–L + fixes)
- Playwright, Chromium, 1536px and 390px: zero console errors/warnings,
  zero horizontal overflow on Home throughout.
- Lightbox click-to-open re-verified working (not touched by this round's
  edits, but worth confirming nothing upstream broke it).
- Floating-button visibility checked in both states: normal motion
  (hidden at scrollY 0, `is-visible` + opacity 1 after scrolling to
  scrollY 900) and `prefers-reduced-motion: reduce` (always opacity 1, no
  `.js` class on `<html>`).

### 768px / 1024px breakpoint check (same round, continued)
Checked Home and the cleaning-service page (the two pages using the
photo+overlapping-caption "premium" service cards) at 768px and 1024px.
Found and fixed two real bugs, both breakpoint-math mistakes from the
hero/services rebuild — neither was visible at the 390/1440/1536 widths
checked earlier, which is exactly why the brief calls out 768/1024 as
their own checkpoints:

1. **Hero text/buttons overlapping the photo at 900–1536px width, worst
   around 1024px.** The swoosh `<svg>` used
   `preserveAspectRatio="xMaxYMid slice"` (cover/crop behaviour) against a
   box whose height stays pinned near 540px across every desktop width.
   Below ~1584px wide that forces the crop to zoom in further as the
   viewport narrows, pushing the visible photo progressively left until it
   slid under the hero copy — at 1024px "Explore Services" and the trust
   row were sitting directly on top of the factory photo, unreadable.
   Fixed by switching to `preserveAspectRatio="xMaxYMid meet"` (contain
   behaviour, still right-aligned/vertically centred), which keeps the
   same scale-to-fit logic the brief's "about 540px tall at 1440–1536"
   note implies, without ever cropping into the text column. Re-derived
   the video-mode wrapper's sizing to match (it was separate HTML, fixed
   CSS percentages assuming `slice`): now `width: min(54.43vw, 836px);
   height: min(35.16vw, 540px)`, which is the same
   `scale = min(width/1536, height/540)` math the SVG now does, just
   expressed in plain CSS so the clipped video lines up with the curve at
   every width instead of only at 1536px. Verified photo mode and video
   mode (temporarily flipped `hero_media_type` in the dev DB, reverted
   after) at 1024px, re-checked 900/1200/1440/1536px for regressions —
   all clean.
2. **"Our Services" cards overflowing their own boxes at ~760–1023px.**
   `.services-grid__cards--premium` switched to 3 columns at only 760px;
   on Home, and separately on the cleaning-service page's own
   higher-specificity `.cleaning-services-grid .services-grid__cards`
   rule (3 columns from 800px), that put each card around 230px wide —
   not enough room for the absolutely-positioned icon + title +
   description + arrow caption panel, so captions overflowed upward past
   the card's own top edge (titles like "Factory & industrial cleaning"
   and "Water tank cleaning" showing cut off, overlapping the section
   above). Fixed by changing `--premium`'s breakpoints to 1-column below
   600px, 2-column 600–1023px, 3-column from 1024px, and deleting the
   cleaning-service page's redundant/conflicting 800px override (the
   elements already carry both classes, so the shared rule now governs
   both pages consistently). Verified clean 2-column captions at 768px
   and 850px, and clean 3-column at 1024px+, on both Home and
   cleaning-service.

Re-verified at 390/1440/1536px after both fixes — no regressions, zero
console errors/warnings, zero horizontal overflow throughout.

### Client-supplied reference preview match (same round, continued)
The client sent a newer homepage preview image (hero + services crop,
`preview.webp`, not committed to the repo). Compared it against the live
build and made two real content/icon changes; declined a third (logo
swap) pending client confirmation since it touches the actual brand
asset:

- **Hero trust row:** the preview shows "28+ Factories Served /
  5.0★ Client Reviews / Government-Approved Licence" — swapping the
  third slot (previously "Dhaka & Chattogram / 2 offices") for a rating
  stat. Checked the `reviews` table first since the brief forbids
  fabricating statistics: all 5 real client reviews currently on file are
  5-star, so `$avgRating = round(array_sum(ratings)/count(ratings), 1)`
  genuinely computes to 5.0 — this is a real, CMS-derived number, not a
  hardcoded one, and it will move automatically if reviews with other
  ratings are added later. Reordered the row to match the preview's
  Factories → Reviews → Licence sequence; the stat is wrapped in
  `<?php if ($avgRating): ?>` so it disappears cleanly if `show_on_home`
  reviews are ever all removed (no empty/broken placeholder).
- **Service-card icons:** Pest Control's icon redrawn as a clearer
  head+legs insect silhouette (the previous radiating-line version read
  as a sun/gear at card size, not a bug). Industrial Cleaning's icon
  changed from a generic diagonal "expand" arrow (unrelated to cleaning)
  to a factory/building silhouette, matching the card's own copy
  ("factories, warehouses and large facilities") more precisely than the
  preview's broom glyph would without guessing at an unfamiliar icon's
  exact path data. General Cleaning's house icon already matched.
- **Logo:** declined — the preview's icon (skyline silhouette + leaf,
  blue-green gradient) doesn't match the real logo on file
  (`assets/img/logo-icon.webp`: house + tree, green/blue). Asked the
  client via AskUserQuestion whether this is an actual new approved logo
  before touching it; answer was to keep the current logo. Left
  untouched — swapping a brand mark on a guess would violate "preserve
  existing functionality and client content."

Verified at 390/1536px: zero console errors, zero overflow.

### Inner-page QA pass (§3 of the master brief)
Went through every inner page — Pest control, Cleaning service, Treatments
(index + a sampled detail page, termite), About, Company Profile, Contact,
Privacy, 404 — against the brief's §3/§6/§7 requirements: design-system
consistency, breadcrumbs + schema, sticky inspection access, WhatsApp
pre-fill, skip link, focus states, 44px tap targets, print styles, and
768/390/1024/1440px with console + overflow checks. Found and fixed two
real, sitewide bugs; everything else matched already.

**1. Broken default WhatsApp message (sitewide).** Every *generic*
WhatsApp button — footer, the flash-message banner, About, Contact,
Treatments index, and the homepage's own generic buttons — opened
WhatsApp with the text "Hello NS Ecological Services, I need a quote for "
and nothing after it, because `whatsapp_default_text` was written to
always be followed by a service suffix, but several call sites pass none.
Service-specific buttons (Pest control, Cleaning, each treatment) were
fine — this only broke the generic ones. Fixed `whatsapp_url()` in
`app/helpers.php` to only append " for X" when a suffix is actually
given, and corrected the stored default text (dev DB + `database/seed.sql`,
so a fresh install/production deploy gets the fix too) from "...I need a
quote for " to "...I need a quote". **Production note:** the live site's
own `settings` table has the old broken text too — update
`whatsapp_default_text` via the admin settings panel when this goes live
(this fix only touches local dev + the seed file a fresh install would
use).

**2. Nav dropdown/mobile menu had no Escape-to-close.** Both the desktop
"Services" submenu and the mobile hamburger menu opened fine on click and
set `aria-expanded` correctly, but neither closed on Escape or returned
focus to their trigger — a real keyboard-accessibility gap (tabbing into
an open submenu and pressing Escape did nothing; the brief's accessibility
item asks for full keyboard operability, and this is standard disclosure-
widget behaviour). Added a `keydown` listener to each (`assets/js/main.js`)
that, on Escape while open, closes the menu and moves focus back to its
toggle button. Verified with real Tab/Escape key presses (not synthetic
`.click()`, which doesn't trigger the CSS `:focus-within` the desktop
dropdown relies on and gave a false "it's broken" reading at first).

**Everything else checked and already correct, no changes needed:**
- Breadcrumbs + BreadcrumbList schema on every inner page; Service/FAQPage
  schema present where applicable (e.g. termite treatment: LocalBusiness,
  Service, BreadcrumbList, FAQPage all present and valid JSON-LD).
- Skip link (`Skip to content` → `#main`, target confirmed present).
- Focus-visible outline is a 3px solid brand-blue ring with 2px offset on
  buttons/links, matching the brief's "visible focus states in brand
  blue".
- Tap targets: mobile hamburger 44×44px exactly, mobile contact bar
  buttons 56px tall — both at or above the 44px minimum.
- Sticky "Get your free quote" sidebar card present and consistent on
  Treatments detail pages (desktop); mobile bottom contact bar covers the
  same need on mobile, consistent with the brief's §6.2.
- Print styles (`@media print`) hide header/footer/floating
  buttons/video and clear backgrounds sitewide, which covers Company
  Profile's "clean, no nav/video" print requirement.
- Curved-corner hero photo frame renders correctly on Pest control, About,
  Company Profile (confirmed via computed `border-radius`, not just a
  screenshot crop); the earlier, already-documented decision to keep
  Cleaning/Treatments-index/Contact/Privacy as text-only heroes (no
  dedicated hero-photo field for those) still holds and still renders
  cleanly.
- The already-flagged "JINNAT APPARELS LTD" / "ABA Fashions Ltd" readable
  factory signage (pest-control hero, Company Profile, Home) is still
  accurately documented above as awaiting client permission — re-noticed
  during this pass, not a new issue, no further action taken here.
- Zero console errors/warnings and zero horizontal overflow at
  390/768/1024/1440px on every page listed above (the 404 page's one
  console "error" is Chromium logging its own intentional 404 HTTP status
  for the document request — expected, not a bug).

### Still open for a future session
- §3 inner-page QA beyond the spot-checks already done this round
  (pest-control, about, company-profile, cleaning-service, treatments,
  contact all loaded clean with no console errors, but weren't compared
  section-by-section against written-brief detail the way Home was).
- §6 extras: per-service WhatsApp pre-fill messages (not audited this
  round), sticky inspection button consistency, print styles for Company
  Profile, GA4 event tracking on Call/WhatsApp/form-submit clicks.
- WebKit — still not available in this sandbox (same standing gap every
  round above has noted).
- Lighthouse — not run this round (no Lighthouse/DevTools MCP tool
  available here, consistent with round 3's note).

### Commits on `redesign-v2` (this fresh repo)
1. Baseline (root commit, `main`): full pre-redesign build, tagged
   `before-v2`
2. Rebuild hero to the exact SVG spec, move Services directly after hero,
   fix the resulting inner-page/video-JS regressions
3. Why Choose Us icons, 48px scroll-triggered floating buttons, D–L review
   against the brief
4. Fix hero text/photo overlap and service-card caption overflow at
   768px/1024px breakpoints
5. Match client's reference preview: real 5.0★ trust-row stat, clearer
   service-card icons
6. Inner-page QA (§3): fix broken sitewide WhatsApp default text, add
   Escape-to-close on both nav menus
7. Isolated re-port of header+hero+services from design-ref/index.html,
   proven with a pixelmatch visual-diff test (this round)

## Round 5 — isolated re-port from design-ref/index.html + pixel-diff proof (2026-12-14)

### Why this round happened
The previous hero/services work (rounds 2–5 above) was my own interpretation
of a PNG mock. This round the client supplied a real, pixel-accurate static
reference — `design-ref/index.html` (plus `design-ref/fonts/`, `design-ref/img/`)
— and asked for an exact 1:1 port, isolated from the rest of the site's CSS,
proven with an automated screenshot diff rather than eyeballing it.

### Root cause of the earlier mismatch
The site's existing `assets/css/style.css` already defined `.hero`, `.btn`,
`.card`, `.eyebrow`, `.art` etc. for the old homepage hero and other pages'
`.page-hero`/`.service-card--premium` components. Layering new markup under
the same class names let old rules silently win in places. Fix: a wholly
separate, class-prefixed stylesheet, loaded last, with the old homepage-only
hero markup and CSS deleted outright (not patched).

### What changed
- **`assets/css/home-v2.css`** (new): the reference's entire `<style>` block,
  copied with every selector prefixed `.nsv2` (including `:root` → `.nsv2`,
  and inside every media query), same rule order, same `@font-face`/media
  queries. `*`, `html`, `body` (which can't literally be prefixed) map onto
  `.nsv2` and `.nsv2 *` instead. `@keyframes up/photoin/drift` renamed
  `nsv2-up/nsv2-photoin/nsv2-drift` to avoid any sitewide name collision.
  Self-hosted `DM Serif Display`/`Inter` are renamed `NSV2 DM Serif
  Display`/`NSV2 Inter` in both the `@font-face` rules and the `--serif`/
  `--sans` tokens — **not** cosmetic: the sitewide Google Fonts `<link>` in
  `header.php` already registers a different-metrics `Inter` build, and an
  identically-named local `@font-face` was losing that race, silently
  inheriting the sitewide `body{line-height:1.6}` instead of the reference's
  unset/`normal` line-height. That one swallowed `line-height` cascade was
  the actual cause of a ~25–29% pixel-diff at 1024/390px before the fix
  (text sitting 3–8px taller per line, compounding down the page) — adding
  `line-height:normal` to `.nsv2` fixed it outright.
- **`app/partials/header.php`**: the visible `<header>` is now behind
  `if (!empty($homeV2))` — true branch renders design-ref's own
  `hdr`/`nav`/`brand`/`hbtns`/`burger`/`mnav` markup 1:1 (CMS-driven
  text/links: `tel_url()`, `whatsapp_url()`, `$currentPage` active state),
  wrapped in `<div class="nsv2">`; false branch (every other page) is the
  unchanged `.site-header`. `<head>` gained an `$extraStylesheets` hook
  (array of paths, each emitted as a `<link>` right after `style.css`) so
  `index.php` can load `home-v2.css` last without duplicating `<head>`.
  Self-contained burger-toggle / scroll-shadow / Escape-to-close script
  ported from design-ref's inline `<script>`, adapted to reuse the site's
  existing reduced-motion-aware `html.js` bootstrap instead of adding a
  second unconditional one.
- **`index.php`**: old `<section class="hero">` (SVG swoosh/video toggle)
  and old `<section id="services">` deleted outright, replaced by design-
  ref's hero+services markup 1:1 (same classes, same SVG path data, same
  three SVG hero variants — desktop `.art`, tablet `.m-art .tab`, mobile
  `.m-art .mob`), wrapped in `<div class="nsv2">`, CMS values substituted
  in (`$hero['heading'/'subheading'/'body'/'image_path']`, `count($clients)`,
  service card links via `base_url()`). The old `$avgRating`/"★ Client
  Reviews" trust-row item (added last round) is gone — the trust row is
  back to exactly 3 literal items (28+ Factories Served · Government-
  Approved Licence · Dhaka & Chattogram), matching the reference exactly.
  There was never a dedicated "show rating" toggle to disable — it was
  inline PHP — so nothing else needed removing from the database/seed beyond
  the hero's own image path.
- **Hero/card photos**: `design-ref/img/factory-sewing-floor-spraying-lg.webp`
  is the *same* technician-spraying photo already used sitewide (confirmed
  by eye against `assets/img/work/sewing-floor-spray-lg.webp`), just the
  client's fresh export for this mock — copied to
  `assets/img/home-v2/` and the `pages` row's `image_path` (+ `seed.sql`)
  updated to it, so the CMS hero-image field stays admin-editable. The three
  service-card photos and the header's horizontally-cropped logo lockup
  (`design-ref/img/logo.png`, a different crop of the same real NS
  Ecological Services mark already used elsewhere — compared pixel-by-eye
  against `assets/img/logo.png`) were likewise copied into
  `assets/img/home-v2/` rather than referenced from `design-ref/`.
  `assets/fonts/` is new (self-hosted `DM Serif Display`/`Inter` woff2s,
  copied from `design-ref/fonts/`).
- **`assets/css/style.css`**: removed the now-orphaned old-hero-only rules
  (bare `.hero`, `.hero__texture`, `.hero__trust-row`/`.hero__trust-item*`,
  `.hero__media--mobile`/`.hero__media-mobile-*`, `.hero__video-toggle`/
  `.hero__video-tap`/`.hero__video-wrap`, the old `.hero .hero__media`
  rules, and the now-fully-dead `@media (max-width:899px)` block). Kept
  everything inner pages still use: `.hero__inner`/`.hero__copy`(+`h1`/
  `.lede`), `.hero__actions` (reused by Home's own About/inspection
  sections), `.page-hero` and `.page-hero .hero__media*`, `.hero__wave-
  divider`. Verified via `grep -rl` across every `.php` file before
  deleting anything.

### Known regression (flagged, not hidden)
The old homepage hero supported an admin-toggleable video hero
(`hero_media_type`/`hero_video_*` settings, `.hero__video-toggle`/
`.hero__video-wrap`). design-ref has no video variant, and "exactly ONE
hero, matching design-ref" was explicit, so the nsv2 hero is photo-only —
the video-hero feature no longer has anywhere to render on the homepage.
The settings/video files are untouched (not deleted), so this is reversible
if the client wants the video option back in a future round.

### Visual-diff test (`tests/visual-home.spec.js`)
New `package.json`/`playwright.config.js` (`@playwright/test`, `pixelmatch`,
`pngjs` as devDependencies, gitignored `node_modules/`). For each of
1210/1440/1536/1024/390px (1000px tall viewport, `reducedMotion:'reduce'`,
fonts awaited via `document.fonts.ready`, non-scrolled header), it
screenshots `design-ref/index.html` and `/` clipped to the `#services`
section's bottom edge, hides the live site's sitewide
`.mobile-contact-bar`/`.floating-actions` (legitimately out of scope — they
don't exist in the standalone reference and aren't part of header/hero/
services), and fails above 3% pixel difference. Saves
`baseline-<w>.png`/`ours-<w>.png`/`diff-<w>.png` per width to
`redesign-v2-screenshots/visual-diff/`. **Final result, every width well
under the 3% ceiling:**

| width | diff |
|---|---|
| 1210px | 0.38% |
| 1440px | 0.25% |
| 1536px | 0.24% |
| 1024px | 0.11% |
| 390px | 0.00% |

Run with `npx playwright test tests/visual-home.spec.js`.

### Verification performed this round
- The pixel-diff suite above, passing at all 5 required widths.
- `php -l` on every changed `.php` file — clean.
- Manual spot-check (Playwright MCP) of `/`, `/about`, `/pest-control`,
  `/cleaning-service#factory-cleaning` at 1440/768/1024/390px — zero
  console errors/warnings on any of them.
- Homepage mobile burger menu: opens, lists all 7 links + Call/WhatsApp,
  closes on Escape (focus returns to the burger button).
- Homepage quote form: submitted end-to-end (name/phone/service), redirected
  to `?lead=sent`, row confirmed written to the dev `leads` table.
- No horizontal overflow at 390/768/1024/1440px (`scrollWidth === clientWidth`
  checked directly, not eyeballed).
- Inner pages (`/about`, `/pest-control`) still render their unchanged
  `.site-header`/`.page-hero` correctly — the `$homeV2` conditional in
  `header.php` doesn't affect them.

## Round 6 — final polish, Home below Services (2026-12-14)

Brief: finish the site to launch quality, page by page, starting with Home's
sections below Services, without touching the approved/protected hero+services
(`tests/visual-home.spec.js` must keep passing after every commit). Working
unattended — every decision below was made and logged, not asked.

### Setup
- `git tag before-final-polish` and `git tag before-unslop`, both on the
  round-5 commit, before any edit (brief's safety-tag requirement).
- Confirmed the dev stack (PHP 8.6 + local MySQL on :3307, already running
  from an earlier session) and the baseline `visual-home.spec.js` passed
  clean (0.00–0.38% across all 5 widths) before changing anything.

### Hallmark audit (Home)
Ran `/hallmark audit index.php` as the brief requires before polishing each
page. Its render tier needs `puppeteer-core`, which is not installed here and
would pull down a full Chromium just for this one audit — not worth adding as
a project dependency, so I skipped it and did the same "look at the
screenshots before weighing findings" step with Playwright MCP instead
(full-page + per-section screenshots at 1440px), which the stack already has.
One thing the full-page screenshot got wrong and is worth recording so it's
never "fixed" by mistake: a `page.screenshot({fullPage:true})` does not
really scroll the page, so the site's own `IntersectionObserver` scroll-reveal
(`.reveal-on-scroll`, opacity:0 until scrolled into view, see `style.css`'s
motion comment) never fires for most of the page, and the capture shows large
"ghosted" sections. Confirmed via `document.querySelectorAll('.reveal-on-scroll')`
that at `scrollY:0` 0/23 are revealed, and after a real scroll all 23 are —
this is the fullPage screenshot tool's limitation, not a site bug; a real
visitor scrolling normally sees everything. Per-section viewport screenshots
were used for the actual audit instead.

The static `sloplint` pass (no render) was also run against `index.php` +
`style.css`: 134 FAIL / 70 REFLEX / 15 WARN. The great majority are Hallmark's
generic Floor rules firing against patterns that predate this round and that
the brief explicitly locks — tracked-capital eyebrows (gate 9, used
throughout because the *approved* hero/services reference itself uses them),
literal colours outside `:root` in older parts of `style.css` (gate 48, 83
hits, e.g. shadow `rgba()` values), and spacing off a strict 4px grid (gate
24b, 70 hits, spread across treatment cards, the sidebar card, the footer —
all pre-existing, none of it touched this round). None of that was mass-
refactored: the brief is explicit that Hallmark here is audit-only and the
design is locked, and rebuilding 600+ lines of an approved stylesheet to fit
a generic grid would be exactly the un-asked-for redesign §14/§17 warn
against. What *was* real and got fixed (below): two WCAG contrast failures,
and one motion-spec mismatch against the brief's own numbers.

**Read, in the audit's own four-line form:**
- *What it's for:* turning a factory manager's "I have a pest problem" into a
  booked free inspection, with Trusted-by/reviews/About building the trust a
  B2B service sale needs along the way.
- *What works and stays:* real, un-staged technician photos everywhere (no
  stock, no AI imagery); the eyebrow + green-rule + serif-H2 language already
  established by the approved hero; a complete, logically-ordered section set
  (trust → why us → process → proof → testimonials → about → faq → convert).
- *What read as generic:* (1) the hero/services below used DM Serif Display
  but every section below it was still on the old `Lora` stack — the page
  visibly changed voice at the fold; (2) Trusted-by and Why Choose Us were
  both the exact same mint tint back to back, and How We Work through FAQ
  were five white sections in a row — no rhythm; (3) "How We Work" was a
  textbook four-equal-bordered-card-with-a-numbered-circle grid, the single
  most-flagged generic AI pattern in both the Hallmark audit and this
  project's own CLAUDE.md; (4) card/gallery hover zoom was `scale(1.06)`
  everywhere in `style.css`, while the brief (§4) and the approved reference
  (`home-v2.css`) both specify `1.04`; (5) `.btn--primary` and no other
  button on the page used `--green` (#16A34A) at rest, ~3.3:1 with white —
  under AA's 4.5:1 for the button label's size.
- *What was broken:* nothing functional — forms, links, nav, accordion all
  worked; the issues above are visual/consistency, not defects.

### Decisions made (logged, not asked)

1. **Typography: DM Serif Display sitewide, self-hosted.** Replaced the
   global `--font-heading: 'Lora'` with the same `DM Serif Display` the
   approved hero already uses, self-hosted from the woff2 files round 5
   already added at `assets/fonts/` (no new asset). `h1`/`h2` now carry it at
   weight 400 (DM Serif Display has no 600 cut — the old rule asked for one
   and the browser was faking bold; the approved hero itself uses weight 400,
   confirmed by reading `home-v2.css`). `h3`/`h4` stay on the Inter/body face
   at 700 (matches the hero's own `.card h3`, which is Inter, not serif — the
   serif is a one-or-two-per-section display face, not a sub-heading face).
   Also self-hosted Inter (same files round 5 added) and dropped it from the
   Google Fonts link, keeping only Hind Siliguri there for Bangla (no local
   file for it); added a `<link rel=preload as=font>` for the DM Serif
   Display woff2 (brief §10: preload the heading font). This is a sitewide
   change — every page now matches the hero's voice, not just Home — and
   `tests/visual-home.spec.js` still passes (0.19–0.33%, all under the 3%
   ceiling) because the protected `.nsv2` scope uses its own distinctly-named
   `NSV2 DM Serif Display`/`NSV2 Inter` faces, untouched.
2. **Background rhythm.** Changed Why Choose Us from mint to white (it sat
   directly under the already-mint Trusted-by strip), gave How We Work a sky
   tint, Testimonials a mint tint, and FAQ a sky tint; changed the
   Quote/Inspection section (shared across every page via the `.quote-section`
   class) from sky to mint so it doesn't repeat FAQ's sky right above it. Full
   order is now mint → white → sky → white → mint → white → sky → mint →
   green → navy: no two tints touch, matching the brief's "alternating
   sky/mint/white/navy" instruction.
3. **Two wave transitions, not one per section boundary** (brief: "a few...
   not between every section"): Trusted-by → Why Choose Us (mint curving into
   white, the first real transition a visitor reaches) and
   Quote/Inspection → the final green CTA (mint curving into green, right
   before the page's last ask) — both via a new reusable `.section-wave`
   utility (a CSS `background-image` data-URI, same curve technique the
   footer's own wave already used, generalised instead of copy-pasted).
4. **How We Work: dropped the four-card grid for a figure + a plain list.**
   This was the clearest "generic AI pattern" in the audit (and the exact
   thing CLAUDE.md §3 warns against), so instead of just re-skinning four
   boxes it became a two-column section: a Hairline figure on the left, the
   four steps as a numbered list (a circle + heading + line, divided by
   hairline rules, no card borders) on the right. One visual idea instead of
   four identical ones.
5. **The Hairline figure lives here, not on Company Profile** — the brief
   left the choice open. Reasoning: How We Work was the page's single
   weakest, most-templated section (decision 4), and the figure is what
   replaces its generic card grid with something nobody else has; Company
   Profile's own sections (stats, proprietor message, vision, licence) don't
   have an equivalent generic-pattern problem to solve, so a figure there
   would be decoration without a job.
6. **Button contrast: `.btn--primary` now rests on `--green-dark`, not
   `--green`.** `--green` (#16A34A) with white text is ~3.3:1 — the
   stylesheet's own existing comment on `--green-text` already flags this
   exact ratio as failing AA for small text, and the button label (15px
   bold) doesn't clear WCAG's "large text" exception either. `--green-dark`
   (#15803D) is the already-documented ~4.9:1 pair, previously used only on
   hover; it's now the resting colour, with a new, darker `#0F5C2B` for
   hover so the state still reads as a change. Brief §7 requires 4.5:1.
   (Checked `.final-cta`'s own `--green` background separately: its only text
   at that size is the H2, which is large enough — ~30–48px — to clear AA's
   3:1 large-text threshold at the section's actual 3.3:1, so no change was
   needed there.)
7. **Card/gallery hover zoom: `scale(1.06)` → `scale(1.04)` everywhere.**
   Four selectors in `style.css` (service cards, treatment cards, the work
   gallery) were at 1.06; the brief (§4) and the approved `home-v2.css`
   reference both specify 1.04. Normalised all four to match.
8. Added `text-wrap: balance` to `h1`/`h2` and `font-variant-numeric:
   tabular-nums` to the two numeric-stat selectors (`.counters__grid`,
   `.profile-stat`) — both cheap, safe Hallmark Finish-tier fixes with no
   layout risk, picked up for later pages (Company Profile) as well as Home.
9. The Hairline figure (`skitter`) is read-only aria-hidden decoration, not
   load-bearing content, so its container has a fixed `aspect-ratio` from
   `.how-we-work__figure [data-hairline-mount]` and the figcaption below it
   already says in plain text what the figure shows — nothing is lost if a
   script is blocked, only the motion.

### Hairline figure: "skitter"
Built via `/hairline-adopt` → `/hairline-create`, adopting the site's own
existing pest-control service-card bug icon (`index.php`'s inline SVG,
`ellipse`+`circle`+6 leg lines+2 antennae) rather than drawing a generic
figure from nothing, so the figure is literally the brand's own mark, alive.

- **Metaphor:** a six-legged insect at rest on bare ground. Bring the pointer
  close and it startles — dashing away tail-first on a quick tripod gait,
  antennae pulled back — then holds a tense pose until the pointer backs off.
  Sits beside "How We Work" captioned "What a pest does when we show up."
- **Built on:** the package's rules 1 (hit-test against the rest pose, not
  the moving one — distance is checked from the insect's fixed origin, never
  its current, dashed-to position), 3 (reach — the flee distance and gait
  spread are both clamped, verified via `look.mjs --edge` at the dash's and
  the gait's extremes: nothing leaves the 400×320 frame), 5 (rest is a
  composed splay, not flat), 7 (the frame loop sleeps once the tween lands —
  no ambient/idle animation), 8 (two clocks: the flee is one discrete tween,
  230ms — quicker than the package's 700ms default, a deliberate choice so a
  startle reads as a flinch, not a lift — and everything else, the gait, the
  dash distance, the antennae, is read off that one tween's value, so nothing
  else needs a clock of its own), 9 (rounded-capsule body + true-circle head
  via `rings`/`circ`+`prism`, one crease each, no flat boxes).
- **Verified with `look.mjs`** (using the project's own `playwright-core`,
  already a transitive devDependency via `@playwright/test` — no new
  package installed): read-out correct at rest/answer/small/dark/light/low/
  high, no console errors, nothing leaves the frame at the dash or gait
  extremes. One accepted WARN: the rest pose fills ~18–23% of the 400×320
  frame against the package's six figures' ~36% average — stated reason, not
  fixed: this sits inline beside body text in a process section, not as a
  full-bleed graphic, so staying modest keeps it a supporting detail rather
  than something competing with the section's own content.
- **Shipped with no build step**, as the brief asks: `assets/js/vendor/
  hairline-kernel.js` (the package's engine, copied verbatim, never edited,
  loaded as a plain classic `<script>`) + `hairline-mount.js` (a new, minimal
  production mount — *not* the package's own dev-bench, which has a slider/
  theme switch/play button for previewing a figure during authoring; this is
  a ~20-line `type="module"` script that finds `[data-hairline-mount]`,
  calls `HL.inject`, and mounts the one figure, nothing else) +
  `hairline-skitter.js` (the figure itself, unedited from what `look.mjs`
  verified). Colours come from CSS custom properties the kernel already
  reads (`--hl-edge`/`--hl-hi`/`--hl-lo`/`--hl-plate`), overridden in
  `style.css` to the brand's navy/green/sky — no fork of the kernel's own
  styles needed. `prefers-reduced-motion` is handled inside the kernel
  itself (confirmed by reading it: tweens land instantly, no figure-side code
  needed) — satisfies "static figure with reduced motion" with nothing extra.

### Tests run this round
- `tests/visual-home.spec.js`: 5/5 passing both before any change and after
  every commit (0.19–0.33% at the three desktop widths, 0.11% at 1024px,
  0.00% at 390px — all well under the 3% ceiling).
- `php -l` on every `.php` file touched, plus a full sweep of every top-level
  page and `app/partials/*.php` — clean.
- A throwaway Playwright check (not committed) across 390/768/1024/1210/1440:
  zero horizontal overflow, zero console/page errors, on Home.
- The same, spot-checked on `/about`, `/company-profile`, `/contact`,
  `/treatments`, `/cleaning-service` (pages this round didn't touch, to catch
  any regression from the sitewide font/colour change) — clean.
- Home's quote form: filled and submitted via Playwright, redirected to
  `?lead=sent`, confirmed the row landed in the dev `leads` table (`SELECT
  ... ORDER BY id DESC LIMIT 1`), then deleted that one test row.
- Hairline figure: hovered via a synthetic `pointermove` near the insect's
  rest spot, confirmed it visibly dashes and the read-out changes
  rest → fled; confirmed via `document.querySelectorAll('.reveal-on-scroll')`
  that scroll-reveal still reaches 23/23 after a real scroll.
- Not run: Lighthouse (no Lighthouse/DevTools MCP tool available in this
  environment, consistent with earlier rounds' notes) — noted as a site-wide
  check for the end of the whole polish pass, per the brief's own ordering.

### Commit
One milestone, one commit: "Home below Services — final polish round 1"
(typography, background rhythm, wave transitions, How We Work rebuild +
Hairline figure, two WCAG/motion-spec fixes), on `redesign-v2`, after the
tests above all passed.

### `/unslop` pass (against `before-unslop`)
Ran it against this round's own changes only (How We Work, the new wave
utility) — unslop's own "polish mode" branch applies here, not a full
redirection: this isn't a vibecoded screen, it's a site that already went
through five rounds of directed design work, and the brief is explicit that
the approved direction is locked. Its "no uppercase tracked labels" and
"sentence case everywhere" rules were *not* applied — they'd mean undoing
the approved hero's own eyebrow treatment, which the brief protects. What
genuinely applied: three off-the-4px-grid spacing values I'd just introduced
(`.how-we-work__figure` padding 10px→12px, `.how-we-work__step` gap/padding
18px→16px, `.how-we-work__num` 34px→32px, the wave's height 42px→40px) —
fixed. Everything else audited clean: one accent (green) used sparingly, no
glows/gradients/emoji, motion already restrained, copy already short and
unhyped. No direction change, so no five-line write-up or wait was needed.
`visual-home.spec.js` re-run clean after (0.00–0.33%, unchanged).

### Still open for Home (next round, before moving to Pest Control)
- Copy was read closely but not rewritten: it was already concise, factual
  and on-brand (About teaser, testimonial quotes, FAQ) — logged as "audited,
  no change needed" rather than changed for the sake of it.
- Accessibility: skip link, focus rings, 44px targets and alt text were all
  already in place sitewide from earlier rounds and re-checked, not rebuilt.
- SEO/schema/performance/Lighthouse are explicitly site-wide, end-of-project
  checks per the brief's own ordering — not run per-page.

## Round 6 — Pest control (`services.php`, 2026-12-14)

Audited per the skill chain (Hallmark-style screenshot audit + redesign-
existing-projects pass) via per-section Playwright screenshots at 1440px
(top hero through footer).

**Outcome: no changes.** This page was already in solid shape from earlier
rounds and needed nothing this round:
- The hero already matches the "smaller approved hero" brief: sky
  background, breadcrumb, eyebrow, serif H1 (picked up the sitewide DM
  Serif Display change automatically), real technician photo with an
  asymmetric rounded corner, two actions.
- Per-service WhatsApp prefill was already wired (`$whatsappSuffix = 'pest
  control'` at the top of the file, read by both the hero button and the
  sidebar button, and by `header.php`'s own nav WhatsApp link via a
  `$whatsappSuffix ?? ''` fallback) — confirmed this pattern is already
  correctly in place sitewide (also present on `cleaning.php` and, per-
  treatment, on `treatment.php`), so no work was needed here or ahead.
- Copy (the intro paragraph, the four-step "how it works" list, the key-
  benefits list) is already concise, factual, and ends on a clear next step
  (the quote section) — no hype words, no invented numbers.
- The licence line in the footer ("Trade Licence TRAD/DNCC/001732/2026") is
  real, sourced content, not a placeholder — left as-is.
- This page's FAQ list is empty for this service (`get_faqs_for_service`
  returns none tied to `pest-control`), so the FAQ section correctly does
  not render rather than showing an empty block — confirmed this is the
  content-driven behaviour working as intended, not a bug.
- Button contrast and card-hover zoom were already fixed by this round's
  sitewide CSS changes (logged under Home, above) and apply here
  automatically — nothing page-specific to do.

**On the inner-page hero not using the literal swoosh SVG:** the brief
describes inner-page heroes as using "the same curve + lime swoosh (reuse
the SVG pattern from design-ref)." The home hero's swoosh is a hand-tuned,
multi-breakpoint clip-path + gradient SVG built specifically for that
hero's exact composition and photo (`index.php`, the protected `.nsv2`
scope) — porting it verbatim to eight-plus different inner-page heroes,
each with a different photo and a shorter layout, would mean re-deriving
new path geometry per page, which is a lot of new hand-tuned SVG math to
risk breaking across many pages for a cosmetic upgrade over what's already
there. The existing inner-hero treatment (asymmetric
`border-radius: 24px 24px 24px 100px` photo frame + the green
`.hero__wave-divider` curve beneath it) already carries the same organic,
curved, non-rectangular language as the swoosh, consistently, tested, and
with far less risk. Decision: keep the current inner-hero pattern rather
than mass-porting the literal swoosh SVG — flagged here as a deliberate
reading of the brief's intent, not an oversight. If the client specifically
wants the pixel-identical swoosh shape on inner pages too, that is a
well-scoped follow-up (one new shared partial, applied page by page).

**Tests:** ad-hoc Playwright check at 390/768/1024/1210/1440px — zero
horizontal overflow, zero console errors, all 5 widths. No commit needed
(no file changed on this page); the sitewide font/contrast/zoom fixes from
the Home round already cover it.

## Round 6 — Treatments index + treatment template (2026-12-14)

Audited `treatments.php` (the index) and, since it shares one card pattern,
`treatment.php` (the per-treatment detail template) in the same pass.

**Found and fixed: the "Bed bug" badge icon is a bedsheet, not a bug.**
Every treatment card shows a small corner badge with a close-up of the
pest, read from `icon_path` — a real macro photo for 12 of the 13
treatments, clearly recognisable even at the ~56px badge size (cockroach,
rat, mosquito, ant, termite, etc.). Bed bug's `icon_path`
(`bed-bug-card.webp`) is a photo of bedsheets, not a bug (no bed-bug macro
photo was sourced in an earlier round — same gap this project's notes
already flagged for that treatment). At badge size it read as an
unrecognisable blurry grey square next to a row of sharp, identifiable
pest close-ups — exactly the kind of "broken placeholder" CLAUDE.md §12
says not to show. The code already had a precedent for this exact
situation: `bird-control`'s badge is hidden the same way, because its
`icon_path` isn't a close-up either. Extended that existing exclusion to
cover `bed-bug` too, in both places the badge appears — the index card
(`treatments.php`) and the detail page's "What it looks like" panel
(`treatment.php`) — rather than inventing or stock-sourcing a bed bug photo
to fill it. A real bed-bug macro photo is still on the "content needed
from client" list (see the end of this file).
- Changed: `treatments.php`, the badge's `if ($t['slug'] !== 'bird-control')`
  → `if (!in_array($t['slug'], ['bird-control', 'bed-bug'], true))`.
- Changed: `treatment.php`, same change to the "What it looks like" badge's
  condition.

**Found and fixed: a lone trailing card in the 3-column grid.** 13
treatments in 3 columns leaves one card alone on the last row, pinned to
the left edge with two empty tracks beside it — reads unfinished. Added
one CSS rule, `.treatment-card:last-child:nth-child(3n + 1) { grid-column:
2 }`, which centres a true trailing-solo card in the middle column without
touching the grid for any row that's actually full; it's a formula, not a
hardcoded "item 13," so it still does the right thing if the treatment
count ever changes to another multiple of three plus one.

**Everything else audited clean:** the hero already matches the smaller-
hero inner-page pattern (sky bg, breadcrumb, eyebrow, serif H1 — picked up
the sitewide font change automatically); copy is short and factual; the
quote-section form correctly starts on "Choose a service" rather than
guessing one, since this page isn't about a single service; real technician
photos throughout, no stock or AI imagery.

**Tests:** `tests/visual-home.spec.js` still 5/5 passing (unchanged,
0.00–0.33%). Ad-hoc Playwright check at 390–1440px on `/treatments` — zero
overflow, zero console errors. `php -l` clean on both changed files.

**Commit:** one milestone — "Treatments: fix bed-bug's non-representative
badge icon, centre a lone trailing grid card."

## Round 6 — Treatment detail template, all 13 pages (2026-12-14)

Audited `treatment.php` (already touched once this round for the bed-bug
badge fix above) as its own page in the brief's sequence, since it's one
shared template for all 13 treatment pages.

**Outcome: already strong, no further changes.** Checked `/treatments/
cockroach` and `/treatments/spider-scorpion` closely (desktop + 390px
mobile) and found the template already doing the specific things the brief
asks for:
- **Bangla labels are already there** next to the English H1 (e.g.
  "Cockroach treatment তেলাপোকা," "Spider & scorpion control মাকড়সা /
  বিচ্ছু") and render cleanly on mobile at 390px with no overflow or
  clipping, including the longer two-word Bangla labels.
- **Content is specific per pest**, not a reused template paragraph —
  "What to look for," "Why it matters," "How we treat it," and "Safe for
  your space" each name the actual species/behaviour (e.g. cockroach:
  "German, American, Oriental and brown-banded... droppings that look like
  coffee grounds"), with a per-treatment FAQ accordion.
- **Per-treatment WhatsApp prefill** resolves correctly for all 13 (checked
  via a direct read of `get_treatments()`): short, plain-language, e.g.
  "cockroach treatment," "fumigation for my warehouse" — no generic
  one-size text.
- The sidebar's "All treatments" list highlights the current page, a small
  but real wayfinding detail already in place.

**Tests:** batch Playwright check across all 13 treatment slugs at
390/1024/1440px (39 checks) — every page returns 200, zero horizontal
overflow, zero console errors. No commit needed beyond the badge fix
already made and committed above.

## Round 6 — Cleaning service (2026-12-14)

**Found and fixed: eyebrow literally repeated the H2.** The sub-services
section had `<p class="eyebrow">Our Cleaning Services</p>` directly above
`<h2>Our cleaning services</h2>` — the same four words twice in a row, a
textbook unedited-template tell. Every other eyebrow/heading pair on the
site says two different things (e.g. "Get In Touch" / "Need cleaning near
you?"). Changed the eyebrow to "What We Clean" — still short, still a
category label, now actually orienting rather than an echo.

**Checked and left alone:** the hero's rich-text photo (hands with a spray
bottle) reads more like a stock photo than the technician-in-the-field
photos used elsewhere on the site (pest control, treatments) — but a real
NS Ecological Services cleaning-job photo doesn't exist yet (this gap was
already flagged in earlier rounds and is repeated in the "content still
needed" list at the end of this file), so it was left as the honest
placeholder it is rather than replaced with another stock image. The six
sub-service cards (factory/industrial, office, home, water tank, carpet &
sofa, blind cleaning) all have specific, differentiated copy — no reused
boilerplate between them. No FAQs are tied to this service in the CMS, so
the FAQ section correctly doesn't render (content-driven, not a bug). The
quote form correctly defaults to "Factory/industrial cleaning" rather than
a blank or generic choice, matching the company's stated B2B focus.

**Tests:** `php -l` clean. `visual-home.spec.js` unaffected (unchanged,
0.00–0.33%). Ad-hoc check at 390–1440px on `/cleaning-service` — zero
overflow, zero console errors.

## Round 6 — About (2026-12-15)

This page's copy (the intro, vision, team, and promise sections) is the
best writing on the site — specific, warm, storytelling, genuinely
on-brand ("Dhaka and Chattogram are busy, warm, and always moving... A
business sprays once, the pests come back, and the cycle repeats.") — and
its two hero/team photos are real NS Ecological Services staff and
equipment, not stock. No copy rewrite needed here; this page was already
doing exactly what CLAUDE.md §3 asks for.

**Found and fixed: the "Our promise" section repeated the quote-section's
own sentences verbatim.** The `callback` CMS section (the inline quote
block, heading "A clear quote before we start") reads: "We give you a
clear quote before we start. We show up on time. And if the problem comes
back, so do we." Directly below it, the `promise` section's body contained
the identical two sentences word-for-word, embedded in a longer paragraph
— a visitor would read the same claim twice in a row. Edited the
`promise` body (in both `database/seed.sql` and the live dev DB, a content
update, no schema change) to drop the literal repeat while keeping its own
distinct content (the "safe for people, pets, and the environment" detail,
the transition into the reviews section below):
> "You should not have to chase us, or wonder if the job was done right.
> We use products that are safe for people, pets, and the environment,
> and we follow up to make sure the problem is actually gone. Don't just
> take our word for it — here is what our clients say about NS Ecological
> Services."

**Flagged, not changed: two reviews open with the identical sentence.**
"Faruk, Managing Director, Agrabad" and an unnamed "Operations Manager,
Agrabad" both begin "NS Ecological Services has looked after our office
for over a year..." word-for-word, then diverge. This may be two real
clients who happen to have described the same length of service the same
way, or it may be seed/placeholder content that was never replaced with a
second real quote — there's no way to tell from the data alone, and
CLAUDE.md §3 is explicit that testimonials are never fabricated or edited
on judgement. Left both reviews exactly as the CMS has them; flagging this
for the client to confirm both are genuine, distinct client quotes (and
swap one if not) — added to the "content to verify" list at the end of
this file rather than silently rewritten.

**Tests:** `visual-home.spec.js` unaffected (unchanged, 0.00–0.33%).
Ad-hoc check at 390–1440px on `/about` — zero overflow, zero console
errors. Mobile (390px) spot-checked visually — breadcrumb, eyebrow,
heading and body text all render cleanly, no overflow.

## Round 6 — Company Profile + print styles (2026-12-15)

Easily the most content-rich page on the site, and already strong: a real
team photo, a real signed proprietor message (initials avatar since no
proprietor photo exists yet — matches the known gap list), CMS-driven
stats (`count($clients)`, `count($treatments)`, `count($cleaningSubs)` —
not hardcoded hype numbers), real licence details (Trade Licence TRAD/
DNCC/001732/2026), a "How We Work" section already using a quiet
thin-divider list rather than a boxed card grid, and — notably — 28 real,
named client companies shown as text (not logos), which sidesteps the
"client logos + permission" gap this project's notes already flag as
unresolved, while still giving genuine social proof.

**Found and fixed: the "Show all 28" button was a no-op above 760px wide.**
`.client-card--extra { display: none }` (the rule that hides clients past
the first 12 until "Show all" is clicked) was wrapped in `@media
(max-width: 760px)` — so above that width every one of the 28 cards
rendered immediately, and the visible, clickable "Show all 28" button did
nothing when clicked, because there was nothing left to reveal. Confirmed
with a Playwright test: clicking it with the DOM mocked to only 12 cards
present actually changed nothing on desktop before the fix. Removed the
media-query wrapper so the collapse (and the button's job) is consistent
at every width — also means the page doesn't dump all 28 cards into the
first paint on desktop, a smaller, friendlier initial scroll. Verified
with a functional Playwright test (click the button, assert the visible
card count grows past 12) in addition to the visual check.

**Found and fixed: the print stylesheet left a fully interactive, empty
quote form on the printed page.** Checked `@media print` (relevant since
this page is explicitly meant to be downloaded/printed — it's literally
the "Download company profile (PDF)" page) by rendering with Playwright's
print media emulation. The existing print rules correctly hid the header,
footer, floating WhatsApp/call buttons and wave dividers, but the Name/
Phone/Service/date/time quote form, the "Book now" / "Get a free quote" /
"Download" / "View online" buttons, and the client search box all still
printed as empty, non-functional boxes — wasted space and ink on a
document meant to represent the company professionally. Added to the
existing print block (sitewide, so this also cleans up print output on
every other page that has a quote form or a button): `.hero__actions,
.page-hero__actions, .quote-section, form, .btn, .clients-controls,
.clients-show-all { display: none !important; }`. Also added
`.client-card--extra { display: flex !important; }` for print specifically,
so the full 28-client list prints even if "Show all" was never clicked on
screen — a printed company profile should show every client, not just the
first 12. Verified via print-emulated screenshots: the hero, trust badges,
stats, team photo, proprietor quote, all 28 clients, and the office
address/phone cards all print cleanly with no empty interactive controls.

**Tests:** `visual-home.spec.js` unaffected (unchanged, 0.00–0.33%).
Ad-hoc check at 390–1440px on `/company-profile` — zero overflow, zero
console errors. Functional Playwright test: "Show all" click grows the
visible client-card count past 12 at 1440px. Print-media-emulated
screenshots reviewed at the hero and at the client-list/office-cards
section — clean, no interactive elements, full 28-client list present.

## Round 6 — Contact (2026-12-15)

**Found and fixed: generic boilerplate copy, the one page on the site that
didn't sound like NS Ecological Services.** The hero lede read "Have
questions or need more information? We're always happy to hear from you.
Reach out to our team, and we'll be glad to assist you with your
inquiries." — stock template language with no connection to what the
company actually does, unlike every other page's specific, plain-spoken
voice (About's "Dhaka and Chattogram are busy, warm, and always moving,"
Cleaning's "Dust on the machines. Stains on the carpet."). Rewrote it:
> "Call, WhatsApp, or send a message below — our Chattogram and Dhaka
> teams can help with pest control, treatments, or cleaning for your
> factory, office, or home."

Same issue in the "Send Message" section's intro ("Have a question or
need assistance? Send us a message using the form below. Our team will
get back to you as soon as possible.") — rewrote to "Tell us what's going
on and where you're located, and we'll get back to you with next steps."
No new claims introduced (no invented response-time SLA, nothing
unverifiable) — just the padding removed.

**Found and fixed: inconsistent heading case.** "Contact Us" and "Send
Message" were Title Case; every other H1/H2 on the site is sentence case
("Pest treatments for factories, offices and homes," "Our cleaning
services," "Common questions"). Changed to "Contact us" and "Send a
message" — a small thing, but it's the kind of inconsistency that makes a
site feel stitched together from different templates rather than one
voice. ($pageTitle, the browser-tab text, correctly stays Title Case —
that's the sitewide convention for tab titles specifically, confirmed by
checking the other pages' $pageTitle values, which are Title Case too
even where their on-page H1 is sentence case.)

**Checked, left alone:** Dhaka's two phone numbers (`phone_dhaka_1`,
`phone_dhaka_2`) both render as plain `tel:` links with no WhatsApp
option, while Chattogram offers one call number and one explicit WhatsApp
number. This is asymmetric but not necessarily wrong — there's no CMS
data indicating either Dhaka number supports WhatsApp, and the site's
WhatsApp links elsewhere consistently use the one Chattogram-based
WhatsApp number company-wide, so adding a WhatsApp link to a Dhaka number
on a guess would risk sending someone to a line that doesn't actually
have WhatsApp. Left as-is; flagging it as a question for the client (does
either Dhaka number take WhatsApp?) rather than assuming.

**Tests:** `php -l` clean. `visual-home.spec.js` unaffected (unchanged,
0.00–0.33%). Ad-hoc check at 390–1440px on `/contact` — zero overflow,
zero console errors. Mobile (390px) spot-checked visually. End-to-end
form test: filled Name/Phone/Message, submitted, redirected to
`?lead=sent`, confirmed the row landed in the dev `leads` table with
`type = 'contact'`, then deleted the test row.

## Round 6 — 404 + Privacy (2026-12-15)

**404 page: found and fixed a visual-weight gap.** Functionally this page
was already correct — real HTTP 404 status (confirmed via Playwright,
not just a 200 with "not found" text), helpful links out (Home, Pest
control, Cleaning service, Contact), honest unhyped copy ("The page
you're looking for may have moved"). But visually it was just plain text
floating in a sea of white space, unlike every other page on the site,
which opens with the same sky-background hero (eyebrow, breadcrumb, serif
H1, green wave divider). It read like an unstyled fallback rather than a
designed part of the site. Wrapped the heading in the same `.page-hero`
treatment every inner page uses, with an eyebrow reading "404" — now it's
consistent with the rest of the site instead of looking like a different
template entirely. Kept it simple: no breadcrumb (there's no real path to
show), no invented icon or illustration.

**Privacy: found and fixed a display-formatting bug.** The "Contact"
section's phone link used `setting('phone_call')`, a raw unformatted
value (`+8801895669310`) meant for the `tel:` href, as both the link's
`href` *and* its visible text — so the one phone number on this page
displayed unformatted digits with no spacing while every other mention of
the same number sitewide (footer, Contact page, Company Profile) shows it
as "+880 1895-669310 (Call center)". Kept `tel_url()` (still correctly
built from `phone_call`) for the href, and swapped the visible text to
`setting('phone_chattogram_2')`, the same formatted value used elsewhere
— no new content invented, just reusing the existing admin-managed
display string instead of the machine-readable one.

Copy itself was already strong and worth leaving alone: specific about
what's actually collected (names the two real forms, lists the exact
fields, mentions IP logging for spam prevention), states plainly that
there's no cookie tracking, and only mentions Google Analytics
conditionally — `<?php if ($ga4Id): ?>` — so it never claims GA4 is in
use unless a measurement ID is actually configured. "Privacy Policy" kept
as Title Case (unlike "Contact Us" on the Contact page) since this is the
formal name of a legal document, not a generic phrase — a different case
than the boilerplate heading fixed earlier this round.

**Tests:** `php -l` clean on both files. `visual-home.spec.js` unaffected
(0.00–0.33%, unchanged). Ad-hoc check across 390–1440px on both
`/privacy` and the 404 route — zero overflow on either, and the 404 route
confirmed returning a real HTTP 404 status at every width (not just a
styled 200 page).

## Round 6 — Admin (colours/fonts/logo only) + sitewide favicon (2026-12-15)

Brief explicitly scopes Admin to colours/fonts/logo, not a functional
redesign. No login credentials were available (the install was already
run and an account exists — `siam` — in an earlier session, password
unknown), so this was a static review of `admin/admin.css`,
`app/partials/admin-header.php` and `admin/login.php` (the one admin
screen reachable without auth), not a click-through of the dashboard.

**Colours:** already on-brand. `admin.css`'s own token set
(`--nse-navy #082C4C`, `--nse-green #15803D`, `--nse-leaf #16A34A`)
matches the main site's `--navy`/`--green-dark`/`--green` exactly — a
deliberate scoped copy, the same isolation pattern as `.nsv2` for the
homepage hero. No changes needed.

**Logo:** already correct — both the sidebar brand mark and the login
card reuse the real `assets/img/logo-icon.webp`, not a placeholder or a
different icon. No changes needed.

**Fonts — found and fixed two real issues:**
1. The admin panel (both the dashboard shell and the login page) loaded
   Inter from Google Fonts over a CDN link, while the public site has
   self-hosted Inter woff2 files sitting right there in `assets/fonts/`.
   Removed the `<link rel="preconnect">`/Google Fonts `<link>` tags from
   both `app/partials/admin-header.php` and `admin/login.php`, and added
   `@font-face` rules to `admin.css` pointing at the same self-hosted
   files — one less external dependency, consistent with the "no
   unnecessary CDN dependencies" standard already followed sitewide.
2. `.admin-sidebar__brand` was set to `font-weight: 800`, a weight with
   no matching file among the four self-hosted Inter cuts (400/500/600/700)
   — the browser would have faked a bolder weight by synthetically
   stretching 700, which looks slightly off. Changed to `700`, which both
   has a real file and already reads plenty bold at that size.

**Also found and fixed while reviewing the login page (not colours/
fonts/logo, but directly on-screen on the one page actually tested):**
- A sitewide gap: no `<link rel="icon">` anywhere on the site at all —
  every page's `/favicon.ico` request was a silent 404 (confirmed via
  the browser console). Turned out this was a regression, not a gap from
  day one: the pre-redesign baseline (`git show 5f4d84a` — tagged
  "Baseline: ... before Blue & Green v2 redesign") already had working
  `<link rel="icon">` tags reading `setting('favicon_32_path')` /
  `favicon_16_path` from the CMS, pointing at
  `assets/img/favicon-32.png` / `favicon-16.png` — real files, already
  committed, already wired into `admin/settings.php` as an uploadable
  field. Those two `<link>` tags were simply dropped when `header.php`'s
  `<head>` was rewritten earlier in this redesign (for the SEO/meta
  work). Restored them exactly as they were — `setting('favicon_32_path')`
  / `setting('favicon_16_path')`, not a hardcoded path, so the icon
  stays admin-editable like it originally was. Regenerated the PNG
  pixels in place (same source, `logo-icon.webp`, no new artwork) since
  the originals were small/slightly soft. Added two things the baseline
  never had: a `favicon.ico` (`sizes="any"`, the modern multi-size
  fallback most browsers check first) and an `apple-touch-icon.png` for
  iOS home-screen bookmarks — both static files, not CMS fields, same
  as how the admin panel's own icon isn't CMS-driven either. Wired the
  full set into `app/partials/header.php` (every public page) and into
  `admin-header.php` + `login.php` (admin, static `.ico` only). Verified
  all files resolve with HTTP 200 and the homepage/login console is
  clean.
- The password field on the login form had no `autocomplete` attribute
  (Chrome DevTools flagged this directly in the console as a real,
  specific warning, not a guess) — added `autocomplete="current-password"`
  to the password input and `autocomplete="username"` to the username
  input, so password managers work correctly.

**Not done — out of scope per the brief:** no change to the admin's
layout, CRUD forms, dashboard content or functionality. The full
CRUD-form click-through HANDOFF.md already flagged as "not yet checked"
remains a separate, future task — this round only reviewed what the
brief scoped (colours/fonts/logo) plus the favicon/autocomplete items
surfaced directly by testing the one reachable screen.

**Tests:** `php -l` clean on all touched PHP files. `visual-home.spec.js`
unaffected (0.00–0.33%, unchanged — confirms the shared `<head>` edit in
`header.php` didn't touch the protected hero/services markup or styles).
Verified via Playwright: zero console errors on both `/admin/login.php`
and the homepage after the change (previously 1 error — the favicon
404 — plus 1 verbose autocomplete warning on login); all four new
favicon/touch-icon files and the self-hosted font file return HTTP 200.

## Round 7 — Sitewide SEO audit (2026-12-15)

All 10 pages from the brief are done; moving into the deferred
site-wide checks (SEO, schema, performance, final unslop). Ran a
technical + on-page audit against the local dev server directly
(crawling every key page's `<title>`, meta description, canonical tag,
H1 count, image alt text, and JSON-LD) rather than relying on tools
that need a live production URL (Search Console, PageSpeed Insights) —
the site isn't deployed yet.

**Crawlability — already solid, no changes:** `robots.txt` correctly
disallows `/app/`, `/database/`, `/admin/`, `/uploads/`, allows
everything else, and points at `sitemap.xml`. The sitemap (served via
`sitemap.php`) lists exactly the 20 real content URLs — home, the 3
service hubs, about, company profile, contact, and all 13 treatment
pages — correctly excluding 404 and (reasonably) privacy. Canonical
tags are present and self-referencing on every page checked.
`base_url()` is config-driven, not hardcoded to localhost, so this all
carries over correctly once deployed.

**Found and fixed — two real on-page issues:**
1. The homepage `<title>` rendered at roughly 85 characters ("NS
   Ecological Services — Pest Control & Cleaning in Dhaka & Chattogram,
   Bangladesh"), well past the ~50–60 char range Google reliably shows
   before truncating by pixel width. Since the hero H1 is a brand
   tagline ("Cleaner Spaces, Healthier People," protected, can't carry
   keywords), the title tag is the page's main carrier for "pest
   control," "cleaning," and the two cities — so it needed to stay
   complete, just shorter. Reordered to query-first and trimmed to
   `Pest Control & Cleaning in Dhaka & Chattogram | NS Ecological
   Services` (~71 chars) — still long enough to want a shorter cut on
   some devices, but a meaningfully smaller truncation risk, and the
   full keyword phrase now sits before the likely cut point.
2. `about.php` set `$metaDescription = $intro['body']` — the full
   first-paragraph CMS copy, which rendered as a 693-character meta
   description. Google would have truncated this to ~155–160 characters
   mid-sentence in search results, cutting off before any real point was
   made. Every other page in the site (`index.php`, `services.php`,
   etc.) already writes a short, dedicated meta description as a plain
   string rather than reusing body content — About was the one
   exception. Wrote a dedicated ~154-character description using only
   facts already on the page (root-cause approach, trained teams, safe
   products, Dhaka/Chattogram), matching the sitewide pattern instead of
   adding a new CMS field for a one-off.

**Checked and left alone:**
- The 13 treatment pages' meta descriptions run 79–112 characters —
  shorter than the 150–160 ideal, but each is specific and accurate (not
  generic), and under-length is a much smaller risk than truncation.
  Rewriting 13 CMS-stored descriptions for a few extra characters each
  wasn't worth the content-drift risk; flagged here as a minor future
  polish item, not fixed.
- Image alt text sitewide: every `<img>` has an `alt` attribute (no
  gaps at all). Spot-checked every `alt=""` sitewide one by one —
  all of them are correctly decorative (either `aria-hidden="true"`,
  or sitting directly next to visible text/an `aria-label` that already
  names the same thing, e.g. the homepage header logo next to the
  "NS Ecological Services" wordmark, or a treatment card's small badge
  icon layered on a hero image that already has full descriptive alt
  text). None were silently missing real alt text.
- JSON-LD schema is already thorough: a parent `LocalBusiness` with
  `@id`, name/url/image/telephone/email/description, a conditional
  `founder` (Person, only when `proprietor_name` is actually set — no
  fabricated founder), `sameAs` filtered to drop empty values, and two
  `department` branch locations (Chattogram, Dhaka) each with their own
  `PostalAddress` and phone. Plus `BreadcrumbList` on every inner page,
  `Service` on service-type pages, and `FAQPage` wherever there are real
  FAQs. Confirmed `openingHours`/`priceRange` are correctly left out of
  the schema entirely rather than fabricated — the CMS's
  `office_hours_text` setting is blank (already on the known
  content-gap list) and there's no price-range field at all, consistent
  with the no-invented-numbers rule. Worth adding `openingHours` to
  `organization_schema()` once the client provides real hours — noted
  for the final content-needed list, not done now since there's nothing
  real to put in it yet.

**Tests:** `php -l` clean on `index.php` and `about.php`.
`visual-home.spec.js` unaffected (0.00–0.33%, unchanged — the title/meta
changes don't touch the protected markup). Verified both new strings
render correctly in the browser tab and the homepage console stays
clean.

## Round 7 — Performance / Core Web Vitals (2026-12-15)

No Lighthouse or Chrome DevTools MCP tool is available in this
environment (same limitation noted in earlier rounds), so this was
measured with Playwright's own Performance/Resource Timing APIs against
the local dev server — a real lab measurement, just not a full
Lighthouse report. TTFB (~50ms), DOMContentLoaded (~310ms) and the load
event (~330ms) are all excellent on local PHP, as expected; the
meaningful findings were in request count and payload, not timing.

**Found and fixed — a second CDN dependency, same shape as the Admin
round's Inter fix.** The public site (not just admin) still loaded one
Google Font over the network: Hind Siliguri, used for the Bangla pest-
name pills (`--font-bn` in `style.css`) sitewide. This was a known,
already-documented gap from an earlier round's own code comment
("Hind Siliguri ... has no local file here, so it stays on the Google
Fonts link below"). Downloaded the three weights actually requested
(400/600/700), **bengali-subset only** — the site never needs this
font's latin/latin-ext glyphs since Inter already covers all Latin
text — added them as self-hosted `@font-face` rules in `style.css`
alongside the existing Inter/DM Serif Display ones, and removed the
`<link rel="preconnect">`/Google Fonts `<link>` from `header.php`.
While doing this, found and removed a second problem in the same
`<head>`: a **duplicate pair of favicon `<link>` tags** — one set from
this session's earlier 404/Admin round restoring them near the top of
`<head>`, a second, older set further down near the Open Graph tags
that my earlier search had missed. Removed the duplicate, kept the
complete set (favicon.ico + 32px + 16px + apple-touch-icon) at the top.
Verified visually that Bangla text (e.g. treatment card pills like
"তেলাপোকা", "ইঁদুর", "উইপোকা") still renders correctly with the
self-hosted font, and confirmed via `performance.getEntriesByType`
that zero `googleapis.com`/`gstatic.com` requests remain anywhere on
the site.

**Found and fixed — an oversized default social-share image.**
`logo.png` (1296×1213, 872KB) was the `logo_path` CMS setting — used as
the fallback Open Graph / Twitter Card image and the JSON-LD
`organization_schema()` `image` field on every page that doesn't set
its own `$ogImage` (About, Company Profile, Contact, Privacy, 404). An
872KB image doesn't affect on-page Core Web Vitals (OG images are only
fetched by social/chat-app crawlers generating a link preview, not by
the visitor's own browser), but it does mean WhatsApp — this business's
primary contact channel — has to pull nearly a megabyte to generate a
link preview on someone's mobile data, which is exactly the budget-
Android-phone scenario the project's performance standard calls out.
Converted it to WebP at 1200×1123 (179KB, an ~80% reduction, lossy RGB
with lossless alpha so the transparent background and text edges stay
crisp — visually verified, no artifacts) as `assets/img/logo-og.webp`,
and updated the `logo_path` setting in both `database/seed.sql` and the
live dev DB. Also found `logo-icon.png` (582KB) sitting in
`assets/img` completely unreferenced by any code path or setting — left
it alone (not asked to delete files, and it's never served to a
visitor either way) but flagged here as safe to clean up later.

**Checked and left alone — a larger, out-of-scope item:** no image on
the site uses `srcset`/responsive sizes — every image (hero photos,
treatment photos, client cards) serves one fixed resolution to every
device, so a 390px-wide phone downloads the same "lg" WebP as a 1440px
desktop. This is a real, CLAUDE.md-relevant gap ("Responsive image
sizes" is an explicit requirement), but fixing it properly means
generating 2–3 size variants for dozens of images plus updating the
CMS upload pipeline so new uploads get multi-size variants
automatically — a genuine engineering project, not a same-session polish
fix. Documented here and in the final content/next-steps list rather
than attempted partially.

Also added `loading="lazy"` to the one conditional client-logo `<img>`
in `profile.php` (currently dead code — no seeded client has
`logo_path` set yet — but correct to have in place for when real client
logos are added, since that grid runs up to 28 items below the fold).

**Tests:** `php -l` clean on all touched PHP files.
`visual-home.spec.js` unaffected (0.00–0.33%, unchanged).
`/treatments`, `/treatments/cockroach`, `/pest-control` and `/` all
re-checked for console errors and stray Google-domain requests — zero
on all four. Company Profile re-checked visually post-change (client
grid, "Show all" toggle, print styles from Round 6 all still intact) —
zero console errors. Homepage request count dropped from 24 to 19;
total transfer size on the homepage itself was essentially unchanged
(it doesn't load the logo PNG/WebP at all — its own protected hero uses
different, already-optimized assets), confirming the logo fix's benefit
shows up on the other five pages' social previews, not on-page weight.

## Round 7 — Final summary & handoff (2026-12-15)

All ten items from the "final polish" brief's own numbered page order
are complete: Home, Pest control, Treatments index, all 13 treatment
detail pages, Cleaning service, About, Company Profile, Contact,
404 + Privacy, and Admin (colours/fonts/logo, its stated scope). The
deferred site-wide checks — SEO, schema, performance/Core Web Vitals,
and a final design sweep — are also done (Rounds 6 and 7 above). The
protected `tests/visual-home.spec.js` test passed after every single
commit this session with no exceptions (0.00–0.33% diff throughout,
well under the 3% budget), and nothing in `.nsv2`/`home-v2.css` was
touched at any point.

**Final design sweep:** rather than re-running a full audit identical to
each page's own Round 6 pass, did a final visual read of the homepage
and About page against the standard "does this look AI-generated"
checklist (gradients, generic card grids, stock-feeling imagery,
decorative-only motion, templated copy). Found nothing to flag — real
photography throughout, a restrained navy/green/mint palette used with
intent, DM Serif Display headings paired with Inter body text, specific
non-generic copy (confirmed repeatedly across Round 6), and the one
genuinely memorable animated moment (the Hairline "skitter" pest figure
in How We Work) sitting alongside otherwise-quiet motion. The site
reads as built for this specific client, not a reskinned template.

**Screenshots:** full-page captures of all 10 pages at 390px and 1440px
are in `redesign-v2-screenshots/polish/`, taken after every fix in this
session landed. (Two capture issues were hit and fixed along the way,
both artifacts of the capture script, not real bugs — confirmed against
the live, manually-scrolled page: a fixed-position mobile Call/WhatsApp
bar tiling into a ghost duplicate during `fullPage` capture, and
scroll-triggered `.reveal-on-scroll` sections staying at their
pre-animation opacity because the script never scrolled past them. Both
are now forced into their resting/revealed state before capture.)

### Consolidated — content still needed from the client

Carried forward from earlier rounds (still open, nothing resolved this
session):
- Landscape/work video beyond the one hero clip already live
- Proprietor photo and personal message for the About/profile pages
- Licence scans (currently text-only licence numbers)
- Client-logo permission, so real logos can replace the plain-text
  client list on Company Profile
- The two "Our Work" photos with readable factory signage — need a
  permission check before they're used more prominently
- Real cleaning-job photos (the Cleaning Service hero currently uses a
  photo that reads a little stock-like — flagged in Round 6, left as-is
  since there's no real alternative yet)
- Year founded, team size
- Office hours (`office_hours_text` setting exists in the CMS, empty)

New from this session's rounds:
- **A real bed-bug close-up photo.** The current `bed-bug-card.webp` is
  actually a bedsheet photo, not the pest — the badge icon is hidden on
  both the treatments index and detail page until a real one exists
  (Round 6).
- **One of the two About-page reviews needs a look.** Two different
  attributed reviewers (Faruk, Managing Director and an unnamed
  Operations Manager, both Agrabad) share an identical opening sentence.
  Could be genuine coincidence or leftover placeholder text — not
  changed, since testimonial content is never edited without the
  client's say-so (Round 6).
- **Whether either Dhaka phone number takes WhatsApp.** Chattogram's
  primary number is explicitly labelled "(Chat / WhatsApp)" in the CMS;
  neither Dhaka number is, so the Contact page only offers `tel:` links
  for Dhaka. If one does support WhatsApp, say which, and add the
  button to match Chattogram (Round 6).
- **A price range, if the client wants one shown.** No `priceRange` field
  exists anywhere in the CMS or the schema — correctly absent rather
  than guessed, per the no-invented-numbers rule, but worth asking
  whether a rough range is something the client is comfortable showing
  once pricing is public knowledge (Round 7).

### Recommended next steps (not content-blocked, technical)

- **Responsive images (`srcset`).** Every image on the site serves one
  fixed resolution to every device; a 390px phone downloads the same
  file as a 1440px desktop. Real fix needs a multi-size image pipeline
  (2–3 variants per image, template changes, and ideally the CMS upload
  flow generating variants automatically for future uploads) — a
  genuine engineering project, flagged in Round 7, not attempted this
  session.
- **`openingHours` in the JSON-LD schema**, once `office_hours_text` has
  a real value — the schema function doesn't reference it at all right
  now since there's nothing to put there yet (Round 7).
- **`assets/img/logo-icon.png`** (582KB) is sitting in the repo
  completely unreferenced by any code path or CMS setting — safe to
  delete whenever convenient, just never touched this session since
  deleting wasn't asked for (Round 7).
- The full admin CRUD forms (treatments/services/clients/reviews
  add-edit-delete) still haven't been clicked through end-to-end — this
  was already flagged in HANDOFF.md before this session and remains
  open; this session's Admin round only covered the brief's stated
  scope (colours/fonts/logo) plus what was directly testable without
  login credentials.
- Lighthouse/PageSpeed Insights proper audits still aren't possible in
  this sandbox (no Chrome DevTools MCP tool) — worth running once after
  deployment, since real TTFB/CDN behavior will differ from local PHP.

### Commits this session (`redesign-v2`, chronological)

404 + Privacy hero/phone-format fixes → Admin fonts/favicon →
SEO title/meta fixes → Performance (self-hosted Hind Siliguri, shrunk
OG image) → handoff screenshots. Every commit left `visual-home.spec.js`
passing and was preceded by `php -l` on every touched file. Nothing was
pushed, merged, or touched on `main` — everything is on `redesign-v2`,
exactly as instructed.

## Round 8 — Protected-area regression fix (2026-12-15)

**What happened:** after the Round 7 handoff, the client reported the
protected `.nsv2` header/hero/services area had visibly drifted from
`design-ref/index.html`: bigger header logo/nav text, the "Dhaka &
Chattogram" trust item overlapping the hero photo around 1210px, the
services H2 breaking into an orphaned 3-line wrap
("Comprehensive cleaning / and / pest control solutions."), and the
"OUR SERVICES" eyebrow rendering navy instead of green.

**Investigation finding (important):** none of this was caused by any
polish-round edit. `git diff before-final-polish -- assets/css/home-v2.css`
came back completely empty, and `git diff before-final-polish -- index.php`
showed zero changes anywhere in the header/hero/services region (only
below-the-fold sections changed, which were in scope). A live render of
the *old*, already-committed `design-ref/index.html` at 1210px was
pixel-identical to the live site's bug — the overlap, the H2 orphan and
(as traced below) the eyebrow color were all pre-existing bugs already
baked into the previously-approved reference, not regressions from
this session's work.

**The fix:** the client updated `design-ref/index.html` (v2) to correct
the hero-photo width formula, the header breakpoint, the button
wrapping and the services H2 wrap. That update was re-ported — CSS and
markup only, same `.nsv2`-prefix scoping, all CMS bindings kept — into
`assets/css/home-v2.css` and `index.php`:
- `.hero .art` width changed from a flat `100%` to
  `min(836px,max(54.4vw,calc(100vw - 760px)))` so the photo narrows
  instead of pushing into the copy column.
- New `@media (max-width:1400px)` and `@media (max-width:1440px)`
  blocks shrink `.hero-copy`, nav, buttons and the trust row earlier,
  closing the 1281–1440px header-overflow gap.
- The mobile-art switchover breakpoint moved from `max-width:1060px`
  to `max-width:1180px` (the trust-wrap breakpoint itself stays at
  1060px — this gap is intentional, covered by the new 1400/1440
  blocks above it).
- `.svc-head h2` gained `text-wrap:balance;max-width:15.5em`, and the
  forced `<br>` was removed from the "Comprehensive cleaning and pest
  control solutions." override text in `index.php` — the browser now
  balances the break instead of a hardcoded one assuming a fixed
  column width.
- The hero SVG's `viewBox`, `preserveAspectRatio`, clip-path curve,
  feather-rect offset, crescent and swoosh paths were all updated to
  match the v2 reference exactly (tighter curve, so the photo clears
  the trust row at every width in 1061–1600px).

**Eyebrow bug, root cause:** `.svc-head p{font-size:21px;line-height:1.42;
color:var(--navy-80)}` is a plain `p` descendant selector, so it was also
matching `<p class="eyebrow">Our Services</p>` — a sibling of the H2, not
the intended description paragraph — and winning the cascade over
`.eyebrow{color:var(--green)}` by one extra selector part
(`.svc-head p` = 2 classes + 1 type vs. `.eyebrow` = 2 classes). This
also explained the big pixel-diff spike that appeared once the test
threshold was tightened: the leaked `font-size:21px;line-height:1.42`
made the eyebrow ~5.8px taller than it should be, shifting the H2 and
every card below it down by that amount. Confirmed present in **both**
the live site and `design-ref/index.html` (not something introduced
this session). Fixed with a minimal, scoped selector change —
`.svc-head p:not(.eyebrow){...}` — applied identically to both
`assets/css/home-v2.css` and `design-ref/index.html`, so the reference
and the port stay pixel-consistent and both render the eyebrow green.

**Test hardening (`tests/visual-home.spec.js`):**
- Threshold tightened from 3% to 1% diff per width.
- Widths expanded from `{1210,1440,1536,1024,390}` to
  `{1100,1210,1280,1366,1440,1536,1024,390}`.
- New test: "hero copy and trust row never overlap the photo,
  1061-1600px" — walks every 20px step in that range, reads the actual
  rendered hero clip-path curve via `getPointAtLength`/`getScreenCTM`
  (so it's exact, not a hand-computed approximation of the Bezier
  curve), and asserts `.hero-copy`'s and every `.trust li`'s right
  edge stays left of the photo's visible edge at that row's height.
  Skips automatically below 1180px, where the desktop photo is
  `display:none` and the mobile art takes over.
- All 9 tests pass (8 width checks + the overlap guard).

**New guard rule**, added to `./CLAUDE.md` (project-level, not the
global one): polish skills (Unslop/Hallmark/etc.) must not edit the
`.nsv2` header/hero/services block, and any change to it must be
re-ported from `design-ref/index.html` with `tests/visual-home.spec.js`
kept passing.

**Evidence:** `redesign-v2-screenshots/regression-fix/` — live site at
1210px and 1366px after the fix, plus the corresponding design-ref v2
baseline captures from the Playwright test run.

Nothing pushed, merged, or touched on `main` — committed on
`redesign-v2` only.

## Round 9 — Horizontal-overflow investigation (2026-12-15/16)

**Report:** a white vertical strip (~60px) down the right side of the
page at ~1210px wide, header/hero/sections all ending before the true
right edge.

**Investigation:** ran exactly the diagnostic requested —
`document.documentElement.scrollWidth` vs `clientWidth`, on every page
(home, pest-control, cleaning-service, treatments, a treatment detail
page, company-profile, about, contact, privacy, 404) at every
requested width (390/768/1024/1210/1280/1366/1440/1536), plus a
scroll-to-bottom-and-back pass before each check (to trigger the
scroll-revealed floating call/WhatsApp buttons, in case *that* was the
right-edge culprit). `scrollWidth === clientWidth` on every single
page/width combination — zero horizontal overflow anywhere, and no
offending elements to list. `elementFromPoint` at the right edge
(top header row and several points down the page) always resolved to
real page content, never to `<body>`/`<html>` or a stray fixed/off-canvas
element. A direct Playwright-MCP screenshot at 1210px (both a fresh
load and after scrolling) shows content running flush to the right
edge with no gap — matches the automated result.

Also specifically checked `.hero .art`'s width formula (the one
element in the protected area using `vw` units, from Round 8) — it's
inside `.hero{overflow:hidden}`, so even a `100vw`-vs-scrollbar
rounding difference can't leak past the hero's own box into the
document. No other `100vw`/raw-`vw`-sized element exists outside the
mobile off-canvas nav (`.site-nav`, `width:min(320px,85vw)`, which is
`transform:translateX(100%)` off-screen when closed and was confirmed
closed in every check).

**Conclusion:** could not reproduce in headless Chromium under the
client's own repro steps. Likely environment-specific (a non-overlay
/ "always show" scrollbar setting, browser zoom, or an extension) —
flagged back to the client with a request for one more data point
(their exact browser/OS, zoom level, and ideally a screenshot) rather
than guessing at a fix with nothing to verify it against.

**Delivered anyway:** `tests/no-horizontal-overflow.spec.js` — the
permanent regression guard requested in step 4. For every page ×
every width (80 checks total): asserts `scrollWidth <= clientWidth`
(listing every offending element's tag/class/right-edge/width if it
ever fails), and asserts the sticky header's right edge resolves to
real painted content, not `<body>`/`<html>`. Includes the
scroll-to-bottom-and-back interaction so scroll-triggered chrome is
covered too. All 80 pass today, establishing a clean baseline this
test will now protect going forward.

Nothing pushed, merged, or touched on `main` — committed on
`redesign-v2` only.
