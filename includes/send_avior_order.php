<?php

require_once ABSPATH.'libs/google-api-php-client/vendor/autoload.php';

use Google\Client;
use Google\Service\Gmail;

function avior_product_send($recipient, $subject, $messageHtml){

    $access_token = get_option('avior_order_access_token');
    $refresh_token = get_option('avior_order_refresh_token');
    $created = get_option('avior_order_created');
    $expires_in = get_option('avior_order_expires_in');
    $token_type = get_option('avior_order_token_type');
    $clientID = get_option('avior_order_client_id');
    $clientSecret = get_option('avior_order_client_secret');

    $creds = array(
        'access_token' => $access_token,
        'refresh_token' => $refresh_token,
        'created' => $created,
        'expires_in' => $expires_in,
        'token_type' => $token_type,
        'client_id' => $clientID,
        'client_secret' => $clientSecret
    );

    $redirectUri = 'https://dmitrybk.ru/set_credentials.php';

    $client = new Google\Client($creds);

    $client->setApplicationName('Avior order mailer');
    $client->setAccessType('offline');

    $client->setClientId($clientID);
    $client->setClientSecret($clientSecret);

    $client->setRedirectUri($redirectUri);
    $client->setIncludeGrantedScopes(true);
    $client->setScopes("https://mail.google.com/");
    $client->setPrompt("select_account consent");

    $created = intval($created);
    $expires_in = intval($expires_in);

    $expired = false;
    if(time() > ($created + $expires_in)){
        $expired = true;
    }

    if(($expired || !$access_token) && $refresh_token){
        $creds = $client->fetchAccessTokenWithRefreshToken($refresh_token);
        if(is_array($creds) && array_key_exists('access_token', $creds)){
            setTokensData($creds, 'avior_order_');
            $access_token = get_option('avior_order_access_token');
        }
    }

    $client->setAccessToken(get_option('avior_order_access_token'));

    try {

        @$service = new Gmail($client);
        $message = new Gmail\Message();
        $mimeMessage = "Mime version 1.0\r\n";
        $mimeMessage = "From: AVIOR SWISS <anfrage@avior-swiss.com>\r\n";
        $mimeMessage .= "To: <".$recipient.">\r\n";
        $mimeMessage .= "Subject: ".$subject."\r\n";
        $mimeMessage .= "Date: ".date(DATE_RFC2822)."\r\n";
        $mimeMessage .= "Content-type: multipart/alternate; boundary=test\r\n\r\n";
        $mimeMessage .= "Content-type: text/html\r\n";
        $mimeMessage .= "Content-Transfer-Encoding: base64\r\n\r\n";
        @$mimeMessage .= base64_encode($messageHtml)."\r\n";
        $encodedEmail = base64_encode($mimeMessage);

        $message->setRaw($encodedEmail);

        $message = $service->users_messages->send('me', $message);

    }

    catch (Exception $e){
        echo $e->getMessage();
    }
}

