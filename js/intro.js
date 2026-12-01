/* ==========================================================================
   ÚVODNÁ ANIMÁCIA – logo sa jemne objaví, prejde po ňom lesk a stránka sa otvorí.
   Animujú sa len priehľadnosť a veľkosť, takže beží plynulo aj na mobile.
   Beží len na domovskej stránke (index.html). Vypnutie: v index.html zmazať
   riadok s intro.js a malý skript v <head>.
   ========================================================================== */
(function () {
    "use strict";

    /* ---- NASTAVENIA – časy sú v sekundách ---------------------------------- */
    const N = {
        objavenie: 1.1,    // logo sa objaví
        lesk: 0.8,         // lesk prejde po logu
        pauza: 0.15,       // krátke zastavenie pred otvorením
        otvorenie: 0.9     // logo sa rozplynie a stránka sa otvorí
    };

    const koren = document.documentElement;
    if (!koren.classList.contains("intro")) return;

    const T_LOGO = 0.2;
    const T_LESK = T_LOGO + N.objavenie * 0.85;
    const T_OTVOR = T_LESK + N.lesk + N.pauza;
    const T_KONIEC = T_OTVOR + N.otvorenie;
    const ms = function (s) { return Math.round(s * 1000); };
    const JEMNE = "cubic-bezier(.22, 1, .36, 1)";
    const NAHLAD = /[?&]nahlad/.test(location.search);

    /* ---- SCÉNA ------------------------------------------------------------- */
    const obal = document.createElement("div");
    obal.className = "intro-platno";
    obal.setAttribute("aria-hidden", "true");
    obal.innerHTML =
        '<div class="intro-svetlo"></div>' +
        '<div class="intro-stred">' +
        '  <div class="intro-znak"><img src="' + ((window.BN_TEMA && BN_TEMA.uri) || "") + '/assets/logo-512.png" alt=""><span class="intro-lesk"></span><span class="intro-zablesk"></span></div>' +
        '</div>';
    const svetlo = obal.querySelector(".intro-svetlo");
    const stred = obal.querySelector(".intro-stred");
    const znak = obal.querySelector(".intro-znak");
    const lesk = obal.querySelector(".intro-lesk");
    const zablesk = obal.querySelector(".intro-zablesk");

    /* ---- PRIEBEH ----------------------------------------------------------- */
    let hotovo = false, otvorene = false;
    const animacie = [];
    function anim(prvok, kluce, od, trvanie, easing, vypln) {
        const a = prvok.animate(kluce, { delay: ms(od), duration: ms(trvanie), easing: easing || JEMNE, fill: vypln || "both" });
        animacie.push(a);
    }
    function otvorStranku() {
        if (otvorene) return;
        otvorene = true;
        koren.classList.add("intro-otvaranie");
    }
    function koniec() {
        if (hotovo) return;
        hotovo = true;
        otvorStranku();
        koren.classList.add("intro-hotovo");
        koren.classList.remove("intro");
        obal.remove();
        ["pointerdown", "keydown", "wheel", "touchmove"].forEach(function (u) { window.removeEventListener(u, preskoc); });
    }

    function spusti() {
        window.scrollTo(0, 0);

        // 1. logo sa zaostrí a objaví, svetlo za ním sa rozžiari
        anim(znak, [{ opacity: 0, transform: "translateY(10px) scale(.94)" }, { opacity: 1, transform: "translateY(0) scale(1)" }], T_LOGO + 0.15, N.objavenie);
        anim(svetlo, [{ opacity: 0, transform: "scale(.7)" }, { opacity: 0.55, transform: "scale(1)" }], T_LOGO, N.objavenie + 0.6);

        // 2. lesk prejde po logu
        anim(lesk, [{ transform: "translateX(-120%) skewX(-20deg)" }, { transform: "translateX(220%) skewX(-20deg)" }], T_LESK, N.lesk, "cubic-bezier(.45, 0, .25, 1)");
        // záblesk: logo sa krátko rozsvieti doběla a svetlo za ním vzplanie
        const T_BLESK = T_LESK + N.lesk * 0.55;
        anim(zablesk, [{ opacity: 0 }, { opacity: 0.85, offset: 0.25 }, { opacity: 0 }], T_BLESK, 0.55, "ease-out");
        anim(svetlo, [{ opacity: 0.55, transform: "scale(1)" }, { opacity: 1, transform: "scale(1.15)", offset: 0.25 }, { opacity: 0.6, transform: "scale(1.04)" }], T_BLESK, 0.7, "ease-out", "forwards");

        // 3. logo sa jemne zväčší a rozplynie, stránka sa otvorí
        anim(znak, [{ transform: "scale(1)" }, { transform: "scale(1.06)" }], T_OTVOR, N.otvorenie * 0.8, "cubic-bezier(.4, 0, .2, 1)", "forwards");
        anim(stred, [{ opacity: 1 }, { opacity: 0 }], T_OTVOR + 0.05, N.otvorenie * 0.75, "cubic-bezier(.4, 0, .2, 1)", "forwards");
        anim(obal, [{ opacity: 1 }, { opacity: 0 }], T_OTVOR + 0.15, N.otvorenie - 0.15, "ease-in-out", "forwards");

        if (NAHLAD) return;
        // stránku otvárajú samotné animácie, nie časovač – vždy sú v synchronizácii
        const znacka = obal.animate([{ opacity: 1 }, { opacity: 1 }], { delay: ms(T_OTVOR + 0.1), duration: 1 });
        animacie.push(znacka);
        znacka.finished.then(otvorStranku, otvorStranku);
        animacie[animacie.length - 2].finished.then(koniec, koniec); // prekrytie zmizlo
        ["pointerdown", "keydown", "wheel", "touchmove"].forEach(function (u) { window.addEventListener(u, preskoc, { passive: true }); });
    }

    // kliknutie / klávesa / scroll preskočí rovno na otvorenie
    function preskoc() {
        const t = ms(T_OTVOR);
        animacie.forEach(function (a) { if ((a.currentTime || 0) < t) a.currentTime = t; });
        otvorStranku();
    }

    if (!obal.animate) { koniec(); return; }
    document.body.appendChild(obal);
    if (!NAHLAD) setTimeout(koniec, 7000); // poistka
    // spustíme až keď je logo načítané, aby sa objavilo plynulo od začiatku
    const obr = obal.querySelector("img");
    const nacitane = obr.decode ? obr.decode().catch(function () {}) : Promise.resolve();
    Promise.race([nacitane, new Promise(function (r) { setTimeout(r, 1500); })]).then(function () {
        requestAnimationFrame(function () {
            try { spusti(); } catch (chyba) { console.warn("Intro:", chyba); koniec(); }
        });
    });
    // ladenie: ?nahlad sprístupní nastavenie času animácie (v sekundách)
    if (NAHLAD) window.bnIntro = function (t) { animacie.forEach(function (a) { a.pause(); a.currentTime = ms(t); }); };
})();
