<?php
/**
 * Theme Setup
 */
function ogani_setup() {

    // Let WordPress manage document title
    add_theme_support( 'title-tag' );

    // Featured Images
    add_theme_support( 'post-thumbnails' );

    // Custom Logo
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 100,
            'width'       => 300,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    // HTML5 Support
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

    // Custom Background
    add_theme_support(
        'custom-background',
        array(
            'default-color' => 'ffffff',
        )
    );

    // Custom Header
    add_theme_support(
        'custom-header',
        array(
            'width'  => 1920,
            'height' => 500,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    // Selective Refresh for Widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Responsive Embeds
    add_theme_support( 'responsive-embeds' );

    // Wide Alignment Support (Gutenberg)
    add_theme_support( 'align-wide' );

    // Editor Styles
    add_theme_support( 'editor-styles' );

    // Block Editor Styles
    add_theme_support( 'wp-block-styles' );

    // Support for Block Templates
    add_theme_support( 'block-template-parts' );

    // Support for WooCommerce
    // add_theme_support( 'woocommerce' );

    // WooCommerce Product Gallery Features
    // add_theme_support( 'wc-product-gallery-zoom' );
    // add_theme_support( 'wc-product-gallery-lightbox' );
    // add_theme_support( 'wc-product-gallery-slider' );

    // Navigation Menus
    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'ogani' ),
            'footer'  => __( 'Footer Menu', 'ogani' ),
        )
    );

    // remove_theme_support('block-templates');
    // remove_theme_support('wp-block-styles');

}
add_action( 'after_setup_theme', 'ogani_setup' );

function ogani_scripts() {

    $version = wp_get_theme()->get('Version');

    // Fonts
    wp_enqueue_style(
        'ogani-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap',
        array(),
        null
    );

    // Styles
    wp_enqueue_style('bootstrap', get_theme_file_uri('/assets/css/bootstrap.min.css'), array(), $version);
    wp_enqueue_style('font-awesome', get_theme_file_uri('/assets/css/font-awesome.min.css'), array(), $version);
    wp_enqueue_style('elegant-icons', get_theme_file_uri('/assets/css/elegant-icons.css'), array(), $version);
    wp_enqueue_style('jquery-ui', get_theme_file_uri('/assets/css/jquery-ui.min.css'), array(), $version);
    wp_enqueue_style('nice-select', get_theme_file_uri('/assets/css/nice-select.css'), array(), $version);
    wp_enqueue_style('owl-carousel', get_theme_file_uri('/assets/css/owl.carousel.min.css'), array(), $version);
    wp_enqueue_style('slicknav', get_theme_file_uri('/assets/css/slicknav.min.css'), array(), $version);
    wp_enqueue_style('theme-style', get_theme_file_uri('/assets/css/style.css'), array(), $version);

    wp_enqueue_style('ogani-style', get_stylesheet_uri(), array(), $version);

    // WordPress default jQuery
    wp_enqueue_script('jquery');

    // Scripts
    wp_enqueue_script('bootstrap', get_theme_file_uri('/assets/js/bootstrap.min.js'), array('jquery'), $version, true);
    wp_enqueue_script('nice-select', get_theme_file_uri('/assets/js/jquery.nice-select.min.js'), array('jquery'), $version, true);
    wp_enqueue_script('jquery-ui', get_theme_file_uri('/assets/js/jquery-ui.min.js'), array('jquery'), $version, true);
    wp_enqueue_script('slicknav', get_theme_file_uri('/assets/js/jquery.slicknav.js'), array('jquery'), $version, true);
    wp_enqueue_script('mixitup', get_theme_file_uri('/assets/js/mixitup.min.js'), array('jquery'), $version, true);
    wp_enqueue_script('owl-carousel', get_theme_file_uri('/assets/js/owl.carousel.min.js'), array('jquery'), $version, true);
    wp_enqueue_script('main', get_theme_file_uri('/assets/js/main.js'), array('jquery'), $version, true);

    if(is_singular() && comments_open() && get_option('thread_comments')){
        wp_enqueue_script('comment_reply');
    }
}

add_action('wp_enqueue_scripts', 'ogani_scripts');

// include files
require_once get_template_directory() . '/inc/customizer.php';

add_filter( "wp_calculate_image_sizes", "__return_empty_array" );
add_filter( "wp_calculate_image_srcset", "__return_empty_array" );

// remove woocommerce hooks
remove_action("woocommerce_before_shop_loop", "woocommerce_result_count", 20);
remove_action("woocommerce_before_shop_loop", "woocommerce_catalog_ordering", 30);

