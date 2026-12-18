/* ============================================================
   Site behaviour — no dependencies, no build step.
   1. Brand injection   2. Mobile nav   3. Counters
   4. Typed terminal    5. Filters       6. Demo forms
   ============================================================ */
(function () {
  "use strict";
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");
  var B = window.BRAND || {};

  /* ---------- 1. brand injection ---------- */
  function injectBrand() {
    document.querySelectorAll("[data-brand-name]").forEach(function (el) {
      el.textContent = B.name || "BRAND_NAME";
    });
    document.querySelectorAll("[data-brand-mark]").forEach(function (el) {
      el.textContent = B.mark || "<>";
    });
    document.querySelectorAll("[data-brand-tagline]").forEach(function (el) {
      el.textContent = B.tagline || "";
    });
    document.querySelectorAll("[data-brand-latin]").forEach(function (el) {
      el.textContent = B.latin || "";
    });
    var map = {
      "data-brand-wa": B.whatsapp,
      "data-brand-mail": B.email ? "mailto:" + B.email : "",
      "data-brand-ig": B.instagram,
      "data-brand-yt": B.youtube,
      "data-brand-fb": B.facebook,
      "data-brand-cta": B.primaryCta
    };
    Object.keys(map).forEach(function (attr) {
      if (!map[attr]) return;
      document.querySelectorAll("[" + attr + "]").forEach(function (el) {
        el.setAttribute("href", map[attr]);
      });
    });
    document.querySelectorAll("[data-brand-wa-label]").forEach(function (el) {
      el.textContent = B.whatsappLabel || "";
    });
    document.querySelectorAll("[data-brand-mail-label]").forEach(function (el) {
      el.textContent = B.email || "";
    });
    if (B.name) {
      document.title = document.title.replace("BRAND_NAME", B.name);
    }
    document.querySelectorAll("[data-year]").forEach(function (el) {
      el.textContent = String(new Date().getFullYear());
    });
  }

  /* ---------- 2. mobile nav ---------- */
  function initNav() {
    var toggle = document.querySelector("[data-nav-toggle]");
    var panel = document.querySelector("[data-nav-panel]");
    if (!toggle || !panel) return;
    toggle.addEventListener("click", function () {
      var open = panel.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.classList.toggle("nav-open", open);
    });
    panel.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () {
        panel.classList.remove("is-open");
        toggle.setAttribute("aria-expanded", "false");
        document.body.classList.remove("nav-open");
      });
    });
  }

  /* ---------- 3. counters ---------- */
  function initCounters() {
    var els = document.querySelectorAll("[data-count]");
    if (!els.length) return;
    var run = function (el) {
      var target = parseFloat(el.getAttribute("data-count")) || 0;
      var suffix = el.getAttribute("data-suffix") || "";
      var prefix = el.getAttribute("data-prefix") || "";
      if (reduce.matches) {
        el.textContent = prefix + target.toLocaleString("en-US") + suffix;
        return;
      }
      var start = performance.now(), dur = 1400;
      function tick(now) {
        var p = Math.min(1, (now - start) / dur);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = prefix + Math.round(target * eased).toLocaleString("en-US") + suffix;
        if (p < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    };
    if (!("IntersectionObserver" in window)) { els.forEach(run); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.4 });
    els.forEach(function (el) { io.observe(el); });
  }

  /* ---------- 4. typed terminal ---------- */
  function initTyped() {
    var lines = Array.prototype.slice.call(document.querySelectorAll("[data-type]"));
    if (!lines.length) return;
    lines.forEach(function (l) { l.dataset.text = l.textContent.trim(); l.textContent = ""; });
    if (reduce.matches) {
      lines.forEach(function (l) { l.textContent = l.dataset.text; });
      return;
    }
    var started = false;
    function start() {
      if (started) return; started = true;
      var i = 0;
      (function next() {
        if (i >= lines.length) {
          var caret = document.querySelector(".term__caret");
          if (caret) caret.classList.add("is-idle");
          return;
        }
        var el = lines[i++], txt = el.dataset.text, j = 0;
        el.classList.add("is-live");
        (function type() {
          el.textContent = txt.slice(0, ++j);
          if (j < txt.length) setTimeout(type, 18 + Math.random() * 26);
          else setTimeout(next, 260);
        })();
      })();
    }
    if (!("IntersectionObserver" in window)) { start(); return; }
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { start(); io.disconnect(); } });
    }, { threshold: 0.3 });
    io.observe(lines[0].closest(".term") || lines[0]);
  }

  /* ---------- 5. filters (courses + materials) ---------- */
  function initFilters() {
    document.querySelectorAll("[data-filter-group]").forEach(function (group) {
      var chips = group.querySelectorAll("[data-filter]");
      var items = document.querySelectorAll(group.getAttribute("data-filter-target"));
      var empty = document.querySelector(group.getAttribute("data-filter-empty") || ".__none");
      chips.forEach(function (chip) {
        chip.addEventListener("click", function () {
          chips.forEach(function (c) {
            c.classList.remove("is-active");
            c.setAttribute("aria-pressed", "false");
          });
          chip.classList.add("is-active");
          chip.setAttribute("aria-pressed", "true");
          var f = chip.getAttribute("data-filter");
          var shown = 0;
          items.forEach(function (item) {
            var ok = f === "all" || (item.getAttribute("data-tags") || "").split(" ").indexOf(f) > -1;
            item.hidden = !ok;
            if (ok) shown++;
          });
          if (empty) empty.hidden = shown !== 0;
        });
      });
    });
  }

  /* ---------- 6. demo forms ---------- */
  function initForms() {
    document.querySelectorAll("[data-demo-form]").forEach(function (form) {
      form.addEventListener("submit", function (ev) {
        ev.preventDefault();
        if (!form.reportValidity()) return;
        var done = form.parentElement.querySelector("[data-form-success]");
        if (done) {
          form.hidden = true;
          done.hidden = false;
          done.setAttribute("tabindex", "-1");
          done.focus();
        }
      });
    });
  }

  function boot() {
    injectBrand(); initNav(); initCounters(); initTyped(); initFilters(); initForms();
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();
})();
