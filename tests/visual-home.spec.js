// Visual regression: homepage header+hero+services vs design-ref/index.html.
// Fails if more than 1% of pixels differ, at each required width.
const { test, expect } = require('@playwright/test');
const { PNG } = require('pngjs');
const pixelmatch = require('pixelmatch');
const fs = require('fs');
const path = require('path');

const BASE = 'http://localhost:8000';
const OUT_DIR = path.join(__dirname, '..', 'redesign-v2-screenshots', 'visual-diff');
const THRESHOLD = 0.01; // 1% — do not loosen to force a pass.

const WIDTHS = [
  { width: 1100, height: 1000 },
  { width: 1210, height: 1000 },
  { width: 1280, height: 1000 },
  { width: 1366, height: 1000 },
  { width: 1440, height: 1000 },
  { width: 1536, height: 1000 },
  { width: 1024, height: 1000 },
  { width: 390, height: 1000 },
];

fs.mkdirSync(OUT_DIR, { recursive: true });

async function captureRegion(page, url, width, height) {
  await page.setViewportSize({ width, height });
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  // The live site's persistent mobile contact bar / floating call-whatsapp buttons are
  // sitewide chrome outside the header+hero+services region design-ref covers — hide them
  // for this comparison so they don't register as false diffs at narrow widths.
  await page.addStyleTag({ content: '.mobile-contact-bar,.floating-actions{display:none!important}' });
  // Header is sticky and starts non-scrolled (scrollY === 0) by default — no scroll performed.
  const box = await page.locator('#services').evaluate((el) => {
    const r = el.getBoundingClientRect();
    return { bottom: Math.ceil(window.scrollY + r.bottom) };
  });
  const clipHeight = Math.max(box.bottom, 200);
  return page.screenshot({ clip: { x: 0, y: 0, width, height: clipHeight } });
}

for (const { width, height } of WIDTHS) {
  test(`homepage header+hero+services matches design-ref at ${width}px`, async ({ browser }) => {
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width, height } });
    const page = await context.newPage();

    const baselineBuf = await captureRegion(page, `${BASE}/design-ref/index.html`, width, height);
    const oursBuf = await captureRegion(page, `${BASE}/`, width, height);
    await context.close();

    let baseline = PNG.sync.read(baselineBuf);
    let ours = PNG.sync.read(oursBuf);

    const w = Math.min(baseline.width, ours.width);
    const h = Math.min(baseline.height, ours.height);

    const cropToSize = (png) => {
      if (png.width === w && png.height === h) return png;
      const cropped = new PNG({ width: w, height: h });
      PNG.bitblt(png, cropped, 0, 0, w, h, 0, 0);
      return cropped;
    };
    baseline = cropToSize(baseline);
    ours = cropToSize(ours);

    const diff = new PNG({ width: w, height: h });
    const diffPixels = pixelmatch(baseline.data, ours.data, diff.data, w, h, { threshold: 0.1 });
    const diffPct = diffPixels / (w * h);

    fs.writeFileSync(path.join(OUT_DIR, `baseline-${width}.png`), PNG.sync.write(baseline));
    fs.writeFileSync(path.join(OUT_DIR, `ours-${width}.png`), PNG.sync.write(ours));
    fs.writeFileSync(path.join(OUT_DIR, `diff-${width}.png`), PNG.sync.write(diff));

    console.log(`[visual-home] ${width}px: ${(diffPct * 100).toFixed(2)}% different (${diffPixels}/${w * h} px, region ${w}x${h})`);

    expect(diffPct, `${width}px diff ${(diffPct * 100).toFixed(2)}% exceeds ${THRESHOLD * 100}% threshold`).toBeLessThanOrEqual(THRESHOLD);
  });
}

