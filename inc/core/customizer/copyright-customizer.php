<?php
function muhatu_customize_footer_section( $wp_customize ) {

    // add Header customize Social Setting
    $wp_customize->add_panel( 
        'rodape_options', array(
		'priority' => 40,
		'capability' => 'edit_theme_options',
		'title' => __('Footer Section', 'muhatu'),
	) );

    // add Header info Setting
    $wp_customize->add_section( 'muhatu_footer_section' , array(
		'title' => __('Copyright - Rodapé Menu', 'muhatu'),
		'panel' => 'rodape_options',
		'priority'    => 160,
   	) );

    // Texto de copyright
    $wp_customize->add_setting('muhatu_footer_copyright', [
        'default' => '© ' . date('Y') . ' Mulheres Unidas no Petróleo. Todos os direitos reservados.',
        'sanitize_callback' => 'wp_kses_post',
    ]);

    $wp_customize->add_control('muhatu_footer_copyright', [
        'label' => __('Texto de Copyright', 'muhatu'),
        'section' => 'muhatu_footer_section',
        'type' => 'textarea',
    ]);

    // Links de política
    $wp_customize->add_setting('muhatu_footer_policies', [
        'default' => '<a href="#">Política de Privacidade</a> | <a href="#">Termos de Uso</a> | <a href="#">Cookies</a>',
        'sanitize_callback' => 'wp_kses_post',
    ]);

    $wp_customize->add_control('muhatu_footer_policies', [
        'label' => __('Links de Política (HTML)', 'muhatu'),
        'section' => 'muhatu_footer_section',
        'type' => 'textarea',
    ]);

}
add_action( 'customize_register', 'muhatu_customize_footer_section' );
