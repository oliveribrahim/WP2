<?php
/**
 * Pixel Theme Functions
 */

// Theme Setup
function pixel_theme_setup() {
    // Add theme support for title tag
    add_theme_support( 'title-tag' );
    
    // Add theme support for post thumbnails
    add_theme_support( 'post-thumbnails' );
    
    // Register navigation menus
    register_nav_menus( array(
        'primary' => 'Primary Menu',
    ) );
}
add_action( 'after_setup_theme', 'pixel_theme_setup' );

// Enqueue Styles and Scripts
function pixel_enqueue_assets() {
    // Enqueue Google Fonts
    wp_enqueue_style( 
        'pixel-google-fonts', 
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap',
        array(),
        null
    );
    
    // Enqueue theme stylesheet
    wp_enqueue_style( 
        'pixel-theme-style', 
        get_stylesheet_uri(),
        array( 'pixel-google-fonts' ),
        '1.0.0'
    );
}
add_action( 'wp_enqueue_scripts', 'pixel_enqueue_assets' );

// Register Custom Image Sizes
function pixel_image_sizes() {
    // Hero image size
    add_image_size( 'pixel-hero', 1920, 600, true );
    
    // Feature icon size
    add_image_size( 'pixel-feature-icon', 100, 100, true );
    
    // Thumbnail size
    add_image_size( 'pixel-thumbnail', 400, 300, true );
}
add_action( 'after_setup_theme', 'pixel_image_sizes' );

// ACF Options Page
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title' => 'Theme Options',
        'menu_title' => 'Theme Options',
        'menu_slug'  => 'theme-options',
        'capability' => 'edit_posts',
        'redirect'   => false
    ));
}
