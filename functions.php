<?php
/**
 * PortalMuhatu functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package PortalMuhatu
 */

if ( ! defined( 'MUHATU' ) ) {
    define( 'MUHATU', true );
}

add_action( 'customize_register', function( $wp_customize ) {
    if ( class_exists( 'Customizer' ) ) {
        $customizer = new Customizer();
        $customizer->register_controls();
    }
});

// shorthand contants
// ------------------------------------------------------------------------
define('MUHATU_THEME', 'Muhatu Energy Angola WordPress Theme');
define('MUHATU_VERSION', '2.5.0');
define('MUHATU_MINWP_VERSION', '6.0');
// shorthand contants for theme assets url
// ------------------------------------------------------------------------
define('MUHATU_THEME_URI', get_template_directory_uri());

define('MUHATU_IMG', MUHATU_THEME_URI . '/assets/images');
define('MUHATU_CSS', MUHATU_THEME_URI . '/assets/css');
define('MUHATU_JS', MUHATU_THEME_URI . '/assets/js');

// shorthand contants for theme assets directory path
// ----------------------------------------------------------------------------------------
define('MUHATU_THEME_DIR', get_template_directory());

define('MUHATU_IMG_DIR', MUHATU_THEME_DIR . '/assets/images');
define('MUHATU_CSS_DIR', MUHATU_THEME_DIR . '/assets/css');
define('MUHATU_JS_DIR', MUHATU_THEME_DIR . '/assets/js');

define('MUHATU_INC', MUHATU_THEME_DIR . '/inc');
define('MUHATU_CORE', MUHATU_THEME_DIR . '/inc/core');
define('MUHATU_WIDGETS', MUHATU_THEME_DIR . '/widgets');
/**
 * Implement the Custom Header feature.
 */
require MUHATU_INC . '/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require MUHATU_INC . '/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
//require MUHATU_INC . '/template-functions.php';
require MUHATU_INC . '/snippets.php';
require MUHATU_INC . '/classes/class-breadcrumb.php';
//require MUHATU_INC . '/classes/nav-walker.php';
require MUHATU_INC . '/require-plugins.php';

/*Widget*/
require( MUHATU_WIDGETS . '/footer-about-widget.php' );
require( MUHATU_WIDGETS . '/footer-links-widget.php' );
require( MUHATU_WIDGETS . '/footer-programas-links-widget.php' );
require( MUHATU_WIDGETS . '/footer-contato-widget.php' );
require( MUHATU_WIDGETS . '/muhatu-events-widget.php' );

/**
 * Customizer additions.
 */
//require MUHATU_INC . '/customizer.php';

//require MUHATU_CORE . '/enqueues/files-enqueue.php';

// include the init.php
// ----------------------------------------------------------------------------------------
require_once( MUHATU_CORE . '/init.php');

// set up the content width value based on the theme's design
// ---------------------------------------------------------------------------------------
if (!isset($content_width)) {
    $content_width = 800;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function portalmuhatu_setup() {
	/*
	* Make theme available for translation.
	* Translations can be filed in the /languages/ directory.
	* If you're building a theme based on PortalMuhatu, use a find and replace
	* to change 'portalmuhatu' to the name of your theme in all the template files.
	*/
	load_theme_textdomain( 'portalmuhatu', MUHATU_THEME_DIR . '/languages' );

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

	    // add support for post formats
    add_theme_support('post-formats', [
        'standard', 'image', 'video', 'audio','gallery'
    ]);

    // hard crop center center
    set_post_thumbnail_size(750, 465, ['center', 'center']);
    add_image_size( 'portalmuhatu-small', 350, 250, ['center', 'center'] );
    add_image_size( 'portalmuhatu-large', 1110, 740, ['center', 'center'] );
    add_image_size( 'portalmuhatu-case-study-box', 320, 200, ['center', 'center'] );

    // register navigation menus
    register_nav_menus(
        [
            'primary' => esc_html__('Primary Menu', 'portalmuhatu'),
            'footermenu' => esc_html__('Footer Menu', 'portalmuhatu'),
			'footer_quick_links' => esc_html__('Links Rápidos (Rodapé)', 'muhatu'),
			'footer_programs'    => esc_html__('Programas (Rodapé)', 'muhatu'),
        ]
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
			'portalmuhatu_custom_background_args',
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
			'height'      => 200,
			'width'       => 70,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'portalmuhatu_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function portalmuhatu_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'portalmuhatu_content_width', 640 );
}
add_action( 'after_setup_theme', 'portalmuhatu_content_width', 0 );

/*add_action('enqueue_block_editor_assets', 'muhatu_action_enqueue_block_editor_assets' );
function muhatu_action_enqueue_block_editor_assets() {
    //wp_enqueue_style( 'muhatu-fonts', muhatu_google_fonts_url(['Poppins:300,400,500,600,700&display=swap', 'Roboto:300,400,500,700']), null, MUHATU_VERSION );
    wp_enqueue_style( 'muhatu-gutenberg-editor-font-awesome-styles', MUHATU_CSS . '/font-awesome.css', null, MUHATU_VERSION );
    //wp_enqueue_style( 'muhatu-gutenberg-editor-customizer-styles', MUHATU_CSS . '/gutenberg-editor-custom.css', null, MUHATU_VERSION );
    //wp_enqueue_style( 'muhatu-gutenberg-editor-styles', MUHATU_CSS . '/gutenberg-custom.css', null, MUHATU_VERSION );
    //wp_enqueue_style( 'muhatu-gutenberg-blog-styles', MUHATU_CSS . '/blog.css', null, MUHATU_VERSION );
}*/


/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

