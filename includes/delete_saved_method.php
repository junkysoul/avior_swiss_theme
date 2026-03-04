<?php

add_action('wp_ajax_delete_saved_method', 'delete_saved_method');
add_action('wp_ajax_nopriv_delete_saved_method', 'delete_saved_method');

function delete_saved_method(){

    $data = array();

    if(isset($_POST['token_id'])){

        $token_id = $_POST['token_id'];
        $token_id = intval($token_id);

        if($token_id){
            wc_nocache_headers();
            $token = WC_Payment_Tokens::get($token_id);
            if ( is_null( $token ) || get_current_user_id() !== $token->get_user_id()) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
                $data['result'] = 'error';
                $data['message'] = __( 'Invalid payment method.', 'woocommerce' );
            } else {
                WC_Payment_Tokens::delete($token_id);
                $data['result'] = 'success';
                $data['message'] = __( 'Payment method deleted.', 'woocommerce' );
            }
        }
    }
    wp_send_json($data);

}
