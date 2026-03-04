<?php

add_filter( 'woocommerce_get_endpoint_url', 'avior_payments_account_endpoint', 10, 4 );
function avior_payments_account_endpoint( $url, $endpoint, $value, $permalink ){
    if($endpoint === 'payment-methods') {
        $url = get_permalink( wc_get_page_id( 'myaccount' ) );
    }
    return $url;
}
