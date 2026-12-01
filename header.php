<?php
/**
 * Hlavička: <head>, logo a hlavné menu (7 položiek).
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<a class="preskocit" href="#obsah"><?php esc_html_e( 'Preskočiť na obsah', 'blueneptun' ); ?></a>

	<header class="hlavicka">
		<nav class="navigacia" aria-label="<?php esc_attr_e( 'Hlavná navigácia', 'blueneptun' ); ?>">

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php esc_attr_e( 'BlueNeptun – domov', 'blueneptun' ); ?>">
				<?php
				$logo_id = get_theme_mod( 'custom_logo' );
				$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'thumbnail' ) : get_template_directory_uri() . '/assets/logo-512.png';
				?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="<?php esc_attr_e( 'Logo BlueNeptun – trojzubec v polmesiaci', 'blueneptun' ); ?>" width="48" height="48">
				<span class="logo-nazov">Blue<span>Neptun</span><small>LEŠENÁRSKE PRÁCE</small></span>
			</a>

			<button class="menu-tlacidlo" id="menuTlacidlo" type="button" aria-label="<?php esc_attr_e( 'Otvoriť navigáciu', 'blueneptun' ); ?>" aria-expanded="false" aria-controls="menu">☰</button>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'hlavne',
					'container'      => false,
					'menu_class'     => 'menu',
					'menu_id'        => 'menu',
					'depth'          => 1,
					'fallback_cb'    => 'bn_zalozne_menu',
				)
			);
			?>

		</nav>
	</header>
