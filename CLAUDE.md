# NS Ecological Services — project notes

Rebuild of nsecologicalservices.com. Repo: siamknowsnothing/NSE. Work happens on the `build` branch.

**Stack:** plain HTML/CSS/vanilla JS + PHP 8 (PDO) + MySQL. No framework, no Composer/Node build step. Hosted on WebX shared hosting (DirectAdmin, Apache).

**Source of truth for content:** `CONTENT.md` in this folder — priority is the ★ CLIENT REQUIREMENTS section at the top, then section 0 (live-site updates), then sections 1–8.

**Do not open or commit:** `nsfiles/` (old WordPress export, gitignored), `app/config.php` (real DB credentials, gitignored), anything under `NS-Ecological-rebuild-kit/` beyond reading it for assets.

**Local dev:** see HANDOFF.md.

**Admin panel:** `/admin/` — first run `/admin/install.php` once to create the admin account.

**Protected homepage area:** the `.nsv2`-scoped header/hero/services block on `index.php` (markup) and `assets/css/home-v2.css` (styles) is an exact, isolated port of `design-ref/index.html` and is APPROVED — pixel-matched by `tests/visual-home.spec.js` (≤1% diff at 1024/1100/1210/1280/1366/1440/1536/390px, plus a hero/trust-vs-photo overlap guard from 1061–1600px). Polish skills (Unslop/Hallmark/etc.) must not edit `.nsv2` header/hero/services. Any change to this area must be re-ported from `design-ref/index.html` and must keep `tests/visual-home.spec.js` passing.
