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
define( 'GOOOCH_THEME_VERSION', '0.0.3' );
require_once __DIR__. '/setup_demo_data.php';
/**
 * Set up theme defaults and register support for various WordPress features.
 * depends woocommerce plugin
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
    add_theme_support( 'woocommerce' );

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
            'Footer Company' => esc_html__( 'Footer Company Menu', 'goooch' ),
			'secondary' => esc_html__( 'Secondary Menu', 'goooch' ),
		)
	);

	// Add support for editor styles
	add_theme_support( 'editor-styles' );
	add_editor_style( 'css/editor-style.css' );

	// Enable wide alignment for blocks
	add_theme_support( 'align-wide' );

	// Enable block-based theme features (WordPress 5.9+)
	add_theme_support( 'wp-block-styles' );

	// Enable responsive embeds (WordPress 5.4+)
	add_theme_support( 'responsive-embeds' );

	// Enable custom block spacing (WordPress 6.1+)
	add_theme_support( 'block-spacing' );

	// Enable link color picker for blocks (WordPress 6.2+)
	add_theme_support( 'experimental-link-color' );

    goooch_setup_demo_data();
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
        // var_dump($item->post_title);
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
    // setup 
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

	// User Guide Taxonomy for Support
	register_taxonomy(
		'user-guide',
		'support',
		array(
			'label'        => esc_html__( 'User Guide', 'goooch' ),
			'rewrite'      => array( 'slug' => 'user-guide' ),
			'hierarchical' => true,
		)
	);

	// Contact Taxonomy for Support
	register_taxonomy(
		'contact',
		'support',
		array(
			'label'        => esc_html__( 'Contact', 'goooch' ),
			'rewrite'      => array( 'slug' => 'contact' ),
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

/**
 * Verify theme.json is loaded
 * WordPress 6.0+ automatically loads theme.json
 * This function ensures proper initialization
 *
 * @return void
 */
function goooch_verify_theme_json() {
	$theme_json_path = get_template_directory() . '/theme.json';
	
	if ( file_exists( $theme_json_path ) ) {
		// theme.json exists and will be automatically loaded by WordPress 6.0+
		// No additional action needed
		return;
	}
}
add_action( 'after_setup_theme', 'goooch_verify_theme_json' );


function goooch_get_supported_languages() {
    return array(
        'en_US' => 'English',
        'de_DE' => 'Deutsch',
        'ru_RU' => 'д.',
        'zh_TW' => '繁體中文（台灣）',
        'ja'    => '日本語',
        'es_ES' => 'Español',
        'fr_FR' => 'Français',
        'id_ID' => 'Bahasa Indonesia',
        'it_IT' => 'Italiano',
        'pt_PT' => 'Português (Portugal)',
        'pt_BR' => 'Português (Brasil)',
        'zh_CN' => '简体中文',
    );
}

/**
 * Generate language selection dropdown, bootstrap styled
 *
 * @return string
 */
function goooch_get_lang_dropdown() {
    $languages = goooch_get_supported_languages();
    $current_locale = determine_locale();

    $dropdown = '<div class="dropdown">';
    $dropdown .= '<span class="dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">';
    $dropdown .= isset( $languages[ $current_locale ] ) ? esc_html( $languages[ $current_locale ] ) : esc_html__( 'Select Language', 'goooch' );
    $dropdown .= '</span>';
    $dropdown .= '<ul class="dropdown-menu" aria-labelledby="languageDropdown">';
    foreach ( $languages as $locale => $language_name ) {
        $active_class = ( $locale === $current_locale ) ? ' active' : '';
        $dropdown .= sprintf(
            '<li><a class="dropdown-item%s" href="%s">%s</a></li>',
            esc_attr( $active_class ),
            esc_url( add_query_arg( 'lang', $locale ) ),
            esc_html( $language_name )
        );
    }
    
    $dropdown .= '</ul>';
    $dropdown .= '</div>';

    return $dropdown;
}

/**
 * 在主题激活时自动下载多语言语言包
 */
add_action( 'after_switch_theme', 'goooch_setup_languages_on_activate' );

function goooch_setup_languages_on_activate() {

    // 避免多次重复执行（可选）
    if ( get_option( 'goooch_languages_initialized' ) ) {
        return;
    }

    // 确保可以使用语言包安装函数
    if ( ! function_exists( 'wp_download_language_pack' ) ) {
        require_once ABSPATH . 'wp-admin/includes/translation-install.php';
    }

    // 需要支持的语言 locale 列表
    $locales = array(
        'en_US', // English
        'de_DE', // Deutsch
        'ru_RU', // Russian（假定“д.”=俄语）
        'zh_TW', // 繁体中文（台湾）
        'ja',    // Japanese
        'es_ES', // Español（西班牙）
        'fr_FR', // French
        'id_ID', // Indonesia
        'it_IT', // Italiano
        'pt_PT', // Português（Portugal）
        'pt_BR', // Português (Brasil)
    );

    foreach ( $locales as $locale ) {
        // 会自动从 WordPress.org 拉取该语言的核心语言包（如果存在）
        wp_download_language_pack( $locale );
    }

    // 标记已初始化
    update_option( 'goooch_languages_initialized', 1 );
}