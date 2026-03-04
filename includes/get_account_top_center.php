<?php

add_action('wp_ajax_get_account_top_center', 'get_account_top_center');
add_action('wp_ajax_nopriv_get_account_top_center', 'get_account_top_center');

function get_account_top_center(){
    ob_start();
    get_template_part( 'template-parts/account-top-center');
    $data['content'] = ob_get_clean();
    wp_send_json($data);
}
