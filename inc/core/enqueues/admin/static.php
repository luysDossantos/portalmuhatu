<?php 
if (!defined('ABSPATH')) die('Direct access forbidden.');
/**
 * enqueue static files: javascript and css for backend
 */




wp_enqueue_style( 'portalmuhatu-admin',  MUHATU_CSS . '/mh-admin.css', null,  MUHATU_VERSION );
if ( defined( 'DEVM' ) ) {
    wp_enqueue_script('portalmuhatu-customize', MUHATU_JS . '/mh-customize.js', array('jquery'), MUHATU_VERSION, true);
}

wp_localize_script( 'portalmuhatu-customize', 'admin_url_object',array( 'admin_url' => admin_url( 'post.php?action=elementor&post=' ) ) );
