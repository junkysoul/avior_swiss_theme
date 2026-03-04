<?php

add_action('wp_ajax_set_customer_cookie', 'set_customer_cookie');
add_action('wp_ajax_nopriv_set_customer_cookie', 'set_customer_cookie');
function set_customer_cookie(){

    $data = array();
    $userID = get_current_user_id();

    $keys = array(
        'necessary_cookie',
        'customer_preferences_cookie',
        'targeting_cookie'
    );

    foreach ($keys as $key){
        if(isset($_POST[$key])){
            setcookie($key, $_POST[$key], time() + 60*60*24*90, '/');
            if($userID){
                update_user_meta($userID, $key, $_POST[$key]);
            }
            $data[$key] = $_POST[$key];
        }
    }

    wp_send_json($data);
}