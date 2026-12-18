/* ============================================================
   Hero animation — "live readout".
   Digits and code characters resolve in place: every cell keeps
   its position and cross-fades from one glyph to the next, while
   short runs of cells light up, scramble fast, then settle.
   No falling columns, no rain, no movement across the canvas.

   - canvas 2D, no dependencies, no build step
   - only cells that are changing get redrawn (cached layer)
   - DPR capped at 2, loop throttled to ~30fps
   - pauses when the tab is hidden or the hero scrolls away
   - honours prefers-reduced-motion: one static frame, no loop
   Tune everything in the CONFIG block below.
   ============================================================ */
(function () {
  "use strict";

  var CONFIG = {
    /* grid ------------------------------------------------- */
    fontPx: 13,          // glyph size on desktop
    fontPxSmall: 11,     // glyph size on narrow screens
    smallBreak: 620,     // px — below this use fontPxSmall
    cellW: 1.85,         // column pitch, × fontPx
    cellH: 2.25,         // row pitch, × fontPx
    holeRatio: 0.20,     // share of cells left permanently empty

    /* brightness (0–1 alpha) -------------------------------- */
    dim: 0.19,           // resting glyphs
    hot: 1.0,            // glyphs inside a live run
    halo: 0.20,          // soft glow behind a live run

    /* calm background cells --------------------------------- */
    holdMin: 2000,       // ms a glyph rests before it re-resolves
    holdMax: 6800,
    fadeMs: 320,         // ms for one glyph to cross-fade into the next

    /* live runs (the "readout") ----------------------------- */
    runs: 8,             // simultaneous runs on desktop
    runsSmall: 4,        // on narrow screens
    runMin: 3,           // cells per run
    runMax: 7,
    stepMin: 70,         // ms between glyph changes while scrambling
    stepMax: 150,
    burstMin: 600,       // how long a run scrambles
    burstMax: 1100,
    settleMs: 420,       // cross-fade that locks the final value
    holdMinHot: 620,     // ms the settled value stays bright
    holdMaxHot: 1300,
    coolMs: 800,         // ms it fades back down to the background
    restMin: 700,        // ms before that run re-arms elsewhere
    restMax: 3000,
    stagger: 240,        // ms offset between cells of the same run

    /* runtime ----------------------------------------------- */
    maxFps: 60,
    maxDpr: 2,
    glyphs: "0123456789ABCDEF0123456789ABCDEF{}[]()<>=+*/%#$_&|;:"
  };

  var canvas = document.querySelector("[data-hero-field]") ||
               document.querySelector("[data-rain]");
  if (!canvas || !canvas.getContext) return;
  var ctx = canvas.getContext("2d");
  if (!ctx) return;

  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");
  var dpr = Math.min(window.devicePixelRatio || 1, CONFIG.maxDpr);

  var W = 0, H = 0, fontPx = CONFIG.fontPx, cw = 24, ch = 30;
  var cols = 0, rows = 0, ox = 0, oy = 0;
  var cells = [];
  var runs = [];
  var off = null, octx = null, halo = null;

  var running = false, raf = 0, last = 0, frameMs = 1000 / CONFIG.maxFps - 1;

  var COLOR_DIM = "#17e88a";
  var COLOR_HOT = "#8bffcf";

  function rand(a, b) { return a + Math.random() * (b - a); }
  function randInt(a, b) { return Math.floor(rand(a, b + 1)); }
  function glyph() { return CONFIG.glyphs.charAt((Math.random() * CONFIG.glyphs.length) | 0); }
  function easeOut(t) { return 1 - Math.pow(1 - t, 3); }

  /* ---------- grid ---------- */
  function layout() {
    var rect = canvas.getBoundingClientRect();
    W = Math.max(1, Math.round(rect.width));
    H = Math.max(1, Math.round(rect.height));

    canvas.width = Math.round(W * dpr);
    canvas.height = Math.round(H * dpr);

    fontPx = W < CONFIG.smallBreak ? CONFIG.fontPxSmall : CONFIG.fontPx;
    cw = fontPx * CONFIG.cellW;
    ch = fontPx * CONFIG.cellH;
    cols = Math.max(1, Math.floor(W / cw));
    rows = Math.max(1, Math.floor(H / ch));
    ox = (W - cols * cw) / 2 + cw / 2;
    oy = (H - rows * ch) / 2 + ch / 2;

    var font = "600 " + fontPx + "px " +
      'ui-monospace, "SFMono-Regular", "JetBrains Mono", Menlo, Consolas, "Liberation Mono", monospace';

    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.font = font;
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";

    off = document.createElement("canvas");
    off.width = canvas.width;
    off.height = canvas.height;
    octx = off.getContext("2d");
    octx.setTransform(dpr, 0, 0, dpr, 0, 0);
    octx.font = font;
    octx.textAlign = "center";
    octx.textBaseline = "middle";

    buildHalo();
    buildCells();
    runs = [];
    paintAll();
  }

  /* a pre-rendered soft glow: scaling one sprite keeps the falloff smooth
     (drawing a fresh radial gradient every frame bands on dark backgrounds) */
  function buildHalo() {
    var size = 128;
    halo = document.createElement("canvas");
    halo.width = size;
    halo.height = size;
    var h = halo.getContext("2d");
    var g = h.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
    g.addColorStop(0, "rgba(23,232,138,0.55)");
    g.addColorStop(0.45, "rgba(23,232,138,0.18)");
    g.addColorStop(0.75, "rgba(23,232,138,0.04)");
    g.addColorStop(1, "rgba(23,232,138,0)");
    h.fillStyle = g;
    h.fillRect(0, 0, size, size);
  }

  function drawHalo(g, x, y, rad, alpha) {
    if (!halo || alpha <= 0.004) return;
    g.globalAlpha = alpha;
    g.drawImage(halo, x - rad, y - rad, rad * 2, rad * 2);
    g.globalAlpha = 1;
  }

  function buildCells() {
    cells = [];
    for (var r = 0; r < rows; r++) {
      for (var c = 0; c < cols; c++) {
        var hole = Math.random() < CONFIG.holeRatio;
        cells.push({
          x: ox + c * cw,
          y: oy + r * ch,
          col: c,
          row: r,
          to: hole ? "" : glyph(),
          from: "",
          t0: 0,
          ms: 0,
          next: 0,
          k: rand(0.62, 1.25),   // per-cell brightness variation
          hot: false,
          heat: 0,
          run: null
        });
      }
    }
    var now = nowMs();
    for (var i = 0; i < cells.length; i++) {
      cells[i].next = now + rand(0, CONFIG.holdMax);
    }
  }

  function nowMs() { return (window.performance && performance.now) ? performance.now() : Date.now(); }

  /* ---------- drawing ---------- */
  function fill(g, txt, x, y, a) {
    if (!txt || a <= 0.004) return;
    g.globalAlpha = a > 1 ? 1 : a;
    g.fillText(txt, x, y);
  }

  /* one cell, cross-fading from its old glyph to its new one */
  function paintCell(g, cell, now, alpha) {
    if (!cell.ms || now - cell.t0 >= cell.ms) {
      fill(g, cell.to, cell.x, cell.y, alpha);
      return;
    }
    var e = easeOut((now - cell.t0) / cell.ms);
    fill(g, cell.from, cell.x, cell.y - ch * 0.10 * e, alpha * (1 - e));
    fill(g, cell.to, cell.x, cell.y + ch * 0.16 * (1 - e), alpha * e);
  }

  function cellAlpha(cell) {
    if (cell.hot) return (CONFIG.dim + (CONFIG.hot - CONFIG.dim) * cell.heat) * cell.k;
    return CONFIG.dim * cell.k;
  }

  /* repaint one cell on the cached background layer */
  function repaintBg(cell) {
    var pad = 4;
    octx.clearRect(cell.x - cw / 2 - pad, cell.y - ch / 2 - pad, cw + pad * 2, ch + pad * 2);
    if (cell.hot) return;                     // live cells are drawn on the main canvas
    octx.fillStyle = COLOR_DIM;
    paintCell(octx, cell, nowMs(), cellAlpha(cell));
    octx.globalAlpha = 1;
  }

  function paintAll() {
    octx.clearRect(0, 0, W, H);
    octx.fillStyle = COLOR_DIM;
    var now = nowMs();
    for (var i = 0; i < cells.length; i++) {
      var c = cells[i];
      if (c.hot) continue;
      paintCell(octx, c, now, cellAlpha(c));
    }
    octx.globalAlpha = 1;
  }

  /* ---------- background cells ---------- */
  function updateBackground(now) {
    for (var i = 0; i < cells.length; i++) {
      var c = cells[i];
      if (c.ms && now - c.t0 >= c.ms) {
        c.ms = 0;
        c.from = "";
        if (!c.hot) {
          repaintBg(c);
          c.next = now + rand(CONFIG.holdMin, CONFIG.holdMax);
        }
      }
      if (c.hot || c.ms || now < c.next) continue;
      if (Math.random() < 0.5) { c.next = now + rand(0, 120); continue; } // spread the work
      startFade(c, glyph(), CONFIG.fadeMs);
      repaintBg(c);
    }
  }

  function startFade(cell, to, ms) {
    cell.from = cell.to;
    cell.to = to;
    cell.t0 = nowMs();
    cell.ms = ms;
  }

  /* ---------- live runs ---------- */
  function spawnRun(now) {
    var len = randInt(CONFIG.runMin, CONFIG.runMax);
    for (var attempt = 0; attempt < 12; attempt++) {
      var row = randInt(0, rows - 1);
      var col = randInt(0, Math.max(0, cols - len));
      var members = [];
      var free = true;
      for (var k = 0; k < len; k++) {
        var c = cells[row * cols + col + k];
        if (!c || c.hot || !c.to) { free = false; break; }
        members.push(c);
      }
      if (!free) continue;
      for (var m = 0; m < members.length; m++) {
        var cell = members[m];
        cell.hot = true;
        cell.heat = 0;
        cell.ms = 0;
        cell.from = "";
        repaintBg(cell);                        // take it off the cached layer
      }
      runs.push({ members: members, start: now, done: false, rest: 0, heat: 0 });
      return true;
    }
    return false;
  }

  function updateRuns(now) {
    var wanted = W < CONFIG.smallBreak ? CONFIG.runsSmall : CONFIG.runs;

    // retire runs whose pause is over (they keep their slot until then,
    // so the field breathes instead of scrambling nonstop)
    for (var i = runs.length - 1; i >= 0; i--) {
      if (runs[i].done && now >= runs[i].rest) runs.splice(i, 1);
    }
    for (var j = 0; j < runs.length; j++) {
      if (!runs[j].done) updateRun(runs[j], now);
    }

    var guard = 0;
    while (runs.length < wanted && guard++ < 4) {
      if (!spawnRun(now)) break;
    }
  }

  function updateRun(run, now) {
    var allDone = true;
    var heat = 0;
    for (var i = 0; i < run.members.length; i++) {
      var c = run.members[i];
      if (!c.hot) continue;
      var t = now - run.start - i * CONFIG.stagger;

      if (t < 0) { allDone = false; heat = Math.max(heat, c.heat); continue; }

      if (!c.burst) {                            // arm
        c.burst = t + rand(CONFIG.burstMin, CONFIG.burstMax);
        c.hold = c.burst + rand(CONFIG.holdMinHot, CONFIG.holdMaxHot);
        c.cool = c.hold + CONFIG.coolMs;
        c.step = 0;
        c.settled = false;
      }

      if (t < c.burst) {                         // scrambling fast
        allDone = false;
        c.heat = Math.min(1, c.heat + 0.14);
        if (now >= c.step) {
          startFade(c, glyph(), 100);
          c.step = now + rand(CONFIG.stepMin, CONFIG.stepMax);
        }
      } else if (t < c.hold) {                   // locking the final value
        allDone = false;
        c.heat = Math.min(1, c.heat + 0.14);
        if (!c.settled) {
          startFade(c, glyph(), CONFIG.settleMs);
          c.settled = true;
        }
      } else if (t < c.cool) {                   // fading back down
        allDone = false;
        c.heat = Math.max(0, c.heat - 0.05);
      } else {                                   // back to the background
        c.hot = false;
        c.heat = 0;
        c.ms = 0;
        c.from = "";
        c.burst = c.hold = c.cool = 0;
        c.settled = false;
        c.next = now + rand(CONFIG.holdMin, CONFIG.holdMax);
        repaintBg(c);
      }
      heat = Math.max(heat, c.heat);
    }
    run.heat = heat;
    if (allDone) {
      run.done = true;
      run.rest = now + rand(CONFIG.restMin, CONFIG.restMax);
    }
  }

  function drawRuns(now) {
    for (var i = 0; i < runs.length; i++) {
      var run = runs[i];
      if (run.done || run.heat <= 0.01) continue;
      var first = run.members[0], lastC = run.members[run.members.length - 1];

      // soft glow behind the run
      var cxp = (first.x + lastC.x) / 2;
      var cyp = (first.y + lastC.y) / 2;
      var rad = Math.max(cw * 2.4, (lastC.x - first.x) * 0.8 + cw);
      drawHalo(ctx, cxp, cyp, rad, CONFIG.halo * run.heat);

      ctx.fillStyle = COLOR_HOT;
      for (var k = 0; k < run.members.length; k++) {
        var c = run.members[k];
        if (!c.hot) continue;
        paintCell(ctx, c, now, cellAlpha(c));
      }
      ctx.globalAlpha = 1;
    }
  }

  /* ---------- loop ---------- */
  function draw(now) {
    updateBackground(now);
    updateRuns(now);

    ctx.clearRect(0, 0, W, H);
    ctx.drawImage(off, 0, 0, W, H);
    drawRuns(now);
  }

  function frame(now) {
    if (!running) return;
    raf = requestAnimationFrame(frame);
    if (!last) last = now;
    var dt = now - last;
    if (dt < frameMs) return;
    last = now - (dt % frameMs);
    draw(now);
  }

  function start() {
    if (running || reduce.matches) return;
    running = true;
    last = 0;
    raf = requestAnimationFrame(frame);
  }

  function stop() {
    running = false;
    if (raf) cancelAnimationFrame(raf);
    raf = 0;
  }

  /* a single settled frame, for reduced motion */
  function staticFrame() {
    stop();
    var now = nowMs();
    for (var i = 0; i < cells.length; i++) {
      cells[i].ms = 0;
      cells[i].from = "";
      cells[i].hot = false;
      cells[i].heat = 0;
    }
    paintAll();
    ctx.clearRect(0, 0, W, H);
    ctx.drawImage(off, 0, 0, W, H);
    // a few settled highlights so it still reads as data, not a texture
    ctx.fillStyle = COLOR_HOT;
    var picks = Math.max(3, Math.round(cols / 6));
    for (var p = 0; p < picks; p++) {
      var row = randInt(0, rows - 1);
      var col = randInt(0, Math.max(0, cols - 5));
      var rad = cw * 3;
      var x = ox + (col + 2) * cw, y = oy + row * ch;
      drawHalo(ctx, x, y, rad, CONFIG.halo * 0.6);
      ctx.fillStyle = COLOR_HOT;
      for (var k = 0; k < 4; k++) {
        var c = cells[row * cols + Math.min(cols - 1, col + k)];
        if (!c || !c.to) continue;
        fill(ctx, c.to, c.x, c.y, 0.55);
      }
    }
    ctx.globalAlpha = 1;
  }

  /* ---------- lifecycle ---------- */
  var io = null;
  function observe() {
    if (!("IntersectionObserver" in window)) { start(); return; }
    io = new IntersectionObserver(function (entries) {
      for (var i = 0; i < entries.length; i++) {
        if (entries[i].isIntersecting && !document.hidden) start();
        else stop();
      }
    }, { threshold: 0 });
    io.observe(canvas);
  }

  document.addEventListener("visibilitychange", function () {
    if (document.hidden) stop();
    else if (!io || canvas.getBoundingClientRect().top < window.innerHeight) start();
  });

  var rt = 0;
  window.addEventListener("resize", function () {
    clearTimeout(rt);
    rt = setTimeout(function () {
      layout();
      if (reduce.matches) staticFrame(); else start();
    }, 180);
  });

  if (typeof reduce.addEventListener === "function") {
    reduce.addEventListener("change", function () {
      if (reduce.matches) staticFrame(); else start();
    });
  }

  layout();
  if (reduce.matches) staticFrame();
  else observe();
})();
