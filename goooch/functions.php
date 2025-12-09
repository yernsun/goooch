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
if ( ! function_exists('pll_current_language') ) {
    define('GOOOCH_POLYLANG_ENABLED', false);
} else {
    define('GOOOCH_POLYLANG_ENABLED', true);
}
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
			// 'has_archive' => true,
			'rewrite'     => array( 'slug' => 'support-item' ),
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

    // Support Taxonomies
    register_taxonomy(
        'support-category',
        'support',
        array(
            'label'        => esc_html__( 'Support Category', 'goooch' ),
            'rewrite'      => array(
                'slug' => 'support',
                'with_front' => false,
                'hierarchical' => true,
            ),
            'hierarchical' => true,
            'show_ui'      => true,
            'public'            => true,
            'publicly_queryable'=> true,
            'show_in_nav_menus' => true,
            'show_admin_column' => true,
        )
    );

	// // FAQ Taxonomy for Support, allow to access the list page
	// register_taxonomy(
	// 	'faq-category',
	// 	'support',
	// 	array(
	// 		'label'        => esc_html__( 'FAQ Category', 'goooch' ),
	// 		'rewrite'      => array( 'slug' => 'faq' ),
	// 		'hierarchical' => true,
    //         'show_ui'      => true,
	// 	)
	// );

	// // User Guide Taxonomy for Support
	// register_taxonomy(
	// 	'user-guide',
	// 	'support',
	// 	array(
	// 		'label'        => esc_html__( 'User Guide', 'goooch' ),
	// 		'rewrite'      => array(
    //             'slug' => 'user-guide',
    //             'with_front' => false,
    //             'hierarchical' => true
    //         ),
	// 		'hierarchical' => true,
    //         'public'            => true,
    //         'publicly_queryable'=> true,
    //         'show_in_nav_menus' => true,
    //         'show_ui'           => true,
    //         'show_admin_column' => true,
	// 	)
	// );

	// // Contact Taxonomy for Support
	// register_taxonomy(
	// 	'contact',
	// 	'support',
	// 	array(
	// 		'label'        => esc_html__( 'Contact', 'goooch' ),
	// 		'rewrite'      => array( 'slug' => 'contact' ),
	// 		'hierarchical' => true,
    //         'public'            => true,
    //         'publicly_queryable'=> true,
    //         'show_in_nav_menus' => true,
    //         'show_ui'           => true,
    //         'show_admin_column' => true,
	// 	)
	// );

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
        'zh' => '简体中文',
    );
}

// add_action('init', function () {

//     $languages = goooch_get_supported_languages();
//     $pattern = '(' . implode( '|', array_keys( $languages ) ) . ')';

//     // 注册语言变量（lang）
//     add_rewrite_tag('%lang%', $pattern );
// // var_dump($pattern);die;
//     // 通配规则： /{lang}/{any-path}
//     add_rewrite_rule(
//         '^' . $pattern . '/(.+)$',
//         'index.php?lang=$matches[1]&goooch_path=$matches[2]',
//         'top'
//     );

//     // 注册 path 变量
//     add_rewrite_tag('%goooch_path%', '(.+)');
// });

// add_action('parse_request', function ($wp) {

//     if (is_admin()) return;

//     $lang = get_query_var('lang');
//     $path = get_query_var('goooch_path');

//     if (!$lang || !$path) return; // 不属于我们的自定义前缀

//     // 验证语言是否合法
//     if (!in_array($lang, goooch_languages(), true)) {
//         return; // 非法语言前缀 → 让 WordPress 自己处理（可能404）
//     }

//     // ---- 1. 尝试作为 Page / Post 解析 ----
//     $page = get_page_by_path($path, OBJECT, [
//         'page', 'post', 'news', 'support'
//     ]);
//     if ($page) {
//         $wp->query_vars['pagename'] = $path;
//         return;
//     }

//     // ---- 2. 尝试所有 public post_type ----
//     $types = get_post_types(['public' => true], 'names');
    
//     $post = get_page_by_path($path, OBJECT, $types);
//     if ($post) {
//         $wp->query_vars['post_type'] = $post->post_type;
//         $wp->query_vars['name'] = $path;
//         return;
//     }

//     // ---- 3. 尝试匹配 taxonomy term ----
//     $taxonomies = get_taxonomies(['public' => true], 'names');

//     foreach ($taxonomies as $tax) {
//         $term = get_term_by('slug', $path, $tax);
//         if ($term) {
//             $wp->query_vars['taxonomy'] = $tax;
//             $wp->query_vars['term'] = $path;
//             return;
//         }
//     }

//     // ---- 4. 都没有匹配，则保持 WP 默认行为（返回 404）----
// });

/**
 * Generate language selection dropdown, bootstrap styled
 *
 * @return string
 */
