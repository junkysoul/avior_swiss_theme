<?php

add_action('wp_ajax_delete_address', 'delete_address');
add_action('wp_ajax_nopriv_delete_address', 'delete_address');

function delete_address(){

    if(isset($_POST['type'])){
        $userID = get_current_user_id();
        $error = '';
        $type = $_POST['type'];
        if($type == 'billing'){

            update_user_meta($userID, 'billing_first_name', '');
            update_user_meta($userID, 'billing_last_name', '');
            update_user_meta($userID, 'billing_company', '');
            update_user_meta($userID, 'billing_address_1', '');
            update_user_meta($userID, 'billing_address_2', '');
            update_user_meta($userID, 'billing_city', '');
            update_user_meta($userID, 'billing_state', '');
            update_user_meta($userID, 'billing_postcode', '');
            update_user_meta($userID, 'billing_country', '');

        } else if($type == 'shipping') {

            update_user_meta($userID, 'shipping_first_name', '');
            update_user_meta($userID, 'shipping_last_name', '');
            update_user_meta($userID, 'shipping_company', '');
            update_user_meta($userID, 'shipping_address_1', '');
            update_user_meta($userID, 'shipping_address_2', '');
            update_user_meta($userID, 'shipping_city', '');
            update_user_meta($userID, 'shipping_state', '');
            update_user_meta($userID, 'shipping_postcode', '');
            update_user_meta($userID, 'shipping_country', '');
            update_user_meta($userID, 'billing_email', '');

        } else {
            $error = get_option('notices_register_something_went_wrong_'.currentLanguageSlug());
        }
    } else {
        $error = get_option('notices_register_something_went_wrong_'.currentLanguageSlug());
    }

    if(!$error){
        $message = get_option('notices_myaccount_address_was_successfully_removed_'.currentLanguageSlug());
        $data = array(
            'result' => 'success',
            'message' => $message
        );
    } else {
        $data = array(
            'result' => 'error',
            'message' => $error
        );
    }

    wp_send_json($data);
}
