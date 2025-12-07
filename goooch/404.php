<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main" class="site-main">
	<div class="container py-5">
		<div class="row justify-content-center">
			<div class="col-lg-8 text-center">
				<div style="padding: 60px 0;">
					<h1 class="display-1 fw-bold text-primary mb-3">404</h1>
					<h2 class="mb-3"><?php esc_html_e( 'Page Not Found', 'goooch' ); ?></h2>
					<p class="lead text-muted mb-4">
						<?php esc_html_e( 'The page you are looking for might have been removed or is temporarily unavailable.', 'goooch' ); ?>
					</p>

					<div class="d-flex gap-2 justify-content-center flex-wrap">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-lg">
							<?php esc_html_e( 'Go to Homepage', 'goooch' ); ?>
						</a>
						<button onclick="history.back()" class="btn btn-outline-secondary btn-lg">
							<?php esc_html_e( 'Go Back', 'goooch' ); ?>
						</button>
					</div>
				</div>

				<!-- Search Form -->
				<div class="mt-5 pt-5 border-top">
					<h3 class="mb-4"><?php esc_html_e( 'What can we help you find?', 'goooch' ); ?></h3>
					<?php get_search_form(); ?>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
