# Go-live — nsecologicalservices.com

For deploying `release/nsecologicalservices-production.zip` to the live production
domain, replacing the current WordPress site. This file stays in the repo for
reference and also ships inside the zip (it is the one `*.md` file besides
`ADMIN-GUIDE.md` kept — see the exclusion list in "What's in the zip" below).

## 1. Back up anything you still need from the current WordPress site

The current live site at `https://nsecologicalservices.com` is a small WordPress
install (6 real pages: Home, About, Contact, Pest control, Cleaning service,
Company profile — confirmed from its own `sitemap.xml` on 2026-12-30). Before you
overwrite the document root:

- Export/download anything from the WP media library you want to keep that isn't
  already part of this rebuild's `assets/img/` or `uploads/`.
- Note the WP admin login is at `/wp-admin` — this rebuild's `.htaccess` redirects
  that path to `/admin` once live, so the old WordPress admin becomes unreachable.

## 2. Upload and extract

Upload `release/nsecologicalservices-production.zip` to the production domain's
document root on WebX and extract it there, overwriting the WordPress files.

## 3. Create the database

The DirectAdmin/phpMyAdmin database `nsecolog_preview` on this hosting account is
the one to use for go-live (per your instruction — it's the existing preview
database already populated with current content; despite the name, this is the
production database going forward). Import the schema + seed content only if that
database doesn't already have the current tables/content loaded:

```
mysql -u <db_user> -p nsecolog_preview < database/production-install.sql
```

If `nsecolog_preview` already has your current content (e.g. you've been editing it
through the preview admin panel), **do not re-run this import** — it would overwrite
real content. Just point `app/config.php` at it (next step).

## 4. Create app/config.php

`app/config.php` is never shipped (gitignored, and excluded from the zip). On the
server, copy `app/config.sample.php` to `app/config.php` and fill in:

```php
<?php
return [
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'nsecolog_preview',
        'user' => 'REPLACE_WITH_DB_USER',
        'pass' => 'REPLACE_WITH_DB_PASS',
        'charset' => 'utf8mb4',
    ],
    'base_url' => 'https://nsecologicalservices.com',
    'preview_mode' => false,
    'preview_email' => '',
    'mail' => [
        'driver' => 'mail',
        'smtp_host' => '',
        'smtp_port' => 587,
        'smtp_user' => '',
        'smtp_pass' => '',
        'from_email' => 'contact@nsecologicalservices.com',
        'from_name' => 'NS Ecological Services',
    ],
];
```

With `preview_mode` set to `false`:
- the "Preview: this site is not live yet." banner disappears,
- `<meta name="robots">` stops forcing noindex/nofollow,
- `/robots.txt` switches from `Disallow: /` to allowing the whole site and pointing
  at `/sitemap.xml`,
- quote/contact form notifications go to the real client address
  (`contact_email` in Settings) instead of `preview_email`,
- GA4 becomes active if a measurement ID is set in Settings.

## 5. Create the admin account

`admin/install.php` **is** included in this zip (unlike the preview build) so you can
set up the account directly on the live domain:

1. Visit `https://nsecologicalservices.com/admin/install.php` once and create the
   account.
2. **Delete `admin/install.php` from the server immediately after** — it's a
   one-time setup page and should not stay reachable on the live production site.

If `nsecolog_preview` already has an admin account from earlier preview work, you can
skip this step and just reuse that login — `install.php` will tell you an account
already exists.

## 6. Point the domain at this folder, then verify

- Confirm HTTPS is active for `nsecologicalservices.com` (the `.htaccess` forces
  https + the non-www host as soon as it is).
- Load the homepage over `http://` and over `www.` and confirm both 301-redirect to
  `https://nsecologicalservices.com/`.
- Spot-check a few of the old WordPress URLs redirect correctly (full table below).
- View source and confirm `<meta name="robots">` no longer says noindex.
- Visit `/robots.txt` and confirm it allows all and lists `Sitemap:
  https://nsecologicalservices.com/sitemap.xml`.
