// Regression guard for the shared .nsv2 header's "Call us" button (the
// outlined btn-out), now reused on every inner page (previously this header
// was home-only; inner pages had a separate, now-removed .site-header).
//
// Checks the two things that have broken here before:
// 1. A border that renders on all four sides alike (a past bug had a
//    nav-link rule silently overriding just the bottom edge to transparent).
// 2. The button's box is fully inside the header and every ancestor that
//    clips content (no overflow-driven clipping).
//
// At >=1024px the desktop .hbtns row holds the button directly (home-v2.css
// only hides it below 768px, where the mobile nav panel's own copy in
// .mnav .mb takes over) — so no menu needs opening above that width.
const { test, expect } = require('@playwright/test');

const BASE = 'http://localhost:8000';

// Inner pages that now share the exact .nsv2 header the homepage uses.
const INNER_PAGES = ['/about', '/pest-control', '/cleaning-service', '/treatments', '/treatments/cockroach', '/company-profile', '/contact', '/privacy', '/this-page-does-not-exist'];

const DESKTOP_WIDTHS = [1024, 1280, 1440, 1920];

/**
 * Walk up from `el` to <body>, and for every ancestor whose overflow (or
 * overflow-x/-y) is not "visible", assert el's box is fully inside it. Also
 * assert the button's own border renders on all four sides alike.
 */
async function assertButtonFullyVisible(page, selector) {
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
    const btnCs = getComputedStyle(el);
    return {
      found: true,
      elRect,
      violations,
      border: {
        topWidth: btnCs.borderTopWidth, topColor: btnCs.borderTopColor,
        bottomWidth: btnCs.borderBottomWidth, bottomColor: btnCs.borderBottomColor,
        leftColor: btnCs.borderLeftColor, rightColor: btnCs.borderRightColor,
      },
    };
  }, selector);

  expect(result.found, `${selector} should exist on the page`).toBe(true);
  expect(result.violations, `${selector} is clipped by an ancestor: ${JSON.stringify(result.violations)}`).toEqual([]);

  const { border } = result;
  expect(parseFloat(border.bottomWidth), `${selector} border-bottom-width is 0`).toBeGreaterThan(0);
  expect(border.bottomColor, `${selector} border-bottom-color (${border.bottomColor}) doesn't match border-top-color (${border.topColor})`).toBe(border.topColor);
  expect(border.bottomColor, `${selector} border-bottom-color (${border.bottomColor}) doesn't match border-left-color (${border.leftColor})`).toBe(border.leftColor);
  expect(border.bottomColor, `${selector} border-bottom-color (${border.bottomColor}) doesn't match border-right-color (${border.rightColor})`).toBe(border.rightColor);

  return result.elRect;
}

for (const path of INNER_PAGES) {
  for (const width of DESKTOP_WIDTHS) {
    test(`Call us button fully bordered and not clipped on ${path} at ${width}px`, async ({ browser }) => {
      const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width, height: 900 } });
      const page = await context.newPage();
      await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
      await page.evaluate(() => document.fonts.ready);

      const btnRect = await assertButtonFullyVisible(page, '.nsv2 .hbtns .btn-out');
      const headerRect = await page.evaluate(() => {
        const b = document.querySelector('.nsv2 .hdr').getBoundingClientRect();
        return { top: b.top, bottom: b.bottom };
      });

      // The button must be fully within the visible header band, with real
      // clearance on both edges (not just touching the boundary).
      expect(btnRect.top).toBeGreaterThan(headerRect.top);
      expect(btnRect.bottom).toBeLessThan(headerRect.bottom);

      await context.close();
    });
  }

  test(`Call us button fully bordered and not clipped on ${path} at 390px (mobile nav open)`, async ({ browser }) => {
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 390, height: 844 } });
    const page = await context.newPage();
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.click('#burger');
    await page.waitForTimeout(350);

    await assertButtonFullyVisible(page, '.nsv2 .mnav .mb .btn-out');

    await context.close();
  });
}
