<?php
/**
 * The footer for our theme
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

	<footer>
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6 mb-4">
					<h4><?php esc_html_e( 'Company', 'goooch' ); ?></h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location'  => 'Footer Company',
							'menu_class'      => 'footer-menu',
							'container'       => false,
							'fallback_cb'     => false,
							'depth'           => 1,
						)
					);
					?>
				</div>

				<div class="col-lg-3 col-md-6 mb-4">
					<h4><?php esc_html_e( 'Products', 'goooch' ); ?></h4>
					<ul class="footer-menu">
						<?php
						$products = get_posts(
							array(
								'post_type'      => 'product',
								'numberposts'    => 5,
								'orderby'        => 'date',
								'order'          => 'DESC',
							)
						);

						foreach ( $products as $product ) {
							printf(
								'<li><a href="%s">%s</a></li>',
								esc_url( get_permalink( $product->ID ) ),
								esc_html( $product->post_title )
							);
						}
						?>
					</ul>
				</div>

				<div class="col-lg-3 col-md-6 mb-4">
					<h4><?php esc_html_e( 'Support', 'goooch' ); ?></h4>
					<ul class="footer-menu">
						<li><a href="<?php echo esc_url( home_url( '/support' ) ); ?>"><?php esc_html_e( 'Help Center', 'goooch' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'goooch' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'goooch' ); ?></a></li>
					</ul>
				</div>

				<div class="col-lg-3 col-md-6 mb-4">
					<h4><?php esc_html_e( 'Follow Us', 'goooch' ); ?></h4>
					<div class="social-links">
						<a href="#" title="<?php esc_attr_e( 'Facebook', 'goooch' ); ?>" class="bi bi-facebook"><i class="bi bi-facebook"></i></a>
						<a href="#" title="<?php esc_attr_e( 'Twitter', 'goooch' ); ?>" class="bi bi-twitter"><i class="bi bi-twitter"></i></a>
						<a href="#" title="<?php esc_attr_e( 'LinkedIn', 'goooch' ); ?>" class="bi bi-linkedin"><i class="bi bi-linkedin"></i></a>
						<a href="#" title="<?php esc_attr_e( 'YouTube', 'goooch' ); ?>" class="bi bi-youtube"><i class="bi bi-youtube"></i></a>
					</div>
				</div>
			</div>

			<div class="footer-bottom">
				<p><?php printf( esc_html__( 'Copyright &copy; %d %s. All rights reserved.', 'goooch' ), date( 'Y' ), esc_html( get_bloginfo( 'name' ) ) ); ?></p>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
