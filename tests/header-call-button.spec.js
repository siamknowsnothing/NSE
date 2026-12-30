// Regression guard for a bug where the regular (non-.nsv2) site header's
// outlined "Call us" button showed top + side borders but no bottom border.
//
// Root cause: .site-nav a { border-bottom: 2px solid transparent; ... }
// (the rule that draws the green underline under active/hovered nav links)
// is a descendant selector that also matched the <a class="btn btn--ghost">
// "Call us" link, because it too lives inside .site-nav (in the sibling
// .site-nav__actions div, not the <ul>). Its specificity (one class + one
// type selector) beat .btn--ghost's single-class border-color rule for the
// border-bottom-color sub-property specifically, so every other edge stayed
// navy but the bottom edge reverted to transparent. The solid-fill WhatsApp
// button next to it has no border to lose, so it looked unaffected.
//
// Fixed by scoping the nav-link rule to `.site-nav > ul a`, which only
// matches the actual nav items (top-level and submenu, both inside the
// <ul>) and leaves the header action buttons alone.
const { test, expect } = require('@playwright/test');

const BASE = 'http://localhost:8000';

// Any inner page that uses the regular (non-.nsv2) header. Home is excluded:
// its header is the separately-maintained, pixel-matched .nsv2 block.
const INNER_PAGES = ['/about', '/pest-control', '/cleaning-service', '/company-profile', '/contact', '/privacy', '/this-page-does-not-exist'];

const DESKTOP_WIDTHS = [1280, 1440, 1920];

/**
 * Walk up from `el` to <body>, and for every ancestor whose overflow (or
 * overflow-x/-y) is not "visible", assert el's box is fully inside it.
 * Also assert the button's own border renders on all four sides alike
 * (the actual bug: border-bottom-color silently overridden to transparent
 * while top/left/right stayed intact — a plain containment check can't see
 * that, since the button was never outside the header's logical bounds).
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
  expect(border.bottomColor, `${selector} border-bottom-color (${border.bottomColor}) doesn't match border-top-color (${border.topColor}) — the bottom border is being overridden transparent`).toBe(border.topColor);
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

      const btnRect = await assertButtonFullyVisible(page, '.site-nav__actions .btn--ghost');
      const headerRect = await page.evaluate(() => {
        const b = document.querySelector('.site-header').getBoundingClientRect();
        return { top: b.top, bottom: b.bottom };
      });

      // The button must be fully within the visible header band, with real
      // clearance on both edges (not just touching the boundary).
      expect(btnRect.top).toBeGreaterThan(headerRect.top);
      expect(btnRect.bottom).toBeLessThan(headerRect.bottom);

      await context.close();
    });
  }

  test(`Call us button fully bordered and not clipped on ${path} at 1024px (nav open)`, async ({ browser }) => {
    // 1024px falls below the 1200px desktop-nav breakpoint, so the header
    // uses its off-canvas mobile nav here; open it to reach the button.
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 1024, height: 900 } });
    const page = await context.newPage();
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.click('#navToggle');
    await page.waitForTimeout(350);

    await assertButtonFullyVisible(page, '.site-nav__actions .btn--ghost');

    await context.close();
  });

  test(`Call us button fully bordered and not clipped on ${path} at 390px (mobile nav open)`, async ({ browser }) => {
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 390, height: 844 } });
    const page = await context.newPage();
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.click('#navToggle');
    await page.waitForTimeout(350);

    await assertButtonFullyVisible(page, '.site-nav__actions .btn--ghost');

    await context.close();
  });
}
