<?php
/**
 * ENB Webcraft Theme Functions
 */

// Theme setup
function enb_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'enb_theme_setup');

// Enqueue styles and fonts
function enb_enqueue_assets() {
    // Google Fonts - Inter
    wp_enqueue_style(
        'enb-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'enb-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('enb-google-fonts'),
        filemtime(get_template_directory() . '/assets/css/main.css')
    );
}
add_action('wp_enqueue_scripts', 'enb_enqueue_assets');

// Remove WordPress emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Remove WordPress version from head
remove_action('wp_head', 'wp_generator');

// Helper: get logo URL (falls back to assets/images/logo.png)
function enb_get_logo_url() {
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
        return $logo[0];
    }
    return get_template_directory_uri() . '/assets/images/logo.png';
}
