// Visual regression: homepage header+hero+services vs design-ref/index.html.
// Fails if more than 3% of pixels differ, at each required width.
const { test, expect } = require('@playwright/test');
const { PNG } = require('pngjs');
const pixelmatch = require('pixelmatch');
const fs = require('fs');
const path = require('path');

const BASE = 'http://localhost:8000';
const OUT_DIR = path.join(__dirname, '..', 'redesign-v2-screenshots', 'visual-diff');
const THRESHOLD = 0.03; // 3% — do not loosen to force a pass.

const WIDTHS = [
  { width: 1210, height: 1000 },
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
