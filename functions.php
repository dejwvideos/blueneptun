<?php
/**
 * BlueNeptun – funkcie témy
 *
 * 1. Nastavenie témy (menu, obrázky, RSS)     2. Štýly a skripty
 * 3. Bočný panel (widgety)                    4. Menu – aktívna položka a záložné menu
 * 5. Kategórie obrázkov (pre galériu)         6. Prispôsobenie (kontakt, recenzie)
 * 7. Pomocné funkcie (odkazy, drobčeky)       8. SEO, keď nie je SEO plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BN_VERZIA', '1.0.2' );

require_once get_template_directory() . '/inc/instalacia.php';

/* 1. NASTAVENIE TÉMY --------------------------------------------------------- */
function bn_nastavenie() {
	load_theme_textdomain( 'blueneptun', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 96, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'css/editor.css' );

	register_nav_menus(
		array(
			'hlavne'  => __( 'Hlavné menu', 'blueneptun' ),
			'paticka' => __( 'Odkazy v pätičke', 'blueneptun' ),
		)
	);
	set_post_thumbnail_size( 800, 600, true );
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'after_setup_theme', 'bn_nastavenie' );

function bn_dlzka_uryvku() {
	return 28;
}
add_filter( 'excerpt_length', 'bn_dlzka_uryvku' );
add_filter( 'excerpt_more', function () { return '…'; } );

