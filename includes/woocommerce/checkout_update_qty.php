<?php

add_action('wp_ajax_checkout_update_qty', 'checkout_update_qty');
add_action('wp_ajax_nopriv_checkout_update_qty', 'checkout_update_qty');
function checkout_update_qty() {
    $values = array();
    parse_str($_POST['dataQty'], $values);
    $cart = $values['cart'];

    foreach ( $cart as $cart_key => $cart_value ){
        WC()->cart->set_quantity( $cart_key, $cart_value['qty'], false );
        WC()->cart->calculate_totals();
    }

    ob_start();
    wc_get_template('checkout/only-items.php');
    $woocommerce_items = ob_get_clean();
    wp_send_json(
        array(
            'items' => $woocommerce_items
        )
    );
}
