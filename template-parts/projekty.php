<?php
/**
 * Karty projektov (Hamburg, Haag, Košice) – úvodná stránka aj stránka Projekty.
 * $args['nadpis'] = h2 / h3
 */
$nadpis   = $args['nadpis'] ?? 'h3';
$projekty = array(
	array( 'Hamburg, DE', 'Lešenárske práce v Hamburgu.', 'fasady-2.jpg', 'nemecko', 'Nemecko' ),
	array( 'Haag, NL', 'Lešenárske práce v Haagu.', 'fasady-1.jpg', 'holandsko', 'Holandsko' ),
	array( 'Košice, SK', 'Lešenárske práce v Košiciach.', 'priemysel-4.jpg', 'slovensko', 'Slovensko' ),
);
foreach ( $projekty as $p ) :
	?>
	<article class="projekt">
		<img src="<?php echo esc_url( bn_obrazok_temy( $p[2] ) ); ?>" alt="<?php echo esc_attr( bn_alt( $p[2] ) ); ?>" width="800" height="600" loading="lazy" decoding="async">
		<div class="projekt-obsah">
			<<?php echo esc_html( $nadpis ); ?>><?php echo esc_html( $p[0] ); ?></<?php echo esc_html( $nadpis ); ?>>
			<p><?php echo esc_html( $p[1] ); ?></p>
			<ul class="projekt-meta">
				<li><a class="znacka" href="<?php echo esc_url( bn_url( $p[3] ) ); ?>">#<?php echo esc_html( $p[4] ); ?></a></li>
				<li><a class="znacka" href="<?php echo esc_url( bn_url( 'galeria' ) ); ?>">#lešenie</a></li>
			</ul>
			<p class="ilustracne">Ilustračná fotografia</p>
		</div>
	</article>
	<?php
endforeach;
