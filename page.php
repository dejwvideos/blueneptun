<?php
/**
 * Bežná stránka (O nás, Ponuka práce, Dokumenty, GDPR…).
 */
get_header();
?>
	<main class="podstranka" id="obsah">
		<section class="sekcia">
			<div class="kontajner">
				<?php bn_drobky(); ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="uvodny-text"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
					<div class="bn-obsah">
						<?php the_content(); ?>
					</div>
					<?php get_template_part( 'template-parts/podstranky' ); ?>
				<?php endwhile; ?>
			</div>
		</section>
	</main>
<?php
get_footer();
