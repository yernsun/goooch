<?php
/**
 * Single template for News posts
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();
	?>
	<main id="main" class="site-main">
		<section class="news-detail-hero">
			<div class="container">
				<nav class="news-breadcrumb" aria-label="breadcrumb">
					<ol class="breadcrumb mb-3">
						<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'goooch' ); ?></a></li>
						<li class="breadcrumb-item"><a href="<?php echo esc_url( get_post_type_archive_link( 'news' ) ); ?>"><?php esc_html_e( 'News', 'goooch' ); ?></a></li>
						<li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>
					</ol>
				</nav>

				<h1 class="news-detail-title text-center mb-3"><?php the_title(); ?></h1>
				<p class="news-detail-meta text-center text-muted mb-0">
					<i class="bi bi-clock me-1"></i>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</p>
			</div>
		</section>

		<section class="news-detail-body">
			<div class="container">
				<div class="row g-5">
					<div class="col-lg-8">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'news-detail-article' ); ?>>
							<?php
							$terms = get_the_terms( get_the_ID(), 'news-category' );
							if ( $terms && ! is_wp_error( $terms ) ) {
								$term = array_shift( $terms );
								printf( '<span class="news-badge mb-3 d-inline-block">%s</span>', esc_html( $term->name ) );
							}
							?>

							<?php if ( has_post_thumbnail() ) : ?>
								<div class="news-detail-thumb mb-4">
									<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded-4 w-100' ) ); ?>
								</div>
							<?php endif; ?>

							<div class="news-detail-content">
								<?php
								the_content();

								wp_link_pages(
									array(
										'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'goooch' ),
										'after'  => '</div>',
									)
								);
								?>
							</div>
						</article>

						<nav class="news-detail-nav row g-3 mt-4" aria-label="<?php esc_attr_e( 'Post navigation', 'goooch' ); ?>">
							<div class="col-md-6">
								<?php $prev_post = get_previous_post(); ?>
								<?php if ( $prev_post ) : ?>
									<div class="news-nav-card h-100">
										<p class="small text-muted mb-1"><?php esc_html_e( 'Previous', 'goooch' ); ?></p>
										<a class="stretched-link" href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>">
											<?php echo esc_html( get_the_title( $prev_post ) ); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
							<div class="col-md-6 text-md-end">
								<?php $next_post = get_next_post(); ?>
								<?php if ( $next_post ) : ?>
									<div class="news-nav-card h-100 text-md-end">
										<p class="small text-muted mb-1"><?php esc_html_e( 'Next', 'goooch' ); ?></p>
										<a class="stretched-link" href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>">
											<?php echo esc_html( get_the_title( $next_post ) ); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</nav>

						<?php
						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
						?>
					</div>

					<aside class="col-lg-4">
						<div class="news-sidebar">
							<h3 class="news-sidebar-title"><?php esc_html_e( 'More from Newsroom', 'goooch' ); ?></h3>
							<?php
							$related = new WP_Query(
								array(
									'post_type'      => 'news',
									'posts_per_page' => 4,
									'post__not_in'   => array( get_the_ID() ),
								)
							);

							if ( $related->have_posts() ) :
								while ( $related->have_posts() ) :
									$related->the_post();
									?>
									<article class="news-mini-card d-flex align-items-center mb-3">
										<div class="news-mini-thumb me-3">
											<?php
											if ( has_post_thumbnail() ) {
												the_post_thumbnail( 'thumbnail', array( 'class' => 'rounded-3' ) );
											} else {
												echo '<div class="news-thumb-placeholder small"></div>';
											}
											?>
										</div>
										<div class="news-mini-body">
											<h4 class="news-mini-title mb-1">
												<a href="<?php the_permalink(); ?>" class="text-decoration-none">
													<?php the_title(); ?>
												</a>
											</h4>
											<p class="small text-muted mb-0">
												<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
											</p>
										</div>
									</article>
								<?php endwhile; ?>
							<?php else : ?>
								<p class="text-muted mb-0"><?php esc_html_e( 'No related news found.', 'goooch' ); ?></p>
							<?php endif; ?>

							<?php wp_reset_postdata(); ?>
						</div>
					</aside>
				</div>
			</div>
		</section>
	</main>
	<?php
}

wp_reset_postdata();
get_footer();
