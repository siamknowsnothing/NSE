/**
 * Skitter: a six-legged insect at rest on bare ground, facing −x. Bring the
 * pointer within its alert radius and it startles — dashing tail-first away
 * along the line it already faces, legs alternating in a quick tripod gait,
 * antennae pulled back — then holds a tense pose until the pointer backs
 * off, when it relaxes home the same way.
 *
 * The pattern: a single object answering a continuous proximity with one
 * discrete event (fled / not fled). The event is a tween (two clocks, 08);
 * the gait, the dash and the antennae are all read off that one tween's
 * eased value, so nothing needs a clock of its own. The hit test reads the
 * pointer's ground position against the insect's fixed rest spot (01),
 * never its current, moving position.
 */
const {
  Cam, circ, disposer, facing, fit, mk, open, pointer, prism, put, proj,
  register, rings, solid, tdone, tset, tval, tween, unproj,
} = HL;

// Local insect space: x forward (the way it faces and flees), y side, z up.
const BODY_RX = 8, BODY_RY = 5, BODY_Z0 = 0, BODY_Z1 = 3.2;
const HEAD_R = 3, HEAD_X = 9, HEAD_Z0 = 1.4, HEAD_Z1 = 5.4;
const LEG_X = [4.5, 0, -4.5]; // front, mid, back hip stations
const HIP_Y = 4.8, HIP_Z = 0.7, KNEE_Y = 11, KNEE_Z = 0.3;
const FOOT_Y = 15, STEP_SPREAD = 3, STEP_LIFT = 2.2, STEP_DRAG = 2.4;
const ANT_Z0 = 4.6, ANT_FWD = [7, 6, 2], ANT_BACK = [3.5, 0.8, 4.4]; // tip offsets forward-of-head, forward is further out
const FLEE_DIST = 10, FLEE_MS = 230; // a flinch, quicker than the package's 700ms lift (08)
const GAITS = 3; // full strides the legs take over the course of the tween

function legPath(P, hipX, side, a, group) {
  const phase = a * GAITS * Math.PI + (group < 0 ? Math.PI : 0);
  const spread = Math.sin(phase) * STEP_SPREAD * a;
  const lift = Math.max(0, Math.sin(phase)) * STEP_LIFT * a;
  const drag = STEP_DRAG * a;
  const hip = P(hipX, side * HIP_Y, HIP_Z);
  const knee = P(hipX - drag * 0.5, side * (KNEE_Y + spread), KNEE_Z + lift * 0.6);
  const foot = P(hipX - drag, side * (FOOT_Y + spread), lift);
  return open([hip, knee, foot]);
}

function mount({ stage, svg, read }, value) {
  const bag = disposer();
  let alertR = value;

  const C = Cam(45, 0.5, 7.6); // kept modest on purpose: a quiet inline detail beside text, not a full-bleed graphic (9, frame)
  fit(C, [
    [-(FLEE_DIST + BODY_RX + STEP_DRAG), -(FOOT_Y + STEP_SPREAD), 0],
    [HEAD_X + HEAD_R, FOOT_Y + STEP_SPREAD, HEAD_Z1],
  ], 200, 166);
  const P = proj(C), front = facing(C);
  const origin = P(0, 0, 0);
  const headAt = (u, v, z) => P(HEAD_X + u, v, z);

  const g = mk("g", {}, svg);

  // body: a rounded capsule, its radius clamped to half its own short side so it reads as an oval, not a box (09)
  const [bRing, bIn] = rings(-BODY_RX, -BODY_RY, BODY_RX, BODY_RY, BODY_RX, 1);
  put(solid(g), prism(P, front, bRing, bIn, BODY_Z0, BODY_Z1));

  // head: a true circle, forward of the body — its crease stays bright, the one mark that says where to look (04, 05)
  const hRing = circ(HEAD_R, 16), hIn = circ(HEAD_R - 0.8, 16);
  const headSolid = solid(g);
  put(headSolid, prism(headAt, front, hRing, hIn, HEAD_Z0, HEAD_Z1));
  headSolid.cr.classList.add("hi");

  const legs = [];
  for (const hipX of LEG_X) for (const side of [1, -1]) legs.push({ hipX, side, el: mk("path", { class: "sil" }, g) });
  const antL = mk("path", { class: "sil" }, g), antR = mk("path", { class: "sil" }, g);

  const tw = tween(0, FLEE_MS);
  let near = false;

  function antenna(side, a) {
    const fx = ANT_FWD[0] + (ANT_BACK[0] - ANT_FWD[0]) * a;
    const fy = ANT_FWD[1] + (ANT_BACK[1] - ANT_FWD[1]) * a;
    const fz = ANT_FWD[2] + (ANT_BACK[2] - ANT_FWD[2]) * a;
    return open([P(HEAD_X, side * 1.4, ANT_Z0 - 0.4), P(HEAD_X + fx, side * fy, fz)]);
  }

  function draw(now) {
    const a = tval(tw, now);
    const p = P(-FLEE_DIST * a, 0, 0);
    g.setAttribute("transform", `translate(${p[0] - origin[0]} ${p[1] - origin[1]})`);
    legs.forEach((L, i) => L.el.setAttribute("d", legPath(P, L.hipX, L.side, a, i % 2 === 0 ? 1 : -1)));
    antL.setAttribute("d", antenna(1, a));
    antR.setAttribute("d", antenna(-1, a));
  }

  const B = register(stage, (_dt, now) => {
    draw(now);
    return !tdone(tw, now);
  });
  bag.add(B.unregister);
  draw(performance.now());

  function setNear(v) {
    if (v === near) return;
    near = v;
    tset(tw, near ? 1 : 0, performance.now(), 0);
    read.textContent = near ? "fled" : "rest";
    B.wake();
  }

  bag.add(pointer(stage, {
    move: (p) => {
      const [wx, wy] = unproj(C, p[0], p[1], 0);
      setNear(Math.hypot(wx, wy) < alertR);
    },
    leave: () => setNear(false),
  }));
  bag.add(() => svg.replaceChildren());
  read.textContent = "rest";

  return {
    set: (v) => { alertR = v; },
    destroy: bag.dispose,
  };
}

hairline({
  name: "skitter",
  means: "An insect at rest on bare ground startles when the pointer comes close, dashing off on a quick six-legged gait.",
  rules: [1, 3, 5, 7, 8, 9],
  range: [10, 16, 24],
  tour: [[150, 190], [170, 170], [260, 150], null],
  mount,
});
