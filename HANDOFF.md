# NS Ecological Services — handoff notes

## Status
First full build of the PHP/MySQL rebuild, committed on the `build` branch. **Now running and tested locally**: PHP 8.6 + MySQL installed via Homebrew (this Mac's pre-existing MySQL at `/usr/local/mysql` runs on port 3306, so local dev MySQL for this project runs on 3307 instead — see `app/config.php`, gitignored). Server running at `http://localhost:8000` via `php -S localhost:8000 router.php`.

**Actually verified, not just assumed:**
- Every page returns the right HTTP status (curl), including the old-WordPress-URL 301 redirects and a real 404.
- Contact and quote forms submit, pass CSRF/honeypot/timing checks, and land in the `leads` table — confirmed by querying the database directly.
- Admin install → login → dashboard flow works end to end; dashboard stat counts match the seeded data (13 treatments, 8 services, 28 clients, 5 reviews).
- Unauthenticated requests to admin pages (e.g. `crud.php`) correctly redirect to login; session cookie is `HttpOnly`/`SameSite=Lax`.
- Bangla treatment names render correctly (e.g. তেলাপোকা on the cockroach page).
- Checked with Playwright screenshots at 390px (mobile), 1024px (tablet) and 1440px (desktop) — no horizontal overflow, mobile hamburger menu opens as a proper full-height drawer.

**Two real bugs found and fixed during this testing** (see commit `129699e`):
1. The mobile nav drawer rendered at only ~114px tall instead of full-height — `backdrop-filter` on `.site-header` was creating a new CSS containing block for the nav's `position: fixed`, confining it to the header's own box. Removed the backdrop-filter.
2. The Home hero photo (`Professional-Pest-Control-Service.webp`) had a checkerboard pattern baked directly into its pixels (not real transparency — confirmed `hasAlpha: no` via `sips`), so it rendered with a visible checkerboard background. Swapped to `Confident-Pest-Control-Technician.webp`, which has a real alpha channel.

**Not yet checked:** the full admin CRUD forms (treatments/services/clients/reviews add-edit-delete) were not clicked through one by one — only the install/login/dashboard path and the public-facing content they produce. Settings page file uploads also untested. Worth a pass before client handoff.

## What's built
- Public pages: Home, Pest control, Treatments (index + 13 individual treatment pages), Cleaning service (with 6 sub-services), About, Company Profile, Contact, 404.
- Admin panel at `/admin/`: Settings, Home, Treatments, Services, Clients, Reviews, About, Inbox — each backed by the matching MySQL table. One-time `/admin/install.php` creates the first admin account.
- Quote/booking form and contact form, both POST to `lead-submit.php`, saved to the `leads` table and emailed to `contact@nsecologicalservices.com`. Honeypot + timing check + per-IP rate limit for spam.
- Floating WhatsApp + Call buttons on every page, numbers read from the `settings` table (editable in Admin → Settings), not hard-coded.
- `database/schema.sql` + `database/seed.sql` — seed data is everything in CONTENT.md: 13 treatments with Bangla names and FAQs, 28 clients, 5 reviews, all page copy.
- `.htaccess` with pretty URLs, old-WordPress-URL 301 redirects, and blocking `/app`, `/database`, `/nsfiles`.
- `router.php` for local testing with PHP's built-in server (mirrors the `.htaccess` rules, which that server otherwise ignores).
- `.github/workflows/deploy.yml` — FTP deploy to WebX on push to `main` (needs `FTP_HOST`/`FTP_USERNAME`/`FTP_PASSWORD` GitHub secrets).

## Still to do before client handoff
1. Click through every admin CRUD screen (add/edit/delete a treatment, service, client, review) and the Settings file uploads — not yet tested.
2. Decide on the remaining "known gaps" below with the client.
3. Get real WebX hosting access and do a first deploy; re-test there (file permissions, PHP version, mail sending all differ from local).

## Known gaps / still need from the client
- Which inbox actually receives form mail is set to `contact@nsecologicalservices.com` per your instruction — confirmed.
- Real counters (years in business, projects, team size) — left blank/hidden in the seed data.
- 28 client logos + permission to show them (currently name-only cards).
- Real team photos/names — deliberately not using old stock headshots or attaching stock photos to the named reviews (Faruk, Rehan, Karim); see About tab once real photos exist.
- "Ticks & fleas" Bangla wording (এঁটেল / মাছি-পোকা) flagged as uncertain in CONTENT.md — confirm with client.
- Privacy Policy / Terms & Conditions — no content exists anywhere yet; not built as pages.
- Dhaka office address, used the Company Profile PDF's version (Akash Plaza) per your earlier approval.
- WebX hosting access (DirectAdmin login or FTP/SFTP + PHP version) — needed only once we're ready to actually deploy.

## Images used vs. not used
See CONTENT.md section 8 and the plan already discussed in chat — brand photos and non-"London" stock cleaning photos are wired in under `assets/img/`; old team headshots, "-London" files, numbered logo placeholders and `logoipsum` were left out.
