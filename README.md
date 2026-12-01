# BlueNeptun – WordPress téma

Téma pre lešenársku firmu **BlueNeptun s.r.o.** (Holandsko · Nemecko · Slovensko).
Tmavomodrý dizajn s úvodnou animáciou loga, fotogalériou podľa kategórií, blogom s bočnými widgetmi a importom celého obsahu jedným klikom.

## Inštalácia z GitHubu (odporúčané – aktualizácie sa stiahnu samy)

1. Stiahnite plugin **Git Updater**: <https://git-updater.com> → *Download* (súbor `git-updater-x.y.z.zip`).
2. WordPress → **Pluginy → Pridať plugin → Nahrať plugin** → vyberte ZIP → *Nainštalovať* → *Aktivovať*.
3. **Nastavenia → Git Updater → Install Theme** → do poľa *Theme URI* vložte adresu tohto repozitára → *Install Theme*.
4. **Vzhľad → Témy → BlueNeptun → Aktivovať**.
5. **Vzhľad → BlueNeptun – inštalácia → Spustiť inštaláciu** – vytvorí stránky, články, fotky, menu a widgety.

Keď sa do repozitára nahrá nová verzia (zvýšené `Version` v `style.css`), WordPress ju ponúkne v **Nástenka → Aktualizácie**.

## Inštalácia bez GitHubu (ZIP)

Na GitHube *Code → Download ZIP*, v WordPresse **Vzhľad → Témy → Pridať → Nahrať tému**.

## Čo téma obsahuje

| Súbor / priečinok | Účel |
|---|---|
| `front-page.php` | úvodná stránka (úvod, O nás, Projekty, Recenzie, Ponuka práce, Blog, Kontakt) |
| `page.php`, `page-projekty.php`, `page-galeria.php`, `page-kontakt.php` | podstránky |
| `home.php`, `archive.php`, `search.php`, `single.php`, `sidebar.php`, `comments.php` | blog |
| `inc/instalacia.php`, `inc/obsah.php` | import obsahu jedným klikom |
| `css/`, `js/` | dizajn a skripty (menu, skok hore, galéria s lightboxom, úvodná animácia) |
| `fotky/`, `video/`, `dokumenty/` | fotky, video a PDF, ktoré sa importujú do Knižnice médií |

**Prispôsobenie:** Vzhľad → Prispôsobiť → *BlueNeptun – kontakt a recenzie* (e-mail, telefón, adresa pre mapu, shortcode recenzií Google).
**Kategórie obrázkov:** Médiá → Kategórie obrázkov – fotka zaradená do kategórie sa sama objaví v galérii.
**PDF na stránke:** shortcode `[bn_pdf url="…/subor.pdf" nazov="Názov"]`.

## Fotografie

Ilustračné fotografie sú z Wikimedia Commons pod licenciami CC0, Public domain, CC BY a CC BY-SA – autori sú uvedení na stránke *Zdroje fotografií* a v `inc/fotky.json`.

## Licencia

Kód témy: GPL-2.0-or-later. Logo a grafika BlueNeptun © BlueNeptun s.r.o.
