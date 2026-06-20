<?php

define("OGANI_CUSTOMIZER_PANEL_ID", "ogani_options");

add_action( 'after_setup_theme', 'ogani_kirki_setup', 20 );

function ogani_kirki_setup() {

    if ( ! class_exists( 'Kirki' ) ) {
        return;
    }

    new \Kirki\Panel(
    OGANI_CUSTOMIZER_PANEL_ID,
        [
            'priority'    => 10,
            'title'       => esc_html__( 'Ogani Options', 'ogani' ),
            'description' => esc_html__( 'Ogani Settings', 'ogani' ),
        ]
    );

    new \Kirki\Section(
    'ogani_home_settings',
        [
            'title'    => esc_html__( 'Homepage Settings', 'ogani' ),
            'panel'    => OGANI_CUSTOMIZER_PANEL_ID,
            'priority' => 10,
            'active_callback' => function(){
                return is_page_template( "page-templates/homepage.php" );
            },
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'display_categories_slider',
            'label'    => esc_html__( 'Display Category Slider', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => true,

            'choices'  => [
                'on'  => esc_html__( 'ON', 'ogani' ),
                'off' => esc_html__( 'OFF', 'ogani' ),
            ],
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'display_featured_products',
            'label'    => esc_html__( 'Display Featured Products', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => true,

            'choices'  => [
                'on'  => esc_html__( 'ON', 'ogani' ),
                'off' => esc_html__( 'OFF', 'ogani' ),
            ],
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'display_featured_products_title',
            'label'    => esc_html__( 'Featured Product Section Title', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => 'Featured Product',
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'display_promo',
            'label'    => esc_html__( 'Display Promo Section', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => true,

            'choices'  => [
                'on'  => esc_html__( 'ON', 'ogani' ),
                'off' => esc_html__( 'OFF', 'ogani' ),
            ],
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'display_latest_products',
            'label'    => esc_html__( 'Display Latest Products Section', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => true,

            'choices'  => [
                'on'  => esc_html__( 'ON', 'ogani' ),
                'off' => esc_html__( 'OFF', 'ogani' ),
            ],
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'display_latest_products_title',
            'label'    => esc_html__( 'Latest Products Title', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => 'Latest Products',
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'display_top_rated_products_title',
            'label'    => esc_html__( 'Top Rated Products Title', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => 'Top Rated Products',
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'display_review_products_title',
            'label'    => esc_html__( 'Review Products Title', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => 'Review Products',
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'display_blog_section',
            'label'    => esc_html__( 'Display Blog Section', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => true,

            'choices'  => [
                'on'  => esc_html__( 'ON', 'ogani' ),
                'off' => esc_html__( 'OFF', 'ogani' ),
            ],
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'display_blog_section_title',
            'label'    => esc_html__( 'Display Blog Section Title', 'ogani' ),
            'section'  => 'ogani_home_settings',
            'default'  => 'From The Blog',
        ]
    );



}

