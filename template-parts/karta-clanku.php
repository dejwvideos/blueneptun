<?php
/**
 * Karta článku v zozname blogu (obrázok, dátum, kategória, nadpis, úryvok, značky).
 */
$nadpis    = $args['nadpis'] ?? 'h2';
$kategorie = get_the_category();
$znacky    = get_the_tags();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'clanok-karta' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a>
	<?php endif; ?>
	<div class="clanok-karta-obsah">
		<p class="meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php if ( $kategorie ) : ?>
				· <a href="<?php echo esc_url( get_category_link( $kategorie[0] ) ); ?>"><?php echo esc_html( $kategorie[0]->name ); ?></a>
			<?php endif; ?>
		</p>
		<<?php echo esc_html( $nadpis ); ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $nadpis ); ?>>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php if ( $znacky ) : ?>
			<ul class="znacky">
				<?php foreach ( $znacky as $z ) : ?>
					<li><a class="znacka" href="<?php echo esc_url( get_tag_link( $z ) ); ?>" rel="tag">#<?php echo esc_html( $z->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<a class="citat-dalej" href="<?php the_permalink(); ?>">Čítať článok →</a>
	</div>
</article>
