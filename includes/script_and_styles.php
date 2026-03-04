<?php

function admin_styles_and_scripts() {
    wp_enqueue_style('admin-translations-styles', get_template_directory_uri().'/css/admin.css');
    wp_enqueue_script( 'admin-translations-js', get_template_directory_uri() . '/js/admin.js');
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'color-picker-script-handle', get_template_directory_uri() . '/js/color-picker.js', array( 'wp-color-picker' ), false, true );
}
add_action('admin_enqueue_scripts', 'admin_styles_and_scripts');


add_action('wp_enqueue_scripts', 'add_avior_scripts_and_styles');
function add_avior_scripts_and_styles() {
    wp_enqueue_style( 'avior-style', get_template_directory_uri().'/style.css' );
    wp_enqueue_script( 'avior-jquery', get_template_directory_uri() . '/libs/jquery-3.6.0.js');
    wp_enqueue_style( 'slick-css', get_template_directory_uri().'/css/slick.css' );
    wp_enqueue_script( 'slick-min-js', get_template_directory_uri() . '/libs/slick.min.js');
    wp_enqueue_script( 'avior-main-js', get_template_directory_uri() . '/js/script.js');
    wp_enqueue_style( 'front-css', get_template_directory_uri().'/css/front.css' );
}
