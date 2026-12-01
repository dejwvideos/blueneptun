<?php
/**
 * Obsah, ktorý vytvorí inštalácia (Vzhľad → BlueNeptun – inštalácia).
 * Zástupné značky sa pri inštalácii nahradia:
 *   {{URL:slug}}   odkaz na stránku      {{IMG:fasady-1}}  obrázok z knižnice médií
 *   {{PDF:subor}}  PDF z knižnice médií  {{VIDEO}} / {{PLAGAT}}  video a jeho náhľad
 *   {{TEMA}}       adresa priečinka témy {{EMAIL}} / {{TEL}} / {{TEL_ODKAZ}}
 * Texty sú bežné HTML – v editore sa zobrazia ako blok „Klasický“ a dajú sa upravovať.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bn_karta_prace( $krajina, $pozicia, $napln ) {
	return '<article class="projekt pracovna-ponuka"><div class="projekt-obsah">' .
		'<h2>' . $pozicia . '</h2><dl>' .
		'<dt>Kde sa pracuje</dt><dd>' . $krajina . ' – konkrétne miesto podľa projektu.</dd>' .
		'<dt>Náplň práce</dt><dd>' . $napln . '</dd>' .
		'<dt>Podmienky spolupráce</dt><dd>Požiadavky na prax, odmena, ubytovanie, doprava a termín nástupu sa upresnia podľa konkrétnej zákazky.</dd>' .
		'</dl><a class="tlacidlo" href="{{URL:kontakt}}?pozicia=' . rawurlencode( $krajina . ' – ' . $pozicia ) . '">Poslať žiadosť</a></div></article>';
}

function bn_stranka_krajiny( $krajina, $v_krajine ) {
	return '<p class="uvodny-text">Prehľad oblastí lešenárskych prác ' . $v_krajine . '. Aktuálne voľné miesta a podmienky vám potvrdíme pri kontakte.</p>' .
		'<div class="projekty-grid">' .
		bn_karta_prace( $krajina, 'Fasády', 'Montáž a demontáž fasádneho lešenia pri výstavbe a rekonštrukcii budov.' ) .
		bn_karta_prace( $krajina, 'Fabrika', 'Montáž a demontáž priemyselného lešenia vo výrobných areáloch a fabrikách.' ) .
		bn_karta_prace( $krajina, 'Mosty', 'Montáž a demontáž lešenia pri výstavbe, údržbe a rekonštrukcii mostov.' ) .
		'</div>' .
		'<p class="na-stred">Na žiadosť odpovedáme do 24h. Ako to vyzerá v praxi? Prečítajte si článok <a href="{{URL:praca-lesenara-v-holandsku-a-nemecku}}">Práca lešenára v Holandsku a Nemecku</a>.</p>';
}

function bn_vlozene_pdf( $subor, $nazov, $popis ) {
	return '[bn_pdf subor="' . $subor . '" nazov="' . $nazov . '" popis="' . $popis . '"]';
}

/** Stránky: slug => [názov, obsah, úryvok, rodič, poradie] */
function bn_obsah_stranok() {
	$zdroje = '';
	foreach ( bn_fotky_temy() as $f ) {
		$zdroje .= '<tr><td>' . esc_html( bn_alt( $f['file'] ) ) . '</td><td>' . esc_html( mb_substr( $f['author'], 0, 90 ) ) . '</td><td>' . esc_html( $f['license'] ) . '</td><td><a href="' . esc_url( $f['page'] ) . '">Wikimedia Commons</a></td></tr>';
	}

	return array(
		'domov'        => array( 'Domov', '', '', '', 0 ),

		'o-nas'        => array(
			'O nás',
			'<div class="dvojica">' .
				'<figure class="obrazok-ramik"><img src="{{IMG:fasady-4}}" alt="Lešenár montuje fasádne lešenie pri streche domu" width="1600" height="1066"><figcaption>Montáž fasádneho lešenia (ilustračná fotografia)</figcaption></figure>' .
				'<div class="text-blok"><h2 style="text-align:left;margin-top:0">Kto sme</h2>' .
				'<p><strong>BlueNeptun s.r.o.</strong> je lešenárska firma, ktorá pôsobí v <a href="{{URL:holandsko}}">Holandsku</a>, <a href="{{URL:nemecko}}">Nemecku</a> a na <a href="{{URL:slovensko}}">Slovensku</a>.</p>' .
				'<p>Zabezpečujeme montáž a demontáž lešenia na fasádach budov, v priemyselných areáloch a pri mostných stavbách. Ukážky prác nájdete vo <a href="{{URL:galeria}}">fotogalérii</a> a prehľad realizácií v časti <a href="{{URL:projekty}}">Projekty</a>.</p>' .
				'<p>Hľadáme ľudí, ktorí sa chcú pridať k tímu – aktuálnu <a href="{{URL:ponuka-prace}}">ponuku práce</a> nájdete podľa krajiny.</p></div>' .
			'</div>' .
			'<h2>Čo robíme</h2>' .
			'<div class="o-nas-boxy">' .
				'<article class="info-box"><img src="{{IMG:fasady-1}}" alt="Lešenie pri reštaurovaní tehlovej fasády historického domu" loading="lazy"><h3>Fasády</h3><p>Montáž a demontáž fasádneho lešenia pri výstavbe a rekonštrukcii budov.</p></article>' .
				'<article class="info-box"><img src="{{IMG:priemysel-1}}" alt="Detail kovového lešenia s diagonálnymi spojkami vo výrobnom areáli" loading="lazy"><h3>Priemysel</h3><p>Montáž a demontáž priemyselného lešenia vo výrobných areáloch a fabrikách.</p></article>' .
				'<article class="info-box"><img src="{{IMG:mosty-4}}" alt="Železničný most cez rieku obalený lešením počas rekonštrukcie" loading="lazy"><h3>Mosty</h3><p>Montáž a demontáž lešenia pri výstavbe, údržbe a rekonštrukcii mostov.</p></article>' .
			'</div>' .
			'<h2>BlueNeptun vo videu</h2>' .
			'<p class="uvodny-text">Krátke video o tom, kde všade staviame lešenie – fasády, priemysel a mosty.</p>' .
			'<div class="video-ramik obrazok-ramik">[video src="{{VIDEO}}" poster="{{PLAGAT}}" width="1280" height="720" preload="metadata"]</div>' .
			bn_vlozene_pdf( 'blueneptun-firemny-profil.pdf', 'Firemný profil (PDF)', 'služby, krajiny, projekty a kontakt' ) .
			'<p class="na-stred"><a class="tlacidlo tlacidlo-obrys" href="{{URL:dokumenty}}">Všetky dokumenty</a></p>',
			'BlueNeptun s.r.o. je lešenárska firma, ktorá pôsobí v Holandsku, Nemecku a na Slovensku.',
			'',
			1,
		),

		'projekty'     => array( 'Projekty', '<p class="uvodny-text">Prehľad našich projektov v Holandsku, Nemecku a na Slovensku.</p>', 'Prehľad projektov BlueNeptun v Holandsku, Nemecku a na Slovensku – Hamburg, Haag a Košice.', '', 2 ),

		'galeria'      => array( 'Galéria', '<p class="uvodny-text">Tri galérie podľa oblasti prác. Kliknutím na fotografiu ju zväčšíte, šípkami prechádzate ďalej.</p>', 'Fotogaléria lešenárskych prác: fasádne, priemyselné a mostné lešenie.', '', 3 ),

		'blog'         => array( 'Blog', '', 'Novinky, rady a skúsenosti z práce na lešení.', '', 4 ),

		'ponuka-prace' => array(
			'Ponuka práce',
			'<div class="krajiny-grid">' .
				'<a class="krajina-banner" href="{{URL:holandsko}}" aria-label="Ponuka práce – Holandsko"><img src="{{TEMA}}/fotky/flags/Flag_of_the_Netherlands.svg.webp" alt="Vlajka Holandska" width="900" height="600"></a>' .
				'<a class="krajina-banner" href="{{URL:slovensko}}" aria-label="Ponuka práce – Slovensko"><img src="{{TEMA}}/fotky/flags/Flag_of_Slovakia.svg" alt="Vlajka Slovenska" width="900" height="600"></a>' .
				'<a class="krajina-banner" href="{{URL:nemecko}}" aria-label="Ponuka práce – Nemecko"><img src="{{TEMA}}/fotky/flags/Flag_of_Germany.svg" alt="Vlajka Nemecka" width="900" height="600"></a>' .
			'</div>' .
			'<p class="na-stred">Pred nástupom si prečítajte <a href="{{URL:dokumenty}}">Bezpečnostné zásady pri práci na lešení (PDF)</a>.</p>',
			'Vyberte si krajinu, v ktorej máte záujem pracovať.',
			'',
			5,
		),
		'holandsko'    => array( 'Práca v Holandsku', bn_stranka_krajiny( 'Holandsko', 'v Holandsku' ), '', 'ponuka-prace', 1 ),
		'nemecko'      => array( 'Práca v Nemecku', bn_stranka_krajiny( 'Nemecko', 'v Nemecku' ), '', 'ponuka-prace', 2 ),
		'slovensko'    => array( 'Práca na Slovensku', bn_stranka_krajiny( 'Slovensko', 'na Slovensku' ), '', 'ponuka-prace', 3 ),

		'kontakt'      => array( 'Kontakt', '<p class="uvodny-text">Máte záujem o spoluprácu? Kontaktujte nás.</p>', 'Kontakt na BlueNeptun s.r.o. – e-mail, telefón, mapa a kontaktný formulár.', '', 6 ),

		'dokumenty'    => array(
			'Dokumenty',
			'<p class="uvodny-text">Dokumenty si môžete prezrieť priamo na stránke alebo stiahnuť.</p>' .
			bn_vlozene_pdf( 'blueneptun-firemny-profil.pdf', 'Firemný profil BlueNeptun', 'PDF · služby, krajiny, projekty a kontakt' ) .
			bn_vlozene_pdf( 'bezpecnostne-zasady-lesenie.pdf', 'Bezpečnostné zásady pri práci na lešení', 'PDF · pre pracovníkov a uchádzačov o prácu, s kontrolným zoznamom' ),
			'Firemný profil BlueNeptun a bezpečnostné zásady pri práci na lešení v PDF.',
			'',
			7,
		),

		'ochrana-osobnych-udajov' => array(
			'Ochrana osobných údajov',
			'<div class="text-blok gdpr-text">' .
			'<p>Ochrana vašich osobných údajov je pre nás dôležitá. Spracúvame ich v súlade s nariadením (EÚ) 2016/679 (GDPR) a zákonom č. 18/2018 Z. z. o ochrane osobných údajov.</p>' .
			'<h2>Prevádzkovateľ</h2><p>BlueNeptun s.r.o., e-mail: <a href="mailto:{{EMAIL}}">{{EMAIL}}</a>, telefón: <a href="tel:{{TEL_ODKAZ}}">{{TEL}}</a>.</p>' .
			'<h2>Aké údaje spracúvame a prečo</h2>' .
			'<div class="tabulka-obal"><table class="tabulka"><thead><tr><th>Účel</th><th>Údaje</th><th>Právny základ</th><th>Doba uchovania</th></tr></thead><tbody>' .
			'<tr><td>Odpoveď na správu z kontaktného formulára</td><td>meno, e-mail, telefón, obsah správy</td><td>oprávnený záujem a opatrenia pred uzavretím zmluvy</td><td>najviac 1 rok od vybavenia</td></tr>' .
			'<tr><td>Žiadosť o prácu</td><td>meno, e-mail, telefón, skúsenosti</td><td>súhlas a opatrenia pred uzavretím zmluvy</td><td>do ukončenia výberového konania, so súhlasom najviac 1 rok</td></tr>' .
			'<tr><td>Ochrana formulárov pred spamom</td><td>technické údaje prehliadača (Google reCAPTCHA)</td><td>oprávnený záujem</td><td>podľa podmienok Google</td></tr>' .
			'<tr><td>Štatistika návštevnosti</td><td>anonymizované údaje o návšteve (Google Analytics)</td><td>súhlas</td><td>14 mesiacov</td></tr>' .
			'</tbody></table></div>' .
			'<h2>Príjemcovia údajov</h2><p>Údaje neposkytujeme tretím stranám na marketing. Technicky ich môžu spracúvať poskytovatelia, ktorých služby používame: poskytovateľ webhostingu a e-mailu a spoločnosť Google (reCAPTCHA, Analytics, Mapy).</p>' .
			'<h2>Vaše práva</h2><ul><li>právo na prístup k údajom, ich opravu a vymazanie,</li><li>právo na obmedzenie spracúvania a na prenosnosť údajov,</li><li>právo namietať proti spracúvaniu,</li><li>právo kedykoľvek odvolať súhlas,</li><li>právo podať sťažnosť na Úrad na ochranu osobných údajov Slovenskej republiky.</li></ul>' .
			'<h2 id="cookies">Cookies</h2><p>Nevyhnutné cookies používame vždy, analytické a marketingové len s vaším súhlasom. Súhlas môžete kedykoľvek zmeniť cez ikonu cookies na webe.</p>' .
			'</div>',
			'Ako spracúvame vaše osobné údaje a aké cookies používame.',
			'',
			8,
		),

		'zdroje-fotografii' => array(
			'Zdroje fotografií',
			'<div class="text-blok gdpr-text"><p>Fotografie lešenia na tomto webe sú ilustračné a pochádzajú z <a href="https://commons.wikimedia.org/">Wikimedia Commons</a> pod voľnými licenciami (CC0, Public domain, CC BY, CC BY-SA). Video je zostavené z týchto fotografií a loga BlueNeptun.</p>' .
			'<div class="tabulka-obal"><table class="tabulka"><thead><tr><th>Popis</th><th>Autor</th><th>Licencia</th><th>Zdroj</th></tr></thead><tbody>' . $zdroje . '</tbody></table></div>' .
			'<p>Vlajky: Wikimedia Commons (public domain). Logo a grafika BlueNeptun: © BlueNeptun s.r.o.</p></div>',
			'Autori a licencie ilustračných fotografií.',
			'',
			9,
		),
	);
}

