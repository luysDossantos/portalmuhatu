<?php 
if (!defined('ABSPATH')) die('Direct access forbidden.');
/**
 * enqueue static files: javascript and css for backend
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Enqueue scripts and styles.
 */
function portalmuhatu_files_scripts() {

    wp_enqueue_style( 'portalmuhatu-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'portalmuhatu-style', 'rtl', 'replace' );

	wp_enqueue_style( 'theme', get_template_directory_uri() . '/assets/css/theme-style.css', array(), _S_VERSION );
    wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), _S_VERSION );
    wp_enqueue_style( 'font-awesom', get_template_directory_uri() . '/assets/css/font-awesome.css', array(), _S_VERSION );
    wp_enqueue_style( 'icon-font', get_template_directory_uri() . '/assets/css/icon-font.css', array(), _S_VERSION );
    wp_enqueue_style( 'responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), _S_VERSION );

	wp_enqueue_script( 'portalmuhatu-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	wp_enqueue_script( 
        'bootstrap-js', 
        get_template_directory_uri() . '/assets/js/bootstrap.min.js', 
        array('jquery'), 
        '1.0.0', 
        true 
    );

}
add_action( 'wp_enqueue_scripts', 'portalmuhatu_files_scripts' );
