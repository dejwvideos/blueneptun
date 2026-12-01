<?php
/**
 * Kontaktné údaje (menia sa vo Vzhľad → Prispôsobiť → BlueNeptun – kontakt a recenzie).
 */
$email   = bn_moznost( 'bn_email' );
$telefon = bn_moznost( 'bn_telefon' );
$adresa  = bn_moznost( 'bn_adresa' );
?>
<div class="kontakt-info">
	<p><strong>Spoločnosť:</strong> BlueNeptun s.r.o.</p>
	<p><strong>E-mail:</strong> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
	<p><strong>Telefón:</strong> <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $telefon ) ); ?>"><?php echo esc_html( $telefon ); ?></a></p>
	<?php if ( ! empty( $args['adresa'] ) && $adresa ) : ?>
		<p><strong>Adresa:</strong> <?php echo esc_html( $adresa ); ?></p>
		<p><strong>Pôsobíme:</strong> Holandsko · Nemecko · Slovensko</p>
	<?php endif; ?>
</div>
