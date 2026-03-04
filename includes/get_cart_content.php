<?php

add_action('wp_ajax_avior_ajax_get_cart_content', 'avior_ajax_get_cart_content');
add_action('wp_ajax_nopriv_avior_ajax_get_cart_content', 'avior_ajax_get_cart_content');

function avior_ajax_get_cart_content(){
    ob_start();
    get_template_part( 'template-parts/cart-popup');
    $data = ob_get_clean();
    wp_send_json($data);
}