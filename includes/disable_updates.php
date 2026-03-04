<?php

function remove_plugin_updates($value) {
   /* if( isset($value) && is_object($value) ) {
        if ( isset( $value->response['woocommerce-gateway-stripe/woocommerce-gateway-stripe.php'] ) ) {
            unset( $value->response['woocommerce-gateway-stripe/woocommerce-gateway-stripe.php'] );
        }
    }*/

    if( isset( $value->response['polylang/polylang.php'] ) ) {
        unset( $value->response['polylang/polylang.php'] );
    }

    unset($value->response['advanced-custom-fields-pro/acf.php']);
    return $value;
}
add_filter('site_transient_update_plugins', 'remove_plugin_updates');

add_filter( 'auto_core_update_send_email', 'wpb_stop_auto_update_emails', 10, 4 );
function wpb_stop_update_emails( $send, $type, $core_update, $result ) {
    if ( ! empty( $type ) && $type == 'success' ) {
        return false;
    }
    return true;
}

