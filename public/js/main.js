/* R.M. Amenya & Company Advocates — site behaviour.
   Settings you may want to change live in js/site-config.js, not here. */
(function () {
  "use strict";

  var cfg = window.RMA_CONFIG || {};
  var root = document.documentElement;
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  root.classList.add("js");

  /* ---------- Config switches ---------- */
  if (cfg.showPracticeAreas === false) root.classList.add("no-practice");

  // Photograph slots: images only load when showPhotos is true.
  document.querySelectorAll("[data-photo-slot]").forEach(function (slot) {
    var img = slot.querySelector("img[data-src]");
    var fallback = slot.querySelector(".portrait__fallback");
    if (cfg.showPhotos === true && img) {
      img.src = img.getAttribute("data-src");
      img.hidden = false;
      if (fallback) fallback.hidden = true;
      slot.classList.add("is-visible");
    }
  });
  // Small portraits (avatars) appear only when showPhotos is true.
  if (cfg.showPhotos === true) {
    document.querySelectorAll("[data-photo-only]").forEach(function (box) {
      box.querySelectorAll("img[data-src]").forEach(function (im) { im.src = im.getAttribute("data-src"); });
      box.hidden = false;
    });
  }

  /* ---------- Contact details from config ---------- */
  function setText(key, value) {
    document.querySelectorAll('[data-cfg="' + key + '"]').forEach(function (el) { if (value) el.textContent = value; });
  }
  setText("phone", cfg.phoneDisplay);
  setText("phone-office", cfg.phoneOfficeDisplay);
  setText("address", cfg.address);
  setText("hours", cfg.hours);
  setText("admitted", cfg.admitted);
  setText("email", cfg.email);

  document.querySelectorAll('[data-cfg-href="tel"]').forEach(function (a) { if (cfg.phoneIntl) a.href = "tel:" + cfg.phoneIntl; });
  document.querySelectorAll('[data-cfg-href="tel-office"]').forEach(function (a) { if (cfg.phoneOfficeIntl) a.href = "tel:" + cfg.phoneOfficeIntl; });
  document.querySelectorAll('[data-cfg-href="wa"]').forEach(function (a) {
    if (cfg.whatsappNumber) a.href = "https://wa.me/" + cfg.whatsappNumber + "?text=" + encodeURIComponent("Hello, R.M. Amenya & Company Advocates. I would like to speak with an advocate regarding a legal matter. Kindly let me know how you can assist me");
  });
  document.querySelectorAll('[data-cfg-href="mail"]').forEach(function (a) {
    if (cfg.email) { a.href = "mailto:" + cfg.email; } else { var item = a.closest("[data-needs-email]"); if (item) item.hidden = true; }
  });
  document.querySelectorAll("[data-needs-email]").forEach(function (el) { if (!cfg.email) el.hidden = true; });
  if (cfg.mapQuery) {
    document.querySelectorAll("iframe[data-map]").forEach(function (f) {
      f.src = "https://www.google.com/maps?q=" + encodeURIComponent(cfg.mapQuery) + "&output=embed";
    });
  }

  /* ---------- Hero background video ---------- */
  var heroVideo = document.querySelector(".hero-video");
  var vToggle = document.querySelector("[data-video-toggle]");
  if (heroVideo) {
    var setVideo = function (play) {
      if (play) { var p = heroVideo.play(); if (p && p.catch) p.catch(function () {}); } else { heroVideo.pause(); }
      if (vToggle) {
        vToggle.setAttribute("aria-pressed", play ? "false" : "true");
        vToggle.setAttribute("aria-label", play ? "Pause background video" : "Play background video");
        var label = vToggle.querySelector("span"); if (label) label.textContent = play ? "Pause video" : "Play video";
      }
    };
    // Respect "reduce motion" and data-saver; visitors can still press play.
    var saveData = navigator.connection && navigator.connection.saveData;
    if (reduceMotion || saveData) { setVideo(false); } else { setVideo(true); }
    if (vToggle) vToggle.addEventListener("click", function () { setVideo(heroVideo.paused); });
    // Stop decoding while the hero is off-screen (saves battery on phones).
    if ("IntersectionObserver" in window && !reduceMotion && !saveData) {
      new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (vToggle && vToggle.getAttribute("aria-pressed") === "true") return; // user paused it
          if (e.isIntersecting) { var p = heroVideo.play(); if (p && p.catch) p.catch(function () {}); } else { heroVideo.pause(); }
        });
      }, { threshold: 0.05 }).observe(heroVideo);
    }
  }

  /* ---------- Header ---------- */
  var header = document.querySelector(".site-header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---------- Mobile menu ---------- */
  var toggle = document.querySelector(".nav-toggle");
  var mobile = document.getElementById("mobile-nav");
  function setMenu(open) {
    if (!toggle || !mobile) return;
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    mobile.classList.toggle("is-open", open);
    document.body.classList.toggle("nav-open", open);
    if (open) { var first = mobile.querySelector("a"); if (first) window.setTimeout(function () { first.focus(); }, 60); }
  }
  if (toggle && mobile) {
    toggle.addEventListener("click", function () { setMenu(toggle.getAttribute("aria-expanded") !== "true"); });
    mobile.querySelectorAll("a").forEach(function (a) { a.addEventListener("click", function () { setMenu(false); }); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape" && mobile.classList.contains("is-open")) { setMenu(false); toggle.focus(); } });
    window.addEventListener("resize", function () { if (window.innerWidth >= 1140) setMenu(false); });
  }

  /* ---------- Reveal on scroll ---------- */
  var items = document.querySelectorAll("[data-reveal]");
  if (items.length) {
    if (reduceMotion || !("IntersectionObserver" in window)) {
      items.forEach(function (el) { el.classList.add("is-visible"); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) { entry.target.classList.add("is-visible"); io.unobserve(entry.target); }
        });
      }, { threshold: 0.04, rootMargin: "80px 0px 80px 0px" });
      items.forEach(function (el, i) { el.style.setProperty("--d", ((i % 4) * 0.08) + "s"); io.observe(el); });
      items.forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.top < (window.innerHeight || 800) && r.bottom > 0) el.classList.add("is-visible");
      });
    }
  }

  /* ---------- Year ---------- */
  document.querySelectorAll("[data-year]").forEach(function (el) { el.textContent = new Date().getFullYear(); });

  /* ---------- Contact form ---------- */
  var form = document.querySelector("[data-contact-form]");
  if (form) {
    var status = form.querySelector("[data-form-status]");
    var btn = form.querySelector("[data-submit]");
    var loadedAt = Date.now();

    function say(type, msg) { status.className = "form-status is-" + type; status.textContent = msg; }
    function fieldOf(el) { return el.closest(".field") || el.closest(".check"); }

    var params = new URLSearchParams(window.location.search);
    var topic = params.get("topic");
    var typeSel = form.querySelector("#matter");
    if (topic && typeSel) { Array.prototype.forEach.call(typeSel.options, function (o) { if (o.value === topic) typeSel.value = topic; }); }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var ok = true;
      form.querySelectorAll("[required]").forEach(function (f) {
        var v = (f.type === "checkbox") ? f.checked : f.value.trim().length > 0;
        if (f.type === "email" && f.value.trim()) v = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.value.trim());
        var wrap = fieldOf(f); if (wrap) wrap.classList.toggle("has-error", !v);
        f.setAttribute("aria-invalid", v ? "false" : "true");
        if (!v) ok = false;
      });
      if (!ok) { say("error", "Please complete the highlighted fields."); var bad = form.querySelector('[aria-invalid="true"]'); if (bad) bad.focus(); return; }

      // Spam checks: hidden trap field and a minimum time on the page.
      if (form.querySelector('[name="_honey"]').value || Date.now() - loadedAt < 2500) { say("success", "Thank you. We will be in touch."); return; }

      var data = {
        name: form.name.value.trim(), phone: form.phone.value.trim(), email: form.email.value.trim(),
        matter: form.matter.value, message: form.message.value.trim()
      };

      if (cfg.formEndpoint) {
        btn.disabled = true; btn.querySelector("span").textContent = "Sending…";
        var body = new FormData(); Object.keys(data).forEach(function (k) { body.append(k, data[k]); });
        body.append("_subject", "New website enquiry: " + data.matter); body.append("_template", "table"); body.append("_captcha", "false");
        fetch(cfg.formEndpoint, { method: "POST", body: body, headers: { Accept: "application/json" } })
          .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; }); })
          .then(function (res) {
            var sent = res.ok && res.j && (res.j.success === true || res.j.success === "true");   // the text "false" must NOT count as success
            if (sent) { say("success", "Thank you. Your message has been sent and we will respond during office hours."); form.reset(); }
            else { say("error", (res.j && res.j.message) || "Your message could not be sent. Please call or WhatsApp " + (cfg.phoneDisplay || "us") + " or call " + (cfg.phoneOfficeDisplay || "the office") + " instead."); }
          })
          .catch(function () { say("error", "Your message could not be sent. Please call or WhatsApp " + (cfg.phoneDisplay || "us") + " or call " + (cfg.phoneOfficeDisplay || "the office") + " instead."); })
          .finally(function () { btn.disabled = false; btn.querySelector("span").textContent = "Send enquiry"; });
        return;
      }

      // Default: open WhatsApp with the enquiry pre-filled.
      var text = "Hello, my name is " + data.name + ".\nMatter: " + data.matter + "\nPhone: " + data.phone +
        (data.email ? "\nEmail: " + data.email : "") + "\n\n" + data.message;
      var url = "https://wa.me/" + (cfg.whatsappNumber || "") + "?text=" + encodeURIComponent(text);
      say("info", "Opening WhatsApp so you can send your message…");
      window.open(url, "_blank", "noopener");
    });
  }
})();
