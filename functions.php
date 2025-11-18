<?php
// Theme setup
function seoly_theme_setup() {
    // Let WordPress handle the <title> tag
    add_theme_support( 'title-tag' );

    // Enable featured images
    add_theme_support( 'post-thumbnails' );

    // Register navigation menu (optional – you can wire it later)
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'seoly' ),
    ) );
}
add_action( 'after_setup_theme', 'seoly_theme_setup' );

// Enqueue styles and scripts
function seoly_enqueue_assets() {
    $theme_uri = get_template_directory_uri();

    // CSS
    wp_enqueue_style( 'bootstrap', $theme_uri . '/assets/css/bootstrap.min.css', array(), null );
    wp_enqueue_style( 'vendors',  $theme_uri . '/assets/css/vendors.css', array(), null );
    wp_enqueue_style( 'style-main', $theme_uri . '/assets/css/style.css', array(), null );
    wp_enqueue_style( 'coloring', $theme_uri . '/assets/css/coloring.css', array(), null );
    wp_enqueue_style( 'colors-scheme', $theme_uri . '/assets/css/colors/scheme-01.css', array(), null );

    // Main theme stylesheet (style.css)
    wp_enqueue_style( 'seoly-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

    // JS
    wp_enqueue_script( 'vendors-js', $theme_uri . '/assets/js/vendors.js', array('jquery'), null, true );
    wp_enqueue_script( 'designesia-js', $theme_uri . '/assets/js/designesia.js', array('jquery'), null, true );
    wp_enqueue_script( 'custom-marquee-js', $theme_uri . '/assets/js/custom-marquee.js', array('jquery'), null, true );
}
add_action( 'wp_enqueue_scripts', 'seoly_enqueue_assets' );
