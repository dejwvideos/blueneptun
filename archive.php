<?php
/**
 * Archív (kategória, značka) – rovnaký vzhľad ako blog.
 * Používa sa aj pre kategórie, značky a vyhľadávanie.
 */
get_header();

if ( is_search() ) {
	$nadpis = 'Vyhľadávanie: „' . get_search_query() . '“';
} elseif ( is_archive() ) {
	$nadpis = wp_strip_all_tags( get_the_archive_title() );
} else {
	$nadpis = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : 'Blog';
}
?>
	<main class="podstranka" id="obsah">
		<section class="sekcia">
			<div class="kontajner">
				<?php bn_drobky(); ?>
				<h1><?php echo esc_html( $nadpis ); ?></h1>
				<?php if ( is_archive() && get_the_archive_description() ) : ?>
					<div class="uvodny-text"><?php the_archive_description(); ?></div>
				<?php elseif ( ! is_search() && ! is_archive() ) : ?>
					<p class="uvodny-text">Novinky, rady a skúsenosti z práce na lešení.</p>
				<?php endif; ?>

				<div class="blog-rozlozenie">
					<div>
						<?php if ( is_search() || is_archive() ) : ?>
							<p class="blog-filter-info"><?php echo esc_html( $nadpis ); ?> – <?php echo (int) $GLOBALS['wp_query']->found_posts; ?> <?php echo 1 === (int) $GLOBALS['wp_query']->found_posts ? 'článok' : 'článkov'; ?> <a href="<?php echo esc_url( bn_url( 'blog' ) ); ?>">Zrušiť filter</a></p>
						<?php endif; ?>
						<?php if ( have_posts() ) : ?>
							<div class="blog-zoznam">
								<?php
								while ( have_posts() ) {
									the_post();
									get_template_part( 'template-parts/karta-clanku' );
								}
								?>
							</div>
							<?php
							the_posts_pagination( array( 'prev_text' => '← Novšie', 'next_text' => 'Staršie →' ) );
						else :
							?>
							<p class="ziadne-vysledky">Nenašli sme žiadny článok. <a href="<?php echo esc_url( bn_url( 'blog' ) ); ?>">Zobraziť všetky články</a>.</p>
						<?php endif; ?>
					</div>
					<?php get_sidebar(); ?>
				</div>
			</div>
		</section>
	</main>
<?php
get_footer();
