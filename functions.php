<?php
function fresherpro_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'fresherpro')
    ));
}
add_action('after_setup_theme', 'fresherpro_setup');

function fresherpro_scripts() {
    wp_enqueue_style('fresherpro-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'fresherpro_scripts');

function fresherpro_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'fresherpro_excerpt_length');
?>