// ---------------------------------------------------------------------------
// Overlap guard: the hero copy (and every trust-row item) must never visually
// intersect the photo. Checked at every 20px step from 1061 to 1600 — the
// range where the desktop photo (.hero .art) can be visible. Below 1180px the
// photo is hidden (mobile art takes over), so there is nothing to overlap.
//
// The photo's actual visible left edge at a given height is the hero-clip
// curve, not a straight line, so we read it straight from the SVG: the
// clipPath's <path> exposes its own geometry via getPointAtLength/
// getScreenCTM, which the browser maps through the same viewBox/CSS scaling
// used to render it. No hand-computed curve math to keep in sync.
const OVERLAP_WIDTHS = [];
for (let w = 1061; w < 1600; w += 20) OVERLAP_WIDTHS.push(w);
OVERLAP_WIDTHS.push(1600);

test('hero copy and trust row never overlap the photo, 1061-1600px', async ({ browser }) => {
  const context = await browser.newContext({ reducedMotion: 'reduce' });
  const page = await context.newPage();
  const failures = [];

  for (const width of OVERLAP_WIDTHS) {
    await page.setViewportSize({ width, height: 900 });
    await page.goto(`${BASE}/`, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    const result = await page.evaluate(() => {
      const art = document.querySelector('.nsv2 .hero .art');
      if (!art || getComputedStyle(art).display === 'none') return { skipped: true };

      const clipPath = art.querySelector('clipPath path');
      if (!clipPath) return { skipped: true };

      const ctm = clipPath.getScreenCTM();
      if (!ctm) return { skipped: true };

      // Sample the curve densely and map every point to page coordinates.
      const len = clipPath.getTotalLength();
      const samples = [];
      const STEPS = 200;
      for (let i = 0; i <= STEPS; i++) {
        const p = clipPath.getPointAtLength((len * i) / STEPS);
        const sx = ctm.a * p.x + ctm.c * p.y + ctm.e;
        const sy = ctm.b * p.x + ctm.d * p.y + ctm.f;
        samples.push({ x: sx + window.scrollX, y: sy + window.scrollY });
      }

      // Leftmost curve x at a given page Y, interpolating between the two
      // nearest samples that straddle it.
      function leftEdgeAtY(targetY) {
        let best = Infinity;
        for (let i = 0; i < samples.length - 1; i++) {
          const a = samples[i], b = samples[i + 1];
          const yMin = Math.min(a.y, b.y), yMax = Math.max(a.y, b.y);
          if (targetY >= yMin && targetY <= yMax) {
            const t = yMax === yMin ? 0 : (targetY - a.y) / (b.y - a.y);
            const x = a.x + t * (b.x - a.x);
            if (x < best) best = x;
          }
        }
        return best === Infinity ? null : best;
      }

      const checks = [];
      const heroCopy = document.querySelector('.nsv2 .hero-copy');
      if (heroCopy) {
        const r = heroCopy.getBoundingClientRect();
        checks.push({ name: '.hero-copy', right: r.right + window.scrollX, midY: r.top + r.height / 2 + window.scrollY });
      }
      document.querySelectorAll('.nsv2 .trust li').forEach((li, i) => {
        const r = li.getBoundingClientRect();
        checks.push({ name: `.trust li:nth-child(${i + 1})`, right: r.right + window.scrollX, midY: r.top + r.height / 2 + window.scrollY });
      });

      const overlaps = [];
      for (const c of checks) {
        const edge = leftEdgeAtY(c.midY);
        if (edge !== null && c.right > edge) {
          overlaps.push({ name: c.name, right: Math.round(c.right), photoEdge: Math.round(edge) });
        }
      }
      return { skipped: false, overlaps };
    });

    if (!result.skipped && result.overlaps.length) {
      for (const o of result.overlaps) {
        failures.push(`${width}px: ${o.name} right edge ${o.right}px crosses photo edge ${o.photoEdge}px`);
      }
    }
  }

  await context.close();
  expect(failures, failures.join('\n')).toHaveLength(0);
});
