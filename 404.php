<?php
/**
 * Stránka neexistuje.
 */
get_header();
?>
	<main class="podstranka" id="obsah">
		<section class="sekcia">
			<div class="kontajner na-stred" style="margin-top:0">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-512.png' ); ?>" alt="" width="120" height="120" style="margin:0 auto 24px">
				<h1>Stránka neexistuje</h1>
				<p class="uvodny-text">Stránku, ktorú hľadáte, sa nepodarilo nájsť. Možno bola presunutá alebo zmazaná.</p>
				<div style="max-width:420px;margin:0 auto 30px"><?php get_search_form(); ?></div>
				<a class="tlacidlo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Na úvodnú stránku</a>
			</div>
		</section>
	</main>
<?php
get_footer();
