<?php

add_action('wp_ajax_avior_support_ticket', 'avior_support_ticket');
add_action('wp_ajax_nopriv_avior_support_ticket', 'avior_support_ticket');

function avior_support_ticket() {

    $data = array();
    $errorMessage = get_option('notices_register_something_went_wrong_'.currentLanguageSlug());
    $successMessage = get_option('notices_popups_we_will_contact_you_as_soon_as_possible_'.currentLanguageSlug());

    $data['result'] = 'error';
    $data['message'] = $errorMessage;

    if (!empty($_POST) && isset($_POST['order_id']) && $_POST['order_id']) {

        $headers = array(
            'content-type: text/html',
        );

        $orderID = $_POST['order_id'];
        $orderID = intval($orderID);

        $adminEmail = get_option('admin_email');
        $adminEmail = trim($adminEmail);

        $templates = composeEmail('support_ticket');
        $adminMailSubject = $templates['admin']['subject'];
        $adminMailBody = $templates['admin']['body'];

        $adminMailBody = str_replace('{{order_id}}', $orderID, $adminMailBody);
        $adminMailBody = str_replace('{{order_link}}', get_edit_post_link($orderID), $adminMailBody);


        if(isset($_POST['phone']) && $_POST['phone']){
            $phone = $_POST['phone'];
            $phone = trim($phone);
        } else {
            $phone = '-';
        }
        $adminMailBody = str_replace('{{phone}}', $phone, $adminMailBody);

        if(isset($_POST['subject']) && $_POST['subject']){
            $subject = $_POST['subject'];
            $subject = trim($subject);
        } else {
            $subject = '-';
        }
        $adminMailBody = str_replace('{{subject}}', $subject, $adminMailBody);

        if(isset($_POST['message']) && $_POST['message']){
            $message = $_POST['message'];
            $message = trim($message);
        } else {
            $message = '-';
        }
        $adminMailBody = str_replace('{{message}}', $message, $adminMailBody);

        $language = get_post_meta($orderID, 'language', true);
        if(!$language){
            $language = '-';
        }
        $adminMailBody = str_replace('{{language}}', $language, $adminMailBody);

        $result = wp_mail(array($adminEmail), $adminMailSubject, $adminMailBody, $headers);

        if($result){
            $data['result'] = 'success';
            $data['message'] = $successMessage;
            $data['order_id'] = $orderID;
        }

    }

    wp_send_json($data);
}
