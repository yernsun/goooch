<?php
/**
 * Goooch Theme Functions
 *
 * @package Goooch
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set up theme defaults and register support for various WordPress features.
 *
 * @return void
 */
function goooch_setup() {
	// Make theme available for translation
	load_theme_textdomain( 'goooch', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 1200, 675, true );

	// Enable support for HTML5 markup
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'script',
			'style',
		)
	);

	// Add support for custom logo
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 40,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Register navigation menus
	register_nav_menus(
		array(
			'primary'   => esc_html__( 'Primary Menu', 'goooch' ),
			'footer'    => esc_html__( 'Footer Menu', 'goooch' ),
			'secondary' => esc_html__( 'Secondary Menu', 'goooch' ),
		)
	);

	// Add support for editor styles
	add_theme_support( 'editor-styles' );
	add_editor_style( 'css/editor-style.css' );

	// Enable wide alignment for blocks
	add_theme_support( 'align-wide' );
}
add_action( 'after_setup_theme', 'goooch_setup' );

/**
 * Register widget areas
 *
 * @return void
 */
function goooch_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Primary Sidebar', 'goooch' ),
			'id'            => 'primary-sidebar',
			'description'   => esc_html__( 'Primary widget area', 'goooch' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Widget Area', 'goooch' ),
			'id'            => 'footer-widget',
			'description'   => esc_html__( 'Footer widget area', 'goooch' ),
			'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'goooch_widgets_init' );

/**
 * Enqueue scripts and styles
 *
 * @return void
 */
function goooch_enqueue_scripts() {
	// Bootstrap 5.3.2 CSS
	wp_enqueue_style(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
		array(),
		'5.3.2'
	);

	// Bootstrap Icons
	wp_enqueue_style(
		'bootstrap-icons',
		'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css',
		array(),
		'1.11.1'
	);

	// Main theme style
	wp_enqueue_style(
		'goooch-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	// Bootstrap JS Bundle (includes Popper)
	wp_enqueue_script(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.2',
		true
	);

	// Main theme script
	wp_enqueue_script(
		'goooch-script',
		get_template_directory_uri() . '/js/main.js',
		array( 'jquery', 'bootstrap' ),
		wp_get_theme()->get( 'Version' ),
		true
	);

	// Comment reply script
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'goooch_enqueue_scripts' );

/**
 * Custom logo display helper
 *
 * @return string
 */
function goooch_get_custom_logo() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );

	if ( ! $custom_logo_id ) {
		return '<span class="navbar-brand">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	}

	return sprintf(
		'<a href="%s" class="navbar-brand">%s</a>',
		esc_url( home_url( '/' ) ),
		wp_get_attachment_image( $custom_logo_id, 'full' )
	);
}

/**
 * Get Bootstrap NavWalker for multi-level dropdown menus
 *
 * @param array $args Menu arguments
 * @return string
 */
class Goooch_Bootstrap_NavWalker extends Walker_Nav_Menu {
	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string $output Passed by reference.
	 * @param int    $depth  Depth of menu.
	 * @param array  $args   Arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul class=\"dropdown-menu\">\n";
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Passed by reference.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu.
	 * @param stdClass $args   Arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'nav-item';

		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'dropdown';
		}

		$class_names = join( ' ', apply_filters( 'nav_menu_submenu_css_class', $classes, $args, $item, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names . '>';

		$atts = array();

		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';

		$atts['class'] = 'nav-link';

		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$atts['class']        .= ' dropdown-toggle';
			$atts['data-bs-toggle'] = 'dropdown';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value       = 'href' === $attr ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'nav_menu_item_title', $item->title, $item, $args, $depth );
		$title = apply_filters( 'nav_menu_link_attributes', $title, $item, $args, $depth );

		$output .= '<a' . $attributes . '>';
		$output .= $title;
		$output .= '</a>';
	}
}

/**
 * Custom excerpt length
 *
 * @param int $length Excerpt length.
 * @return int
 */