function goooch_get_lang_dropdown_no_pl() {
    $languages = goooch_get_supported_languages();
    
    // get current supoorted languages by wordpress
    // $languages = array_intersect_key( $languages, get_available_languages() );


    $current_locale = determine_locale();
    

    $dropdown = '<div class="dropdown-center">';
    $dropdown .= '<span class="dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">';
    $dropdown .= isset( $languages[ $current_locale ] ) ? esc_html( $languages[ $current_locale ] ) : esc_html__( 'Select Language', 'goooch' );

    $dropdown .= '</span>';
    $dropdown .= '<ul class="dropdown-menu" aria-labelledby="languageDropdown">';
   
    foreach ( $languages as $locale => $language_name ) {
        $active_class = ( $locale === $current_locale ) ? ' active' : '';
        $dropdown .= sprintf(
            '<li><a class="dropdown-item%s" href="%s">%s</a></li>',
            esc_attr( $active_class ),
            esc_url( add_query_arg( 'lang', $locale, home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) ) ),
            esc_html( $language_name )
        );
    }
    
    $dropdown .= '</ul>';
    $dropdown .= '</div>';

    return $dropdown;
}

function goooch_get_lang_dropdown_pl() {
    $languages = $languages = pll_the_languages( [
        'raw' => 1,
    ] );
    $dropdown = '<li class="nav-item dropdown">';
    $dropdown .= '<span class="nav-link dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">';
    $dropdown .= pll_current_language( 'name' );
    $dropdown .= '</span>';
    $dropdown .= '<ul class="dropdown-menu" aria-labelledby="languageDropdown">';
    $current_locale = pll_current_language( 'slug' );
    foreach ( $languages as $locale => $language ) {
        $active_class = ( $locale === $current_locale ) ? ' active' : '';
         
        $dropdown .= sprintf(
            '<li><a class="dropdown-item%s" href="%s">%s</a></li>',
            esc_attr( $active_class ),
            esc_url( $language['url'] ),
            esc_html( $language['name'] )
        );
    }
    $dropdown .= '</ul>';
    $dropdown .= '</li>';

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


/**
 * 获取 product 列表：
 * - 以默认语言的产品集合为基准
 * - 当前语言有翻译就用翻译，没有就用默认语言
 *
 * 返回 WP_Query 对象（你直接循环就行）
 */
function goooch_get_products_with_language_fallback( $args = array() ) {
    if ( ! function_exists( 'pll_default_language' ) ) {
        // 没装 Polylang，正常查 product
        $default_args = array(
            'post_type'      => 'product',
            'posts_per_page' => -1,
        );
        return new WP_Query( wp_parse_args( $args, $default_args ) );
    }

    $default_lang = pll_default_language();     // 例如 'en'
    $current_lang = pll_current_language();     // 例如 'zh'

    // 1. 先拿「默认语言」下的一组产品作为基准集合
    $base_products = get_posts( array(
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'fields'         => 'ids',
        'lang'           => $default_lang,   // 只查默认语言
        'suppress_filters' => false,
    ) );

    if ( empty( $base_products ) ) {
        // 没有任何默认语言产品，直接按当前语言查
        $fallback_args = array(
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'lang'           => $current_lang,
        );
        return new WP_Query( wp_parse_args( $args, $fallback_args ) );
    }

    // 2. 为当前语言构建「显示用的产品 ID 列表」
    $display_ids = array();

    foreach ( $base_products as $origin_id ) {

        if ( $current_lang && $current_lang !== $default_lang ) {
            // 尝试获取当前语言的翻译
            $translated_id = pll_get_post( $origin_id, $current_lang );
            if ( $translated_id ) {
                $display_ids[] = $translated_id;
                continue;
            }
        }

        // 没有翻译 → 用默认语言的那条
        $display_ids[] = $origin_id;
    }

    // 避免重复
    $display_ids = array_unique( $display_ids );

    // 3. 再根据这些 ID 做一次查询
    //    注意：lang 设置为空串，避免 Polylang 再按当前语言过滤掉 fallback 的默认语言内容
    $query_args = array(
        'post_type'      => 'product',
        'post__in'       => $display_ids,
        'orderby'        => 'post__in',  // 保持顺序
        'posts_per_page' => -1,
        'lang'           => '',          // 所有语言，交由我们自己控制
        'suppress_filters' => false,
    );

    return new WP_Query( wp_parse_args( $args, $query_args ) );
}

function goooch_get_products( $args = array() ) {
    $posts = get_posts(
        array(
            'post_type'      => 'product',
            'numberposts'    => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'lang'           => '', // 获取所有语言的产品
        )
    );
    return $posts;
}

add_filter('pre_option_home', function () {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    return $protocol . $_SERVER['HTTP_HOST'];
});


function goooch_add_lang_prefix_to_url($url) {

    // 不处理后台链接 / AJAX / admin-ajax
    if ( is_admin() ) {
        return $url;
    }

    // Polylang 必须存在
    if ( ! function_exists('pll_current_language') ) {
        return $url;
    }

    // 外部链接不处理
    $host = wp_parse_url( home_url(), PHP_URL_HOST );
    $url_host = wp_parse_url( $url, PHP_URL_HOST );

    if ( $url_host && $url_host !== $host ) {
        return $url;
    }

    // 获取当前语言前缀
    $lang = pll_current_language();
    if ( ! $lang ) return $url;

    $path = wp_parse_url( $url, PHP_URL_PATH );
    if ( ! $path ) return $url;

    // 已经有前缀则不重复添加
    $segments = explode('/', trim($path, '/'));
    if ( isset($segments[0]) && $segments[0] === $lang ) {
        return $url;
    }

    // 排除根路径
    if ($path === '/' || $path === '') {
        return '/' . $lang . '/';
    }

    // 为相对路径添加语言前缀
    $new_path = '/' . $lang . $path;

    // 组合新 URL
    $scheme = wp_parse_url($url, PHP_URL_SCHEME);
    $host   = wp_parse_url($url, PHP_URL_HOST);
    $port   = wp_parse_url($url, PHP_URL_PORT);
    $query  = wp_parse_url($url, PHP_URL_QUERY);
    $fragment = wp_parse_url($url, PHP_URL_FRAGMENT);

    $new_url = ($scheme ? "$scheme://" : '');
    $new_url .= ($host ? $host : '');
    $new_url .= ($port ? ":$port" : '');
    $new_url .= $new_path;
    $new_url .= ($query ? "?$query" : '');
    $new_url .= ($fragment ? "#$fragment" : '');

    return $new_url;
}



/**
 * 递归遍历并显示 support-category 分类的层级结构,最多支持两级，超过2级不显示
 * 1. bootstrap accordion 风格，第一层支持折叠，第二层为链接列表
 * 2. 按照添加顺序显示
 * 3. 使用链接而不是button
 * 4. 如果当前URL中的分类在某个分类下，则该分类默认展开，否则默认折叠
 * 4. 对于当前页面所属分类，添加 active 类
 *
 * @param int $parent 父级分类 ID，默认 0（顶级分类）
 * @param int $level 当前层级，默认 0
 */
function goooch_walk_support_categories( $parent = 0, $level = 0 ) {
    $args = array(
        'taxonomy'     => 'support-category',
        'parent'       => $parent,
        'hide_empty'   => false,
        'orderby'      => 'term_id',
        'order'        => 'ASC',
    );
    $terms = get_terms( $args );

    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
        echo '<div class="accordion support-accordion" id="supportCategoryAccordionLevel' . esc_attr( $level ) . '">';

        foreach ( $terms as $term ) {
            $term_link = get_term_link( $term );
            $is_current_term = is_tax( 'support-category', $term->slug );
            $has_current_descendant = false;

            // 检查当前分类或其子分类是否为当前页面所属分类
            if ( $is_current_term ) {
                $has_current_descendant = true;
            } else {
                $descendants = get_terms( array(
                    'taxonomy'   => 'support-category',
                    'child_of'   => $term->term_id,
                    'hide_empty' => false,
                ) );
                foreach ( $descendants as $descendant ) {
                    if ( is_tax( 'support-category', $descendant->slug ) ) {
                        $has_current_descendant = true;
                        break;
                    }
                }
            }

            $collapse_id = 'collapseTerm' . esc_attr( $term->term_id );
            $heading_id = 'headingTerm' . esc_attr( $term->term_id );
            $is_expanded = $has_current_descendant ? 'show' : '';

            if ( $level === 0 ) {
                // 第一层，使用折叠面板
                echo '<div class="accordion-item">';
                echo '<h2 class="accordion-header" id="' . esc_attr( $heading_id ) . '">';
                echo '<button class="accordion-button support-category-link' . ( $is_expanded ? '' : ' collapsed' ) . '" type="button" data-bs-toggle="collapse" data-bs-target="#' . esc_attr( $collapse_id ) . '" aria-expanded="' . ( $has_current_descendant ? 'true' : 'false' ) . '" aria-controls="' . esc_attr( $collapse_id ) . '">';
                echo esc_html( $term->name );
                echo '</button>';
                echo '</h2>';
                echo '<div id="' . esc_attr( $collapse_id ) . '" class="accordion-collapse collapse ' . esc_attr( $is_expanded ) . '" aria-labelledby="' . esc_attr( $heading_id ) . '" data-bs-parent="#supportCategoryAccordionLevel' . esc_attr( $level ) . '">';
                echo '<div class="accordion-body">';

                // 递归调用显示子分类
                goooch_walk_support_categories( $term->term_id, $level + 1 );

                echo '</div>'; // accordion-body
                echo '</div>'; // accordion-collapse
                echo '</div>'; // accordion-item
            } elseif ( $level === 1 ) {
                // 第二层，显示为链接列表
                $active_class = $is_current_term ? ' active' : '';
                echo '<div class="mb-2">';
                echo '<a href="' . esc_url( $term_link ) . '" class="d-block support-subcategory' . esc_attr( $active_class ) . '">' . esc_html( $term->name ) . '</a>';
                echo '</div>';
            }
        }

        echo '</div>'; // accordion
    }

}