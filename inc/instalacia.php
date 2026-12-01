<?php
/**
 * INŠTALÁCIA OBSAHU JEDNÝM KLIKOM – Vzhľad → BlueNeptun – inštalácia
 *
 * Vytvorí (a pri opakovanom spustení len doplní, nič nezmaže):
 *  - fotky, PDF a video v Knižnici médií + kategórie obrázkov (Fasády, Priemysel, Mosty)
 *  - stránky (Domov, O nás, Projekty, Galéria, Blog, Ponuka práce + 3 krajiny, Kontakt, Dokumenty, GDPR, Zdroje)
 *  - 3 články blogu s kategóriami, značkami a hlavným obrázkom
 *  - hlavné menu (7 položiek) a menu v pätičke
 *  - widgety bočného panela blogu
 *  - nastavenia: úvodná stránka, stránka blogu, vypnuté komentáre, pekné odkazy, stránka GDPR
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/obsah.php';

/* ---- Menu v administrácii a upozornenie po aktivácii ---------------------- */
add_action(
	'admin_menu',
	function () {
		add_theme_page( 'BlueNeptun – inštalácia', 'BlueNeptun – inštalácia', 'manage_options', 'bn-instalacia', 'bn_instalacia_stranka' );
	}
);

add_action(
	'admin_notices',
	function () {
		if ( get_option( 'bn_instalacia_hotova' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$obrazovka = get_current_screen();
		if ( $obrazovka && 'appearance_page_bn-instalacia' === $obrazovka->id ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>Téma BlueNeptun je aktívna.</strong> Stránky, články, fotky a menu vytvoríte jedným klikom: ';
		echo '<a class="button button-primary" href="' . esc_url( admin_url( 'themes.php?page=bn-instalacia' ) ) . '">Spustiť inštaláciu obsahu</a></p></div>';
	}
);

add_action( 'admin_post_bn_instalacia', 'bn_instalacia_spusti' );

function bn_instalacia_stranka() {
	$sprava = get_transient( 'bn_instalacia_sprava' );
	delete_transient( 'bn_instalacia_sprava' );
	?>
	<div class="wrap">
		<h1>BlueNeptun – inštalácia obsahu</h1>
		<?php if ( $sprava ) : ?>
			<div class="notice notice-success"><p><strong>Hotovo.</strong></p><ul style="list-style:disc;margin-left:20px"><?php foreach ( $sprava as $riadok ) { echo '<li>' . esc_html( $riadok ) . '</li>'; } ?></ul>
			<p><a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">Zobraziť web</a></p></div>
		<?php endif; ?>
		<p>Jedným klikom vytvorí celý web BlueNeptun: fotky v Knižnici médií (s kategóriami a popismi alt), stránky, 3 články blogu, hlavné menu so 7 položkami, widgety bočného panela a nastavenia čítania a diskusie.</p>
		<p>Inštaláciu môžete spustiť aj opakovane – existujúce stránky, články a fotky sa nezdvojia ani neprepíšu.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'bn_instalacia' ); ?>
			<input type="hidden" name="action" value="bn_instalacia">
			<p><label><input type="checkbox" name="nastavenia" value="1" checked> Nastaviť úvodnú stránku, stránku blogu, pekné odkazy a vypnúť komentáre</label></p>
			<p><label><input type="checkbox" name="menu" value="1" checked> Vytvoriť menu a widgety (len ak ešte neexistujú)</label></p>
			<?php submit_button( 'Spustiť inštaláciu', 'primary large' ); ?>
		</form>
		<hr>
		<h2>Čo nastaviť v pluginoch</h2>
		<ol style="list-style:decimal;margin-left:20px">
			<li><strong>WPForms</strong> → Pridať nový → Jednoduchý kontaktný formulár; v Nastavenia → CAPTCHA zapnite reCAPTCHA. Formulár sa sám zobrazí na stránke Kontakt.</li>
			<li><strong>WPS Hide Login</strong> → Nastavenia → Všeobecné → vlastná prihlasovacia adresa (skrytý login).</li>
			<li><strong>Wordfence</strong> → Login Security → zapnúť dvojstupňové overenie pre administrátora a reCAPTCHA pri prihlásení.</li>
			<li><strong>CookieYes</strong> alebo <strong>WPConsent</strong> → lišta cookies (GDPR).</li>
			<li><strong>UnderConstruction</strong> → mód údržby.</li>
			<li><strong>Yoast SEO</strong> / <strong>Rank Math</strong> → SEO a sitemap, <strong>Site Kit by Google</strong> → Google Analytics.</li>
			<li><strong>Widgets for Google Reviews</strong> → shortcode vložte do Vzhľad → Prispôsobiť → BlueNeptun – kontakt a recenzie.</li>
		</ol>
	</div>
	<?php
}

/* ---- Spustenie ------------------------------------------------------------- */
function bn_instalacia_spusti() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Na inštaláciu nemáte oprávnenie.' );
	}
	check_admin_referer( 'bn_instalacia' );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore
	}
	$sprava = bn_instaluj( ! empty( $_POST['nastavenia'] ), ! empty( $_POST['menu'] ) );
	set_transient( 'bn_instalacia_sprava', $sprava, 300 );
	wp_safe_redirect( admin_url( 'themes.php?page=bn-instalacia' ) );
	exit;
}

