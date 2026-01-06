<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Muhatu_Customizer_Base {

    /** @var WP_Customize_Manager */
    protected $wp_customize;

    public function set_wp_customize( $wp_customize ) {
        $this->wp_customize = $wp_customize;
    }

    /* -------------------------------------------------
     * PANEL
     * ------------------------------------------------- */
    protected function add_panel( $args ) {
        if ( empty( $args['id'] ) ) return;

        $id = $args['id'];
        unset( $args['id'] );

        $this->wp_customize->add_panel( $id, $args );
    }

    /* -------------------------------------------------
     * SECTION
     * ------------------------------------------------- */
    protected function add_section( $args ) {
        if ( empty( $args['id'] ) ) return;

        $id = $args['id'];
        unset( $args['id'] );

        $this->wp_customize->add_section( $id, $args );
    }

    /* -------------------------------------------------
     * CONTROL + SETTING
     * ------------------------------------------------- */
    protected function add_control( $args ) {

        if ( empty( $args['id'] ) || empty( $args['section'] ) ) {
            return;
        }

        $id      = $args['id'];
        $type    = $args['type'] ?? 'text';
        $default = $args['default'] ?? '';

        // 1️⃣ ADD SETTING (AUTO)
        $this->wp_customize->add_setting( $id, [
            'default'           => $default,
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'sanitize_text_field',
        ]);

        // 2️⃣ NORMALIZE TYPES
        $wp_type = $this->map_control_type( $type );

        // 3️⃣ REMOVE FRAMEWORK-ONLY KEYS
        unset(
            $args['id'],
            $args['conditions'],
            $args['left-choice'],
            $args['right-choice'],
            $args['attr']
        );

        $args['type'] = $wp_type;

        // 4️⃣ SPECIAL CONTROLS
        if ( $wp_type === 'color' ) {
            $this->wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $this->wp_customize,
                    $id,
                    $args
                )
            );
            return;
        }

        if ( $wp_type === 'media' ) {
            $this->wp_customize->add_control(
                new WP_Customize_Media_Control(
                    $this->wp_customize,
                    $id,
                    $args
                )
            );
            return;
        }

        // 5️⃣ DEFAULT CONTROL
        $this->wp_customize->add_control( $id, $args );
    }

    /* -------------------------------------------------
     * TYPE MAPPING
     * ------------------------------------------------- */
    protected function map_control_type( $type ) {

        $map = [
            'text'              => 'text',
            'textarea'          => 'textarea',
            'url'               => 'url',
            'select'            => 'select',
            'media'             => 'media',
            'image'             => 'image',
            'color-picker'      => 'color',
            'rgba-color-picker' => 'color',
            'switcher'          => 'checkbox',
            'toggle'            => 'checkbox',
            'html'              => 'hidden',
            'typography'        => 'hidden',
            'image-picker'      => 'radio',
        ];

        return $map[ $type ] ?? 'text';
    }
}
