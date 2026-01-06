<?php
/**
 * PortalMuhatu Theme Customizer
 *
 * @package PortalMuhatu
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */

function muhatu_header_setting( $wp_customize ) {

    // Painel principal
    $wp_customize->add_panel( 
        'header_options', array(
            'priority'   => 30,
            'capability' => 'edit_theme_options',
            'title'      => __('Header Section', 'muhatu'),
        )
    );;

    // ======================
    // Seção: Contato / Login
    // ======================
    $wp_customize->add_section( 'header_top_section' , array(
        'title'    => __('Contato - Login Button', 'muhatu'),
        'panel'    => 'header_options',
        'priority' => 600,
    ) );

    // Telefone
    $wp_customize->add_setting(
        'header_phone', array(
            'default'           => '(+244) 940 222 222',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    $wp_customize->add_control(
        'header_phone', array(
            'label'   => __('Telefone', 'muhatu'),
            'section' => 'header_top_section',
            'type'    => 'text'
        )
    );

    // Texto botão login
    $wp_customize->add_setting(
        'muhatu_header_login_button', array(
            'default'           => 'Login User',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    $wp_customize->add_control( 
        'muhatu_header_login_button', array(
            'label'   => __('Texto do botão de login','muhatu'),
            'section' => 'header_top_section',
            'type'    => 'text',
        )
    );

    // Link botão login
    $wp_customize->add_setting(
        'muhatu_header_login_button_link', array(
            'default'           => '',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        )
    );  
    $wp_customize->add_control( 
        'muhatu_header_login_button_link', array(
            'label'   => __('Link do botão de login','muhatu'),
            'section' => 'header_top_section',
            'type'    => 'url',
        )
    );

    // Checkbox: abrir login em nova aba
    $wp_customize->add_setting(
        'muhatu_header_login_button_target', array(
            'default'           => 0,
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'absint',
        )
    );  
    $wp_customize->add_control( 
        'muhatu_header_login_button_target', array(
            'label'   => __('Abrir link em nova aba','muhatu'),
            'section' => 'header_top_section',
            'type'    => 'checkbox',
        )
    );

    // ======================
    // Seção: Redes sociais
    // ======================
    $wp_customize->add_section( 'header_redes_sociais_section' , array(
        'title'    => __('Redes Sociais', 'muhatu'),
        'panel'    => 'header_options',
        'priority' => 630,
    ) );

    // Links das redes sociais
    $redes = ['facebook', 'instagram', 'twitter', 'linkedin'];
    foreach ($redes as $rede) {
        $wp_customize->add_setting(
            "social_$rede",
            array(
                'default'           => '',
                'capability'        => 'edit_theme_options',
                'sanitize_callback' => 'esc_url_raw'
            )
        );
        $wp_customize->add_control(
            "social_$rede",
            array(
                'label'   => ucfirst($rede),
                'section' => 'header_redes_sociais_section',
                'type'    => 'url'
            )
        );
    }

    // Checkbox: abrir redes sociais em nova aba
    $wp_customize->add_setting(
        'redes_sociais_link_target', array(
            'default'           => 0,
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'absint',
        )
    );
    $wp_customize->add_control(
        'redes_sociais_link_target',
        array(
            'label'   => __('Abrir links em nova aba','muhatu'),
            'section' => 'header_redes_sociais_section',
            'type'    => 'checkbox',
        )
    );



}
add_action( 'customize_register', 'muhatu_header_setting' );

// ======================
// Função extra (se for usar em outros campos HTML ricos)
// ======================
function muhatu_sanitize_text( $input ) {
    return wp_kses_post( force_balance_tags( $input ) );
}
