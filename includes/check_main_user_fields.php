<?php

add_action('wp_ajax_check_main_user_fields', 'check_main_user_fields');
add_action('wp_ajax_nopriv_check_main_user_fields', 'check_main_user_fields');
function check_main_user_fields() {

    $posted_data = array();
    parse_str($_POST['dataFields'], $posted_data);

    $fieldset_key = 's';
    $languageSlug = pll_current_language();

    $errors = array();
    $data = array();


    $key = $fieldset_key.'_first_name';
    $name = esc_html(get_option('user_fields_personal_data_first_name_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }

    $key = $fieldset_key.'_last_name';
    $name = esc_html(get_option('user_fields_personal_data_last_name_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_address_1';
    $name = esc_html(get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_postcode';
    $name = esc_html(get_option('user_fields_personal_data_postal_code_'.$languageSlug));
    if(postcodeValidation($posted_data, $key, $name)){
        $errors[] = postcodeValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_city';
    $name = esc_html(get_option('user_fields_personal_data_city_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_email';
    $name = esc_html(get_option('user_fields_personal_data_email_'.$languageSlug));
    if(emailValidation($posted_data, $key, $name)){
        $errors[] = emailValidation($posted_data, $key, $name);
    }

    $fieldset_key = 'b';

    $key = $fieldset_key.'_first_name';
    $name = esc_html(get_option('user_fields_personal_data_first_name_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }

    $key = $fieldset_key.'_last_name';
    $name = esc_html(get_option('user_fields_personal_data_last_name_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_address_1';
    $name = esc_html(get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_postcode';
    $name = esc_html(get_option('user_fields_personal_data_postal_code_'.$languageSlug));
    if(postcodeValidation($posted_data, $key, $name)){
        $errors[] = postcodeValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_city';
    $name = esc_html(get_option('user_fields_personal_data_city_'.$languageSlug));
    if(requiredFieldValidation($posted_data, $key, $name)){
        $errors[] = requiredFieldValidation($posted_data, $key, $name);
    }


    $key = $fieldset_key.'_email';
    $name = esc_html(get_option('user_fields_personal_data_email_'.$languageSlug));
    if(emailValidation($posted_data, $key, $name)){
        $errors[] = emailValidation($posted_data, $key, $name);
    }


    $key = 'billing_phone';
    $name = esc_html(get_option('user_fields_personal_data_phone_'.$languageSlug));
    if(phoneValidation($posted_data, $key, $name)){
        $errors[] = phoneValidation($posted_data, $key, $name);
    }


    if($errors){
        $message = '<ul class="woocommerce-error" role="alert"><li>'.$errors[0].'</li></ul>';
        $data['result'] = 'failure';
        $data['message'] = $message;
    } else {
        $data['result'] = 'success';
    }

    wp_send_json(
        $data
    );
}