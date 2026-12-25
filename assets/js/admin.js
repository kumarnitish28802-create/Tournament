/* ============================================================
   BOOYAH ESPORTS — Admin JS
   Sidebar, password eye, delete confirms, auto-dismiss notices.
   ============================================================ */
(function () {
  "use strict";

  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }

  function boot() {
    /* Sidebar (mobile) */
    var burger = $("#admBurger"), side = $("#admSide");
    if (burger && side) {
      burger.addEventListener("click", function () { side.classList.toggle("is-open"); });
    }

    /* Password visibility */
    var eye = $("#pwdEye"), pwd = $("#pwd");
    if (eye && pwd) {
      eye.addEventListener("click", function () {
        var show = pwd.type === "password";
        pwd.type = show ? "text" : "password";
        eye.innerHTML = show
          ? '<svg class="ic" aria-hidden="true"><use href="#i-x"/></svg>'
          : '<svg class="ic" aria-hidden="true"><use href="#i-eye"/></svg>';
      });
    }

    /* Delete / destructive confirm */
    if (!$(".cdlg")) {
      var dlg = document.createElement("div");
      dlg.className = "cdlg";
      dlg.innerHTML = '<div class="cdlg__bg"></div><div class="cdlg__box" role="dialog" aria-modal="true">'
        + '<h4><svg class="ic" aria-hidden="true"><use href="#i-warning"/></svg>Are you sure?</h4>'
        + '<p class="cdlg__text">This action cannot be undone.</p>'
        + '<div style="display:flex;gap:10px;justify-content:flex-end">'
        + '<button class="btn btn--ghost btn--sm" data-no>Cancel</button>'
        + '<button class="btn btn--danger btn--sm" data-yes>Yes, continue</button>'
        + "</div></div>";
      document.body.appendChild(dlg);
    }
    var cdlg = $(".cdlg"), pendingForm = null;
    function closeDlg() { cdlg.classList.remove("is-open"); pendingForm = null; }
    $$("[data-confirm]").forEach(function (form) {
      form.addEventListener("submit", function (e) {
        if (form.__confirmed) return;
        e.preventDefault();
        pendingForm = form;
        $(".cdlg__text").textContent = form.getAttribute("data-confirm");
        cdlg.classList.add("is-open");
      });
    });
    if (cdlg) {
      $("[data-no]", cdlg).addEventListener("click", closeDlg);
      $(".cdlg__bg", cdlg).addEventListener("click", closeDlg);
      $("[data-yes]", cdlg).addEventListener("click", function () {
        if (pendingForm) {
          pendingForm.__confirmed = true;
          pendingForm.submit();
        }
        closeDlg();
      });
      document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeDlg(); });
    }

    /* Notices auto-dismiss */
    $$(".notice").forEach(function (n) {
      setTimeout(function () {
        n.style.transition = "opacity .5s, transform .5s";
        n.style.opacity = "0";
        n.style.transform = "translateY(-8px)";
        setTimeout(function () { n.remove(); }, 550);
      }, 4200);
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
