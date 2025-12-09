<?php

/**
 * Theme Options
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Add theme options page
if ( function_exists( 'acf_add_options_page' ) ) {
    acf_add_options_page( array(
        'page_title' => esc_html__( 'Theme Options', 'goooch' ),
        'menu_title' => esc_html__( 'Theme Options', 'goooch' ),
        'menu_slug'  => 'theme-options',
        'capability' => 'edit_posts',
        'redirect'   => false,
    ) );
}