- Visit `/sitemap.xml` and confirm it lists real `https://nsecologicalservices.com/...`
  URLs.
- Submit the contact form once and confirm the notification arrives at the real
  client email and the lead appears in `/admin/inbox.php`.
- Submit the Google Search Console / Bing Webmaster sitemap URL once DNS/SSL are
  confirmed stable.

## What's in the zip

Everything in this repository **except**:
`app/config.php`, `router.php` (local-dev-only router; Apache uses `.htaccess`
instead), `tests/`, `design-ref/` (the protected pixel-diff reference, dev-only),
every `*.md` file except `ADMIN-GUIDE.md` and this file, `release/`, `node_modules/`
— plus a few purely dev-only extras no PHP file ever references, which I excluded
using the same judgment as the preview build: `.github/` (CI workflow), `package.json`
/ `package-lock.json` / `playwright.config.js` (the Playwright test harness),
`design-reference.png` and the `redesign-screenshots/` / `redesign-v2-screenshots/`
folders (test/reference screenshots). `admin/install.php` **is** included (the
preview build excluded it; this one keeps it, per instruction, for one-time use —
see step 5).

## Old WordPress URL → new URL redirect table

Sourced from the live site's own `https://nsecologicalservices.com/sitemap.xml` and
its 3 sub-sitemaps, fetched 2026-12-30. The live sitemap only lists 6 real content
pages (no blog posts, no treatment pages existed on the old site) plus a handful of
plugin-internal URLs.

| Old URL | New URL | Status |
|---|---|---|
| `/about/` | `/about` | 301 (trailing-slash normalise) |
| `/contact/` | `/contact` | 301 |
| `/pest-control/` | `/pest-control` | 301 |
| `/cleaning-service/` | `/cleaning-service` | 301 |
| `/company-profile/` | `/company-profile` | 301 |
| `/` | `/` | unchanged |
| `/services/pest-control` | `/pest-control` | 301 (already in the inherited preview `.htaccess`) |
| `/services/after-builders-cleaning` | `/cleaning-service` | 301 (already inherited) |
| `/end-of-tenancy-cleaning` | `/cleaning-service` | 301 (already inherited) |
| `/office-cleaning` | `/cleaning-service` | 301 (already inherited) |
| `/school-cleaning` | `/cleaning-service` | 301 (already inherited) |
| `/commercial-cleaning` | `/cleaning-service` | 301 (already inherited) |
| `/wp-admin*` | `/admin` | 301 |
| `/wp-login.php` | `/admin` | 301 |
| any path ending in `/feed` or `/feed/*` | `/` | 301 |
| `/metform-form/*` (a form-builder plugin's own pages, found in the live sitemap) | `/` | 301 |
| `/wp-content/uploads/*` | `/` | 301 (no per-file equivalent exists) |

Two URLs from the live sitemap were **not** given redirect rules because they aren't
real paths: `/?elementskit_template=main-header-ekit` and
`/?elementskit_template=main-footer-ekit` are the homepage with a harmless, ignored
query string (page-builder template markers), not pages that 404 without a rule.

## Known gaps / things to decide by hand

- **DB credentials**: I don't have the real WebX database username/password — fill
  those into `app/config.php` yourself (step 4).
- **`trade_license_text` / other Settings-table content**: confirm the content
  currently in `nsecolog_preview` (trade licence number, office addresses, contact
  numbers, etc.) is the real, final production content before going live — I have
  not changed or verified it.
- **SSL**: this `.htaccess` assumes HTTPS is already issued and active for
  `nsecologicalservices.com` on WebX; if it isn't yet, the forced-https redirect will
  break the site until it is.
- **Search Console / Bing Webmaster**: re-submitting the sitemap and requesting
  re-indexing of the old WordPress URLs is a manual step in each tool, not something
  this zip or `.htaccess` can do for you.
