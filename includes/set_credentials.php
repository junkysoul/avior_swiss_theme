<?php

require_once '../../../../wp-config.php';

require_once ABSPATH.'libs/google-api-php-client/vendor/autoload.php';

$redirectUri = get_template_directory_uri().'/includes/set_credentials.php';

$client = new Google\Client();

$client->setApplicationName('Avior product mailer');
$client->setAccessType('offline');

$clientID = get_option('avior_order_client_id');
$clientSecret = get_option('avior_order_client_secret');

$client->setClientId($clientID);
$client->setClientSecret($clientSecret);

$client->setRedirectUri($redirectUri);
$client->setIncludeGrantedScopes(true);
$client->setScopes("https://mail.google.com/");

$access_token = get_option('avior_order_access_token');
$refresh_token = get_option('avior_order_refresh_token');
$created = get_option('avior_order_created');
$expires_in = get_option('avior_order_expires_in');
$token_type = get_option('avior_order_token_type');

$created = intval($created);
$expires_in = intval($expires_in);

if (isset($_GET['code'])) {
    $token_data = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    setTokensData($token_data, 'avior_order_');
}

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

if(!$refresh_token){
    $auth_url = $client->createAuthUrl();
    header('Location: '.$auth_url);
}

if(get_option('avior_order_refresh_token')){
    header('Location: /wp-admin/edit.php?post_type=avior_order&page=avior_order_mailer_settings');
} else {
    echo '<p>something wrong</p>';
}






