# Preview setup — new.nsecologicalservices.com

For deploying `release/nsecologicalservices-preview.zip` to the WebX test subdomain
`https://new.nsecologicalservices.com`. This file stays in the repo for reference —
it is excluded from the release zip itself (`*.md`).

## 1. Upload and extract

Upload `release/nsecologicalservices-preview.zip` to the subdomain's document root on
WebX and extract it there. The zip contains only server files (see the file list from
the build step) — no `app/config.php`, no `admin/install.php`, no dev/test tooling.

## 2. Create the database

Create a MySQL database and user in DirectAdmin, then import the schema + seed content:

```
mysql -u <db_user> -p <db_name> < database/production-install.sql
```

(`database/production-install.sql` ships inside the zip, under `database/`; that folder
is blocked from web access by its own `.htaccess`, same as on the live site.)

## 3. Create app/config.php

Copy `app/config.sample.php` to `app/config.php` on the server and fill in:

```php
<?php
return [
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'REPLACE_WITH_DB_NAME',
        'user' => 'REPLACE_WITH_DB_USER',
        'pass' => 'REPLACE_WITH_DB_PASS',
        'charset' => 'utf8mb4',
    ],
    'base_url' => 'https://new.nsecologicalservices.com',
    'preview_mode' => true,
    'preview_email' => 'REPLACE_WITH_YOUR_EMAIL',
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

Mapping to the values you gave:

| Your value | Goes in `app/config.php` as |
|---|---|
| `DB_HOST=localhost` | `db.host` |
| `DB_NAME` | `db.name` — your WebX DB name |
| `DB_USER` | `db.user` — your WebX DB user |
| `DB_PASS` | `db.pass` — your WebX DB password |
| `SITE_URL=https://new.nsecologicalservices.com` | `base_url` |
| `PREVIEW_MODE=true` | `preview_mode` |
| `PREVIEW_EMAIL` | `preview_email` — fill in the address you want preview form notifications sent to (`REPLACE_WITH_YOUR_EMAIL` above) |

With `preview_mode` true, the site will:
- show a navy "Preview: this site is not live yet." banner on every public page,
- send `<meta name="robots" content="noindex, nofollow">` on every page, and serve
  `robots.txt` as `Disallow: /`,
- send quote/contact form notification emails to `preview_email` instead of the
  client's address (leads still save to the Inbox either way),
- keep GA4 off even though a measurement ID may be set in Settings.

## 4. Create the admin account

`admin/install.php` is deliberately **not** in the release zip (a one-time account-setup
page is not something to leave reachable on a public subdomain). To create the first
admin login on this preview install:

1. Temporarily upload `admin/install.php` from the repo to `admin/install.php` on the
   server.
2. Visit `https://new.nsecologicalservices.com/admin/install.php` once and create the
   account.
3. Delete `admin/install.php` from the server again.

## 5. Point DNS / the subdomain at this folder, then verify

- Load the homepage and confirm the preview banner shows.
- View source and confirm `<meta name="robots" content="noindex, nofollow">` is present.
- Visit `/robots.txt` and confirm it's `User-agent: * / Disallow: /`.
- Submit the contact form once and confirm the notification email arrives at the
  `preview_email` address you set, and that the lead also appears in `/admin/inbox.php`.

## Going live later

When this becomes the real site: set `preview_mode` back to `false`, set `base_url` to
the real domain, and re-run the admin-account step (or just reuse the account created
here) on the production deploy.
