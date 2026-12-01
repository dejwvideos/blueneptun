<?php
/**
 * Bočný panel blogu. Widgety sa upravujú vo Vzhľad → Widgety → „Bočný panel blogu“.
 * Kým tam nie je žiadny widget, zobrazia sa predvolené.
 */
?>
<aside class="bocny-panel" aria-label="Bočný panel blogu">
	<?php
	if ( is_active_sidebar( 'blog-panel' ) ) {
		dynamic_sidebar( 'blog-panel' );
	} else {
		$obal = array(
			'before_widget' => '<section class="widget %s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		);
		the_widget( 'WP_Widget_Search', array( 'title' => 'Hľadať v blogu' ), $obal );
		the_widget( 'WP_Widget_Recent_Posts', array( 'title' => 'Najnovšie články', 'number' => 5, 'show_date' => true ), $obal );
		the_widget( 'WP_Widget_Categories', array( 'title' => 'Kategórie', 'count' => 1 ), $obal );
		the_widget( 'WP_Widget_Tag_Cloud', array( 'title' => 'Značky' ), $obal );
		?>
		<section class="widget widget-cta">
			<h2 class="widget-title">Hľadáte prácu?</h2>
			<p>Hľadáme lešenárov do Holandska, Nemecka a na Slovensko.</p>
			<a class="tlacidlo tlacidlo-male" href="<?php echo esc_url( bn_url( 'ponuka-prace' ) ); ?>">Ponuka práce</a>
		</section>
		<section class="widget">
			<h2 class="widget-title">Sledujte náš blog</h2>
			<ul>
				<li><a href="<?php echo esc_url( get_feed_link() ); ?>">RSS kanál blogu</a></li>
				<li><a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>">Mapa stránky (sitemap)</a></li>
			</ul>
		</section>
		<?php
	}
	?>
</aside>
