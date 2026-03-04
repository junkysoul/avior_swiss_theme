<?php

/**
 * Track user woocommerce viewed products.
 */
function wc_track_product_views() {

    if( ! is_singular( 'product' ) || is_active_widget( false, false, 'woocommerce_recently_viewed_products', true ) ) {
        return;
    }

    global $post;

    if ( empty( $_COOKIE['woocommerce_recently_viewed'] ) ) {
        $viewed_products = array();
    } else {
        $viewed_products = wp_parse_id_list( (array) explode( '|', wp_unslash( $_COOKIE['woocommerce_recently_viewed'] ) ) );
    }

    $keys = array_flip( $viewed_products );

    if ( isset( $keys[ $post->ID ] ) ) {
        unset( $viewed_products[ $keys[ $post->ID ] ] );
    }

    array_unshift($viewed_products, $post->ID);

    if ( count( $viewed_products ) > 15 ) {
        array_shift( $viewed_products );
    }

    wc_setcookie( 'woocommerce_recently_viewed', implode( '|', $viewed_products ) );

}
add_action( 'template_redirect', 'wc_track_product_views', 20 );