/* 2. ŠTÝLY A SKRIPTY --------------------------------------------------------- */
function bn_skripty() {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'bn-zaklad', $uri . '/css/zaklad.css', array(), BN_VERZIA );
	wp_enqueue_style( 'bn-doplnky', $uri . '/css/doplnky.css', array( 'bn-zaklad' ), BN_VERZIA );
	wp_enqueue_style( 'bn-wordpress', $uri . '/css/wordpress.css', array( 'bn-doplnky' ), BN_VERZIA );
	wp_enqueue_style( 'blueneptun', get_stylesheet_uri(), array( 'bn-wordpress' ), BN_VERZIA );

	wp_enqueue_script( 'bn-tema', $uri . '/js/tema.js', array(), BN_VERZIA, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script( 'bn-tema', 'BN_TEMA', array( 'uri' => $uri ) );

	if ( is_front_page() ) {
		wp_enqueue_script( 'bn-intro', $uri . '/js/intro.js', array( 'bn-tema' ), BN_VERZIA, array( 'strategy' => 'defer', 'in_footer' => false ) );
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bn_skripty' );

/* Úvodná animácia: rozhodne sa ešte pred vykreslením stránky (len na úvode). */
function bn_intro_v_hlavicke() {
	if ( ! is_front_page() ) {
		return;
	}
	?>
	<script>
		(function () {
			try {
				var nav = performance.getEntriesByType("navigation")[0];
				var obnova = nav && nav.type === "reload";
				var zWebu = document.referrer && document.referrer.indexOf(location.origin) === 0;
				if (!obnova && (zWebu || (nav && nav.type === "back_forward"))) return;
				document.documentElement.classList.add("intro");
				setTimeout(function () { if (!document.querySelector(".intro-platno")) document.documentElement.classList.remove("intro"); }, 5000);
			} catch (e) {}
		})();
	</script>
	<?php
}
add_action( 'wp_head', 'bn_intro_v_hlavicke', 1 );

/* 3. BOČNÝ PANEL ------------------------------------------------------------- */
function bn_widgety() {
	register_sidebar(
		array(
			'name'          => __( 'Bočný panel blogu', 'blueneptun' ),
			'id'            => 'blog-panel',
			'description'   => __( 'Widgety vedľa zoznamu článkov a pri článku.', 'blueneptun' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'bn_widgety' );

/* 4. MENU -------------------------------------------------------------------- */
function bn_aktivny_odkaz( $atributy, $polozka ) {
	$aktivny = in_array( 'current-menu-item', (array) $polozka->classes, true ) || in_array( 'current-menu-ancestor', (array) $polozka->classes, true ) || in_array( 'current_page_parent', (array) $polozka->classes, true ) || in_array( 'current-page-ancestor', (array) $polozka->classes, true );
	if ( $aktivny ) {
		$atributy['class'] = trim( ( $atributy['class'] ?? '' ) . ' aktivny' );
		if ( empty( $atributy['aria-current'] ) ) {
			$atributy['aria-current'] = 'page';
		}
	}
	return $atributy;
}
add_filter( 'nav_menu_link_attributes', 'bn_aktivny_odkaz', 10, 2 );

/** Stránky hlavného menu (slug => názov), použité v záložnom menu a pri inštalácii. */
function bn_stranky_menu() {
	return array(
		'domov'        => 'Domov',
		'o-nas'        => 'O nás',
		'projekty'     => 'Projekty',
		'galeria'      => 'Galéria',
		'blog'         => 'Blog',
		'ponuka-prace' => 'Ponuka práce',
		'kontakt'      => 'Kontakt',
	);
}

/** Záložné menu, kým v Vzhľad → Menu nie je priradené žiadne. */
function bn_zalozne_menu() {
	echo '<ul class="menu" id="menu">';
	foreach ( bn_stranky_menu() as $slug => $nazov ) {
		$aktivny = ( 'domov' === $slug && is_front_page() )
			|| ( 'blog' === $slug && ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) )
			|| ( 'domov' !== $slug && 'blog' !== $slug && ( is_page( $slug ) || bn_je_pod_strankou( $slug ) ) );
		printf(
			'<li><a href="%s"%s>%s</a></li>',
			esc_url( bn_url( $slug ) ),
			$aktivny ? ' class="aktivny" aria-current="page"' : '',
			esc_html( $nazov )
		);
	}
	echo '</ul>';
}

function bn_je_pod_strankou( $slug ) {
	if ( ! is_page() ) {
		return false;
	}
	$rodic = get_page_by_path( $slug );
	return $rodic && in_array( $rodic->ID, get_post_ancestors( get_queried_object_id() ), true );
}

/* 5. KATEGÓRIE OBRÁZKOV ------------------------------------------------------ */
function bn_kategorie_obrazkov() {
	register_taxonomy(
		'kategoria_obrazkov',
		'attachment',
		array(
			'labels'            => array(
				'name'          => __( 'Kategórie obrázkov', 'blueneptun' ),
				'singular_name' => __( 'Kategória obrázka', 'blueneptun' ),
				'add_new_item'  => __( 'Pridať kategóriu obrázkov', 'blueneptun' ),
				'menu_name'     => __( 'Kategórie obrázkov', 'blueneptun' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'kategoria-obrazkov' ),
			'update_count_callback' => '_update_generic_term_count',
		)
	);
}
add_action( 'init', 'bn_kategorie_obrazkov' );

/* 6. PRISPÔSOBENIE (Vzhľad → Prispôsobiť → BlueNeptun) ----------------------- */
function bn_predvolene() {
	return array(
		'bn_email'          => 'info@blueneptun.sk',
		'bn_telefon'        => '+421 900 000 000',
		'bn_adresa'         => 'Košice, Slovensko',
		'bn_recenzie'       => '',
		'bn_recenzie_odkaz' => 'https://www.google.com/maps/search/?api=1&query=BlueNeptun+s.r.o.',
	);
}
function bn_moznost( $kluc ) {
	$p = bn_predvolene();
	return get_theme_mod( $kluc, $p[ $kluc ] ?? '' );
}
function bn_prisposobenie( $wp_customize ) {
	$wp_customize->add_section( 'bn_firma', array( 'title' => 'BlueNeptun – kontakt a recenzie', 'priority' => 30 ) );
	$polia = array(
		'bn_email'          => array( 'E-mail', 'sanitize_email' ),
		'bn_telefon'        => array( 'Telefón', 'sanitize_text_field' ),
		'bn_adresa'         => array( 'Adresa (aj pre mapu)', 'sanitize_text_field' ),
		'bn_recenzie'       => array( 'Shortcode recenzií Google (napr. z pluginu Widgets for Google Reviews)', 'sanitize_text_field' ),
		'bn_recenzie_odkaz' => array( 'Odkaz na profil firmy v Google Mapách', 'esc_url_raw' ),
	);
	$p = bn_predvolene();
	foreach ( $polia as $id => $pole ) {
		$wp_customize->add_setting( $id, array( 'default' => $p[ $id ], 'sanitize_callback' => $pole[1] ) );
		$wp_customize->add_control( $id, array( 'label' => $pole[0], 'section' => 'bn_firma', 'type' => 'text' ) );
	}
}
add_action( 'customize_register', 'bn_prisposobenie' );

/* 7. POMOCNÉ FUNKCIE --------------------------------------------------------- */
/** Odkaz na stránku podľa slugu (funguje aj pred inštaláciou obsahu). */
function bn_url( $slug ) {
	if ( 'domov' === $slug ) {
		return home_url( '/' );
	}
	if ( 'blog' === $slug && get_option( 'page_for_posts' ) ) {
		return get_permalink( get_option( 'page_for_posts' ) );
	}
	$stranka = get_page_by_path( $slug );
	if ( ! $stranka ) {
		foreach ( array( 'ponuka-prace/' ) as $rodic ) {
			$stranka = get_page_by_path( $rodic . $slug );
			if ( $stranka ) {
				break;
			}
		}
	}
	return $stranka ? get_permalink( $stranka ) : home_url( '/' . $slug . '/' );
}

function bn_obrazok_temy( $subor ) {
	return get_template_directory_uri() . '/fotky/galeria/' . $subor;
}

/** Fotky z priečinka témy (zoznam s autormi a licenciami). */
function bn_fotky_temy() {
	static $fotky = null;
	if ( null === $fotky ) {
		$fotky = json_decode( (string) file_get_contents( get_template_directory() . '/inc/fotky.json' ), true ) ?: array();
	}
	return $fotky;
}

function bn_alt( $subor ) {
	$alt = array(
		'fasady-1'    => 'Lešenie pri reštaurovaní tehlovej fasády historického domu',
		'fasady-2'    => 'Veľké lešenie a stavebné žeriavy na rozsiahlom stavenisku',
		'fasady-3'    => 'Výšková budova obalená lešením počas prestavby',
		'fasady-4'    => 'Lešenár montuje fasádne lešenie pri streche domu',
		'fasady-5'    => 'Budova múzea zakrytá lešením s plachtou s potlačou fasády',
		'fasady-6'    => 'Pracovník v reflexnej veste na modrom fasádnom lešení',
		'priemysel-1' => 'Detail kovového lešenia s diagonálnymi spojkami vo výrobnom areáli',
		'priemysel-2' => 'Krížové spojky priemyselného lešenia okolo tlakových nádrží',
		'priemysel-3' => 'Farebné zábradlia priemyselného lešenia pri tlakovej nádrži',
		'priemysel-4' => 'Tlakové nádrže vo výstavbe obstavané priemyselným lešením',
		'priemysel-5' => 'Priemyselné lešenie a rebríky okolo nádrží v areáli fabriky',
		'mosty-1'     => 'Výstavba diaľničného mosta s červenou podpernou konštrukciou',
		'mosty-2'     => 'Viadukt s lešením v rôznych fázach opravy',
		'mosty-3'     => 'Lešenie pod mostovkou viaduktu počas rekonštrukcie',
		'mosty-4'     => 'Železničný most cez rieku obalený lešením počas rekonštrukcie',
		'mosty-5'     => 'Kamenný viadukt s lešením počas údržby',
		'mosty-6'     => 'Lešenie na pilieri nového viaduktu',
	);
	$kluc = preg_replace( '/\.jpg$/', '', $subor );
	return $alt[ $kluc ] ?? '';
}

/** Drobčeková navigácia (Domov / … / aktuálna stránka). */
function bn_drobky() {
	if ( is_front_page() ) {
		return;
	}
	if ( function_exists( 'yoast_breadcrumb' ) && get_option( 'wpseo_titles' ) && ! empty( get_option( 'wpseo_titles' )['breadcrumbs-enable'] ) ) {
		yoast_breadcrumb( '<nav aria-label="Cesta" class="cesta-yoast">', '</nav>' );
		return;
	}
	$polozky = array( array( home_url( '/' ), 'Domov' ) );
	if ( is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
		$polozky[] = array( bn_url( 'blog' ), 'Blog' );
	}
	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $id ) {
			$polozky[] = array( get_permalink( $id ), get_the_title( $id ) );
		}
	}
	if ( is_singular() ) {
		$polozky[] = array( '', get_the_title() );
	} elseif ( is_home() ) {
		$polozky[] = array( '', 'Blog' );
	} elseif ( is_search() ) {
		$polozky[] = array( '', 'Vyhľadávanie' );
	} elseif ( is_archive() ) {
		$polozky[] = array( '', wp_strip_all_tags( get_the_archive_title() ) );
	}
	echo '<nav aria-label="Cesta"><ol class="cesta">';
	$posledna = count( $polozky ) - 1;
	foreach ( $polozky as $i => $p ) {
		if ( $i === $posledna || '' === $p[0] ) {
			echo '<li><span aria-current="page">' . esc_html( $p[1] ) . '</span></li>';
		} else {
			echo '<li><a href="' . esc_url( $p[0] ) . '">' . esc_html( $p[1] ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}

/** Archívne nadpisy bez „Kategória:“ v angličtine. */
add_filter(
	'get_the_archive_title',
	function ( $nadpis ) {
		if ( is_category() ) {
			return 'Kategória: ' . single_cat_title( '', false );
		}
		if ( is_tag() ) {
			return 'Značka: #' . single_tag_title( '', false );
		}
		return $nadpis;
	}
);

/* 8. SEO, KEĎ NIE JE SEO PLUGIN ---------------------------------------------- */
function bn_ma_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}
function bn_seo_hlavicka() {
	if ( bn_ma_seo_plugin() ) {
		return;
	}
	$popis = get_bloginfo( 'description' );
	if ( is_singular() ) {
		$popis = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_queried_object_id() ) ), 28, '…' );
	}
	if ( $popis ) {
		echo '<meta name="description" content="' . esc_attr( $popis ) . "\">\n";
		echo '<meta property="og:description" content="' . esc_attr( $popis ) . "\">\n";
	}
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . "\">\n";
	echo '<meta property="og:locale" content="sk_SK">' . "\n";
	$obrazok = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : get_template_directory_uri() . '/fotky/blueneptun.jpg';
	echo '<meta property="og:image" content="' . esc_url( $obrazok ) . "\">\n";
	if ( is_front_page() ) {
		$org = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Organization',
			'name'        => 'BlueNeptun s.r.o.',
			'url'         => home_url( '/' ),
			'logo'        => get_template_directory_uri() . '/assets/logo-512.png',
			'email'       => bn_moznost( 'bn_email' ),
			'telephone'   => preg_replace( '/\s+/', '', bn_moznost( 'bn_telefon' ) ),
			'areaServed'  => array( 'NL', 'DE', 'SK' ),
			'description' => 'Lešenárska firma, ktorá pôsobí v Holandsku, Nemecku a na Slovensku.',
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
}
add_action( 'wp_head', 'bn_seo_hlavicka', 5 );

function bn_ikona() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( get_template_directory_uri() . '/assets/logo-64.png' ) . "\">\n";
	}
	echo '<meta name="theme-color" content="#040912">' . "\n";
}
add_action( 'wp_head', 'bn_ikona' );

/* 9. SHORTCODE [bn_pdf] – PDF vložené priamo na stránke + tlačidlo na stiahnutie
   Použitie: [bn_pdf subor="nazov.pdf" nazov="Názov" popis="Krátky popis"]
   alebo     [bn_pdf url="https://…/subor.pdf" nazov="Názov"] */
function bn_shortcode_pdf( $atr ) {
	$atr = shortcode_atts( array( 'subor' => '', 'url' => '', 'nazov' => 'Dokument', 'popis' => '' ), $atr, 'bn_pdf' );
	$url = $atr['url'];
	if ( ! $url && $atr['subor'] ) {
		$priloha = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'application/pdf', 'numberposts' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_wp_attached_file', 'value' => $atr['subor'], 'compare' => 'LIKE' ) ) ) );
		$url     = $priloha ? wp_get_attachment_url( $priloha[0] ) : get_template_directory_uri() . '/dokumenty/' . rawurlencode( $atr['subor'] );
	}
	if ( ! $url ) {
		return '';
	}
	ob_start();
	?>
	<section class="dokument">
		<div class="dokument-hlavicka">
			<div><h2><?php echo esc_html( $atr['nazov'] ); ?></h2><?php if ( $atr['popis'] ) : ?><p class="meta"><?php echo esc_html( $atr['popis'] ); ?></p><?php endif; ?></div>
			<a class="tlacidlo tlacidlo-male" href="<?php echo esc_url( $url ); ?>" download>Stiahnuť PDF</a>
		</div>
		<object data="<?php echo esc_url( $url ); ?>#view=FitH" type="application/pdf" aria-label="<?php echo esc_attr( $atr['nazov'] ); ?>">
			<p class="dokument-zalozny">Váš prehliadač nevie zobraziť PDF priamo na stránke. <a href="<?php echo esc_url( $url ); ?>">Otvoriť dokument</a>.</p>
		</object>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'bn_pdf', 'bn_shortcode_pdf' );
