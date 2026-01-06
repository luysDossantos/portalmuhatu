<?php if (!defined('ABSPATH')) die('Direct access forbidden.');
/**
 * enqueue all theme scripts and styles
 */


// stylesheets
// ----------------------------------------------------------------------------------------

// Poppins:wght@600;700&family=Rubik:wght@400;500;700&display=swap
if ( !is_admin() ) {
	// 3rd party css
	//wp_enqueue_style( 'fonts', portalmuhatu_google_fonts_url(['Open Sans:400,300,300italic,400italic,500,700,700italic']), null,  MUHATU_VERSION );
	wp_enqueue_style( 'bootstrap',  MUHATU_CSS . '/bootstrap.min.css', null,  MUHATU_VERSION );
	wp_enqueue_style( 'dashicons' );
	wp_enqueue_style( 'font-awesome',  MUHATU_CSS . '/fontawesome/css/all.min.css', array('bootstrap'),  MUHATU_VERSION );
	wp_enqueue_style( 'portalmuhatu-iconfont',  MUHATU_CSS . '/icon-font.css', null,  MUHATU_VERSION );

	// theme css
    wp_enqueue_style( 'portalmuhatu-style', get_stylesheet_uri(), array(), MUHATU_VERSION );
	wp_style_add_data( 'portalmuhatu-style', 'rtl', 'replace' );

	wp_enqueue_style( 'portalmuhatu-theme', MUHATU_CSS . '/theme-style.css', array(), MUHATU_VERSION );
	wp_enqueue_style( 'portalmuhatu-blog',  MUHATU_CSS . '/blog-theme-style.css', null,  MUHATU_VERSION );
	//wp_enqueue_style( 'portalmuhatu-gutenberg-custom',  MUHATU_CSS . '/gutenberg-custom.css', null,  MUHATU_VERSION );
	wp_enqueue_style( 'datepicker',  MUHATU_CSS . '/datepicker.css', null,  MUHATU_VERSION );
	wp_enqueue_style( 'portalmuhatu-responsive',  MUHATU_CSS . '/responsive.css', null,  MUHATU_VERSION );
}

// javascripts
// ----------------------------------------------------------------------------------------
if ( !is_admin() ) {

	// 3rd party scripts
	wp_enqueue_script( 'bootstrap',  MUHATU_JS . '/bootstrap.min.js', array( 'jquery' ),  MUHATU_VERSION, true );
	wp_enqueue_script( 'bootstrap-datepicker',  MUHATU_JS . '/bootstrap-datepicker.js', array( 'jquery' ),  MUHATU_VERSION, true );
	wp_enqueue_script( 'Popper',  MUHATU_JS . '/Popper.js', array( 'jquery' ),  MUHATU_VERSION, true );

	// theme scripts
	wp_enqueue_script( 'portalmuhatu-script',  MUHATU_JS . '/script.js', array( 'jquery' ),  MUHATU_VERSION, true );

	// Load WordPress Comment js
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}