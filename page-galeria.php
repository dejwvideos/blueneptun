<?php
/**
 * Fotogaléria – 3 galérie podľa kategórií obrázkov (Médiá → Kategórie obrázkov).
 * Nový obrázok pridáte tak, že ho v Médiách zaradíte do kategórie Fasády, Priemysel alebo Mosty.
 * Kým nie sú obrázky naimportované, zobrazia sa fotky priamo z témy.
 */
get_header();

$kategorie = array(
	'fasady'    => array( 'Fasády', 'Fasádne lešenie pri výstavbe a rekonštrukcii budov.' ),
	'priemysel' => array( 'Priemysel', 'Priemyselné lešenie vo výrobných areáloch a fabrikách.' ),
	'mosty'     => array( 'Mosty', 'Lešenie pri výstavbe, údržbe a rekonštrukcii mostov.' ),
);
$termy = get_terms( array( 'taxonomy' => 'kategoria_obrazkov', 'hide_empty' => true ) );
if ( ! is_wp_error( $termy ) && $termy ) {
	$poradie = array_keys( $kategorie );
	usort( $termy, function ( $a, $b ) use ( $poradie ) {
		$ia = array_search( $a->slug, $poradie, true );
		$ib = array_search( $b->slug, $poradie, true );
		return ( false === $ia ? 99 : $ia ) - ( false === $ib ? 99 : $ib );
	} );
	$galerie = array();
	foreach ( $termy as $t ) {
		$obrazky = get_posts( array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => 'image',
			'posts_per_page' => 60,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'tax_query'      => array( array( 'taxonomy' => 'kategoria_obrazkov', 'terms' => $t->term_id ) ),
		) );
		$galerie[ $t->slug ] = array(
			'nazov'   => $t->name,
			'popis'   => $t->description ?: ( $kategorie[ $t->slug ][1] ?? '' ),
			'polozky' => array_map( function ( $o ) {
				return array(
					'nahlad'   => wp_get_attachment_image_url( $o->ID, 'medium_large' ),
					'velka'    => wp_get_attachment_image_url( $o->ID, 'full' ),
					'alt'      => get_post_meta( $o->ID, '_wp_attachment_image_alt', true ) ?: $o->post_title,
					'autor'    => get_post_meta( $o->ID, '_bn_autor', true ),
					'licencia' => get_post_meta( $o->ID, '_bn_licencia', true ),
				);
			}, $obrazky ),
		);
	}
} else {
	$galerie = array();
	foreach ( bn_fotky_temy() as $f ) {
		$k = $f['cat'];
		if ( ! isset( $galerie[ $k ] ) ) {
			$galerie[ $k ] = array( 'nazov' => $kategorie[ $k ][0], 'popis' => $kategorie[ $k ][1], 'polozky' => array() );
		}
		$galerie[ $k ]['polozky'][] = array(
			'nahlad'   => bn_obrazok_temy( $f['file'] ),
			'velka'    => bn_obrazok_temy( $f['file'] ),
			'alt'      => bn_alt( $f['file'] ),
			'autor'    => mb_substr( $f['author'], 0, 80 ),
			'licencia' => $f['license'],
		);
	}
}
?>
	<main class="podstranka" id="obsah">
		<section class="sekcia">
			<div class="kontajner">
				<?php bn_drobky(); ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<h1><?php the_title(); ?></h1>
					<div class="bn-obsah"><?php the_content(); ?></div>
				<?php endwhile; ?>

				<div class="filter" role="group" aria-label="Filtrovať fotografie podľa kategórie">
					<button type="button" data-filter="vsetko" aria-pressed="true">Všetky</button>
					<?php foreach ( $galerie as $slug => $g ) : ?>
						<button type="button" data-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $g['nazov'] ); ?></button>
					<?php endforeach; ?>
				</div>

				<?php foreach ( $galerie as $slug => $g ) : ?>
					<section class="galeria" id="galeria-<?php echo esc_attr( $slug ); ?>" data-kategoria="<?php echo esc_attr( $slug ); ?>" aria-labelledby="g-<?php echo esc_attr( $slug ); ?>">
						<h2 id="g-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $g['nazov'] ); ?> <small><?php echo count( $g['polozky'] ); ?> fotografií</small></h2>
						<?php if ( $g['popis'] ) : ?><p class="galeria-popis"><?php echo esc_html( $g['popis'] ); ?></p><?php endif; ?>
						<ul class="galeria-grid">
							<?php foreach ( $g['polozky'] as $p ) : ?>
								<li><button type="button" data-velka="<?php echo esc_url( $p['velka'] ); ?>" data-autor="<?php echo esc_attr( $p['autor'] ); ?>" data-licencia="<?php echo esc_attr( $p['licencia'] ); ?>" aria-label="Zväčšiť: <?php echo esc_attr( $p['alt'] ); ?>">
									<img src="<?php echo esc_url( $p['nahlad'] ); ?>" alt="<?php echo esc_attr( $p['alt'] ); ?>" loading="lazy" decoding="async" width="800" height="600">
									<span class="znacka"><?php echo esc_html( $g['nazov'] ); ?></span>
								</button></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>

				<p class="na-stred ilustracne">Ilustračné fotografie sú voľne licencované z Wikimedia Commons – autori a licencie sú na stránke <a href="<?php echo esc_url( bn_url( 'zdroje-fotografii' ) ); ?>">Zdroje fotografií</a>.</p>
			</div>
		</section>
	</main>
<?php
get_footer();
