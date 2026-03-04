<?php

add_action('wp_ajax_avior_remove_from_cart', 'avior_remove_from_cart');
add_action('wp_ajax_nopriv_avior_remove_from_cart', 'avior_remove_from_cart');
function avior_remove_from_cart(){

    $data = array();

    if(isset($_POST['remove_item_key'])){

        $cart_item_key = sanitize_text_field( wp_unslash( $_POST['remove_item_key'] ) );

        $cart_item = WC()->cart->get_cart_item( $cart_item_key );

        if ( $cart_item ) {
            WC()->cart->remove_cart_item( $cart_item_key );

            $product = wc_get_product( $cart_item['product_id'] );

            $item_removed_title = apply_filters( 'woocommerce_cart_item_removed_title', $product ? sprintf( _x( '&ldquo;%s&rdquo;', 'Item name in quotes', 'woocommerce' ), $product->get_name() ) : __( 'Item', 'woocommerce' ), $cart_item );

            if ( $product && $product->is_in_stock() && $product->has_enough_stock( $cart_item['quantity'] ) ) {
                $removed_notice  = sprintf( __( '%s removed.', 'woocommerce' ), $item_removed_title );
                $removed_notice .= ' <span data-key="'.$cart_item_key.'" class="cart-popup-restore not-selected">' . __( 'Undo?', 'woocommerce' ) . '</span>';
            } else {
                $removed_notice = sprintf( __( '%s removed.', 'woocommerce' ), $item_removed_title );
            }

            if(WC()->cart->get_shipping_total() == 0){
                $shippingPriceStr = 0;
            } else {
                $shippingPriceStr = get_woocommerce_currency_symbol().' '.number_format(WC()->cart->get_shipping_total(), 2, '.', ' ');
            }
            $totalStr = WC()->cart->get_total();

            $data['result'] = 'success';
            $data['message'] = $removed_notice;
            $data['shipping'] = $shippingPriceStr;
            $data['total'] = $totalStr;


        } else {
            $data['result'] = 'error';
        }


    } else {
        $data['result'] = 'error';
    }


    wp_send_json($data);
}
