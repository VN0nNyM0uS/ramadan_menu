/* Roadha.online – site logic. You normally do NOT need to edit this file.
   Edit the files in /data instead. */
(function () {
  const S = window.SITE || {}, A = window.ADS || {}, R = window.RESTAURANTS || [], P = window.PROMOTIONS || [];
  const $ = (s, el = document) => el.querySelector(s);
  const esc = (t) => String(t == null ? "" : t).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const safeUrl = (u) => (/^(https?:|mailto:|tel:|\/|\.|[a-z0-9_-]+\.)/i.test(u || "") ? u : "");
  const ICON = {
    utensils: '<svg class="i" viewBox="0 0 24 24"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2M7 2v20M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>',
    pin: '<svg class="i" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
    arrow: '<svg class="i" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
    phone: '<svg class="i" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>',
    chat: '<svg class="i" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2-5.3A8.5 8.5 0 1 1 21 11.5z"/></svg>',
    mail: '<svg class="i" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>',
    fb: '<svg class="i" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
    ig: '<svg class="i" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8"/></svg>',
    tt: '<svg class="i" viewBox="0 0 24 24"><path d="M9 12a4 4 0 1 0 4 4V3a5 5 0 0 0 5 5"/></svg>'
  };
  const mailto = (subj) => S.email ? "mailto:" + S.email + "?subject=" + encodeURIComponent(subj) : "";
  const wa = (n, text) => "https://wa.me/" + String(n).replace(/\D/g, "") + (text ? "?text=" + encodeURIComponent(text) : "");

  /* ---------- ad slots ---------- */
  function emptySlot(title, size, cls) {
    if (S.showEmptySlots === false) return null;
    const a = document.createElement(S.email ? "a" : "div");
    a.className = "slot-empty";
    if (S.email) a.href = mailto("Advertising on Roadha.online – " + title);
    a.innerHTML = "<b>" + esc(title) + "</b><span>Advertise here · " + esc(size) + "</span>";
    return a;
  }
  function wrapLink(inner, link, alt) {
    const u = safeUrl(link);
    const el = document.createElement(u ? "a" : "div");
    el.className = "slot";
    if (u) { el.href = u; el.target = "_blank"; el.rel = "sponsored noopener"; el.setAttribute("aria-label", alt || "Sponsor"); }
    el.appendChild(inner);
    return el;
  }
  function picture(desktop, mobile, alt, onFail) {
    const p = document.createElement("picture");
    if (mobile) { const s = document.createElement("source"); s.media = "(max-width:640px)"; s.srcset = mobile; p.appendChild(s); }
    const i = document.createElement("img");
    i.src = desktop || mobile; i.alt = alt || "Sponsor"; i.loading = "lazy";
    i.onerror = onFail;
    p.appendChild(i);
    return p;
  }
  function labelled(el) {
    const box = document.createElement("div");
    box.innerHTML = '<div class="slot-label">Sponsored</div>';
    box.appendChild(el);
    return box;
  }
  function fillBanner(host, cfg, title, size, label) {
    if (!host) return;
    host.innerHTML = "";
    const fallback = () => { host.innerHTML = ""; const e = emptySlot(title, size); if (e) host.appendChild(e); };
    if (cfg && (cfg.desktop || cfg.mobile)) {
      host.appendChild(labelled(wrapLink(picture(cfg.desktop, cfg.mobile, cfg.alt, fallback), cfg.link, cfg.alt)));
    } else fallback();
  }

  function rotating(host) {
    if (!host) return;
    const list = (A.rotating || []).filter((x) => x && (x.desktop || x.mobile));
    if (!list.length) {
      const e = emptySlot("Rotating Banner", "728 × 90 px · 20-second slot");
      if (e) host.appendChild(e); else host.remove();
      return;
    }
    const secs = Math.max(3, +S.rotationSeconds || 20);
    host.innerHTML = '<div class="slot-label">Sponsored</div><div class="frames"></div><div class="dots"></div>';
    const frames = $(".frames", host), dots = $(".dots", host);
    list.forEach((ad, k) => {
      const f = document.createElement("div"); f.className = "frame";
      f.appendChild(wrapLink(picture(ad.desktop, ad.mobile, ad.alt, () => f.remove()), ad.link, ad.alt));
      frames.appendChild(f);
      dots.appendChild(document.createElement("i"));
    });
    let n = 0;
    const show = () => {
      const fs = frames.children, ds = dots.children;
      if (!fs.length) return;
      n = n % fs.length;
      [...fs].forEach((f, k) => f.classList.toggle("on", k === n));
      [...ds].forEach((d, k) => d.classList.toggle("on", k === n));
    };
    show();
    if (list.length > 1) setInterval(() => { n++; show(); }, secs * 1000);
    else dots.style.display = "none";
  }

  /* ---------- shared bits ---------- */
  function footer() {
    $("#yr").textContent = new Date().getFullYear();
    const soc = $("#soc"); if (!soc) return;
    const items = [
      [S.facebook, ICON.fb, "Facebook"], [S.instagram, ICON.ig, "Instagram"], [S.tiktok, ICON.tt, "TikTok"],
      [S.phone ? "tel:" + S.phone.replace(/\s/g, "") : "", ICON.phone, "Call"],
      [S.whatsapp ? wa(S.whatsapp) : "", ICON.chat, "WhatsApp"], [S.email ? "mailto:" + S.email : "", ICON.mail, "Email"]
    ];
    soc.innerHTML = items.filter((x) => safeUrl(x[0])).map((x) => '<a href="' + esc(x[0]) + '" target="_blank" rel="noopener" aria-label="' + x[2] + '">' + x[1] + "</a>").join("");
    if (!soc.innerHTML) soc.closest(".contact").style.display = "none";
  }
  function photoBox(src, alt) {
    const d = document.createElement("div"); d.className = "ph";
    d.innerHTML = ICON.utensils;
    if (src) { const i = document.createElement("img"); i.src = src; i.alt = alt || ""; i.loading = "lazy"; i.onerror = () => i.remove(); d.appendChild(i); }
    return d;
  }
  const tagsHtml = (t) => '<div class="tags">' + (t || []).map((x) => '<span class="tag ' + esc(x) + '">' + esc(x) + "</span>").join("") + "</div>";

  /* ---------- home page ---------- */
  window.RoadhaHome = function () {
    fillBanner($("#slot-main"), A.mainSponsor, "Main Sponsor", "970 × 90 px desktop · 320 × 100 px mobile");
    $("#hero-title").textContent = S.heroTitle || "Ramadan Mubarak";
    $("#hero-sub").textContent = S.heroSubtitle || "";
    const hi = $("#hero-img");
    hi.onload = () => { hi.hidden = false; $("#hero").classList.add("has-img"); };
    hi.onerror = () => hi.remove();
    if (hi.complete) { if (hi.naturalWidth) hi.onload(); else hi.remove(); }

    const areas = ["All"].concat(S.areas || []);
    const TITLES = { Iftar: "Iftar Menus", Tharaweesh: "Tharaweesh Menus", Promo: "Ramadan Promotions" };
    let cur = "All", cat = "";
    const chips = $("#chips"), grid = $("#grid"), cats = $("#cats");
    const hasCat = (r, c) => !c || (r.tags || []).includes(c);
    const inArea = (r) => cur === "All" || r.area === cur;
    const strip = $("#strip"), stripRow = $("#strip-row");
    function promoCard(p) {
      const el = document.createElement(safeUrl(p.link) ? "a" : "article");
      el.className = "pcard";
      if (safeUrl(p.link)) { el.href = p.link; el.target = "_blank"; el.rel = "sponsored noopener"; }
      const im = photoBox(p.image, p.title);
      im.classList.add("pimg");
      im.insertAdjacentHTML("afterbegin", '<span class="pbadge">Promotion</span>');
      el.appendChild(im);
      el.insertAdjacentHTML("beforeend", '<div class="pbd"><small>' + esc(p.business) + "</small><h3>" + esc(p.title) + "</h3>" +
        (p.details ? "<p>" + esc(p.details) + "</p>" : "") + (p.until ? '<em class="until">' + esc(p.until) + "</em>" : "") +
        (safeUrl(p.link) ? '<span class="more">' + esc(p.button || "View promotion") + " " + ICON.arrow + "</span>" : "") + "</div>");
      return el;
    }
    function promoEmpty() {
      if (S.showEmptySlots === false) return null;
      const a = document.createElement(S.email ? "a" : "div");
      a.className = "pcard pempty";
      if (S.email) a.href = mailto("Ramadan Promotion on Roadha.online");
      a.innerHTML = "<b>Promote your Ramadan offer here</b><span>" + esc(S.promotionPrice || "") + "</span><i>Contact us</i>";
      return a;
    }
    function drawStrip() {
      stripRow.innerHTML = "";
      const items = P.slice(0, 8).map(promoCard); const e = !P.length ? promoEmpty() : null;
      if (e) items.push(e);
      items.forEach((x) => stripRow.appendChild(x));
      strip.hidden = !items.length || cat === "Promo";
    }
    $("#see-promos").addEventListener("click", () => { cat = "Promo"; draw(); $("#restaurants").scrollIntoView({ behavior: "smooth", block: "start" }); });
    function draw() {
      chips.innerHTML = areas.map((a) => '<button class="chip' + (a === cur ? " on" : "") + '" data-a="' + esc(a) + '">' + esc(a) + "</button>").join("");
      cats.querySelectorAll(".cat").forEach((b) => {
        const c = b.dataset.c, n = c === "Promo" ? P.length : R.filter((r) => inArea(r) && hasCat(r, c)).length;
        b.classList.toggle("on", c === cat);
        b.setAttribute("aria-pressed", c === cat);
        $("small", b).textContent = n + (n === 1 ? " listing" : " listings");
      });
      $("#list-title").textContent = cat ? TITLES[cat] : "Our Restaurants";
      drawStrip();
      chips.style.display = cat === "Promo" ? "none" : "";
      grid.innerHTML = "";
      if (cat === "Promo") {
        const items = P.map(promoCard); const e = promoEmpty(); if (e) items.push(e);
        if (!items.length) grid.innerHTML = '<div class="empty">No promotions yet. Please check back soon.</div>';
        items.forEach((x) => grid.appendChild(x));
        return;
      }
      const list = R.filter((r) => inArea(r) && hasCat(r, cat));
      grid.innerHTML = "";
      if (!list.length) { grid.innerHTML = '<div class="empty">Nothing listed here yet. Please check back soon.</div>'; return; }
      list.forEach((r) => {
        const a = document.createElement("a");
        a.className = "card"; a.href = "restaurant.html?id=" + encodeURIComponent(r.id);
        const ph = photoBox(r.photo, r.name);
        ph.insertAdjacentHTML("afterbegin", '<span class="area">' + ICON.pin + esc(r.area) + "</span>");
        a.appendChild(ph);
        a.insertAdjacentHTML("beforeend",
          '<div class="bd"><h3>' + esc(r.name) + "</h3>" + tagsHtml(r.tags) + (r.summary ? "<p>" + esc(r.summary) + "</p>" : "") +
          '<span class="more">View offers ' + ICON.arrow + "</span></div>");
        grid.appendChild(a);
      });
    }
    chips.addEventListener("click", (e) => { const b = e.target.closest(".chip"); if (b) { cur = b.dataset.a; draw(); } });
    cats.addEventListener("click", (e) => {
      const b = e.target.closest(".cat"); if (!b) return;
      cat = cat === b.dataset.c ? "" : b.dataset.c; draw();
      if (cat) $("#restaurants").scrollIntoView({ behavior: "smooth", block: "start" });
    });
    draw();

    rotating($("#slot-rot"));

    const btns = $("#cta-btns");
    if (S.whatsapp) btns.insertAdjacentHTML("beforeend", '<a class="btn" target="_blank" rel="noopener" href="' + esc(wa(S.whatsapp, "Hello Roadha.online, I would like to add my restaurant menu.")) + '">' + ICON.chat + "WhatsApp us</a>");
    if (S.email) btns.insertAdjacentHTML("beforeend", '<a class="btn red" href="' + esc(mailto("Add my menu to Roadha.online")) + '">' + ICON.mail + "Email us</a>");
    if (!btns.innerHTML) btns.innerHTML = '<span style="font-weight:700;color:#c9cec7">Contact us using the links below.</span>';
    footer();
  };

  /* ---------- restaurant page ---------- */
  window.RoadhaRestaurant = function () {
    const id = new URLSearchParams(location.search).get("id");
    const r = R.find((x) => x.id === id);
    const page = $("#page");
    if (!r) {
      page.innerHTML = '<div class="nf"><h1>Restaurant not found</h1><p style="margin:10px 0 20px;color:#5d625b">It may have been removed.</p><a class="btn" href="index.html#restaurants">See all restaurants</a></div>';
      footer(); return;
    }
    document.title = r.name + " | Iftar & Ramadan Menus | Roadha.online";
    const banner = document.createElement("section");
    banner.className = "r-banner";
    const photo = document.createElement("div"); photo.className = "photo";
    if (r.photo) { const i = document.createElement("img"); i.src = r.photo; i.alt = r.name; i.onerror = () => photo.remove(); photo.appendChild(i); } else photo.remove();
    banner.appendChild(photo);
    const meta = [];
    if (r.area) meta.push("<span>" + ICON.pin + esc(r.area) + (r.address && r.address !== r.area ? " · " + esc(r.address) : "") + "</span>");
    if (r.phone) meta.push("<span>" + ICON.phone + esc(r.phone) + "</span>");
    banner.insertAdjacentHTML("beforeend", '<div class="txt">' + tagsHtml(r.tags) + "<h1>" + esc(r.name) + "</h1>" + (r.summary ? '<p style="margin-top:8px;color:#cfd4cc;font-size:15px">' + esc(r.summary) + "</p>" : "") + '<div class="meta">' + meta.join("") + "</div></div>");
    page.appendChild(banner);

    // PACKAGE 2: RESTAURANT PAGE SPONSOR – below restaurant name, before the offers
    const sp = document.createElement("div"); sp.className = "slot-rest";
    const cfg = (r.sponsor && r.sponsor.image) ? r.sponsor : A.restaurantPage;
    const fb = () => { sp.innerHTML = ""; const e = emptySlot("Restaurant Page Sponsor", "300 × 250 px"); if (e) sp.appendChild(e); else sp.remove(); };
    if (cfg && cfg.image) {
      const i = document.createElement("img"); i.src = cfg.image; i.alt = cfg.alt || "Sponsor"; i.width = 300; i.height = 250; i.onerror = fb;
      sp.appendChild(labelled(wrapLink(i, cfg.link, cfg.alt)));
    } else fb();
    page.appendChild(sp);

    const h = (t) => '<div class="sec-head" style="margin:30px 0 0"><h2>' + t + "</h2></div>";
    page.insertAdjacentHTML("beforeend", h("Menus &amp; offers"));
    const offers = document.createElement("div"); offers.className = "offers";
    if (r.offers && r.offers.length) {
      offers.innerHTML = r.offers.map((o) => '<div class="offer"><div><h3>' + esc(o.title) + "</h3>" + (o.details ? "<p>" + esc(o.details) + "</p>" : "") + "</div>" + (o.price ? '<div class="pr">' + esc(o.price) + "</div>" : "") + "</div>").join("");
    } else offers.innerHTML = '<div class="empty" style="background:#fff;border-radius:12px;border:1px solid var(--line)">Offers coming soon. Please contact the restaurant for details.</div>';
    page.appendChild(offers);

    const btns = [];
    if (r.phone) btns.push('<a class="btn" href="tel:' + esc(r.phone.replace(/\s/g, "")) + '">' + ICON.phone + "Call to book</a>");
    if (r.whatsapp) btns.push('<a class="btn ghost" target="_blank" rel="noopener" href="' + esc(wa(r.whatsapp, "Hello " + r.name + ", I found you on Roadha.online and would like to reserve Iftar.")) + '">' + ICON.chat + "WhatsApp</a>");
    if (btns.length) page.insertAdjacentHTML("beforeend", '<div class="btn-row book">' + btns.join("") + "</div>");

    if (r.gallery && r.gallery.length) {
      page.insertAdjacentHTML("beforeend", h("Photos &amp; menu"));
      const g = document.createElement("div"); g.className = "gal";
      r.gallery.forEach((src) => { const i = document.createElement("img"); i.src = src; i.alt = r.name; i.loading = "lazy"; i.onerror = () => i.remove(); g.appendChild(i); });
      page.appendChild(g);
      const lb = $("#lb"), li = $("img", lb);
      g.addEventListener("click", (e) => { if (e.target.tagName === "IMG") { li.src = e.target.src; lb.classList.add("on"); } });
      lb.addEventListener("click", () => lb.classList.remove("on"));
    }
    footer();
  };
})();
