<?php

add_action('wp_ajax_avior_reset_password', 'avior_reset_password');
add_action('wp_ajax_nopriv_avior_reset_password', 'avior_reset_password');
function avior_reset_password(){

    $data = array();
    $data['redirect'] = get_permalink(get_option('woocommerce_myaccount_page_id'));
    $data['something_wrong'] = get_option('notices_register_something_went_wrong_'.currentLanguageSlug());
    $new_pass = '';
    $repeat_pass = '';

    $reset_login = '';
    $reset_key = '';

    if(isset($_POST['new_pass'])){
        $new_pass = $_POST['new_pass'];
    }
    if(isset($_POST['repeat_pass'])){
        $repeat_pass = $_POST['repeat_pass'];
    }

    if(isset($_POST['reset_login'])){
        $reset_login = $_POST['reset_login'];
    }
    if(isset($_POST['reset_key'])){
        $reset_key = $_POST['reset_key'];
    }

    $error = '';

    if($new_pass === ''){
        $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html(get_option('login_register_login_register_new_password_'.currentLanguageSlug())) . '</strong>' );
    } else if($repeat_pass === ''){
        $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html(get_option('login_register_login_register_repeat_new_password_'.currentLanguageSlug())) . '</strong>' );
    } else if(strlen($new_pass) < 6 || strlen($repeat_pass) < 6){
        $error = get_option('notices_register_password_count_of_characters_' .currentLanguageSlug());
    } else if($new_pass != $repeat_pass){
        $error = get_option('notices_register_passwords_are_not_equal_' .currentLanguageSlug());
    } else if(strpos($new_pass, ' ') !== false || strpos($repeat_pass, ' ') !== false){
        $error = get_option('notices_checkout_password_should_not_contain_placeholder_' .currentLanguageSlug());
    }

    if(!$error){
        if($reset_key == 'logged' && get_current_user_id()){
            $user = wp_get_current_user();
            wp_set_password($new_pass, $user->ID);
            loginUser($user);
            $data['result'] = 'success';
            $data['message'] = get_option('notices_register_something_went_wrong_'.currentLanguageSlug());

            $templateType = 'successfully_changed_password';
            aviorSender($templateType, $order = false, $orderID = false, $user, $userID = false, $user->user_email, get_option('mail_to'));

        } else {
            $user = check_password_reset_key($reset_key, $reset_login);
            if($user && (get_current_user_id() == $user->ID || get_current_user_id() === 0)){
                wp_set_password($new_pass, $user->ID);
                loginUser($user);
                $data['result'] = 'success';
                $data['message'] = get_option('notices_register_password_was_successfully_changed_'.currentLanguageSlug());
                $templateType = 'successfully_changed_password';
                aviorSender($templateType, $order = false, $orderID = false, $user, $userID = false, $user->user_email, get_option('mail_to'));

            } else {
                $data['result'] = 'failure';
                $data['errors'] = array('error' => get_option('notices_register_something_went_wrong_'.currentLanguageSlug()));
            }
        }
    } else {
        $data['result'] = 'failure';
        $data['errors'] = array('error' => $error);
    }

    wp_send_json($data);
}


