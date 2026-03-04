<?php

add_action('wp_ajax_avior_ajax_add_to_cart', 'avior_ajax_add_to_cart');
add_action('wp_ajax_nopriv_avior_ajax_add_to_cart', 'avior_ajax_add_to_cart');

function avior_ajax_add_to_cart(){

    $product_id = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['productID']));
    $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
    $variation_id = absint($_POST['variationID']);
    $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity);
    $product_status = get_post_status($product_id);

    $data = array();

    if($variation_id){
        $stock_status = get_post_meta($variation_id, '_stock_status', true);
    } else {
        $stock_status = get_post_meta($product_id, '_stock_status', true);
    }
    if($stock_status == 'outofstock'){
        $data['result'] = 'error';
        $data['reason'] = 'outofstock';
        wp_send_json($data);
        return;
    }

    $desktop = 'yes';
    if(isset($_POST['desktop'])){
        $desktop = $_POST['desktop'];
    }

    $quantityRes = 0;
    $quantities = WC()->cart->get_cart_item_quantities();
    if(isset($quantities[$product_id])){
        $quantityRes = $quantities[$product_id] + $quantity;
    } else if(isset($quantities[$variation_id])) {
        $quantityRes = $quantities[$variation_id] + $quantity;
    }
    if($quantityRes > 10){
        $data['result'] = 'error';
        $data['reason'] = 'to_much';
        wp_send_json($data);
        return;
    }

    if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity, $variation_id) && 'publish' === $product_status) {

        $data['result'] = 'success';
        $data['quantity'] = WC()->cart->get_cart_contents_count();
        if($desktop){
            ob_start();
            get_template_part( 'template-parts/cart-popup');
            $data['content'] = ob_get_clean();
        }

    } else {
        $data['result'] = 'error';
        $data['product_url'] = apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id);
    }

    wp_send_json($data);

}
