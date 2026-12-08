<?php
/**
 * Wabi sabi functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Wabi_sabi
 */

if ( ! defined( 'WABI_SABI_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'WABI_SABI_VERSION', '1.0.1' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function wabi_sabi_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Wabi sabi, use a find and replace
		* to change 'wabi-sabi' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'wabi-sabi', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'wabi-sabi' ),
			'footer' => esc_html__( 'Footer', 'wabi-sabi' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'wabi_sabi_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'wabi_sabi_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function wabi_sabi_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'wabi_sabi_content_width', 640 );
}
add_action( 'after_setup_theme', 'wabi_sabi_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function wabi_sabi_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'wabi-sabi' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'wabi-sabi' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'wabi_sabi_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function wabi_sabi_scripts() {
	wp_enqueue_style( 'wabi-sabi-fonts', get_template_directory_uri() . '/fonts.css', array(), WABI_SABI_VERSION );
	wp_enqueue_style( 'wabi-sabi-style', get_stylesheet_uri(), array( 'wabi-sabi-fonts' ), WABI_SABI_VERSION );
	wp_style_add_data( 'wabi-sabi-style', 'rtl', 'replace' );

	// Phone menu toggle everywhere; the lightbox logic inside no-ops when #lightbox isn't on the page.
	wp_enqueue_script( 'wabi-sabi-site', get_template_directory_uri() . '/js/site.js', array(), WABI_SABI_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'wabi_sabi_scripts' );

/**
 * Give wp_nav_menu() link attributes to match the ported markup (nav-link class,
 * aria-current="page" the way the design export expects it instead of the default
 * "page" string WordPress already uses — kept for clarity with the ported CSS).
 */
function wabi_sabi_nav_menu_link_attributes( $atts, $item, $args ) {
	if ( 'menu-1' === $args->theme_location ) {
		$atts['class'] = 'nav-link';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'wabi_sabi_nav_menu_link_attributes', 10, 3 );

/**
 * The artwork (Praca) post type behind the Galeria archive.
 */
require get_template_directory() . '/inc/artwork.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * custom sitemap
 */
require get_template_directory() . '/inc/sitemap.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

