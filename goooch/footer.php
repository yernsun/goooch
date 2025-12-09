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
							'menu_class'      => 'footer-company',
							'container'       => false,
							'fallback_cb'     => false,
							'depth'           => 1,
						)
					);
					?>
				</div>

				<div class="col-lg-3 col-md-6 mb-4">
					<h4><?php esc_html_e( 'Products', 'goooch' ); ?></h4>
					<div class="footer-menu">
						<?php
						$products = goooch_get_products(
							array(
								'post_type'      => 'product',
								'numberposts'    => 5,
								'orderby'        => 'date',
								'order'          => 'DESC',
							)
						);

						foreach ( $products as $product ) {
							printf(
								'<div><a href="%s">%s</a></div>',
								esc_url( get_permalink( $product->ID ) ),
								esc_html( $product->post_title )
							);
						}
						?>
					</div>
				</div>

				<div class="col-lg-3 col-md-6 mb-4">
					<h4><?php esc_html_e( 'Support', 'goooch' ); ?></h4>
					<div class="footer-menu">
						<div><a href="<?php echo esc_url( home_url( '/support' ) ); ?>"><?php esc_html_e( 'Help Center', 'goooch' ); ?></a></div>
						<div><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'goooch' ); ?></a></div>
						<div><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'goooch' ); ?></a></div>
					</div>
				</div>

				<div class="col-lg-3 col-md-6 mb-4">
					<h4><?php esc_html_e( 'Follow Us', 'goooch' ); ?></h4>
					<div class="social-links">
						<a href="#" title="<?php esc_attr_e( 'Facebook', 'goooch' ); ?>"><i class="bi bi-facebook"></i></a>
						<a href="#" title="<?php esc_attr_e( 'Twitter', 'goooch' ); ?>"><i class="bi bi-twitter"></i></a>
						<a href="#" title="<?php esc_attr_e( 'LinkedIn', 'goooch' ); ?>"><i class="bi bi-linkedin"></i></a>
						<a href="#" title="<?php esc_attr_e( 'YouTube', 'goooch' ); ?>"><i class="bi bi-youtube"></i></a>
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
