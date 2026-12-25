/* ============================================================
   BOOYAH ESPORTS — Site JS
   Header, drawer, reveals, FAQ, tilt, modal, misc motion.
   Vanilla JS only — fast, no dependencies.
   ============================================================ */
(function () {
  "use strict";

  var REDUCED = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var TOUCH = window.matchMedia("(hover: none), (pointer: coarse)").matches;

  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }

  /* ---------- Header solid state ---------- */
  function initHeader() {
    var hdr = $("#hdr");
    if (!hdr) return;
    var onScroll = function () { hdr.classList.toggle("is-solid", window.scrollY > 24); };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();

    /* Active link highlight */
    var links = $$(".nav__lnk[href^='/']");
    if (links.length && "IntersectionObserver" in window) {
      var spy = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (!en.isIntersecting || en.target.id !== "top") return;
        });
      }, { rootMargin: "-40% 0px -55% 0px" });
      $$("section[id]").forEach(function (sec) { spy.observe(sec); });
    }
  }

  /* ---------- Mobile drawer ---------- */
  function initDrawer() {
    var burger = $("#burger"), drawer = $("#drawer");
    if (!burger || !drawer) return;
    var setOpen = function (open) {
      burger.classList.toggle("is-open", open);
      drawer.classList.toggle("is-open", open);
      burger.setAttribute("aria-expanded", open ? "true" : "false");
      drawer.setAttribute("aria-hidden", open ? "false" : "true");
      document.body.style.overflow = open ? "hidden" : "";
    };
    burger.addEventListener("click", function () { setOpen(!drawer.classList.contains("is-open")); });
    $$("a", drawer).forEach(function (a) { a.addEventListener("click", function () { setOpen(false); }); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") setOpen(false); });
  }

  /* ---------- Reveal on scroll ---------- */
  function initReveal() {
    var items = $$(".reveal");
    if (REDUCED || !("IntersectionObserver" in window)) {
      items.forEach(function (n) { n.classList.add("in"); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); }
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -5% 0px" });
    items.forEach(function (n) { io.observe(n); });
  }

  /* ---------- FAQ accordion ---------- */
  function initFaq() {
    $$(".faq__item").forEach(function (item) {
      var q = $(".faq__q", item), a = $(".faq__a", item);
      if (!q || !a) return;
      q.addEventListener("click", function () {
        var open = item.classList.contains("is-open");
        $$(".faq__item.is-open").forEach(function (o) {
          o.classList.remove("is-open");
          $(".faq__a", o).style.maxHeight = "0px";
          $(".faq__q", o).setAttribute("aria-expanded", "false");
        });
        if (!open) {
          item.classList.add("is-open");
          a.style.maxHeight = a.scrollHeight + "px";
          q.setAttribute("aria-expanded", "true");
        }
      });
    });
  }

  /* ---------- Card tilt ---------- */
  function initTilt() {
    if (TOUCH || REDUCED) return;
    $$(".feat, .tcard, .step").forEach(function (card) {
      card.addEventListener("mousemove", function (e) {
        var r = card.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width - 0.5;
        var y = (e.clientY - r.top) / r.height - 0.5;
        card.style.transform = "perspective(850px) rotateX(" + (-y * 4.5).toFixed(2) + "deg) rotateY(" + (x * 4.5).toFixed(2) + "deg) translateY(-6px)";
      });
      card.addEventListener("mouseleave", function () { card.style.transform = ""; });
    });
  }

  /* ---------- Tournament data + modal ---------- */
  function initData() {
    var dataEl = $("#tdata");
    var modal = $("#tmodal");
    if (!dataEl || !modal) return;
    var data = {};
    try { data = JSON.parse(dataEl.textContent || "{}"); } catch (e) { data = {}; }
    var map = {};
    (Array.isArray(data) ? data : []).forEach(function (t) { map[t.id] = t; });

    function esc(s) {
      return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
        return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
      });
    }

    function open(id) {
      var t = map[id];
      if (!t) return;
      var rows = [
        ["Game", esc(t.game)],
        ["Mode", esc(t.mode)],
        ["Map", esc(t.map || "—")],
        ["Starts", esc(t.start)],
        ["Prize pool", esc(t.prize || "To be announced")],
        ["Entry", t.entryType === "free" ? '<b class="is-free" style="color:#2fe6a7">Free</b>' : "<b>" + esc(t.entryFee) + "</b>"],
        ["Per kill", esc(t.perKill || "—")],
        ["Slots", esc((t.filled || 0) + " / " + (t.slots || 0) + " filled")]
      ];
      var pills = { upcoming: "Upcoming", live: "Live Now", completed: "Completed", cancelled: "Cancelled" };
      var html = '<div class="tmd__game">' + esc(t.game) + " · " + esc(t.mode) + "</div>"
        + '<h3 class="tmd__title" id="tmodal-title">' + esc(t.title) + "</h3>"
        + '<div class="tmd__meta"><span class="pill pill--' + esc(t.status) + '"><i></i>' + esc(pills[t.status] || t.status) + "</span>"
        + '<span class="chip">' + esc(t.start) + "</span></div>"
        + '<div class="tmd__rows">' + rows.map(function (r) {
            return '<div class="tmd__row"><span>' + r[0] + "</span>" + r[1] + "</div>";
          }).join("") + "</div>"
        + (t.rules ? '<div class="tmd__rules"><h4>Rules</h4><p>' + esc(t.rules) + "</p></div>" : "")
        + '<div class="tmd__cta"><a class="btn btn--primary" href="/download.php">Join from the App</a></div>';
      $("#tmodal-body").innerHTML = html;
      modal.classList.add("is-open");
      modal.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
    }
    function close() {
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
    }

    $$(".tcard__more").forEach(function (btn) {
      btn.addEventListener("click", function () { open(btn.getAttribute("data-open")); });
    });
    $$("[data-close]", modal).forEach(function (el) { el.addEventListener("click", close); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") close(); });
  }

  /* ---------- Count-up for real numbers ---------- */
  function initCounters() {
    if (REDUCED) return;
    var els = $$("[data-count]");
    if (!els.length) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        io.unobserve(en.target);
        var el = en.target, target = parseInt(el.getAttribute("data-count"), 10) || 0;
        var t0 = performance.now(), dur = 1400;
        (function step(t) {
          var p = Math.min(1, (t - t0) / dur);
          el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString("en-IN");
          if (p < 1) requestAnimationFrame(step);
        })(t0);
      });
    }, { threshold: 0.5 });
    els.forEach(function (el) { io.observe(el); });
  }

  function boot() {
    initHeader();
    initDrawer();
    initReveal();
    initFaq();
    initTilt();
    initData();
    initCounters();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