add_action('wp_ajax_register_actions', 'register_actions');
add_action('wp_ajax_nopriv_register_actions', 'register_actions');
function register_actions(){

    $links = array(
        'home' => '/',
        'cart' => wc_get_cart_url(),
        'account' => get_permalink(get_option('woocommerce_myaccount_page_id')),
        'checkout' => wc_get_checkout_url(),
        'shop' => apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))
    );

    $data = array();

    $redirect = '';
    $action = '';
    $email = '';
    $password = '';
    $firstName = '';
    $lastName = '';

    $subscribe = '';

    if(isset($_POST['redirect'])){
        $redirect = $_POST['redirect'];
    }
    if(isset($_POST['regAction'])){
        $action = $_POST['regAction'];
    }
    if(isset($_POST['subscribe'])){
        $subscribe = $_POST['subscribe'];
    }
    if(isset($_POST['email'])){
        $email = $_POST['email'];
        $email = sanitize_user($email);
    }
    if(isset($_POST['password'])){
        $password = $_POST['password'];
    }
    if(isset($_POST['firstName'])){
        $firstName = $_POST['firstName'];
        $firstName = trim($firstName);
    }
    if(isset($_POST['lastName'])){
        $lastName = $_POST['lastName'];
        $lastName = trim($lastName);
    }

    $redirect = getByKey($links, $redirect);

    if(!$redirect){
        $redirect = $links['account'];
    }

    $data['redirect'] = $redirect;
    $data['something_wrong'] = get_option('notices_register_something_went_wrong_'.currentLanguageSlug());

    if($action == 'login'){

        $user = wp_authenticate($email, $password);
        $data['user'] = $user;
        if(!is_wp_error($user) && $user){
            loginUser($user);
            $data['result'] = 'success';
        } else {
            $data['result'] = 'failure';
            if($user->errors){
                $data['errors'] = $user->errors;
            }
        }

    } else if($action == 'register'){

        $error = '';

        if(get_current_user_id()){
            $error = get_option('notices_register_you_are_logged_in_' .currentLanguageSlug());
        } else if($firstName === ''){
            $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html(get_option('user_fields_personal_data_first_name_'.currentLanguageSlug())) . '</strong>' );
        } else if($lastName === ''){
            $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html(get_option('user_fields_personal_data_last_name_'.currentLanguageSlug())) . '</strong>' );
        } else if($email === ''){
            $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html(get_option('user_fields_personal_data_email_'.currentLanguageSlug())) . '</strong>' );
        } else if(!is_email($email)){
            $error = sprintf( __( 'Invalid %s', 'woocommerce' ), esc_html(get_option('user_fields_personal_data_email_'.currentLanguageSlug())) );
        } else if($password === ''){
            $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html(get_option('user_fields_personal_data_password_'.currentLanguageSlug())) . '</strong>' );
        } else if(strlen($password) < 6){
            $error = get_option('notices_register_password_count_of_characters_' .currentLanguageSlug());
        } else if(strpos($password, ' ') !== false){
            $error = get_option('notices_checkout_password_should_not_contain_placeholder_' .currentLanguageSlug());
        }

        if(!$error && $email){
            if(get_user_by_email($email)){
                $error = __( 'This email address is already registered.', 'woocommerce' );
            }
        }

        if(!$error){
            $userdata = array(
                'user_login' => $email,
                'user_pass' => $password,
                'user_email' => $email,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'display_name' => $firstName,
                'role' => 'customer'
            );
            $userID = wp_insert_user($userdata);
            if(!is_wp_error($userID) && $userID){
                if($subscribe){
                    update_user_meta($userID, 'news_subscriber', '1');
                }
                $user = get_user_by('id', $userID);
                loginUser($user);
                $data['result'] = 'success';

                $templateType = 'new_user_register';
                aviorSender($templateType, $order = false, $orderID = false, $user, $userID = false, $email, get_option('mail_to'));

            } else {
                $data['result'] = 'failure';
                if($userID->errors){
                    $data['errors'] = $userID->errors;
                }
            }
        } else {
            $data['result'] = 'failure';
            $data['errors'] = array('error' => $error);
        }

    } else if($action == 'restore'){
        $error = '';
        if($email === ''){
            $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html(get_option('user_fields_personal_data_email_'.currentLanguageSlug())) . '</strong>' );
        } else if(!is_email($email)){
            $error = sprintf( __( 'Invalid %s', 'woocommerce' ), esc_html(get_option('user_fields_personal_data_email_'.currentLanguageSlug())) );
        }

        if(!$error){
            if($user = get_user_by('email', $email)){
                $templateType = 'change_password';
                aviorSender($templateType, $order = false, $orderID = false, $user, $userID = false, $email, get_option('mail_to'));
                $data['result'] = 'success';
                $data['message'] = sprintf( __( 'A password reset link was emailed to %s.' ), $email );
            } else {
                $error = __( 'Unknown email address. Check again or try your username.' );
            }
        }
        if($error){
            $data['result'] = 'failure';
            $data['errors'] = array('error' => $error);
        }
    }

    wp_send_json($data);

}