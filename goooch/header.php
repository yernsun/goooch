<?php
/**
 * The header for our theme
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
<header>
    <nav  class="navbar navbar-expand-lg navbar-light sticky-top">
		<div class="container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand">
                <img src="https://goooch-us.oss-us-west-1.aliyuncs.com/upload/avatar/NOcg5j784IsZdmjGPTP7Qi9124JBnLbHyVOsqxXl.png" alt=" Logo">
            </a>
			<!-- <?php
			// Custom logo or site name
			if ( function_exists( 'goooch_get_custom_logo' ) ) {
				echo goooch_get_custom_logo();
			} else {
				printf(
					'<a href="%s" class="navbar-brand">%s</a>',
					esc_url( home_url( '/' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
			}
			?> -->

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
				aria-controls="navbarNav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'goooch' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>

            

			<div class="collapse navbar-collapse flex-grow-1 text-right" id="navbarNav">
                <ul class="navbar-nav ms-auto flex-nowrap">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php esc_html_e( 'Products', 'goooch' ); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Action</a></li>
                        <li><a class="dropdown-item" href="#">Another action</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                    </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo get_post_type_archive_link( 'news' ); ?>"><?php esc_html_e( 'News', 'goooch' ); ?></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="<?php echo get_post_type_archive_link( 'support' ); ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php esc_html_e( 'Support', 'goooch' ); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="<?php echo esc_url( home_url( '/support/faq' ) ); ?>">
                                    <i class="bi bi-patch-question"></i>
                                    <?php esc_html_e( 'FAQ', 'goooch' ); ?>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo esc_url( home_url( '/support/contact' ) ); ?>">
                                <i class="bi bi-telephone"></i>    
                                <?php esc_html_e( 'Contact Us', 'goooch' ); ?></a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo esc_url( home_url( '/support/user-guide' ) ); ?>">
                                <i class="bi bi-book"></i>    
                                <?php esc_html_e( 'User Guide', 'goooch' ); ?></a>
                            </li>
                        </ul>
                    </li>
                    <?php
                        echo goooch_get_lang_dropdown_pl();
                        ?>
                    <li class="nav-item">
                        <a href="<?php echo esc_url( home_url( '/search' ) ); ?>" class="nav-link">
                            <i class="bi bi-search"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                     <a href="<?php echo esc_url( home_url( '/cart' ) ); ?>" class="btn btn-outline-primary btn-sm me-3">
                        <i class="bi bi-cart4"></i>
                        <span class="badge bg-danger ms-1"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                    </a>
                    </li>
                    <li class="nav-item">
                    <a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="btn btn-outline-primary btn-sm me-3">
                        <i class="bi bi-person"></i>
                    </a>
                    </li>
                   

                </ul>
                
			</div>
		</div>
    </nav>
</header>
