<?php
// Enable basic theme support features
function vpdl_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain('vpdl-theme', get_template_directory() . '/languages');

    // Add dynamic title tag support
    add_theme_support('title-tag');
    
    // Add featured image support for posts and pages
    add_theme_support('post-thumbnails');

    // Register all navigation menus (Header & Footer)
    register_nav_menus(array(
        'vpdl-theme-primary-menu'     => esc_html__('Primary Desktop Menu', 'vpdl-theme'),
        'vpdl-theme-mobile-menu'      => esc_html__('Mobile Drawer Menu', 'vpdl-theme'),
        'vpdl-theme-footer-explore'   => esc_html__('Footer Explore Menu', 'vpdl-theme'),
        'vpdl-theme-footer-services'  => esc_html__('Footer Disciplines Menu', 'vpdl-theme'),
        'vpdl-theme-footer-legal'     => esc_html__('Footer Legal Menu', 'vpdl-theme'),
    ));
}
add_action('after_setup_theme', 'vpdl_theme_setup');

// Add custom 'nav-link' class to Primary Desktop Menu anchor tags
function vpdl_theme_add_menu_link_class($atts, $item,$args) {
    if ($args->theme_location === 'vpdl-theme-primary-menu') {$atts['class'] = 'nav-link';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'vpdl_theme_add_menu_link_class', 10, 3);

// Enqueue theme stylesheets and scripts
function vpdl_theme_scripts() {
    // Load Google Fonts
    wp_enqueue_style(
        'vpdl-theme-google-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap',
        array(),
        null
    );

    // Load template style.css
    wp_enqueue_style(
        'vpdl-theme-assets-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        '1.0'
    );

    // Load theme root style.css
    wp_enqueue_style(
        'vpdl-theme-style',
        get_stylesheet_uri(),
        array('vpdl-theme-assets-style'),
        '1.0'
    );

    // Load single main.js file
    wp_enqueue_script(
        'vpdl-theme-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'vpdl_theme_scripts');