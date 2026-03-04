<?php

add_action( 'woocommerce_admin_order_data_after_billing_address', 'user_gender_field_display_admin_order_meta', 10, 1 );
function user_gender_field_display_admin_order_meta($order){
    if(get_post_meta( $order->get_id(), 'user_gender', true )){
        echo '<p><strong>'.__('User gender').':</strong> ' . get_post_meta( $order->get_id(), 'user_gender', true ) . '</p>';
    }
    if(get_post_meta( $order->get_id(), 'language', true )){
        echo '<p><strong>'.__('Language').':</strong> <span style="text-transform: uppercase">' . get_post_meta( $order->get_id(), 'language', true ) . '</span></p>';
    }
}
