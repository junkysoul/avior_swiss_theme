<?php

add_action( 'wp_enqueue_scripts', 'avior_change_scripts', 99 );
function avior_change_scripts(){
    wp_deregister_script('wc-cart');

    wp_register_script('wc-cart', get_template_directory_uri() . '/js/cart.js',
        array( 'jquery', 'woocommerce', 'wc-country-select', 'wc-address-i18n' ), WC_VERSION, true);
    wp_enqueue_script('wc-cart');


    wp_deregister_script('wc-checkout');

    wp_register_script('wc-checkout', get_template_directory_uri() . '/js/checkout.js',
        array( 'jquery', 'woocommerce', 'wc-country-select', 'wc-address-i18n' ), WC_VERSION, true);
    wp_enqueue_script('wc-checkout');
}