function bn_instaluj( $nastavenia = true, $menu = true ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$sprava = array();
	$media  = bn_instaluj_media( $sprava );
	$id     = bn_instaluj_stranky( $sprava );
	$clanky = bn_instaluj_clanky( $media, $sprava );
	bn_dopln_odkazy( array_merge( $id, $clanky ), $media );

	if ( $nastavenia ) {
		bn_instaluj_nastavenia( $id, $sprava );
	}
	if ( $menu ) {
		bn_instaluj_menu( $id, $sprava );
		bn_instaluj_widgety( $sprava );
	}
	update_option( 'bn_instalacia_hotova', time() );
	return $sprava;
}

/** Fotky, PDF a video z priečinka témy do Knižnice médií. Vracia [kľúč => ID]. */
function bn_instaluj_media( &$sprava ) {
	$tema    = get_template_directory();
	$vysledok = array();
	$nove     = 0;

	$kategorie = array( 'fasady' => 'Fasády', 'priemysel' => 'Priemysel', 'mosty' => 'Mosty' );
	$popisy    = array(
		'fasady'    => 'Fasádne lešenie pri výstavbe a rekonštrukcii budov.',
		'priemysel' => 'Priemyselné lešenie vo výrobných areáloch a fabrikách.',
		'mosty'     => 'Lešenie pri výstavbe, údržbe a rekonštrukcii mostov.',
	);
	foreach ( $kategorie as $slug => $nazov ) {
		if ( ! term_exists( $slug, 'kategoria_obrazkov' ) ) {
			wp_insert_term( $nazov, 'kategoria_obrazkov', array( 'slug' => $slug, 'description' => $popisy[ $slug ] ) );
		}
	}

	$subory = array();
	foreach ( bn_fotky_temy() as $f ) {
		$subory[] = array(
			'kluc'     => preg_replace( '/\.jpg$/', '', $f['file'] ),
			'cesta'    => $tema . '/fotky/galeria/' . $f['file'],
			'nazov'    => bn_alt( $f['file'] ),
			'alt'      => bn_alt( $f['file'] ),
			'popis'    => 'Foto: ' . mb_substr( $f['author'], 0, 80 ) . ' (' . $f['license'] . '), Wikimedia Commons',
			'zdroj'    => $f['page'],
			'autor'    => mb_substr( $f['author'], 0, 80 ),
			'licencia' => $f['license'],
			'kat'      => $f['cat'],
		);
	}
	$subory[] = array( 'kluc' => 'pdf-profil', 'cesta' => $tema . '/dokumenty/blueneptun-firemny-profil.pdf', 'nazov' => 'Firemný profil BlueNeptun' );
	$subory[] = array( 'kluc' => 'pdf-bezpecnost', 'cesta' => $tema . '/dokumenty/bezpecnostne-zasady-lesenie.pdf', 'nazov' => 'Bezpečnostné zásady pri práci na lešení' );
	$subory[] = array( 'kluc' => 'video', 'cesta' => $tema . '/video/blueneptun-lesenie.mp4', 'nazov' => 'BlueNeptun – lešenárske práce (video)' );
	$subory[] = array( 'kluc' => 'plagat', 'cesta' => $tema . '/video/blueneptun-lesenie-nahlad.jpg', 'nazov' => 'BlueNeptun – náhľad videa', 'alt' => 'Lešenie na fasáde – náhľad videa BlueNeptun' );

	foreach ( $subory as $s ) {
		$existujuce = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_bn_kluc', 'meta_value' => $s['kluc'], 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $existujuce ) {
			$vysledok[ $s['kluc'] ] = $existujuce[0];
			continue;
		}
		if ( ! file_exists( $s['cesta'] ) ) {
			continue;
		}
		$nahrate = wp_upload_bits( basename( $s['cesta'] ), null, file_get_contents( $s['cesta'] ) ); // phpcs:ignore
		if ( ! empty( $nahrate['error'] ) ) {
			$sprava[] = 'Súbor ' . basename( $s['cesta'] ) . ' sa nepodarilo nahrať: ' . $nahrate['error'];
			continue;
		}
		$typ = wp_check_filetype( $nahrate['file'] );
		$id  = wp_insert_attachment(
			array(
				'post_title'     => $s['nazov'],
				'post_excerpt'   => $s['popis'] ?? '',
				'post_content'   => isset( $s['zdroj'] ) ? 'Zdroj: ' . $s['zdroj'] : '',
				'post_mime_type' => $typ['type'],
				'post_status'    => 'inherit',
			),
			$nahrate['file']
		);
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $nahrate['file'] ) );
		update_post_meta( $id, '_bn_kluc', $s['kluc'] );
		if ( ! empty( $s['alt'] ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $s['alt'] );
		}
		if ( ! empty( $s['autor'] ) ) {
			update_post_meta( $id, '_bn_autor', $s['autor'] );
			update_post_meta( $id, '_bn_licencia', $s['licencia'] );
		}
		if ( ! empty( $s['kat'] ) ) {
			wp_set_object_terms( $id, $s['kat'], 'kategoria_obrazkov' );
		}
		$vysledok[ $s['kluc'] ] = $id;
		$nove++;
	}
	$sprava[] = 'Knižnica médií: ' . $nove . ' nových súborov (fotky s kategóriami a alt textami, 2 PDF, video).';
	return $vysledok;
}

