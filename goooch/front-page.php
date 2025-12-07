<?php
/**
 * The front page template file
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
					<div class="badge bg-primary mb-3 px-3 py-2">
						<i class="bi bi-stars"></i> <?php esc_html_e( 'ChatGPT', 'goooch' ); ?>
					</div>
					<h1 class="display-4 fw-bold mb-4">
						<?php esc_html_e( 'Up-to date AI Tool', 'goooch' ); ?><br>
						<span class="text-gradient"><?php esc_html_e( 'Professional, Advanced', 'goooch' ); ?></span><br>
						<?php esc_html_e( '& Free', 'goooch' ); ?>
					</h1>
					
					<ul class="hero-features list-unstyled mb-4">
						<li class="mb-2">
							<i class="bi bi-check-circle-fill text-white me-2"></i>
							<?php esc_html_e( 'Access to the Android tools you record defines tools with powerful capabilities.', 'goooch' ); ?>
						</li>
						<li class="mb-2">
							<i class="bi bi-check-circle-fill text-white me-2"></i>
							<?php esc_html_e( 'You encrypt the HTML sections than your local AI anywhere whether', 'goooch' ); ?>
						</li>
						<li class="mb-2">
							<i class="bi bi-check-circle-fill text-white me-2"></i>
							<?php esc_html_e( 'cloud AI happen up coding.', 'goooch' ); ?>
						</li>
					</ul>

					<div class="d-flex gap-3 mb-4 flex-wrap">
						<a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn btn-primary btn-lg px-4">
							<?php esc_html_e( 'Try free', 'goooch' ); ?> <i class="bi bi-arrow-right ms-2"></i>
						</a>
					</div>

					<div class="hero-stats d-flex gap-4 align-items-center flex-wrap">
						<div class="d-flex align-items-center">
							<span class="me-2"><?php esc_html_e( 'Available for:', 'goooch' ); ?></span>
						</div>
						<div class="social-icons d-flex gap-2">
							<a href="#" class="social-icon" title="<?php esc_attr_e( 'Apple', 'goooch' ); ?>">
								<i class="bi bi-apple"></i>
							</a>
							<a href="#" class="social-icon" title="<?php esc_attr_e( 'Windows', 'goooch' ); ?>">
								<i class="bi bi-windows"></i>
							</a>
							<a href="#" class="social-icon" title="<?php esc_attr_e( 'Android', 'goooch' ); ?>">
								<i class="bi bi-android2"></i>
							</a>
							<a href="#" class="social-icon" title="<?php esc_attr_e( 'Chrome', 'goooch' ); ?>">
								<i class="bi bi-browser-chrome"></i>
							</a>
							<a href="#" class="social-icon" title="<?php esc_attr_e( 'Edge', 'goooch' ); ?>">
								<i class="bi bi-browser-edge"></i>
							</a>
							<a href="#" class="social-icon" title="<?php esc_attr_e( 'Safari', 'goooch' ); ?>">
								<i class="bi bi-browser-safari"></i>
							</a>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-12 hero-image-wrapper">
					<div class="hero-floating-elements">
						<!-- AI 相关的浮动装饰元素 -->
						<div class="floating-card floating-1">
							<i class="bi bi-robot"></i>
						</div>
						<div class="floating-card floating-2">
							<i class="bi bi-cpu"></i>
						</div>
						<div class="floating-card floating-3">
							<i class="bi bi-gear"></i>
						</div>
						<div class="hero-main-graphic">
							<div class="gradient-circle gradient-circle-1"></div>
							<div class="gradient-circle gradient-circle-2"></div>
							<div class="gradient-circle gradient-circle-3"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Product Cards Section -->
	<section class="products-section my-4">
		<div class="container">
			

			<div id="productsCarousel" class="carousel slide" data-bs-ride="carousel">
				<div class="carousel-inner">
					<?php
					// 获取产品列表
					$products = get_posts(
						array(
							'post_type'      => 'product',
							'numberposts'    => -1,
							'orderby'        => 'date',
							'order'          => 'DESC',
						)
					);

					// 示例产品数据（如果没有产品）
					if ( empty( $products ) ) {
						$sample_products = array(
							array(
								'icon'  => 'bi-phone',
								'color' => '#6BCF7F',
								'title' => __( 'Location Notify', 'goooch' ),
								'desc'  => __( 'Track WhatsApp Last seen Activity, Now With WaLastseen.', 'goooch' ),
							),
							array(
								'icon'  => 'bi-shield-check',
								'color' => '#4CAF50',
								'title' => __( 'RewordD', 'goooch' ),
								'desc'  => __( 'Change GPS location and enjoy joystick on iOS/Android device.', 'goooch' ),
							),
							array(
								'icon'  => 'bi-phone-vibrate',
								'color' => '#00BCD4',
								'title' => __( 'iPhone Unlock For And', 'goooch' ),
								'desc'  => __( 'Recover lost data from Android device and SD Card Hard Drive', 'goooch' ),
							),
							array(
								'icon'  => 'bi-camera',
								'color' => '#2196F3',
								'title' => __( 'Photo Recovery', 'goooch' ),
								'desc'  => __( 'Statistics are clearly shown to your contacts.', 'goooch' ),
							),
							array(
								'icon'  => 'bi-people',
								'color' => '#9C27B0',
								'title' => __( 'TeamViewer', 'goooch' ),
								'desc'  => __( 'Statistics are clearly shown to your contacts.', 'goooch' ),
							),
							array(
								'icon'  => 'bi-shield',
								'color' => '#673AB7',
								'title' => __( 'Protective Guard', 'goooch' ),
								'desc'  => __( 'Statistics are clearly shown to your contacts.', 'goooch' ),
							),
						);

						// 每页显示3个产品
						$chunks = array_chunk( $sample_products, 3 );
						$active = true;

						foreach ( $chunks as $chunk ) {
							?>
							<div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
								<div class="row g-4">
									<?php foreach ( $chunk as $product ) : ?>
										<div class="col-lg-4 col-md-6">
											<div class="product-card-new">
												<div class="product-icon" style="background-color: <?php echo esc_attr( $product['color'] ); ?>;">
													<i class="<?php echo esc_attr( $product['icon'] ); ?>"></i>
												</div>
												<h5 class="product-title"><?php echo esc_html( $product['title'] ); ?></h5>
												<p class="product-description"><?php echo esc_html( $product['desc'] ); ?></p>
												<a href="#" class="product-link">
													<?php esc_html_e( 'Learn More', 'goooch' ); ?> <i class="bi bi-arrow-right"></i>
												</a>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
							<?php
							$active = false;
						}
					} else {
						// 使用实际产品数据
						$chunks = array_chunk( $products, 3 );
						$active = true;

						foreach ( $chunks as $chunk ) {
							?>
							<div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
								<div class="row g-4">
									<?php foreach ( $chunk as $product ) : ?>
										<div class="col-lg-4 col-md-6">
                                            <div class="card">
                                                <div class="card-body product-card-new">
                                                    <?php if ( has_post_thumbnail( $product->ID ) ) : ?>
                                                        <div class="product-icon">
                                                            <?php echo get_the_post_thumbnail( $product->ID, 'thumbnail' ); ?>
                                                        </div>
                                                    <?php else : ?>
                                                        <div class="product-icon">
                                                            <i class="bi bi-box"></i>
                                                            <b> <?php echo esc_html( $product->post_title ); ?> </b>
                                                        </div>
                                                    <?php endif; ?>
                                                    <p class="product-description"><?php echo esc_html( wp_trim_words( $product->post_excerpt, 15 ) ); ?></p>
                                                    <a href="<?php echo esc_url( get_permalink( $product->ID ) ); ?>" class="product-link">
                                                        <?php esc_html_e( 'Learn More', 'goooch' ); ?> <i class="bi bi-arrow-right"></i>
                                                    </a>
                                                </div>
                                                  <img class="card-img-bottom" src="" alt="Card image cap">
                                            </div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
							<?php
							$active = false;
						}
					}
					?>
				</div>
			</div>

			<!-- View All Products Link -->
			<!-- <div class="text-center mt-5">
				<a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="view-all-link">
					<?php esc_html_e( 'View All Products >>', 'goooch' ); ?>
				</a>
			</div> -->
		
            <div class="row my-4">
				<div class="col-12">
                    <div class="carousel-indicators">
                        <?php for ( $i = 0; $i < ceil( count( $products ) / 3 ); $i++ ) : ?>
                            <button type="button" data-bs-target="#productsCarousel" data-bs-slide-to="<?php echo esc_attr( $i ); ?>" class="<?php echo $i === 0 ? 'active' : ''; ?>" aria-current="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-label="<?php printf( esc_html__( 'Slide %d', 'goooch' ), $i + 1 ); ?>">
                                <?php echo esc_html( $i + 1 ); ?>/<?php echo esc_html( ceil( count( $products ) / 3 ) ); ?>
                            </button>
                        <?php endfor; ?>
                    </div>
					<!-- <div class="d-flex justify-content-between align-items-center">
					
						<div class="carousel-nav-custom">
							<button class="btn-nav-prev" type="button" data-bs-target="#productsCarousel" data-bs-slide="prev">
								<i class="bi bi-chevron-left"></i>
							</button>
							<span class="nav-divider">1/7</span>
							<button class="btn-nav-next" type="button" data-bs-target="#productsCarousel" data-bs-slide="next">
								<i class="bi bi-chevron-right"></i>
							</button>
						</div>
					</div> -->
				</div>
			</div>
        </div>
	</section>

	<!-- Bring Solutions Section -->
	<section class="solutions-section">
		<div class="container text-center">
			<h2 class="section-title mb-5"><?php esc_html_e( 'Bring the Best Solutions To Save You from Trouble', 'goooch' ); ?></h2>
			
			<div class="solutions-image-wrapper mb-5">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/business-meeting.jpg' ); ?>" 
					 alt="<?php esc_attr_e( 'Business Meeting', 'goooch' ); ?>" 
					 class="img-fluid rounded-3 shadow-lg"
					 onerror="this.style.display='none'">
			</div>

			<div class="row g-5 stats-row">
				<div class="col-lg-4 col-md-4">
					<div class="stat-box">
						<h3 class="stat-number">17+</h3>
						<p class="stat-label"><?php esc_html_e( 'EXPERIENCE', 'goooch' ); ?></p>
					</div>
				</div>
				<div class="col-lg-4 col-md-4">
					<div class="stat-box">
						<h3 class="stat-number">150M+</h3>
						<p class="stat-label"><?php esc_html_e( 'SOFTWARE DOWNLOADS', 'goooch' ); ?></p>
					</div>
				</div>
				<div class="col-lg-4 col-md-4">
					<div class="stat-box">
						<h3 class="stat-number">50M+</h3>
						<p class="stat-label"><?php esc_html_e( 'ACTIVE USERS', 'goooch' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Testimonials Section -->
	<section class="testimonials-section">
		<div class="container">
			<div class="row align-items-center mb-4">
				<div class="col">
					<div class="testimonial-nav">
						<button class="btn-testimonial-nav" type="button">
							<i class="bi bi-chevron-left"></i>
						</button>
						<button class="btn-testimonial-nav ms-2" type="button">
							<i class="bi bi-chevron-right"></i>
						</button>
					</div>
				</div>
			</div>

			<div class="row g-4">
				<div class="col-lg-4 col-md-6">
					<div class="testimonial-card-new">
						<div class="d-flex align-items-center mb-3">
							<div class="testimonial-avatar-new">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/avatar-1.jpg' ); ?>" 
									 alt="Jessica"
									 onerror="this.parentElement.innerHTML='<span>J</span>'">
							</div>
							<div class="ms-3">
								<h6 class="mb-0"><?php esc_html_e( 'Jessica', 'goooch' ); ?></h6>
								<div class="star-rating-new">
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
								</div>
							</div>
						</div>
						<p class="testimonial-text-new">
							<?php esc_html_e( 'Fantastic app! My 5-year-old tablet time is now under control. Filtering limits was easy. No more fights over subscriptions.', 'goooch' ); ?>
						</p>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="testimonial-card-new">
						<div class="d-flex align-items-center mb-3">
							<div class="testimonial-avatar-new">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/avatar-2.jpg' ); ?>" 
									 alt="Lilian"
									 onerror="this.parentElement.innerHTML='<span>L</span>'">
							</div>
							<div class="ms-3">
								<h6 class="mb-0"><?php esc_html_e( 'Lilian', 'goooch' ); ?></h6>
								<div class="star-rating-new">
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
								</div>
							</div>
						</div>
						<p class="testimonial-text-new">
							<?php esc_html_e( 'Fantastic app! My 5-year-old tablet time is now under control. Filtering limits was easy. No more fights over subscriptions.', 'goooch' ); ?>
						</p>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="testimonial-card-new">
						<div class="d-flex align-items-center mb-3">
							<div class="testimonial-avatar-new">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/avatar-3.jpg' ); ?>" 
									 alt="Cooper"
									 onerror="this.parentElement.innerHTML='<span>C</span>'">
							</div>
							<div class="ms-3">
								<h6 class="mb-0"><?php esc_html_e( 'Cooper', 'goooch' ); ?></h6>
								<div class="star-rating-new">
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
									<i class="bi bi-star-fill"></i>
								</div>
							</div>
						</div>
						<p class="testimonial-text-new">
							<?php esc_html_e( 'Fantastic app! My 5-year-old tablet time is now under control. Filtering limits was easy. No more fights over subscriptions.', 'goooch' ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- FAQ Section -->
	<section class="faq-section-new">
		<div class="container">
			<h2 class="section-title text-center mb-5"><?php esc_html_e( 'Product FAQS', 'goooch' ); ?></h2>

			<div class="row">
				<div class="col-lg-4 mb-4">
					<div class="faq-illustration">
						<div class="faq-icon-wrapper">
							<i class="bi bi-question-circle"></i>
							<span class="faq-badge">FAQ</span>
						</div>
					</div>
				</div>

				<div class="col-lg-8">
					<div class="accordion accordion-flush" id="faqAccordion">
						<div class="accordion-item">
							<h2 class="accordion-header">
								<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
									<i class="bi bi-plus-circle me-2"></i>
									<?php esc_html_e( 'PDFelement', 'goooch' ); ?>
								</button>
							</h2>
							<div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
								<div class="accordion-body">
									<ul class="faq-list">
										<li><?php esc_html_e( 'If you cannot PDF Instantly available in 2024', 'goooch' ); ?></li>
										<li><?php esc_html_e( 'Choose PDF Easy to do PDF', 'goooch' ); ?></li>
										<li><?php esc_html_e( 'The Limitless Malaysia to do PDF', 'goooch' ); ?></li>
										<li><?php esc_html_e( 'How to Recover PDF Front a PDF to Increasing in time', 'goooch' ); ?></li>
										<li><?php esc_html_e( 'You & to Try Now to Reduce PDF Devices', 'goooch' ); ?></li>
									</ul>
								</div>
							</div>
						</div>

						<div class="accordion-item">
							<h2 class="accordion-header">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
									<i class="bi bi-plus-circle me-2"></i>
									<?php esc_html_e( 'WeSeen', 'goooch' ); ?>
								</button>
							</h2>
							<div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
								<div class="accordion-body">
									<p><?php esc_html_e( 'WeSeen FAQ content here...', 'goooch' ); ?></p>
								</div>
							</div>
						</div>

						<div class="accordion-item">
							<h2 class="accordion-header">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
									<i class="bi bi-plus-circle me-2"></i>
									<?php esc_html_e( 'VirtualGPS', 'goooch' ); ?>
								</button>
							</h2>
							<div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
								<div class="accordion-body">
									<p><?php esc_html_e( 'VirtualGPS FAQ content here...', 'goooch' ); ?></p>
								</div>
							</div>
						</div>

						<div class="accordion-item">
							<h2 class="accordion-header">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
									<i class="bi bi-plus-circle me-2"></i>
									<?php esc_html_e( 'Recover Everything: Photo&Data', 'goooch' ); ?>
								</button>
							</h2>
							<div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
								<div class="accordion-body">
									<p><?php esc_html_e( 'Recovery FAQ content here...', 'goooch' ); ?></p>
								</div>
							</div>
						</div>
					</div>

					<div class="text-center mt-4">
						<a href="<?php echo esc_url( home_url( '/faq' ) ); ?>" class="btn btn-outline-primary">
							<?php esc_html_e( 'Learn More', 'goooch' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA Section -->
	<section class="cta-section-new">
		<div class="container text-center">
			<h2 class="cta-title-new mb-4"><?php esc_html_e( 'All in One & One for All', 'goooch' ); ?></h2>
			<p class="cta-subtitle mb-5">
				<?php esc_html_e( 'Unlock all of your phone management problems using a one-time solution.', 'goooch' ); ?>
			</p>
			<a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn btn-cta">
				<?php esc_html_e( 'Product Center', 'goooch' ); ?> <i class="bi bi-arrow-up-right ms-2"></i>
			</a>
		</div>
	</section>

<?php
get_footer();
