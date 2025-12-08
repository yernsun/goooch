<?php
/**
 * The header for our theme
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<header class="navbar navbar-expand-lg navbar-light sticky-top">
		<div class="container-fluid">
			<?php
			// Custom logo or site name
			if ( function_exists( 'goooch_get_custom_logo' ) ) {
				echo goooch_get_custom_logo();
			} else {
				printf(
					'<a href="%s" class="navbar-brand">%s</a>',
					esc_url( home_url( '/' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
			}
			?>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
				aria-controls="navbarNav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'goooch' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarNav">
				<?php
                /*
				wp_nav_menu(
					array(
						'theme_location'  => 'primary',
						'container'       => false,
						'menu_class'      => 'navbar-nav ms-auto',
						'fallback_cb'     => 'wp_page_menu',
						'depth'           => 2,
						'walker'          => new Goooch_Bootstrap_NavWalker(),
					)
				);*/
				?>

				<div class="ms-lg-3">
					<a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-primary btn-sm me-2"><?php esc_html_e( 'Shop', 'goooch' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="btn btn-outline-primary btn-sm"><?php esc_html_e( 'Log In', 'goooch' ); ?></a>
				</div>
                <?php
                echo goooch_get_lang_dropdown();
                ?>
			</div>
		</div>
	</header>
