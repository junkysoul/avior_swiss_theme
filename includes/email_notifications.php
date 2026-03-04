<?php

function aviorSender($templateType, $order = false, $orderID = false, $user = false, $userID = false, $userEmail = false, $adminEmail = false){

    $templates = composeEmail($templateType, $order, $user);

    $adminMailSubject = $templates['admin']['subject'];
    if($templateType == 'complete_woocommerce_order'){
        $adminMailSubject .= ' #'.$orderID;
    }
    $adminMailBody = $templates['admin']['body'];


    $userMailSubject = $templates['user']['subject'];
    if($templateType == 'complete_woocommerce_order'){
        $userMailSubject .= ' #'.$orderID;
    }
    $userMailBody = $templates['user']['body'];

    $adminMailSubject = str_replace('{site_title}', 'AVIOR SWISS', $adminMailSubject);
    $userMailSubject = str_replace('{site_title}', 'AVIOR SWISS', $userMailSubject);

    if($orderID){
        $adminMailSubject = str_replace('{order_number}', $orderID, $adminMailSubject);
        $userMailSubject = str_replace('{order_number}', $orderID, $userMailSubject);
    }

    if(!$userEmail){
        if(($templateType == 'complete_woocommerce_order' || $templateType == 'new_woocommerce_order') && $order){
            $userEmail = $order->get_billing_email();
        }
    }

    if(!$adminEmail){
        $adminEmail = get_option('admin_email');
    }

    $headers = array(
        'content-type: text/html',
    );

    $result = false;

    if($adminMailBody && $adminEmail){
        $result = wp_mail($adminEmail, $adminMailSubject, $adminMailBody, $headers);
    }
    if($userMailBody && $userEmail){
        $result = wp_mail($userEmail, $userMailSubject, $userMailBody, $headers);
    }

    return $result;

}


function composeEmail($type = 'avior_order', $order = false, $user = false, $userID = false){

    $mailTemplates = array(

        'avior_order' => array(
            'admin' => array(
                'subject' => 'Anfrage über Webseite',
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'admin_avior_order_content',
                    'footer',
                )
            ),

            'user' => array(
                'subject' => 'Kontaktaufnahme mit AVIOR SWISS AG',
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'user_avior_order_content',
                    'zoom_shop_button',
                    'before_footer_social',
                    'footer',
                )
            ),
        ),

        'avior_zoe_order' => array(
            'admin' => array(
                'subject' => 'Anfrage über Webseite',
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'admin_avior_zoe_order_content',
                    'footer',
                )
            ),

            'user' => array(
                'subject' => 'Kontaktaufnahme mit AVIOR SWISS AG',
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'user_avior_order_content',
                    'zoom_shop_button',
                    'before_footer_social',
                    'footer',
                )
            ),
        ),

        'new_woocommerce_order' => array(
            'admin' => array(
                'subject' => __( "[{site_title}]: New order #{order_number}", 'woocommerce' ),
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'order_details',
                    'addresses',
                    'margin-middle',
                    'zoom_shop_button',
                    'before_footer_social',
                    'footer',
                )
            ),
            'user' => array(
                'subject' => __( 'Your {site_title} order has been received!', 'woocommerce' ),
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'order_details',
                    'addresses',
                    'margin-middle',
                    'zoom_shop_button',
                    'before_footer_social',
                    'footer',
                )
            ),
        ),

        'complete_woocommerce_order' => array(
            'admin' => array(
                'subject' => __('Completed order', 'woocommerce'),
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'order_details',
                    'addresses',
                    'margin-middle',
                    'zoom_shop_button',
                    'before_footer_social',
                    'footer',
                )
            ),
            'user' => array(
                'subject' => __('Completed order', 'woocommerce'),
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'order_details',
                    'addresses',
                    'margin-middle',
                    'zoom_shop_button',
                    'before_footer_social',
                    'footer',
                )
            ),
        ),

        'new_user_register' => array(
            'user' => array(
                'subject' => __('Register', 'woocommerce'),
                'parts' => array(
                    'blue-header',
                    'register_user_part',
                    'before_footer_social',
                    'footer',
                )
            ),
        ),

        'change_password' => array(
            'user' => array(
                'subject' => __("Password Reset Request for {site_title}", 'woocommerce'),
                'parts' => array(
                    'blue-header',
                    'change_password_user_part',
                    'before_footer_social',
                    'footer',
                )
            ),
        ),

        'successfully_changed_password' => array(
            'user' => array(
                'subject' => __("Password Reset Request for {site_title}", 'woocommerce'),
                'parts' => array(
                    'blue-header',
                    'successfully_changed_password_user_part',
                    'before_footer_social',
                    'footer',
                )
            ),
        ),

        'support_ticket' => array(
            'admin' => array(
                'subject' => 'Support ticket',
                'parts' => array(
                    'blue-header',
                    'margin-middle',
                    'support_ticket',
                    'footer',
                )
            ),
        ),

    );

    $result = array(
        'admin' => array(
            'subject' => '',
            'body' => ''
        ),
        'user' => array(
            'subject' => '',
            'body' => ''
        )
    );

    if(array_key_exists($type, $mailTemplates)){

        $templates = $mailTemplates[$type];

        if(is_array($templates) && count($templates)){

            foreach ($templates as $k=>$v){

                if($k == 'admin' || $k == 'user'){

                    if($k == 'admin'){
                        $is_admin = true;
                    } else {
                        $is_admin = false;
                    }

                    if(array_key_exists('subject', $v)){
                        $result[$k]['subject'] = $v['subject'];
                    }

                    if(array_key_exists('parts', $v) && is_array($v['parts'])){
                        foreach ($v['parts'] as $part){
                            ob_start();
                            get_template_part( 'mail-templates/parts/'.$part, null, array( 'order' => $order, 'is_admin' => $is_admin, 'user' => $user ));
                            $result[$k]['body'] .= ob_get_clean();
                        }
                    }

                }

            }

        }

    }

    return $result;
}

// sending customer and admin emails
add_action( 'woocommerce_checkout_order_created', 'avior_woocommerce_mails');
function avior_woocommerce_mails($order){
    $orderID = $order->get_id();
    $paymentMethod = $order->get_payment_method();
    $templateType = 'new_woocommerce_order';

    aviorSender($templateType, $order, $orderID);
}

add_action('woocommerce_order_status_completed_notification', 'avior_woocommerce_mails_complete', 11, 2);
function avior_woocommerce_mails_complete($orderID, $order = false){
    if ($orderID && ! is_a( $order, 'WC_Order')) {
        $order = wc_get_order( $orderID );
    }
    $paymentMethod = $order->get_payment_method();
    $templateType = 'complete_woocommerce_order';

    aviorSender($templateType, $order, $orderID);
}
