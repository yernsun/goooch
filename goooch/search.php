<?php
/**
 * The template for displaying search results pages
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
		<header class="page-header mb-5">
			<h1 class="page-title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Search Results for: %s', 'goooch' ),
					'<mark>' . esc_html( get_search_query() ) . '</mark>'
				);
				?>
			</h1>
		</header>

		<div class="row">
			<div class="col-lg-8">
				<?php
				if ( have_posts() ) {
					?>
					<div class="row g-4">
						<?php
						while ( have_posts() ) {
							the_post();
							?>
							<div class="col-md-6">
								<article id="post-<?php the_ID(); ?>" <?php post_class( 'card h-100' ); ?>>
									<?php if ( has_post_thumbnail() ) : ?>
										<div style="overflow: hidden; height: 200px;">
											<?php the_post_thumbnail( 'medium', array( 'class' => 'card-img-top' ) ); ?>
										</div>
									<?php endif; ?>

									<div class="card-body">
										<h5 class="card-title">
											<a href="<?php the_permalink(); ?>" class="text-decoration-none">
												<?php the_title(); ?>
											</a>
										</h5>

										<div class="card-text text-muted small mb-3">
											<?php echo esc_html( get_the_date() ); ?>
										</div>

										<?php the_excerpt(); ?>

										<a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">
											<?php esc_html_e( 'Read More', 'goooch' ); ?>
										</a>
									</div>
								</article>
							</div>
							<?php
						}
						?>
					</div>

					<!-- Pagination -->
					<nav class="pagination-nav mt-5" aria-label="<?php esc_attr_e( 'Page navigation', 'goooch' ); ?>">
						<ul class="pagination justify-content-center">
							<?php
							global $wp_query;
							$big = 999999999;
							$args = array(
								'base'    => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
								'format'  => '?paged=%#%',
								'current' => max( 1, get_query_var( 'paged' ) ),
								'total'   => $wp_query->max_num_pages,
								'type'    => 'list',
								'prev_text' => '<i class="bi bi-chevron-left"></i>',
								'next_text' => '<i class="bi bi-chevron-right"></i>',
							);

							echo paginate_links( $args );
							?>
						</ul>
					</nav>
					<?php
				} else {
					?>
					<div class="alert alert-info" role="alert">
						<?php esc_html_e( 'No results found for your search.', 'goooch' ); ?>
					</div>

					<h3><?php esc_html_e( 'Try searching again', 'goooch' ); ?></h3>
					<?php get_search_form(); ?>
					<?php
				}
				?>
			</div>

			<div class="col-lg-4">
				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
