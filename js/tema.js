/* ==========================================================================
   BLUENEPTUN – skripty témy
   1. Navigácia   2. Rok v pätičke a skok hore   3. Galéria (filter + lightbox)
   Cookies (GDPR) rieši plugin CookieYes / WPConsent, formuláre WPForms.
   ========================================================================== */
(function () {
    "use strict";

    /* 1. NAVIGÁCIA ------------------------------------------------------------ */
    var menuTlacidlo = document.getElementById("menuTlacidlo");
    var menu = document.getElementById("menu");

    function nastavMenu(otvorene) {
        if (!menu) return;
        menu.classList.toggle("otvorene", otvorene);
        menuTlacidlo.setAttribute("aria-expanded", String(otvorene));
        menuTlacidlo.setAttribute("aria-label", otvorene ? "Zavrieť navigáciu" : "Otvoriť navigáciu");
        menuTlacidlo.textContent = otvorene ? "✕" : "☰";
    }
    if (menu && menuTlacidlo) {
        menuTlacidlo.addEventListener("click", function () { nastavMenu(!menu.classList.contains("otvorene")); });
        menu.querySelectorAll("a").forEach(function (a) { a.addEventListener("click", function () { nastavMenu(false); }); });
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape" && menu.classList.contains("otvorene")) { nastavMenu(false); menuTlacidlo.focus(); }
        });
        document.addEventListener("click", function (e) { if (!e.target.closest(".navigacia")) nastavMenu(false); });
        window.matchMedia("(max-width: 1100px)").addEventListener("change", function () { nastavMenu(false); });
    }

    /* Externé odkazy sa otvoria v novej karte a bezpečne (rel="noopener"). */
    document.querySelectorAll('a[href^="http"]').forEach(function (a) {
        if (a.hostname && a.hostname !== location.hostname) {
            a.target = "_blank";
            a.rel = "noopener noreferrer";
        }
    });

    /* 2. ROK V PÄTIČKE A SKOK HORE ------------------------------------------- */
    document.querySelectorAll(".rok").forEach(function (el) { el.textContent = new Date().getFullYear(); });

    var plynulo = !window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    function hore() {
        window.scrollTo({ top: 0, behavior: plynulo ? "smooth" : "auto" });
        var ciel = document.querySelector(".preskocit");
        if (ciel) ciel.focus({ preventScroll: true });
    }
    document.querySelectorAll("[data-skok-hore]").forEach(function (b) { b.addEventListener("click", hore); });

    var skok = document.createElement("button");
    skok.type = "button";
    skok.className = "skok-hore";
    skok.setAttribute("aria-label", "Skok na začiatok stránky");
    skok.title = "Hore";
    skok.textContent = "↑";
    skok.addEventListener("click", hore);
    document.body.appendChild(skok);
    function ukazSkok() { skok.classList.toggle("viditelne", window.scrollY > 500); }
    window.addEventListener("scroll", ukazSkok, { passive: true });
    ukazSkok();

})();

/* 3. GALÉRIA */
(function () {
    "use strict";
    var filtre = document.querySelectorAll(".filter [data-filter]");
    var galerie = document.querySelectorAll(".galeria[data-kategoria]");
    if (!galerie.length) return;

    function vyber(kategoria, zapisDoAdresy) {
        if (!document.querySelector('.filter [data-filter="' + kategoria + '"]')) kategoria = "vsetko";
        filtre.forEach(function (b) { b.setAttribute("aria-pressed", String(b.dataset.filter === kategoria)); });
        galerie.forEach(function (g) { g.hidden = kategoria !== "vsetko" && g.dataset.kategoria !== kategoria; });
        if (zapisDoAdresy) history.replaceState(null, "", kategoria === "vsetko" ? location.pathname : "#" + kategoria);
    }
    filtre.forEach(function (b) { b.addEventListener("click", function () { vyber(b.dataset.filter, true); }); });
    vyber(location.hash.slice(1) || "vsetko", false);
    window.addEventListener("hashchange", function () { vyber(location.hash.slice(1) || "vsetko", false); });

    /* Lightbox */
    var box = document.createElement("dialog");
    box.className = "lightbox";
    box.setAttribute("aria-label", "Zväčšená fotografia");
    box.innerHTML =
        '<img alt="">' +
        '<p class="lightbox-popis" aria-live="polite"></p>' +
        '<button type="button" class="lightbox-zavriet" aria-label="Zavrieť">×</button>' +
        '<button type="button" class="lightbox-spat" aria-label="Predchádzajúca fotografia">‹</button>' +
        '<button type="button" class="lightbox-dalej" aria-label="Ďalšia fotografia">›</button>';
    document.body.appendChild(box);
    var obr = box.querySelector("img");
    var popis = box.querySelector(".lightbox-popis");
    var polozky = [], index = 0, spustac = null;

    function ukaz(i) {
        index = (i + polozky.length) % polozky.length;
        var p = polozky[index];
        var img = p.querySelector("img");
        obr.src = p.dataset.velka;
        obr.alt = img.alt;
        popis.innerHTML = "";
        popis.append(img.alt);
        var mal = document.createElement("small");
        mal.textContent = (index + 1) + " / " + polozky.length + " · Foto: " + p.dataset.autor + " (" + p.dataset.licencia + ")";
        popis.appendChild(mal);
    }
    document.querySelectorAll(".galeria-grid button").forEach(function (b) {
        b.addEventListener("click", function () {
            spustac = b;
            polozky = Array.from(document.querySelectorAll(".galeria:not([hidden]) .galeria-grid button"));
            ukaz(polozky.indexOf(b));
            box.showModal();
        });
    });
    box.querySelector(".lightbox-zavriet").addEventListener("click", function () { box.close(); });
    box.querySelector(".lightbox-spat").addEventListener("click", function () { ukaz(index - 1); });
    box.querySelector(".lightbox-dalej").addEventListener("click", function () { ukaz(index + 1); });
    box.addEventListener("keydown", function (e) {
        if (e.key === "ArrowLeft") ukaz(index - 1);
        if (e.key === "ArrowRight") ukaz(index + 1);
    });
    box.addEventListener("click", function (e) { if (e.target === box) box.close(); });
    box.addEventListener("close", function () { if (spustac) spustac.focus(); });

    /* potiahnutie prstom na mobile */
    var startX = null;
    box.addEventListener("touchstart", function (e) { startX = e.touches[0].clientX; }, { passive: true });
    box.addEventListener("touchend", function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) ukaz(index + (dx < 0 ? 1 : -1));
        startX = null;
    });
})();
