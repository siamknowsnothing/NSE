/**
 * Minimal production mount for a single Hairline figure (see
 * hairline-kernel.js, hairline-<name>.js). Not the package's own dev bench
 * (no slider, theme switch or tour button) — this site shows the figure
 * once, decorative and aria-hidden, in the colours set by CSS on
 * [data-hairline-mount].
 *
 * Load order: hairline-kernel.js (classic, defines window.HL) · this file
 * (module, defines window.hairline) · hairline-<name>.js (module, calls
 * hairline({ ... }) at the top level). No bundler, no build step.
 */
window.hairline = (figure) => {
  const stage = document.querySelector("[data-hairline-mount='" + figure.name + "']");
  if (!stage || !window.HL) return;

  HL.inject(document);
  stage.setAttribute("data-hairline", figure.name);
  stage.setAttribute("aria-hidden", "true");
  const svg = HL.mk("svg", { viewBox: "0 0 400 320" }, stage);

  const read = { textContent: "" }; // the figure's own state readout; this page has nothing to show it in

  const [, mid] = figure.range;
  figure.mount({ stage, svg, read }, mid);
};