/** Stránky. Vracia [slug => ID]. */
function bn_instaluj_stranky( &$sprava ) {
	$id   = array();
	$nove = 0;
	foreach ( bn_obsah_stranok() as $slug => $s ) {
		list( $nazov, $obsah, $uryvok, $rodic, $poradie ) = $s;
		$cesta      = $rodic ? $rodic . '/' . $slug : $slug;
		$existujuca = get_page_by_path( $cesta );
		if ( $existujuca ) {
			$id[ $slug ] = $existujuca->ID;
			continue;
		}
		$nove_id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_title'     => $nazov,
				'post_name'      => $slug,
				'post_content'   => $obsah,
				'post_excerpt'   => $uryvok,
				'post_parent'    => $rodic && isset( $id[ $rodic ] ) ? $id[ $rodic ] : 0,
				'menu_order'     => $poradie,
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			),
			true
		);
		if ( ! is_wp_error( $nove_id ) ) {
			update_post_meta( $nove_id, '_bn_obsah', 1 );
			$id[ $slug ] = $nove_id;
			$nove++;
		}
	}
	$sprava[] = 'Stránky: ' . $nove . ' nových (spolu ' . count( $id ) . ').';
	return $id;
}

/** Články blogu. Vracia [slug => ID]. */
function bn_instaluj_clanky( $media, &$sprava ) {
	$id   = array();
	$nove = 0;
	foreach ( bn_obsah_clankov() as $c ) {
		$existujuci = get_page_by_path( $c['slug'], OBJECT, 'post' );
		if ( $existujuci ) {
			$id[ $c['slug'] ] = $existujuci->ID;
			continue;
		}
		$kategoria = term_exists( $c['kategoria'], 'category' );
		if ( ! $kategoria ) {
			$kategoria = wp_insert_term( $c['kategoria'], 'category' );
		}
		$nove_id = wp_insert_post(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'post_title'     => $c['nazov'],
				'post_name'      => $c['slug'],
				'post_content'   => $c['obsah'],
				'post_excerpt'   => $c['uryvok'],
				'post_date'      => $c['datum'],
				'post_category'  => is_array( $kategoria ) ? array( (int) $kategoria['term_id'] ) : array(),
				'tags_input'     => $c['znacky'],
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			),
			true
		);
		if ( is_wp_error( $nove_id ) ) {
			continue;
		}
		if ( isset( $media[ $c['obrazok'] ] ) ) {
			set_post_thumbnail( $nove_id, $media[ $c['obrazok'] ] );
		}
		update_post_meta( $nove_id, '_bn_obsah', 1 );
		$id[ $c['slug'] ] = $nove_id;
		$nove++;
	}
	$sprava[] = 'Blog: ' . $nove . ' nových článkov (kategórie, značky, hlavné obrázky, vypnuté komentáre).';
	return $id;
}

