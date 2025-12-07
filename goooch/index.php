<?php
/**
 * The main template file
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<!-- Hero Section -->
	<section class="hero-section">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 col-md-12 hero-content">
					<h1><?php esc_html_e( 'Up-to date AI Tool Professional, Advanced & Free', 'goooch' ); ?></h1>
					<p><?php esc_html_e( 'You encrypt the Android files you record (or use a user to use online). We can increase the Android files you work. Just look for all the tools to use include lot to use online.', 'goooch' ); ?></p>
					
					<ul class="hero-features">
						<li><?php esc_html_e( 'Professional & Advanced features', 'goooch' ); ?></li>
						<li><?php esc_html_e( 'Secure cloud storage', 'goooch' ); ?></li>
						<li><?php esc_html_e( '24/7 customer support', 'goooch' ); ?></li>
					</ul>

					<div class="d-flex gap-2 flex-wrap">
						<a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn btn-primary btn-lg"><?php esc_html_e( 'Try free', 'goooch' ); ?></a>
						<a href="#" class="btn btn-outline-light btn-lg"><?php esc_html_e( 'Learn More', 'goooch' ); ?></a>
					</div>
				</div>

				<div class="col-lg-6 col-md-12 hero-image d-none d-lg-block">
					<svg viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" style="max-width: 100%; height: auto;">
						<circle cx="200" cy="200" r="150" fill="#ffffff" opacity="0.1"/>
						<circle cx="200" cy="200" r="120" fill="#ffffff" opacity="0.2"/>
						<circle cx="150" cy="150" r="40" fill="#ffffff" opacity="0.3"/>
						<circle cx="250" cy="180" r="50" fill="#ffffff" opacity="0.25"/>
						<circle cx="200" cy="280" r="35" fill="#ffffff" opacity="0.2"/>
					</svg>
				</div>
			</div>
		</div>
	</section>

	<!-- Products Carousel Section -->
	<section class="products-section">
		<div class="container">
			<h2 class="section-title"><?php esc_html_e( 'Our Products', 'goooch' ); ?></h2>

			<div class="position-relative">
				<div class="carousel" id="productsCarousel">
					<div class="carousel-inner">
						<?php
						$products = get_posts(
							array(
								'post_type'      => 'product',
								'numberposts'    => 6,
								'orderby'        => 'date',
								'order'          => 'DESC',
								'suppress_filters' => false,
							)
						);

						if ( ! empty( $products ) ) {
							$active = true;
							foreach ( $products as $index => $product ) {
								$thumbnail = get_the_post_thumbnail_url( $product->ID, 'medium' );
								?>
								<div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
									<div class="row g-4">
										<?php
										// Display 3 products per slide
										for ( $i = 0; $i < 3 && isset( $products[ $index + $i ] ); $i++ ) {
											$current_product = $products[ $index + $i ];
											$current_thumbnail = get_the_post_thumbnail_url( $current_product->ID, 'medium' );
											?>
											<div class="col-lg-4 col-md-6">
												<div class="product-card">
													<div class="product-card-header">
														<?php if ( $current_thumbnail ) : ?>
															<img src="<?php echo esc_url( $current_thumbnail ); ?>" alt="<?php echo esc_attr( $current_product->post_title ); ?>">
														<?php else : ?>
															<i class="bi bi-box-seam" style="font-size: 3rem; color: #ccc;"></i>
														<?php endif; ?>
													</div>
													<div class="product-card-body">
														<h5 class="product-card-title"><?php echo esc_html( $current_product->post_title ); ?></h5>
														<p class="product-card-text"><?php echo esc_html( wp_trim_words( $current_product->post_excerpt, 15 ) ); ?></p>
														<a href="<?php echo esc_url( get_permalink( $current_product->ID ) ); ?>" class="product-card-link"><?php esc_html_e( 'Learn More →', 'goooch' ); ?></a>
													</div>
												</div>
											</div>
											<?php
										}
										$active = false;
										?>
									</div>
								</div>
								<?php
								$index += 2; // Skip next 2 products as they're already shown
							}
						} else {
							// Display placeholder if no products
							?>
							<div class="carousel-item active">
								<div class="row g-4">
									<div class="col-lg-4 col-md-6">
										<div class="product-card">
											<div class="product-card-header">
												<i class="bi bi-box-seam" style="font-size: 3rem; color: #ccc;"></i>
											</div>
											<div class="product-card-body">
												<h5 class="product-card-title"><?php esc_html_e( 'Product Name', 'goooch' ); ?></h5>
												<p class="product-card-text"><?php esc_html_e( 'Product description will appear here', 'goooch' ); ?></p>
												<a href="#" class="product-card-link"><?php esc_html_e( 'Learn More →', 'goooch' ); ?></a>
											</div>
										</div>
									</div>
									<div class="col-lg-4 col-md-6">
										<div class="product-card">
											<div class="product-card-header">
												<i class="bi bi-box-seam" style="font-size: 3rem; color: #ccc;"></i>
											</div>
											<div class="product-card-body">
												<h5 class="product-card-title"><?php esc_html_e( 'Product Name', 'goooch' ); ?></h5>
												<p class="product-card-text"><?php esc_html_e( 'Product description will appear here', 'goooch' ); ?></p>
												<a href="#" class="product-card-link"><?php esc_html_e( 'Learn More →', 'goooch' ); ?></a>
											</div>
										</div>
									</div>
									<div class="col-lg-4 col-md-6">
										<div class="product-card">
											<div class="product-card-header">
												<i class="bi bi-box-seam" style="font-size: 3rem; color: #ccc;"></i>
											</div>
											<div class="product-card-body">
												<h5 class="product-card-title"><?php esc_html_e( 'Product Name', 'goooch' ); ?></h5>
												<p class="product-card-text"><?php esc_html_e( 'Product description will appear here', 'goooch' ); ?></p>
												<a href="#" class="product-card-link"><?php esc_html_e( 'Learn More →', 'goooch' ); ?></a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<?php
						}
						?>
					</div>

					<!-- Carousel Controls -->
					<button class="carousel-control-prev" type="button" data-bs-target="#productsCarousel" data-bs-slide="prev" aria-label="<?php esc_attr_e( 'Previous', 'goooch' ); ?>">
						<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					</button>
					<button class="carousel-control-next" type="button" data-bs-target="#productsCarousel" data-bs-slide="next" aria-label="<?php esc_attr_e( 'Next', 'goooch' ); ?>">
						<span class="carousel-control-next-icon" aria-hidden="true"></span>
					</button>
				</div>

				<!-- Carousel Indicators -->
				<div class="carousel-indicators mt-5 d-flex justify-content-center gap-2">
					<button type="button" data-bs-target="#productsCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
					<button type="button" data-bs-target="#productsCarousel" data-bs-slide-to="1"></button>
					<button type="button" data-bs-target="#productsCarousel" data-bs-slide-to="2"></button>
				</div>
			</div>
		</div>
	</section>

	<!-- Features Section -->
	<section class="features-section">
		<div class="container">
			<h2 class="section-title"><?php esc_html_e( 'Why Choose Us', 'goooch' ); ?></h2>

			<div class="feature-grid">
				<div class="feature-card">
					<div class="feature-icon">
						<i class="bi bi-shield-lock"></i>
					</div>
					<h3 class="feature-title"><?php esc_html_e( 'Security First', 'goooch' ); ?></h3>
					<p class="feature-text"><?php esc_html_e( 'Your data is encrypted and secured with enterprise-grade security protocols.', 'goooch' ); ?></p>
				</div>

				<div class="feature-card">
					<div class="feature-icon">
						<i class="bi bi-lightning-charge"></i>
					</div>
					<h3 class="feature-title"><?php esc_html_e( 'Lightning Fast', 'goooch' ); ?></h3>
					<p class="feature-text"><?php esc_html_e( 'Optimized performance ensures quick processing and instant results every time.', 'goooch' ); ?></p>
				</div>

				<div class="feature-card">
					<div class="feature-icon">
						<i class="bi bi-headset"></i>
					</div>
					<h3 class="feature-title"><?php esc_html_e( '24/7 Support', 'goooch' ); ?></h3>
					<p class="feature-text"><?php esc_html_e( 'Our dedicated support team is always ready to help you with any questions.', 'goooch' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- Stats Section -->
	<section class="stats-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="stat-item">
						<div class="stat-number">17+</div>
						<div class="stat-label"><?php esc_html_e( 'Experience', 'goooch' ); ?></div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="stat-item">
						<div class="stat-number">150M+</div>
						<div class="stat-label"><?php esc_html_e( 'Software Downloads', 'goooch' ); ?></div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="stat-item">
						<div class="stat-number">50M+</div>
						<div class="stat-label"><?php esc_html_e( 'Active Users', 'goooch' ); ?></div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Testimonials Section -->
	<section class="testimonials-section">
		<div class="container">
			<h2 class="section-title"><?php esc_html_e( 'What Our Users Say', 'goooch' ); ?></h2>

			<div class="row g-4">
				<div class="col-lg-4 col-md-6">
					<div class="testimonial-card">
						<div class="testimonial-avatar">JC</div>
						<div class="star-rating">★★★★★</div>
						<p class="testimonial-author"><?php esc_html_e( 'Jessica', 'goooch' ); ?></p>
						<p class="testimonial-title"><?php esc_html_e( '5-year veteran', 'goooch' ); ?></p>
						<p class="testimonial-text"><?php esc_html_e( 'Fantastic app! My 5-year-old tablet time is now under control. Filtering limits was easy. No more fights over subscriptions.', 'goooch' ); ?></p>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="testimonial-card">
						<div class="testimonial-avatar">LI</div>
						<div class="star-rating">★★★★★</div>
						<p class="testimonial-author"><?php esc_html_e( 'Lilian', 'goooch' ); ?></p>
						<p class="testimonial-title"><?php esc_html_e( '5-year veteran', 'goooch' ); ?></p>
						<p class="testimonial-text"><?php esc_html_e( 'Fantastic app! My 5-year-old tablet time is now under control. Filtering limits was easy. No more fights over subscriptions.', 'goooch' ); ?></p>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="testimonial-card">
						<div class="testimonial-avatar">CO</div>
						<div class="star-rating">★★★★★</div>
						<p class="testimonial-author"><?php esc_html_e( 'Cooper', 'goooch' ); ?></p>
						<p class="testimonial-title"><?php esc_html_e( '5-year veteran', 'goooch' ); ?></p>
						<p class="testimonial-text"><?php esc_html_e( 'Fantastic app! My 5-year-old tablet time is now under control. Filtering limits was easy. No more fights over subscriptions.', 'goooch' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- FAQ Section -->
	<section class="faq-section">
		<div class="container">
			<h2 class="section-title"><?php esc_html_e( 'Product FAQs', 'goooch' ); ?></h2>

			<div class="faq-container">
				<div class="accordion" id="faqAccordion">
					<div class="accordion-item">
						<h2 class="accordion-header">
							<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">
								<?php esc_html_e( 'PDFelement', 'goooch' ); ?>
							</button>
						</h2>
						<div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
							<div class="accordion-body">
								<ul>
									<li><?php esc_html_e( 'Best software PDF Edition in 2024', 'goooch' ); ?></li>
									<li><?php esc_html_e( 'Tip 1: 7 Days to Here to do PDF', 'goooch' ); ?></li>
									<li><?php esc_html_e( 'Tip 2: 6 Ways to Here to do PDF', 'goooch' ); ?></li>
									<li><?php esc_html_e( 'How to Recover from a PDF to Increasing in times', 'goooch' ); ?></li>
									<li><?php esc_html_e( 'Top 5 to Try How to Reduce PDF Devices', 'goooch' ); ?></li>
								</ul>
							</div>
						</div>
					</div>

					<div class="accordion-item">
						<h2 class="accordion-header">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">
								<?php esc_html_e( 'WeiSeen', 'goooch' ); ?>
							</button>
						</h2>
						<div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
							<div class="accordion-body">
								<p><?php esc_html_e( 'WeiSeen provides comprehensive solutions for device management and monitoring.', 'goooch' ); ?></p>
							</div>
						</div>
					</div>

					<div class="accordion-item">
						<h2 class="accordion-header">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">
								<?php esc_html_e( 'Virtual GPS', 'goooch' ); ?>
							</button>
						</h2>
						<div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
							<div class="accordion-body">
								<p><?php esc_html_e( 'Virtual GPS allows you to simulate location and test location-based applications.', 'goooch' ); ?></p>
							</div>
						</div>
					</div>

					<div class="accordion-item">
						<h2 class="accordion-header">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFour" aria-expanded="false" aria-controls="faqFour">
								<?php esc_html_e( 'Recover Everything: Photos&Data', 'goooch' ); ?>
							</button>
						</h2>
						<div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
							<div class="accordion-body">
								<p><?php esc_html_e( 'Recover your deleted files and data from your devices with ease.', 'goooch' ); ?></p>
							</div>
						</div>
					</div>
				</div>

				<div class="text-center mt-4">
					<a href="<?php echo esc_url( home_url( '/faq' ) ); ?>" class="btn btn-outline-primary"><?php esc_html_e( 'Learn More', 'goooch' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA Section -->
	<section class="cta-section">
		<div class="container text-center">
			<h2 class="cta-title"><?php esc_html_e( 'All in One & One for All', 'goooch' ); ?></h2>
			<p class="cta-text"><?php esc_html_e( 'Unlock all of your creative management with a one-time solution.', 'goooch' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn btn-light btn-lg"><?php esc_html_e( 'Product Center', 'goooch' ); ?></a>
		</div>
	</section>

<?php
get_footer();
