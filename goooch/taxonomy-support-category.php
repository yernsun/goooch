<?php
/**
 * The template for displaying User Guide taxonomy pages
 *
 * @package Goooch
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Get current taxonomy and term
$term = get_queried_object();
$current_taxonomy = $term ? $term->taxonomy : '';
$current_term_id = $term ? $term->term_id : 0;

// Define taxonomies
$taxonomies = array(
	'faq-category' => array(
		'label' => __( 'FAQs', 'goooch' ),
		'icon'  => 'bi-question-circle',
	),
	'user-guide'   => array(
		'label' => __( 'User Guide', 'goooch' ),
		'icon'  => 'bi-book',
	),
	'contact'      => array(
		'label' => __( 'Contact Us', 'goooch' ),
		'icon'  => 'bi-chat-left-text',
	),
);

// Get current posts
$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
$args  = array(
	'post_type'      => 'support',
	'posts_per_page' => -1,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => 'DESC',
);

if ( $current_term_id ) {
	$args['tax_query'] = array(
		array(
			'taxonomy' => $current_taxonomy,
			'field'    => 'term_id',
			'terms'    => $current_term_id,
		),
	);
}
$query = new WP_Query( $args );
?>

	<!-- Hero Section -->
	<section class="support-hero-section">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-8">
					<h1 class="support-hero-title">
						<?php esc_html_e( 'Frequently Asked Questions', 'goooch' ); ?>
					</h1>
				</div>
				<div class="col-lg-4 text-end">
					<div class="support-hero-icon">
						<i class="bi bi-question-circle"></i>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Breadcrumb -->
	<section class="support-breadcrumb-section">
		<div class="container">
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0">
					<li class="breadcrumb-item">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php esc_html_e( 'Home', 'goooch' ); ?>
						</a>
					</li>
					<li class="breadcrumb-item">
						<a href="<?php echo esc_url( get_post_type_archive_link( 'support' ) ); ?>">
							<?php esc_html_e( 'Support', 'goooch' ); ?>
						</a>
					</li>
					<?php if ( $term ) : ?>
						<li class="breadcrumb-item active" aria-current="page">
							<?php echo esc_html( $term->name ); ?>
						</li>
					<?php endif; ?>
				</ol>
			</nav>
		</div>
	</section>

	<!-- Main Content -->
	<section class="support-content-section">
		<div class="container">
			<div class="row g-4">
				<!-- Left Sidebar - Taxonomies Accordion -->
				<div class="col-lg-3 col-md-12">
					<div class="support-sidebar">
						<?php echo goooch_walk_support_categories(); ?>
					</div>
				</div>

				<!-- Right Content Area -->
				<div class="col-lg-9 col-md-12">
					<div class="support-content-area-2">
						<?php if ( $query->have_posts() ) : ?>

							<!-- FAQ Accordion -->
							<div class="support-accordion-wrapper">
								<div class="accordion accordion-flush" id="supportAccordion">
									<?php
									$post_index = 0;
									while ( $query->have_posts() ) :
										$query->the_post();
										$post_index++;
										?>
										<div class="accordion-item support-accordion-item p-4 rounded border">
											<h2 class="accordion-header">
												<button class="accordion-button <?php echo $post_index > 1 ? 'collapsed' : ''; ?>" 
														type="button" 
														data-bs-toggle="collapse" 
														data-bs-target="#support-item-<?php echo esc_attr( get_the_ID() ); ?>" 
														aria-expanded="<?php echo $post_index === 1 ? 'true' : 'false'; ?>">
													<i class="bi bi-plus-circle me-2"></i>
													<?php the_title(); ?>
												</button>
											</h2>
											<div id="support-item-<?php echo esc_attr( get_the_ID() ); ?>" 
												 class="accordion-collapse collapse <?php echo $post_index === 1 ? 'show' : ''; ?>" 
												 data-bs-parent="#supportAccordion">
												<div class="accordion-body support-accordion-body">
													<?php
													if ( has_excerpt() ) {
														echo wp_kses_post( get_the_excerpt() );
													}
													echo wp_kses_post( get_the_content() );
													?>
												</div>
											</div>
										</div>
									<?php endwhile; ?>
								</div>
							</div>

							<!-- Pagination -->
							<?php
							$pagination = paginate_links(
								array(
									'total'   => $query->max_num_pages,
									'current' => $paged,
									'format'  => '?paged=%#%',
									'echo'    => false,
								)
							);

							if ( $pagination ) :
								?>
								<nav aria-label="pagination" class="support-pagination">
									<?php echo wp_kses_post( $pagination ); ?>
								</nav>
							<?php endif; ?>
						<?php else : ?>
							<!-- No posts found -->
							<div class="support-no-posts">
								<div class="no-posts-icon">
									<i class="bi bi-inbox"></i>
								</div>
								<h3><?php esc_html_e( 'No posts found', 'goooch' ); ?></h3>
								<p><?php esc_html_e( 'Sorry, there are no support articles for this category.', 'goooch' ); ?></p>
								<a href="<?php echo esc_url( get_post_type_archive_link( 'support' ) ); ?>" class="btn btn-primary mt-3">
									<?php esc_html_e( 'Back to Support', 'goooch' ); ?>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php
wp_reset_postdata();
get_footer();