/** Články blogu */
function bn_obsah_clankov() {
	return array(
		array(
			'slug'      => 'ako-prebieha-montaz-fasadneho-lesenia',
			'nazov'     => 'Ako prebieha montáž fasádneho lešenia',
			'datum'     => '2026-10-14 09:00:00',
			'kategoria' => 'Fasády',
			'znacky'    => array( 'montáž', 'fasáda', 'lešenie' ),
			'obrazok'   => 'fasady-4',
			'uryvok'    => 'Od obhliadky cez montáž až po odovzdanie a demontáž – krok za krokom, ako staviame fasádne lešenie.',
			'obsah'     => '<p>Fasádne lešenie je základ takmer každej stavby či rekonštrukcie domu. Aby bolo bezpečné a pracovalo sa na ňom pohodlne, staviame ho vždy podľa rovnakého postupu. Takto vyzerá od prvej obhliadky až po demontáž.</p>
<h2>1. Obhliadka a príprava</h2>
<p>Najprv si pozrieme budovu a okolie: výšku a tvar fasády, únosnosť terénu, prístupové cesty, chodníky a vedenia. Podľa toho navrhneme typ a rozmery lešenia, miesta kotvenia a spôsob zabezpečenia okolia stavby.</p>
<h2>2. Montáž krok za krokom</h2>
<ol>
<li><strong>Podklad</strong> – pod každý stojan ide podložka a nastaviteľná pätka, aby lešenie stálo rovno aj na nerovnom teréne.</li>
<li><strong>Prvé pole</strong> – postavíme stojany, pozdĺžniky a priečniky a celé pole vyrovnáme do vodováhy.</li>
<li><strong>Podlahy a zábradlia</strong> – na každom poschodí doplníme podlahy, zábradlia a zarážky.</li>
<li><strong>Kotvenie</strong> – lešenie priebežne kotvíme do fasády a dopĺňame diagonály. Kotvy nikdy neodstraňujeme predčasne.</li>
<li><strong>Výstupy</strong> – rebríky alebo schodiská, aby sa dalo bezpečne dostať na každé poschodie.</li>
</ol>
<figure class="obrazok-ramik"><img src="{{IMG:fasady-1}}" alt="Lešenie pri reštaurovaní tehlovej fasády historického domu" loading="lazy"><figcaption>Lešenie pri reštaurovaní tehlovej fasády (ilustračná fotografia)</figcaption></figure>
<h2>3. Kontrola a odovzdanie</h2>
<p>Hotové lešenie skontrolujeme a odovzdáme do užívania. Až potom naň môžu nastúpiť ďalšie profesie – murári, maliari či zatepľovači. Počas stavby lešenie pravidelne kontrolujeme, najmä po silnom vetre alebo daždi.</p>
<h2>4. Demontáž</h2>
<p>Lešenie rozoberáme opačne ako pri montáži – zhora nadol. Materiál podávame, nehádžeme ho z výšky a postupne uvoľňujeme kotvy až na poschodí, ktoré práve rozoberáme.</p>
<p>Viac o bezpečnosti nájdete v článku <a href="{{URL:bezpecnost-pri-praci-na-leseni-7-zasad}}">Bezpečnosť pri práci na lešení: 7 zásad</a>. Ukážky fasádneho lešenia sú vo <a href="{{URL:galeria}}#fasady">fotogalérii</a>.</p>',
		),
		array(
			'slug'      => 'bezpecnost-pri-praci-na-leseni-7-zasad',
			'nazov'     => 'Bezpečnosť pri práci na lešení: 7 zásad',
			'datum'     => '2026-11-04 09:00:00',
			'kategoria' => 'Bezpečnosť',
			'znacky'    => array( 'bezpečnosť', 'BOZP', 'lešenie' ),
			'obrazok'   => 'fasady-6',
			'uryvok'    => 'Sedem jednoduchých pravidiel, ktoré na stavbe dodržiavame každý deň – od kontroly podkladu až po počasie.',
			'obsah'     => '<p>Práca vo výškach je súčasť nášho remesla, a preto má bezpečnosť vždy prednosť pred rýchlosťou. Týchto sedem zásad dodržiavame na každej stavbe – na Slovensku, v Holandsku aj v Nemecku.</p>
<h2>7 zásad bezpečnej práce na lešení</h2>
<ol>
<li><strong>Školenie pred nástupom.</strong> Každý pracovník absolvuje školenie BOZP a pozná riziká konkrétnej stavby.</li>
<li><strong>Ochranné pomôcky.</strong> Prilba, pracovná obuv, rukavice a pri montáži vo výškach zachytávací postroj.</li>
<li><strong>Pevný podklad.</strong> Lešenie stojí na únosnom teréne s podložkami a pätkami.</li>
<li><strong>Kompletné zábradlia a podlahy.</strong> Na každom pracovnom poschodí bez medzier a so zarážkami.</li>
<li><strong>Správne kotvenie.</strong> Kotvy sa dopĺňajú priebežne a neodstraňujú sa bez pokynu.</li>
<li><strong>Neprekračovať zaťaženie.</strong> Materiál ukladáme rovnomerne a len toľko, koľko lešenie unesie.</li>
<li><strong>Počasie.</strong> Pri silnom vetre, búrke alebo námraze práce na lešení prerušíme.</li>
</ol>
<figure class="obrazok-ramik"><img src="{{IMG:fasady-6}}" alt="Pracovník v reflexnej veste na modrom fasádnom lešení" loading="lazy"><figcaption>Pracovník v ochranných pomôckach na lešení (ilustračná fotografia)</figcaption></figure>
<h2>Denná kontrola</h2>
<p>Pred začatím práce sa oplatí lešenie rýchlo prejsť: podklad a pätky, kotvenie, zábradlia, podlahy a výstupy. Akúkoľvek poruchu hneď nahlásime a lešenie do jej odstránenia nepoužívame.</p>
<p>Kontrolný zoznam si môžete stiahnuť v dokumente <a href="{{URL:dokumenty}}">Bezpečnostné zásady pri práci na lešení (PDF)</a>.</p>',
		),
		array(
			'slug'      => 'praca-lesenara-v-holandsku-a-nemecku',
			'nazov'     => 'Práca lešenára v Holandsku a Nemecku',
			'datum'     => '2026-11-25 09:00:00',
			'kategoria' => 'Kariéra',
			'znacky'    => array( 'práca v zahraničí', 'Holandsko', 'Nemecko' ),
			'obrazok'   => 'mosty-4',
			'uryvok'    => 'Čo vás čaká, ak sa rozhodnete pracovať na lešení v zahraničí, a ako prebieha nástup k nám.',
			'obsah'     => '<p>Práca na lešení v zahraničí láka mnohých Slovákov. BlueNeptun pôsobí v Holandsku, Nemecku aj na Slovensku, takže si môžete vybrať krajinu, ktorá vám vyhovuje.</p>
<h2>V akých oblastiach sa pracuje</h2>
<ul>
<li><strong>Fasády</strong> – montáž a demontáž fasádneho lešenia pri výstavbe a rekonštrukcii budov.</li>
<li><strong>Fabrika</strong> – priemyselné lešenie vo výrobných areáloch a fabrikách.</li>
<li><strong>Mosty</strong> – lešenie pri výstavbe, údržbe a rekonštrukcii mostov.</li>
</ul>
<figure class="obrazok-ramik"><img src="{{IMG:mosty-3}}" alt="Lešenie pod mostovkou viaduktu počas rekonštrukcie" loading="lazy"><figcaption>Lešenie pri rekonštrukcii mosta (ilustračná fotografia)</figcaption></figure>
<h2>Holandsko a Nemecko</h2>
<p>Pri práci v zahraničí sa vždy pracuje podľa projektu – konkrétne miesto, termín nástupu aj podmienky (prax, odmena, ubytovanie a doprava) sa upresňujú podľa zákazky. Ponuky nájdete na stránkach <a href="{{URL:holandsko}}">Práca v Holandsku</a> a <a href="{{URL:nemecko}}">Práca v Nemecku</a>.</p>
<h2>Ako sa prihlásiť</h2>
<p>Vyberte si krajinu a oblasť v časti <a href="{{URL:ponuka-prace}}">Ponuka práce</a> a kliknite na <em>Poslať žiadosť</em>. Na žiadosti odpovedáme do 24 hodín. Pred nástupom odporúčame prečítať si naše <a href="{{URL:bezpecnost-pri-praci-na-leseni-7-zasad}}">bezpečnostné zásady</a>.</p>',
		),
	);
}
