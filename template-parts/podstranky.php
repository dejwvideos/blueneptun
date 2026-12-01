<?php
/**
 * Ak má stránka podstránky (napr. Ponuka práce → krajiny) a nemá vlastný obsah,
 * zobrazia sa ako dlaždice.
 */
if ( trim( get_the_content() ) ) {
	return;
}
$deti = get_pages( array( 'parent' => get_the_ID(), 'sort_column' => 'menu_order,post_title' ) );
if ( ! $deti ) {
	return;
}
echo '<div class="projekty-grid">';
foreach ( $deti as $d ) {
	echo '<article class="info-box"><h2 style="text-align:left;font-size:24px"><a href="' . esc_url( get_permalink( $d ) ) . '">' . esc_html( get_the_title( $d ) ) . '</a></h2></article>';
}
echo '</div>';
