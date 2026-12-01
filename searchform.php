<?php
/**
 * Vyhľadávací formulár (widget Hľadať aj stránka 404).
 */
$id = wp_unique_id( 'hladat-' );
?>
<form role="search" method="get" class="hladat-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>">Hľadať:</label>
	<input type="search" id="<?php echo esc_attr( $id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="napr. bezpečnosť">
	<button type="submit" class="tlacidlo tlacidlo-male">Hľadať</button>
</form>
