# NS Ecological Services — Admin Guide

A plain-English guide to the admin panel at `/admin/`. No coding knowledge needed for anything
below — if a page asks for something technical (like editing raw JSON), that is flagged.

## Logging in

1. Go to `yoursite.com/admin/`.
2. The very first time, there is no account yet — you'll land on a one-time setup page
   (`/admin/install.php`) to create the first username and password. After that, this setup
   page refuses to run again, so it's safe to leave on the server.
3. After that, go to `/admin/` and log in with that username and password.
4. If you forget your password, ask your developer to reset it directly in the database —
   there is no "forgot password" email flow.
5. A locked-out login (5 wrong attempts) unlocks itself automatically after 15 minutes.

## Where things live

The left-hand menu:

- **Settings** — contact details, phone/WhatsApp numbers, office addresses, the two logos,
  Google Analytics, Google Search Console, licence text, vision/mission, and more.
- **Home** — every text section on the homepage (hero, services, trust row, "how we work",
  the final call-to-action, etc.), editable one section at a time.
- **Treatments** — every pest treatment page (cockroach, termite, etc.), including its own
  SEO fields and FAQs.
- **Services** — the pest control and cleaning pages, plus the smaller cleaning sub-services
  (office cleaning, home cleaning, etc.), including their own SEO fields and FAQs.
- **Clients** — the factory/company names shown in the "Trusted By" strip and on the Company
  Profile page.
- **Reviews** — client testimonials, shown on the homepage and/or the About page.
- **About** — every text section on the About page.
- **SEO** — the Google/search-result title, description and share image for the pages that
  don't have their own row elsewhere (Home, About, Contact, Company Profile, the Treatments
  index, and the Privacy Policy). Pest control, cleaning and individual treatments have their
  own SEO fields on their own edit screens instead (see above).
- **Inbox** — every message sent through the "Request a Free Site Inspection" and "Send a
  message" forms.

Every page you can edit has a **"View on site →"** link near the top, so you can check how a
change actually looks without hunting for the page yourself.

## Editing text

1. Click the relevant tab (Home, About, Treatments, Services…).
2. Click a section to open it (sections are collapsed accordions — click the title to expand).
3. Change the text in the boxes provided.
4. Click **Save**. You'll see a confirmation message at the top ("Saved.").
5. Click "View on site →" to check it.

**"Repeatable items" boxes**: a few sections (e.g. the homepage's "Our Services" cards, the
"How We Work" steps, the FAQ list) store their content as a block of JSON text, labelled
"Repeatable items (advanced)". This is the one place where the format matters:

- Keep the curly braces `{ }` and square brackets `[ ]` exactly where they are.
- Only change the text between the quote marks.
- If you're not confident editing this, copy the box's contents into a message to your
  developer first, or make one small change at a time and check "View on site" after saving.

## Changing photos and logos

- Most photo fields show the current image above an "Choose File" button — pick a new file
  and save; the old one is replaced on the site everywhere it's used.
- **Settings → Logo – mark only** is the small logo next to "NS Ecological Services" in the
  website header and in this admin panel's sidebar.
- **Settings → Logo – full** is the complete stacked logo (with the "NS Ecological Services"
  name baked in) used in the site footer, on this admin login screen, in Google's search
  results, and as the default image when the site is shared on Facebook/WhatsApp.
- Favicons (the small icon in the browser tab) are set separately under **Settings → Favicon
  16×16 / 32×32** — ask your developer if you want these changed, since the browser tab icon
  and the Apple "add to home screen" icon are not yet uploadable from here.

## Adding a review, client, or treatment

1. Go to the relevant tab (Reviews, Clients, Treatments, Services).
2. Click **"Add new"**.
3. Fill in the fields (required ones are marked with `*`).
4. Click **Save**.
5. The new item appears on the site immediately, in the position set by "Sort order" (lower
   numbers show first).

To remove one, click **Delete** next to it in the list (you'll be asked to confirm).

## SEO (how the site looks in Google and when shared)

Each page, service and treatment has three optional fields:

- **Meta title** — the blue clickable headline in Google search results.
- **Meta description** — the grey summary line under it.
- **Share image** (or "OG image") — the picture shown when the page is shared on Facebook or
  WhatsApp.

Leave any of these blank and the site falls back to a sensible default (the page's own
headline/summary and its main photo) — you don't have to fill them in for the site to work.

Site-wide SEO settings — Google Analytics 4, Google Search Console verification, and the
Facebook page URL — are in **Settings**, not the SEO tab.

## Reading leads (quote requests and contact messages)

Go to **Inbox**. Each entry shows the name, phone, email (if given), the service asked about,
and the message. New messages are marked "New" until you open them; you can mark one handled
or delete it once it's dealt with. The same information is also emailed to your contact
address automatically when someone submits a form (unless the site is in preview mode, in
which case it goes to the preview inbox email instead, so test submissions don't reach real
clients).

## What's not editable from here (by design)

A few things are intentionally left as code rather than admin fields, since they're structural
rather than day-to-day content: the main navigation menu items, section icons (the little SVG
icons next to each "Our Services" card), the legal text of the Privacy Policy, and the overall
page layout/design. Ask your developer if any of these need to change.
