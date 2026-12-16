// Site-wide guard: no page should ever produce horizontal overflow (a
// document wider than the viewport, which shows up as a dead strip of
// body background down one edge once a scrollbar steals that width back)
// or leave a stray fixed/absolute element sitting over the right edge.
//
// Checked on every page, at every width the client asked for. On overflow,
// the test also lists every element whose right edge crosses the viewport
// boundary (tag, class, computed right/width) so the offending rule is easy
// to find without re-running the ad-hoc diagnostic by hand.
const { test, expect } = require('@playwright/test');

const BASE = 'http://localhost:8000';

const PAGES = [
  { name: 'home', path: '/' },
  { name: 'pest-control', path: '/pest-control' },
  { name: 'cleaning-service', path: '/cleaning-service' },
  { name: 'treatments', path: '/treatments' },
  { name: 'treatment-cockroach', path: '/treatments/cockroach' },
  { name: 'company-profile', path: '/company-profile' },
  { name: 'about', path: '/about' },
  { name: 'contact', path: '/contact' },
  { name: 'privacy', path: '/privacy' },
  { name: '404', path: '/this-page-does-not-exist' },
];

const WIDTHS = [390, 768, 1024, 1210, 1280, 1366, 1440, 1536];

for (const { name, path } of PAGES) {
  for (const width of WIDTHS) {
    test(`${name} has no horizontal overflow at ${width}px`, async ({ browser }) => {
      const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width, height: 900 } });
      const page = await context.newPage();
      await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
      await page.evaluate(() => document.fonts.ready);

      // Visit the bottom of the page and back — this is when scroll-triggered
      // chrome (the floating call/WhatsApp buttons) becomes visible, and it
      // must not introduce overflow either.
      await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
      await page.waitForTimeout(150);
      await page.evaluate(() => window.scrollTo(0, 0));
      await page.waitForTimeout(150);

      const { scrollWidth, clientWidth, offenders } = await page.evaluate((vw) => {
        const scrollWidth = document.documentElement.scrollWidth;
        const clientWidth = document.documentElement.clientWidth;
        let offenders = [];
        if (scrollWidth > clientWidth) {
          for (const el of document.querySelectorAll('body *')) {
            const r = el.getBoundingClientRect();
            if (r.right > vw + 1 && r.width > 0) {
              offenders.push({
                tag: el.tagName.toLowerCase(),
                cls: typeof el.className === 'string' ? el.className : '',
                id: el.id || '',
                right: Math.round(r.right),
                width: Math.round(r.width),
              });
            }
          }
          offenders.sort((a, b) => b.right - a.right);
          offenders = offenders.slice(0, 10);
        }
        return { scrollWidth, clientWidth, offenders };
      }, width);

      // The sticky header bar has a solid/semi-opaque background on every
      // page — if nothing is painted at its right edge, elementFromPoint
      // falls through to <body>/<html>, meaning the header (or a covering
      // panel) isn't actually spanning the full viewport width there.
      const headerEdge = await page.evaluate((vw) => {
        const el = document.elementFromPoint(Math.max(vw - 3, 0), 40);
        return el ? el.tagName.toLowerCase() : null;
      }, width);

      await context.close();

      expect(
        offenders,
        `${name} @ ${width}px: scrollWidth ${scrollWidth} > clientWidth ${clientWidth}. Offending elements: ${JSON.stringify(offenders)}`
      ).toHaveLength(0);
      expect(scrollWidth, `${name} @ ${width}px overflow`).toBeLessThanOrEqual(clientWidth);
      expect(headerEdge, `${name} @ ${width}px: right edge of the header row is unpainted (falls through to <${headerEdge}>)`).not.toBeNull();
      expect(['html', 'body']).not.toContain(headerEdge);
    });
  }
}
