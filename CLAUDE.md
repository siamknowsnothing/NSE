# NS Ecological Services — project notes

Rebuild of nsecologicalservices.com. Repo: siamknowsnothing/NSE. Work happens on the `build` branch.

**Stack:** plain HTML/CSS/vanilla JS + PHP 8 (PDO) + MySQL. No framework, no Composer/Node build step. Hosted on WebX shared hosting (DirectAdmin, Apache).

**Source of truth for content:** `CONTENT.md` in this folder — priority is the ★ CLIENT REQUIREMENTS section at the top, then section 0 (live-site updates), then sections 1–8.

**Do not open or commit:** `nsfiles/` (old WordPress export, gitignored), `app/config.php` (real DB credentials, gitignored), anything under `NS-Ecological-rebuild-kit/` beyond reading it for assets.

**Local dev:** see HANDOFF.md.

**Admin panel:** `/admin/` — first run `/admin/install.php` once to create the admin account.