/** Nahradí zástupné značky {{…}} v obsahu, ktorý vytvorila inštalácia. */
function bn_dopln_odkazy( $id, $media ) {
	$nahrady = array(
		'{{TEMA}}'      => get_template_directory_uri(),
		'{{EMAIL}}'     => bn_moznost( 'bn_email' ),
		'{{TEL}}'       => bn_moznost( 'bn_telefon' ),
		'{{TEL_ODKAZ}}' => preg_replace( '/\s+/', '', bn_moznost( 'bn_telefon' ) ),
		'{{VIDEO}}'     => isset( $media['video'] ) ? wp_get_attachment_url( $media['video'] ) : get_template_directory_uri() . '/video/blueneptun-lesenie.mp4',
		'{{PLAGAT}}'    => isset( $media['plagat'] ) ? wp_get_attachment_url( $media['plagat'] ) : get_template_directory_uri() . '/video/blueneptun-lesenie-nahlad.jpg',
		'{{PDF:blueneptun-firemny-profil.pdf}}'   => isset( $media['pdf-profil'] ) ? wp_get_attachment_url( $media['pdf-profil'] ) : get_template_directory_uri() . '/dokumenty/blueneptun-firemny-profil.pdf',
		'{{PDF:bezpecnostne-zasady-lesenie.pdf}}' => isset( $media['pdf-bezpecnost'] ) ? wp_get_attachment_url( $media['pdf-bezpecnost'] ) : get_template_directory_uri() . '/dokumenty/bezpecnostne-zasady-lesenie.pdf',
	);
	foreach ( $id as $slug => $post_id ) {
		$nahrady[ '{{URL:' . $slug . '}}' ] = get_permalink( $post_id );
	}
	foreach ( bn_fotky_temy() as $f ) {
		$kluc = preg_replace( '/\.jpg$/', '', $f['file'] );
		$nahrady[ '{{IMG:' . $kluc . '}}' ] = isset( $media[ $kluc ] ) ? wp_get_attachment_image_url( $media[ $kluc ], 'large' ) : bn_obrazok_temy( $f['file'] );
	}
	foreach ( $id as $post_id ) {
		if ( ! get_post_meta( $post_id, '_bn_obsah', true ) ) {
			continue; // obsah vytvorený používateľom sa nemení
		}
		$obsah = get_post_field( 'post_content', $post_id );
		if ( false === strpos( $obsah, '{{' ) ) {
			continue;
		}
		wp_update_post( array( 'ID' => $post_id, 'post_content' => strtr( $obsah, $nahrady ) ) );
	}
}

