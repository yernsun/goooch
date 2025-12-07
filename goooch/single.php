<?php
/**
 * The template for displaying all single posts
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
		<div class="row">
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<header class="entry-header mb-4">
							<h1 class="entry-title"><?php the_title(); ?></h1>
							<div class="entry-meta text-muted mb-3">
								<span class="posted-on">
									<?php
									printf(
										/* translators: %s: post date */
										esc_html__( 'Posted on %s', 'goooch' ),
										'<time class="entry-date published updated" datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>'
									);
									?>
								</span>
								<span class="byline ms-3">
									<?php
									printf(
										/* translators: %s: post author */
										esc_html__( 'by %s', 'goooch' ),
										'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
									);
									?>
								</span>
							</div>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<div class="mb-4">
								<?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid rounded' ) ); ?>
							</div>
						<?php endif; ?>

						<div class="entry-content">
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

						<footer class="entry-footer mt-4 pt-4 border-top">
							<div class="mb-3">
								<?php
								$categories = get_the_category();
								if ( ! empty( $categories ) ) {
									echo '<strong>' . esc_html__( 'Categories:', 'goooch' ) . '</strong> ';
									echo wp_kses_post( implode( ', ', array_map( function( $cat ) {
										return '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
									}, $categories ) ) );
								}
								?>
							</div>

							<div class="mb-3">
								<?php
								$tags = get_the_tags();
								if ( ! empty( $tags ) ) {
									echo '<strong>' . esc_html__( 'Tags:', 'goooch' ) . '</strong> ';
									echo wp_kses_post( implode( ', ', array_map( function( $tag ) {
										return '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">' . esc_html( $tag->name ) . '</a>';
									}, $tags ) ) );
								}
								?>
							</div>

							<?php
							if ( get_edit_post_link() ) {
								edit_post_link(
									sprintf(
										wp_kses(
											/* translators: %s: Name of current post. Only visible to screen readers */
											__( 'Edit <span class="screen-reader-text">%s</span>', 'goooch' ),
											array(
												'span' => array(
													'class' => array(),
												),
											)
										),
										get_the_title()
									),
									'<span class="edit-link"><a href="#">',
									'</a></span>'
								);
							}
							?>
						</footer>
					</article>

					<!-- Post Navigation -->
					<nav class="post-navigation mt-4">
						<div class="row">
							<div class="col-md-6">
								<?php
								$prev_post = get_previous_post();
								if ( ! empty( $prev_post ) ) {
									?>
									<div class="card">
										<div class="card-body">
											<p class="card-text small text-muted"><?php esc_html_e( 'Previous Post', 'goooch' ); ?></p>
											<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="card-link"><?php echo esc_html( $prev_post->post_title ); ?></a>
										</div>
									</div>
									<?php
								}
								?>
							</div>
							<div class="col-md-6 text-end">
								<?php
								$next_post = get_next_post();
								if ( ! empty( $next_post ) ) {
									?>
									<div class="card">
										<div class="card-body">
											<p class="card-text small text-muted"><?php esc_html_e( 'Next Post', 'goooch' ); ?></p>
											<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="card-link"><?php echo esc_html( $next_post->post_title ); ?></a>
										</div>
									</div>
									<?php
								}
								?>
							</div>
						</div>
					</nav>

					<?php
					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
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
