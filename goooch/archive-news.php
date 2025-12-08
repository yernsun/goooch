<?php
/**
 * Archive template for News posts
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$featured_post = null;
$grid_posts    = array();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();

		if ( null === $featured_post ) {
			$featured_post = $post;
			continue;
		}

		$grid_posts[] = $post;
	}
}
?>

<main id="main" class="site-main">
	<?php if ( $featured_post ) : ?>
		<section class="news-hero">
			<div class="container">
				<h1 class="news-hero-title text-start">#Newsroom</h1>
				<div class="row g-4 align-items-center bg-light">
					<div class="col-lg-7">
						<div class="news-hero-media">
							<?php
							if ( has_post_thumbnail( $featured_post ) ) {
								echo get_the_post_thumbnail( $featured_post, 'large', array( 'class' => 'img-fluid w-100' ) );
							} else {
								echo '<div class="news-hero-placeholder rounded-4"></div>';
							}
							?>
						</div>
					</div>
					<div class="col-lg-5">
						<div class="news-hero-card">
							<?php
							$terms = get_the_terms( $featured_post, 'news-category' );
							if ( $terms && ! is_wp_error( $terms ) ) {
								$term = array_shift( $terms );
								printf( '<a href="%s" class="btn btn-primary">%s</a>', esc_url( get_term_link( $term ) ), esc_html( $term->name ) );
							}
							?>

							<h2 class="news-hero-heading">
								<a href="<?php echo esc_url( get_permalink( $featured_post ) ); ?>" class="text-decoration-none">
									<?php echo esc_html( get_the_title( $featured_post ) ); ?>
								</a>
							</h2>

							<p class="news-hero-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $featured_post ) ), 28 ) ); ?></p>

							<div class="news-meta small text-muted">
								<i class="bi bi-clock me-1"></i>
								<time datetime="<?php echo esc_attr( get_the_date( 'c', $featured_post ) ); ?>">
									<?php echo esc_html( get_the_date( '', $featured_post ) ); ?>
								</time>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="news-list-section">
		<div class="container">
			<h2 class="h1 news-section-title text-center mb-4"><?php esc_html_e( 'Latest News & Events', 'goooch' ); ?></h2>

			<?php if ( $grid_posts ) : ?>
				<div class="row g-4">
					<?php foreach ( $grid_posts as $grid_post ) : ?>
						<div class="col-md-6 col-lg-4">
							<article class="news-card h-100">
								<div class="news-card-media">
									<?php
									if ( has_post_thumbnail( $grid_post ) ) {
										echo get_the_post_thumbnail( $grid_post, 'medium_large', array( 'class' => 'img-fluid w-100' ) );
									} else {
										echo '<div class="news-thumb-placeholder"></div>';
									}
									?>
								</div>
								<div class="news-card-body">
									<?php
									$terms = get_the_terms( $grid_post, 'news-category' );
									if ( $terms && ! is_wp_error( $terms ) ) {
										$term = array_shift( $terms );
										printf( '<span class="news-badge">%s</span>', esc_html( $term->name ) );
									}
									?>

									<h3 class="news-card-title">
										<a href="<?php echo esc_url( get_permalink( $grid_post ) ); ?>" class="text-decoration-none">
											<?php echo esc_html( get_the_title( $grid_post ) ); ?>
										</a>
									</h3>

									<p class="news-card-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $grid_post ) ), 22 ) ); ?></p>

									<div class="news-meta small text-muted">
										<i class="bi bi-clock me-1"></i>
										<time datetime="<?php echo esc_attr( get_the_date( 'c', $grid_post ) ); ?>">
											<?php echo esc_html( get_the_date( '', $grid_post ) ); ?>
										</time>
									</div>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="alert alert-info" role="alert">
					<?php esc_html_e( 'No news found.', 'goooch' ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $featured_post || $grid_posts ) : ?>
				<nav class="news-pagination" aria-label="<?php esc_attr_e( 'News pagination', 'goooch' ); ?>">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => '<i class="bi bi-chevron-left"></i>',
							'next_text' => '<i class="bi bi-chevron-right"></i>',
							'screen_reader_text' => esc_html__( 'News navigation', 'goooch' ),
						)
					);
					?>
				</nav>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
wp_reset_postdata();
get_footer();
