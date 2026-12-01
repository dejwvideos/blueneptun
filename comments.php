<?php
/**
 * Komentáre. Keď sú pri článku vypnuté (Nastavenia → Diskusia), zobrazí sa oznam.
 */
if ( post_password_required() ) {
	return;
}
?>
<section class="komentare" id="komentare" aria-labelledby="kom-nadpis">
	<h2 id="kom-nadpis">Komentáre</h2>
	<?php if ( have_comments() ) : ?>
		<ol class="zoznam-komentarov">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( comments_open() ) : ?>
		<?php
		comment_form(
			array(
				'class_form'         => 'formular',
				'title_reply'        => 'Pridať komentár',
				'label_submit'       => 'Pridať komentár',
				'class_submit'       => 'tlacidlo',
				'comment_notes_before' => '<p class="formular-info">Vaša e-mailová adresa nebude zverejnená.</p>',
			)
		);
		?>
	<?php else : ?>
		<p class="komentare-vypnute">🔒 Komentáre sú pri článkoch vypnuté. Ak máte otázku, napíšte nám cez <a href="<?php echo esc_url( bn_url( 'kontakt' ) ); ?>">kontaktný formulár</a>.</p>
	<?php endif; ?>
</section>
