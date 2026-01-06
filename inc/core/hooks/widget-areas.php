<?php if (!defined('ABSPATH')) die('Direct access forbidden.');
/**
 * register widget area
 */

function muhatu_widget_init()
{
    if (function_exists('register_sidebar')) {
        register_sidebar(
            array(
                'name' => esc_html__('Blog widget area', 'portalmuhatu'),
                'id' => 'sidebar-1',
                'description' => esc_html__('Appears on posts.', 'portalmuhatu'),
                'before_widget' => '<div id="%1$s" class="widget %2$s">',
                'after_widget' => '</div>',
                'before_title' => '<h5 class="widget-title">',
                'after_title' => '</h5>',
            )
        );

		register_sidebar( array(
			'name'          => esc_html__( 'Brand Widget Area', 'muhatu' ),
			'id'            => 'barnd_image',
			'description'   => '',
			'before_widget' => '',
			'after_widget'  => ''
		) );

		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area 1', 'muhatu' ),
			'id'            => 'footer-area1',
			'description'   => '',
			'before_widget' => '<div class="footer-column">',
			'after_widget'  => '</div>',
			'before_title'  => '<h5>',
			'after_title'   => '</h5>',
		) );

		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area 2', 'muhatu' ),
			'id'            => 'footer-area2',
			'description'   => '',
			'before_widget' => '<div class="footer-column">',
			'after_widget'  => '</div>',
			'before_title'  => '<h5>',
			'after_title'   => '</h5>',
		) );

		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area 3', 'muhatu' ),
			'id'            => 'footer-area3',
			'description'   => '',
			'before_widget' => '<div class="footer-column">',
			'after_widget'  => '</div>',
			'before_title'  => '<h5>',
			'after_title'   => '</h5>',
		) );

		
		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area 4', 'muhatu' ),
			'id'            => 'footer-area4',
			'description'   => '',
			'before_widget' => '<div class="footer-column">',
			'after_widget'  => '</div>',
			'before_title'  => '<h5>',
			'after_title'   => '</h5>',
		) );

    }
}

add_action('widgets_init', 'muhatu_widget_init');


function woo_widgets(){
	if ( function_exists('register_sidebar') )
		register_sidebar(
			array(
				'name'			 => esc_html__( 'Woocommerce sidebar Area', 'portalmuhatu' ),
				'id'			 => 'sidebar-woo',
				'description'	 => esc_html__( 'Appears on posts and pages.', 'portalmuhatu' ),
				'before_widget'	 => '<div id="%1$s" class="widget %2$s">',
				'after_widget'	 => '</div> <!-- end widget -->',
				'before_title'	 => '<h3 class="widget-title">',
				'after_title'	 => '</h3><span class="animate-border border-offwhite tw-mt-20"></span>',
			) );
}
if (  class_exists( 'WooCommerce', false ) ) {
	add_action( 'widgets_init', 'woo_widgets' );
}
