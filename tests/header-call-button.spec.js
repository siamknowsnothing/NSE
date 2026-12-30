// Regression guard for a bug where the regular (non-.nsv2) site header's
// outlined "Call us" button had its bottom border rendered as clipped on
// some displays, caused by the header row's height being derived from mixed
// intrinsic content (logo image + two lines of brand text) and landing the
// vertically-centred button at a fractional CSS-pixel offset. Fixed by
// giving .site-header__inner an integer min-height in assets/css/style.css.
//
// This test checks the general, durable property asked for: the button's
// bounding box must be fully inside the header and inside every ancestor
// that clips its content — not the specific pixel values of the fix.
const { test, expect } = require('@playwright/test');

const BASE = 'http://localhost:8000';

// Any inner page that uses the regular (non-.nsv2) header. Home is excluded:
// its header is the separately-maintained, pixel-matched .nsv2 block.
const INNER_PAGES = ['/about', '/pest-control', '/cleaning-service', '/company-profile', '/contact', '/privacy', '/this-page-does-not-exist'];

const DESKTOP_WIDTHS = [1280, 1440, 1920];

function rect(el) {
  const b = el.getBoundingClientRect();
  return { top: b.top, bottom: b.bottom, left: b.left, right: b.right };
}

/**
 * Walk up from `el` to <body>, and for every ancestor whose overflow (or
 * overflow-x/-y) is not "visible", assert el's box is fully inside it.
 */
async function assertNotClippedByAncestors(page, selector) {
  const result = await page.evaluate((sel) => {
    const el = document.querySelector(sel);
    if (!el) return { found: false };
    function r(e) { const b = e.getBoundingClientRect(); return { top: b.top, bottom: b.bottom, left: b.left, right: b.right }; }
    const elRect = r(el);
    const violations = [];
    let ancestor = el.parentElement;
    while (ancestor) {
      const cs = getComputedStyle(ancestor);
      const clipsX = cs.overflowX !== 'visible';
      const clipsY = cs.overflowY !== 'visible';
      if (clipsX || clipsY) {
        const aRect = r(ancestor);
        const EPS = 0.5; // sub-pixel layout tolerance
        if (clipsY && (elRect.top < aRect.top - EPS || elRect.bottom > aRect.bottom + EPS)) {
          violations.push({ tag: ancestor.tagName, cls: ancestor.className, axis: 'y', elRect, aRect });
        }
        if (clipsX && (elRect.left < aRect.left - EPS || elRect.right > aRect.right + EPS)) {
          violations.push({ tag: ancestor.tagName, cls: ancestor.className, axis: 'x', elRect, aRect });
        }
      }
      ancestor = ancestor.parentElement;
    }
    return { found: true, elRect, violations };
  }, selector);

  expect(result.found, `${selector} should exist on the page`).toBe(true);
  expect(result.violations, `${selector} is clipped by an ancestor: ${JSON.stringify(result.violations)}`).toEqual([]);
  return result.elRect;
}

for (const path of INNER_PAGES) {
  for (const width of DESKTOP_WIDTHS) {
    test(`Call us button not clipped on ${path} at ${width}px`, async ({ browser }) => {
      const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width, height: 900 } });
      const page = await context.newPage();
      await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
      await page.evaluate(() => document.fonts.ready);

      const btnRect = await assertNotClippedByAncestors(page, '.site-nav__actions .btn--ghost');
      const headerRect = await page.evaluate(() => {
        const b = document.querySelector('.site-header').getBoundingClientRect();
        return { top: b.top, bottom: b.bottom };
      });

      // The button must be fully within the visible header band, with real
      // clearance on both edges (not just touching the boundary).
      expect(btnRect.top).toBeGreaterThan(headerRect.top);
      expect(btnRect.bottom).toBeLessThan(headerRect.bottom);

      // The actual bug this guards against wasn't DOM-level clipping (no
      // ancestor had overflow set, and the button stayed inside the header's
      // bounds even when broken) — it was the button's box landing at a
      // fractional CSS-pixel offset because .site-header__inner's height was
      // derived from mixed intrinsic content instead of a fixed value. On a
      // display with a non-integer device-pixel ratio, that fractional
      // offset makes the browser snap the button's thin 2px border to the
      // physical pixel grid asymmetrically, shaving a row of pixels off one
      // edge (usually the bottom) while the solid-fill WhatsApp button next
      // to it shows nothing wrong. A plain containment check can't see that,
      // so assert directly that the row centers on whole pixels.
      expect(Number.isInteger(btnRect.top), `Call us button top (${btnRect.top}) is not an integer CSS pixel — will mis-render its border on fractional-DPR displays`).toBe(true);
      expect(Number.isInteger(btnRect.bottom), `Call us button bottom (${btnRect.bottom}) is not an integer CSS pixel — will mis-render its border on fractional-DPR displays`).toBe(true);

      await context.close();
    });
  }

  test(`Call us button not clipped on ${path} at 1024px (nav open)`, async ({ browser }) => {
    // 1024px falls below the 1200px desktop-nav breakpoint, so the header
    // uses its off-canvas mobile nav here; open it to reach the button.
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 1024, height: 900 } });
    const page = await context.newPage();
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.click('#navToggle');
    await page.waitForTimeout(350);

    await assertNotClippedByAncestors(page, '.site-nav__actions .btn--ghost');

    await context.close();
  });

  test(`Call us button not clipped on ${path} at 390px (mobile nav open)`, async ({ browser }) => {
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 390, height: 844 } });
    const page = await context.newPage();
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.click('#navToggle');
    await page.waitForTimeout(350);

    await assertNotClippedByAncestors(page, '.site-nav__actions .btn--ghost');

    await context.close();
  });
}
