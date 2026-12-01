<?php
/**
 * Stránka Projekty – obsah zo stránky + karty projektov.
 */
get_header();
?>
	<main class="podstranka" id="obsah">
		<section class="sekcia">
			<div class="kontajner">
				<?php bn_drobky(); ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<h1><?php the_title(); ?></h1>
					<div class="bn-obsah"><?php the_content(); ?></div>
				<?php endwhile; ?>
				<div class="projekty-grid">
					<?php get_template_part( 'template-parts/projekty', null, array( 'nadpis' => 'h2' ) ); ?>
				</div>
				<p class="na-stred"><a class="tlacidlo" href="<?php echo esc_url( bn_url( 'galeria' ) ); ?>">Pozrieť fotogalériu</a></p>
			</div>
		</section>
	</main>
<?php
get_footer();
