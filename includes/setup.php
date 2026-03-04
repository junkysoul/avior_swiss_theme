<?php

add_theme_support('title-tag');
add_theme_support('menus');

add_action('after_setup_theme', function(){
    register_nav_menus([
        'header_main_menu' => 'Header main menu',
        'header_shop_menu' => 'Header shop menu',
        'footer_menu' => 'Footer menu'
    ]);
});
