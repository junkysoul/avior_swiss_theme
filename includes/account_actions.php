<?php

add_action('wp_ajax_avior_account_save_data', 'avior_account_save_data');
add_action('wp_ajax_nopriv_avior_account_save_data', 'avior_account_save_data');
function avior_account_save_data(){

    $languageSlug = pll_current_language();
    $userID = get_current_user_id();

    $data = $_POST;

    unset($data['action']);

    $dataKeys = array(
        'first_name',
        'last_name',
        'billing_first_name',
        'billing_last_name',
        'billing_address_1',
        'billing_company',
        'billing_postcode',
        'billing_city',
        'billing_email',
        'billing_phone',

        'shipping_first_name',
        'shipping_last_name',
        'shipping_address_1',
        'shipping_company',
        'shipping_postcode',
        'shipping_city',
    );

    $errors = array();
    $result = array();

    $saveArray = array();

    foreach ($data as $key=>$value){

        if(in_array($key, $dataKeys)){
            $saveArray[$key] = $value;
        }

        if($key == 'billing_first_name' || $key == 'shipping_first_name' || $key == 'first_name'){
            $name = esc_html(get_option('user_fields_personal_data_first_name_'.$languageSlug));
            if(requiredFieldValidation($data, $key, $name)){
                $errors[] = requiredFieldValidation($data, $key, $name);
            }
        } else if($key == 'billing_last_name' || $key == 'shipping_last_name' || $key == 'last_name'){
            $name = esc_html(get_option('user_fields_personal_data_last_name_'.$languageSlug));
            if(requiredFieldValidation($data, $key, $name)){
                $errors[] = requiredFieldValidation($data, $key, $name);
            }
        } else if($key == 'billing_address_1' || $key == 'shipping_address_1'){
            $name = esc_html(get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug));
            if(requiredFieldValidation($data, $key, $name)){
                $errors[] = requiredFieldValidation($data, $key, $name);
            }
        } else if($key == 'billing_postcode' || $key == 'shipping_postcode'){
            $name = esc_html(get_option('user_fields_personal_data_postal_code_'.$languageSlug));
            if(postcodeValidation($data, $key, $name)){
                $errors[] = postcodeValidation($data, $key, $name);
            }
        } else if($key == 'billing_city' || $key == 'shipping_city'){
            $name = esc_html(get_option('user_fields_personal_data_city_'.$languageSlug));
            if(requiredFieldValidation($data, $key, $name)){
                $errors[] = requiredFieldValidation($data, $key, $name);
            }
        } else if($key == 'billing_email'){
            $name = esc_html(get_option('user_fields_personal_data_email_'.$languageSlug));
            if(emailValidation($data, $key, $name)){
                $errors[] = emailValidation($data, $key, $name);
            }
        } else if($key == 'billing_phone'){
            $name = esc_html(get_option('user_fields_personal_data_phone_'.$languageSlug));
            if(phoneValidation($data, $key, $name)){
                $errors[] = phoneValidation($data, $key, $name);
            }
        }
    }

    if($errors){
        $result['result'] = 'error';
        $result['message'] = $errors[0];
    } else {
        foreach ($saveArray as $key=>$value){
            update_user_meta($userID, $key, $value);
        }
        $result['result'] = 'success';

        if(array_key_exists('type', $data) && $data['type'] == 'personal'){
            $message = esc_html(get_option('notices_myaccount_your_contact_information_was_successfully_changed_'.$languageSlug));
        } else {
            $message = esc_html(get_option('notices_myaccount_new_address_was_successfully_added_'.$languageSlug));
        }
        $result['message'] = $message;
    }

    wp_send_json($result);

}

