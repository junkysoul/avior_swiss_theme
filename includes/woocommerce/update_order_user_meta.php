<?php

add_action('woocommerce_checkout_update_user_meta', 'checkout_gender_field_update_user_data');
function checkout_gender_field_update_user_data( $user_id ) {
    if(isset($_POST['user_gender'])){
        if($user_id){
            update_user_meta( $user_id, 'user_gender', esc_attr($_POST['user_gender']));
        } else {
            setcookie('user_gender', $_POST['user_gender'], time()+60*60*24*7);
        }
    }
}

add_action('woocommerce_checkout_update_order_meta', 'checkout_gender_field_update_order_meta');
function checkout_gender_field_update_order_meta($order_id) {
    update_post_meta( $order_id, 'language', currentLanguageSlug());
    pll_set_post_language($order_id, currentLanguageSlug());
    if ($_POST['user_gender']) update_post_meta( $order_id, 'user_gender', esc_attr($_POST['user_gender']));
}