function bn_instaluj_nastavenia( $id, &$sprava ) {
	if ( isset( $id['domov'], $id['blog'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id['domov'] );
		update_option( 'page_for_posts', $id['blog'] );
	}
	if ( isset( $id['ochrana-osobnych-udajov'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $id['ochrana-osobnych-udajov'] );
	}
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'posts_per_page', 9 );
	if ( 'Just another WordPress site' === get_option( 'blogdescription' ) || '' === get_option( 'blogdescription' ) || 'Ďalšia WordPress stránka' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Lešenárske práce – Holandsko, Nemecko, Slovensko' );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	$sprava[] = 'Nastavenia: úvodná stránka „Domov“, blog na stránke „Blog“, stránka GDPR, komentáre vypnuté, pekné odkazy.';
}

function bn_instaluj_menu( $id, &$sprava ) {
	$miesta = get_theme_mod( 'nav_menu_locations', array() );

	if ( empty( $miesta['hlavne'] ) ) {
		$menu_id = wp_get_nav_menu_object( 'Hlavné menu' ) ? wp_get_nav_menu_object( 'Hlavné menu' )->term_id : wp_create_nav_menu( 'Hlavné menu' );
		if ( ! is_wp_error( $menu_id ) && ! wp_get_nav_menu_items( $menu_id ) ) {
			$poradie = 1;
			foreach ( array_keys( bn_stranky_menu() ) as $slug ) {
				if ( empty( $id[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => bn_stranky_menu()[ $slug ],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $id[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $poradie++,
				) );
			}
		}
		if ( ! is_wp_error( $menu_id ) ) {
			$miesta['hlavne'] = $menu_id;
			$sprava[]         = 'Hlavné menu: 7 položiek (Domov, O nás, Projekty, Galéria, Blog, Ponuka práce, Kontakt).';
		}
	}

	if ( empty( $miesta['paticka'] ) ) {
		$menu_id = wp_get_nav_menu_object( 'Pätička' ) ? wp_get_nav_menu_object( 'Pätička' )->term_id : wp_create_nav_menu( 'Pätička' );
		if ( ! is_wp_error( $menu_id ) && ! wp_get_nav_menu_items( $menu_id ) ) {
			foreach ( array( 'dokumenty' => 'Dokumenty na stiahnutie', 'ochrana-osobnych-udajov' => 'Ochrana osobných údajov (GDPR)', 'zdroje-fotografii' => 'Zdroje fotografií' ) as $slug => $nazov ) {
				if ( ! empty( $id[ $slug ] ) ) {
					wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $nazov, 'menu-item-object' => 'page', 'menu-item-object-id' => $id[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
		}
		if ( ! is_wp_error( $menu_id ) ) {
			$miesta['paticka'] = $menu_id;
		}
	}
	set_theme_mod( 'nav_menu_locations', $miesta );
}

/** Blokové widgety bočného panela – len ak je panel prázdny. */
function bn_instaluj_widgety( &$sprava ) {
	$panely = get_option( 'sidebars_widgets', array() );
	if ( ! empty( $panely['blog-panel'] ) ) {
		return;
	}
	$nadpis = function ( $text ) {
		return '<!-- wp:heading {"className":"widget-title"} --><h2 class="wp-block-heading widget-title">' . $text . '</h2><!-- /wp:heading -->';
	};
	$widgety = array(
		'<!-- wp:search {"label":"Hľadať v blogu","buttonText":"Hľadať","placeholder":"napr. bezpečnosť"} /-->',
		$nadpis( 'Najnovšie články' ) . '<!-- wp:latest-posts {"displayPostDate":true} /-->',
		$nadpis( 'Kategórie' ) . '<!-- wp:categories {"showPostCounts":true} /-->',
		$nadpis( 'Značky' ) . '<!-- wp:tag-cloud /-->',
		'<!-- wp:html --><div class="widget-cta"><h2 class="widget-title">Hľadáte prácu?</h2><p>Hľadáme lešenárov do Holandska, Nemecka a na Slovensko.</p><a class="tlacidlo tlacidlo-male" href="' . esc_url( bn_url( 'ponuka-prace' ) ) . '">Ponuka práce</a></div><!-- /wp:html -->',
		$nadpis( 'Sledujte náš blog' ) . '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li><a href="' . esc_url( get_feed_link() ) . '">RSS kanál blogu</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="' . esc_url( home_url( '/wp-sitemap.xml' ) ) . '">Mapa stránky (sitemap)</a></li><!-- /wp:list-item --></ul><!-- /wp:list -->',
	);
	$bloky = get_option( 'widget_block', array() );
	if ( ! is_array( $bloky ) ) {
		$bloky = array();
	}
	$dalsie = $bloky ? max( array_filter( array_keys( $bloky ), 'is_int' ) ?: array( 0 ) ) + 1 : 2;
	$panely['blog-panel'] = array();
	foreach ( $widgety as $obsah ) {
		$bloky[ $dalsie ]       = array( 'content' => $obsah );
		$panely['blog-panel'][] = 'block-' . $dalsie;
		$dalsie++;
	}
	$bloky['_multiwidget'] = 1;
	update_option( 'widget_block', $bloky );
	update_option( 'sidebars_widgets', $panely );
	$sprava[] = 'Bočný panel blogu: 6 widgetov (upravíte vo Vzhľad → Widgety).';
}
