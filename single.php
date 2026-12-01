<?php
/**
 * Článok blogu – obrázok, text, značky, ďalšie články, komentáre a bočný panel.
 */
get_header();
?>
	<main class="podstranka" id="obsah">
		<section class="sekcia">
			<div class="kontajner">
				<?php bn_drobky(); ?>
				<div class="blog-rozlozenie">
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'clanok' ); ?>>
							<header class="clanok-hlavicka">
								<p class="meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									· <?php the_author(); ?>
									· <?php the_category( ', ' ); ?>
								</p>
								<h1><?php the_title(); ?></h1>
								<?php if ( has_excerpt() ) : ?>
									<p class="uvodny-text" style="text-align:left;margin:0 0 26px"><?php echo esc_html( get_the_excerpt() ); ?></p>
								<?php endif; ?>
							</header>
							<?php if ( has_post_thumbnail() ) : ?>
								<figure class="obrazok-ramik clanok-obrazok">
									<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
									<?php if ( get_the_post_thumbnail_caption() ) : ?>
										<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
									<?php endif; ?>
								</figure>
							<?php endif; ?>
							<div class="clanok-text bn-obsah">
								<?php the_content(); ?>
							</div>
							<footer class="clanok-paticka">
								<?php if ( has_tag() ) : ?>
									<p class="meta">Značky:</p>
									<?php the_tags( '<ul class="znacky"><li>', '</li><li>', '</li></ul>' ); ?>
								<?php endif; ?>
								<?php
								the_post_navigation(
									array(
										'prev_text' => '<span class="meta">← Predchádzajúci článok</span><br>%title',
										'next_text' => '<span class="meta">Ďalší článok →</span><br>%title',
									)
								);
								?>
							</footer>
							<?php comments_template(); ?>
						</article>
					<?php endwhile; ?>
					<?php get_sidebar(); ?>
				</div>
			</div>
		</section>
	</main>
<?php
get_footer();