function goooch_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'goooch_excerpt_length' );

/**
 * Custom excerpt more
 *
 * @param string $more More text.
 * @return string
 */
function goooch_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'goooch_excerpt_more' );

/**
 * Register Custom Post Types
 *
 * @return void
 */
function goooch_register_post_types() {
	// News Post Type
	register_post_type(
		'news',
		array(
			'label'       => esc_html__( 'News', 'goooch' ),
			'description' => esc_html__( 'News post type', 'goooch' ),
			'public'      => true,
			'has_archive' => true,
			'rewrite'     => array( 'slug' => 'news' ),
			'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
			'menu_icon'   => 'dashicons-newspaper',
		)
	);

	// Support Post Type
	register_post_type(
		'support',
		array(
			'label'       => esc_html__( 'Support', 'goooch' ),
			'description' => esc_html__( 'Support post type', 'goooch' ),
			'public'      => true,
			'has_archive' => true,
			'rewrite'     => array( 'slug' => 'support' ),
			'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
			'menu_icon'   => 'dashicons-sos',
		)
	);

    // Product Post Type
    // register_post_type(
    //     'product',
    //     array(
    //         'label'       => esc_html__( 'Products', 'goooch' ),
    //         'description' => esc_html__( 'Product post type', 'goooch' ),
    //         'public'      => true,
    //         'has_archive' => true,
    //         'rewrite'     => array( 'slug' => '' ),
    //         'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments', 'custom-fields' ),
    //         'menu_icon'   => 'dashicons-cart',
    //     )
    // );

    // Register custom meta field 'desc' for product
    // register_post_meta(
    //     'product',
    //     'desc',
    //     array(
    //         'type'         => 'string',
    //         'description'  => esc_html__( 'Product description', 'goooch' ),
    //         'single'       => true,
    //         'show_in_rest' => true,
    //         'default'      => 'test desc',
    //     )
    // );
}
add_action( 'init', 'goooch_register_post_types' );

// add menu 
add_action( 'init', function() {
    // 注册菜单位置
    register_nav_menus( array(
        // 'primary'   => __( 'Primary Menu', 'goooch' ),
        // 'footer'    => __( 'Footer Menu', 'goooch' ),
        'Footer Company'    => __( 'Footer Menu Company', 'goooch' ),
        'Footer Resources'    => __( 'Footer Menu Resources', 'goooch' ),
        'Footer Support'    => __( 'Footer Menu Support', 'goooch' ),
    ) );
});

/**
 * Register Custom Taxonomies
 *
 * @return void
 */
function goooch_register_taxonomies() {
	// FAQ Taxonomy for Support
	register_taxonomy(
		'faq-category',
		'support',
		array(
			'label'        => esc_html__( 'FAQ Category', 'goooch' ),
			'rewrite'      => array( 'slug' => 'faq' ),
			'hierarchical' => true,
		)
	);

	// User Guard Taxonomy for Support
	register_taxonomy(
		'user-guard',
		'support',
		array(
			'label'        => esc_html__( 'User Guard', 'goooch' ),
			'rewrite'      => array( 'slug' => 'user-guard' ),
			'hierarchical' => true,
		)
	);

	// Category for News
	register_taxonomy(
		'news-category',
		'news',
		array(
			'label'        => esc_html__( 'News Category', 'goooch' ),
			'rewrite'      => array( 'slug' => 'news-category' ),
			'hierarchical' => true,
		)
	);
}
add_action( 'init', 'goooch_register_taxonomies' );

/**
 * Clean up WordPress head
 */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

/**
 * Add custom body classes
 *
 * @param array $classes Body classes.
 * @return array
 */
function goooch_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'front-page';
	}

	if ( is_page_template( 'page-product.php' ) ) {
		$classes[] = 'product-page';
	}

	return $classes;
}
add_filter( 'body_class', 'goooch_body_classes' );
