<?php
/**
 * Kontakt – údaje firmy, mapa a kontaktný formulár.
 * Formulár: prvý formulár z pluginu WPForms (alebo Contact Form 7). reCAPTCHA sa zapína v nastaveniach pluginu.
 */
get_header();
$adresa = bn_moznost( 'bn_adresa' );
?>
	<main class="podstranka" id="obsah">
		<section class="sekcia">
			<div class="kontajner">
				<?php bn_drobky(); ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<h1><?php the_title(); ?></h1>
					<div class="bn-obsah"><?php the_content(); ?></div>
				<?php endwhile; ?>

				<div class="kontakt-grid">
					<div>
						<?php get_template_part( 'template-parts/kontakt-info', null, array( 'adresa' => true ) ); ?>
						<?php if ( $adresa ) : ?>
							<div class="mapa">
								<iframe title="Mapa – <?php echo esc_attr( $adresa ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?php echo rawurlencode( $adresa ); ?>&amp;output=embed"></iframe>
							</div>
						<?php endif; ?>
					</div>

					<div class="formular">
						<h2>Napíšte nám</h2>
						<?php
						$pozicia = isset( $_GET['pozicia'] ) ? sanitize_text_field( wp_unslash( $_GET['pozicia'] ) ) : '';
						if ( $pozicia ) {
							echo '<p class="formular-odpoved" style="margin:0 0 18px">Žiadosť o prácu: ' . esc_html( $pozicia ) . '</p>';
						}
						$formular = '';
						if ( function_exists( 'wpforms' ) && function_exists( 'wpforms_display' ) ) {
							$wpf   = method_exists( wpforms(), 'obj' ) ? wpforms()->obj( 'form' ) : ( wpforms()->form ?? null );
							$formy = $wpf ? $wpf->get( '', array( 'numberposts' => 1, 'orderby' => 'ID', 'order' => 'ASC' ) ) : array();
							if ( $formy ) {
								ob_start();
								wpforms_display( $formy[0]->ID, false, false );
								$formular = ob_get_clean();
							}
						} elseif ( defined( 'WPCF7_VERSION' ) ) {
							$cf7 = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'numberposts' => 1 ) );
							if ( $cf7 ) {
								$formular = do_shortcode( '[contact-form-7 id="' . (int) $cf7[0]->ID . '"]' );
							}
						}
						if ( $formular ) {
							echo $formular; // phpcs:ignore WordPress.Security.EscapeOutput -- výstup pluginu
						} else {
							echo '<p class="formular-info" style="font-size:15px">Formulár sa zobrazí po vytvorení formulára v pluginu <strong>WPForms</strong> (WPForms → Pridať nový → Jednoduchý kontaktný formulár). Dovtedy nám napíšte e-mailom.</p>';
							echo '<p style="margin-top:16px"><a class="tlacidlo" href="mailto:' . esc_attr( bn_moznost( 'bn_email' ) ) . '">Napísať e-mail</a></p>';
						}
						?>
					</div>
				</div>
			</div>
		</section>
	</main>
<?php
get_footer();
