<?php
/**
 * Úvodná stránka – rovnaká ako na pôvodnom webe BlueNeptun:
 * úvod s logom, O nás, Projekty, Recenzie Google, Ponuka práce, Blog, Kontakt.
 */
get_header();
$uri = get_template_directory_uri();

$sluzby = array(
	array( 'fasady-6.jpg', 'Fasády', 'Montáž a demontáž fasádneho lešenia pri výstavbe a rekonštrukcii budov.', 'Fasádne lešenie s pracovníkom pri montáži' ),
	array( 'priemysel-4.jpg', 'Priemysel', 'Montáž a demontáž priemyselného lešenia vo výrobných areáloch a fabrikách.', 'Priemyselné lešenie okolo tlakových nádrží' ),
	array( 'mosty-2.jpg', 'Mosty', 'Montáž a demontáž lešenia pri výstavbe, údržbe a rekonštrukcii mostov.', 'Lešenie pod viaduktom počas opravy' ),
);
?>

	<main id="obsah">

		<section class="domov" id="domov">
			<div class="domov-pozadie" aria-hidden="true">
				<span class="domov-svetlo domov-svetlo-1"></span>
				<span class="domov-svetlo domov-svetlo-2"></span>
				<img class="domov-znak" src="<?php echo esc_url( $uri . '/assets/logo-512.png' ); ?>" alt="" width="512" height="512">
			</div>

			<div class="domov-obsah">
				<h1>
					<span class="domov-nazov">Blue<span>Neptun</span></span>
					<span class="domov-podnazov">Lešenárske práce</span>
				</h1>
				<p class="domov-text">Holandsko · Nemecko · Slovensko</p>

				<div class="domov-tlacidla">
					<a href="<?php echo esc_url( bn_url( 'o-nas' ) ); ?>" class="tlacidlo">Zistiť viac</a>
					<a href="<?php echo esc_url( bn_url( 'ponuka-prace' ) ); ?>" class="tlacidlo tlacidlo-obrys">Ponuka práce</a>
				</div>
			</div>
		</section>

		<section class="sekcia o-nas" id="onas" aria-labelledby="nadpis-onas">
			<div class="kontajner">
				<h2 id="nadpis-onas">O nás</h2>
				<p class="uvodny-text">BlueNeptun s.r.o. je lešenárska firma, ktorá pôsobí v Holandsku, Nemecku a na Slovensku.</p>
				<div class="o-nas-boxy">
					<?php foreach ( $sluzby as $s ) : ?>
						<article class="info-box">
							<img src="<?php echo esc_url( bn_obrazok_temy( $s[0] ) ); ?>" alt="<?php echo esc_attr( $s[3] ); ?>" width="800" height="600" loading="lazy" decoding="async">
							<h3><?php echo esc_html( $s[1] ); ?></h3>
							<p><?php echo esc_html( $s[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
				<p class="na-stred"><a class="tlacidlo tlacidlo-obrys" href="<?php echo esc_url( bn_url( 'o-nas' ) ); ?>">Viac o nás a video</a></p>
			</div>
		</section>

		<section class="sekcia projekty" id="projekty" aria-labelledby="nadpis-projekty">
			<div class="kontajner">
				<h2 id="nadpis-projekty">Naše projekty</h2>
				<p class="uvodny-text">Projekty, ktoré sme realizovali a na ktorých sme sa podieľali.</p>
				<div class="projekty-grid">
					<?php get_template_part( 'template-parts/projekty' ); ?>
				</div>
				<p class="na-stred">
					<a class="tlacidlo" href="<?php echo esc_url( bn_url( 'projekty' ) ); ?>">Pozrieť viac projektov</a>
					<a class="tlacidlo tlacidlo-obrys" href="<?php echo esc_url( bn_url( 'galeria' ) ); ?>">Fotogaléria</a>
				</p>
			</div>
		</section>

		<section class="sekcia recenzie" id="recenzie" aria-labelledby="nadpis-recenzie">
			<div class="kontajner">
				<p class="nadpisok">RECENZIE</p>
				<h2 id="nadpis-recenzie">Čo o nás hovoria na Google</h2>
				<?php
				$recenzie = trim( (string) bn_moznost( 'bn_recenzie' ) );
				if ( $recenzie ) {
					echo '<div class="recenzie-plugin">' . do_shortcode( $recenzie ) . '</div>';
				} else {
					?>
					<p class="uvodny-text">Recenzie z Google sa tu zobrazia po nastavení pluginu (napr. <em>Widgets for Google Reviews</em>) – jeho shortcode vložte vo <strong>Vzhľad → Prispôsobiť → BlueNeptun – kontakt a recenzie</strong>.</p>
					<?php
				}
				?>
				<p class="na-stred"><a class="tlacidlo tlacidlo-obrys" href="<?php echo esc_url( bn_moznost( 'bn_recenzie_odkaz' ) ); ?>" target="_blank" rel="noopener noreferrer">Ohodnoťte nás na Google</a></p>
			</div>
		</section>

		<section class="sekcia praca" id="praca" aria-labelledby="nadpis-praca">
			<div class="kontajner">
				<p class="nadpisok">PRIDAJTE SA K NÁM</p>
				<h2 id="nadpis-praca">Ponuka práce</h2>
				<p class="uvodny-text">Práca v Holandsku, Nemecku a na Slovensku. Vyberte si krajinu a spoznajte jednotlivé oblasti lešenárskych prác.</p>
				<p class="na-stred"><a class="tlacidlo" href="<?php echo esc_url( bn_url( 'ponuka-prace' ) ); ?>">Vybrať krajinu a pozrieť ponuku práce</a></p>
			</div>
		</section>

		<?php
		$clanky = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
		if ( $clanky->have_posts() ) :
			?>
			<section class="sekcia projekty" id="blog" aria-labelledby="nadpis-blog">
				<div class="kontajner">
					<h2 id="nadpis-blog">Z nášho blogu</h2>
					<p class="uvodny-text">Novinky, rady a skúsenosti z práce na lešení.</p>
					<div class="blog-zoznam">
						<?php
						while ( $clanky->have_posts() ) {
							$clanky->the_post();
							get_template_part( 'template-parts/karta-clanku', null, array( 'nadpis' => 'h3' ) );
						}
						wp_reset_postdata();
						?>
					</div>
					<p class="na-stred"><a class="tlacidlo" href="<?php echo esc_url( bn_url( 'blog' ) ); ?>">Všetky články</a></p>
				</div>
			</section>
		<?php endif; ?>

		<section class="sekcia kontakt" id="kontakt" aria-labelledby="nadpis-kontakt">
			<div class="kontajner">
				<h2 id="nadpis-kontakt">Kontakt</h2>
				<p class="uvodny-text">Máte záujem o spoluprácu? Kontaktujte nás.</p>
				<?php get_template_part( 'template-parts/kontakt-info' ); ?>
				<p class="na-stred"><a class="tlacidlo" href="<?php echo esc_url( bn_url( 'kontakt' ) ); ?>">Napíšte nám a pozrite mapu</a></p>
			</div>
		</section>

	</main>

<?php
get_footer();
