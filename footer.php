<?php
/**
 * Pätička: firma, užitočné odkazy, kontakt, aktuálny rok a skok hore.
 */
$email   = bn_moznost( 'bn_email' );
$telefon = bn_moznost( 'bn_telefon' );
?>

	<footer class="paticka">
		<div class="paticka-obsah">
			<section aria-labelledby="pat-firma">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php esc_attr_e( 'BlueNeptun – domov', 'blueneptun' ); ?>">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-512.png' ); ?>" alt="" width="48" height="48">
					<span class="logo-nazov" id="pat-firma">Blue<span>Neptun</span><small>LEŠENÁRSKE PRÁCE</small></span>
				</a>
				<p style="margin-top:14px"><?php esc_html_e( 'Lešenárska firma pôsobiaca v Holandsku, Nemecku a na Slovensku.', 'blueneptun' ); ?></p>
			</section>

			<nav aria-labelledby="pat-odkazy">
				<h2 id="pat-odkazy"><?php esc_html_e( 'Užitočné odkazy', 'blueneptun' ); ?></h2>
				<?php
				if ( has_nav_menu( 'paticka' ) ) {
					wp_nav_menu( array( 'theme_location' => 'paticka', 'container' => false, 'depth' => 1, 'menu_class' => 'paticka-menu' ) );
				} else {
					?>
					<ul>
						<li><a href="<?php echo esc_url( bn_url( 'dokumenty' ) ); ?>">Dokumenty na stiahnutie</a></li>
						<li><a href="<?php echo esc_url( get_privacy_policy_url() ?: bn_url( 'ochrana-osobnych-udajov' ) ); ?>">Ochrana osobných údajov (GDPR)</a></li>
						<li><a href="<?php echo esc_url( bn_url( 'zdroje-fotografii' ) ); ?>">Zdroje fotografií</a></li>
					</ul>
					<?php
				}
				?>
				<ul style="margin-top:6px">
					<li><a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>">Mapa stránky</a> · <a href="<?php echo esc_url( get_feed_link() ); ?>">RSS</a></li>
				</ul>
			</nav>

			<section aria-labelledby="pat-kontakt">
				<h2 id="pat-kontakt"><?php esc_html_e( 'Kontakt', 'blueneptun' ); ?></h2>
				<ul>
					<li>BlueNeptun s.r.o.</li>
					<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $telefon ) ); ?>"><?php echo esc_html( $telefon ); ?></a></li>
					<li><a href="<?php echo esc_url( bn_url( 'kontakt' ) ); ?>">Kontaktný formulár</a></li>
				</ul>
			</section>
		</div>

		<div class="paticka-spodok">
			<p>© <span class="rok"><?php echo esc_html( wp_date( 'Y' ) ); ?></span> BlueNeptun s.r.o. <?php esc_html_e( 'Všetky práva vyhradené.', 'blueneptun' ); ?></p>
			<button type="button" class="skok-hore-text" data-skok-hore>↑ <?php esc_html_e( 'Späť hore', 'blueneptun' ); ?></button>
		</div>
	</footer>

<?php wp_footer(); ?>
</body>
</html>
