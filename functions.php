<?php

function project_theme_assets() {
    // CSS
    wp_enqueue_style('project-style', get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'project_theme_assets');

function project_register_menus() {
    register_nav_menus(
        array(
            'main-menu' => 'Main Navigation',
            'footer-menu' => 'Footer Navigation'
        )
    );
}
add_action('init', 'project_register_menus');

add_theme_support('post-thumbnails');
add_theme_support('title-tag');

function projectTheme_widgets() {
    register_sidebar(array(
        'name'          => 'Main Sidebar',
        'id'            => 'main_sidebar',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'projectTheme_widgets');

function hm_shortcode_message() {
    return "<div style='padding:15px; background:#eee; border-radius:8px;'>Hello from HM Plugin!</div>";
}
add_shortcode('hm_message', 'hm_shortcode_message');
