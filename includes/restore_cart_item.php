<?php

add_action('wp_ajax_avior_restore_item', 'avior_restore_item');
add_action('wp_ajax_nopriv_avior_restore_item', 'avior_restore_item');
function avior_restore_item(){
    $data = array();

    if(isset($_POST['restore_item_key'])){

        $cart_item_key = sanitize_text_field( wp_unslash( $_POST['restore_item_key'] ) );
        WC()->cart->restore_cart_item( $cart_item_key );
        $data['result'] = 'success';

        if(WC()->cart->get_shipping_total() == 0){
            $shippingPriceStr = 0;
        } else {
            $shippingPriceStr = get_woocommerce_currency_symbol().' '.number_format(WC()->cart->get_shipping_total(), 2, '.', ' ');
        }
        $totalStr = WC()->cart->get_total();

        $data['shipping'] = $shippingPriceStr;
        $data['total'] = $totalStr;

    } else {
        $data['result'] = 'error';
    }


    wp_send_json($data);
}
