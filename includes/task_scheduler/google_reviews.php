<?php

require_once '../../../../../wp-config.php';

require_once ABSPATH.'/libs/google-api-php-client/vendor/autoload.php';


$clientID = $_ENV['GOOGLE_CLIENT_ID'];
$clientSecret = $_ENV['GOOGLE_SECRET'];
$redirectUri = get_template_directory_uri().'/includes/task_scheduler/google_reviews.php';

$client = new Google\Client();

$client->setApplicationName('Avior website reviews');
$client->setAccessType('offline');

$client->setClientId($clientID);
$client->setClientSecret($clientSecret);

$client->setRedirectUri($redirectUri);
$client->setIncludeGrantedScopes(true);

$scopes = array(
    'https://www.googleapis.com/auth/business.manage',
);

$client->setScopes(implode(' ', $scopes));

if (isset($_GET['code'])) {
    $token_data = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    setTokensData($token_data);
}

$access_token = get_option('google_reviews_access_token');
$refresh_token = get_option('google_reviews_refresh_token');
$created = get_option('google_reviews_created');
$expires_in = get_option('google_reviews_expires_in');
$token_type = get_option('google_reviews_token_type');

$created = intval($created);
$expires_in = intval($expires_in);

$expired = false;
if(time() > ($created + $expires_in)){
    $expired = true;
}

if(($expired || !$access_token) && $refresh_token){
    $creds = $client->fetchAccessTokenWithRefreshToken($refresh_token);
    if(is_array($creds) && array_key_exists('access_token', $creds)){
        setTokensData($creds);
        $access_token = get_option('google_reviews_access_token');
    }
}

if(!$refresh_token){
    $auth_url = $client->createAuthUrl();
    header('Location: ' . $auth_url);
    exit;
}

$accountID = $_ENV['ACCOUNT_ID'];
$locationID = $_ENV['ACCOUNT_LOCATION'];

$accountsDataEndpoint = 'https://mybusinessaccountmanagement.googleapis.com/v1/accounts';
$accountsLocationsDataEndpoint = 'https://mybusinessbusinessinformation.googleapis.com/v1/accounts/'.$accountID.'/locations?readMask=name';

$reviewsDataEndpoint = 'https://mybusiness.googleapis.com/v4/accounts/'.$accountID.'/locations/'.$locationID.'/reviews';

$reviews = getGoogleReviews($reviewsDataEndpoint, $access_token);

$ratingAssoc = array(
    'ONE'   => 1,
    'TWO'   => 2,
    'THREE' => 3,
    'FOUR'  => 4,
    'FIVE'  => 5,
);

if(is_array($reviews) && count($reviews)){

    clearTable('wp_avior_google_reviews');

    foreach ($reviews as $review){
        $reviewId = getByKey($review, 'reviewId');

        $reviewer = getByKey($review, 'reviewer');
        $profilePhotoUrl = getByKey($reviewer, 'profilePhotoUrl');
        $displayName = getByKey($reviewer, 'displayName');

        $starRating = getByKey($review, 'starRating');
        $starRating = getByKey($ratingAssoc, $starRating);
        if(!$starRating){
            $starRating = 5;
        }

        $updateTime = getByKey($review, 'updateTime');
        $updateTime = strtotime($updateTime);

        $reviewName = getByKey($review, 'name');
        $comment = getByKey($review, 'comment');

        $data = array(
            'review_id' => $reviewId,
            'review_name' => $reviewName,
            'user_name' => $displayName,
            'user_thumbnail' => $profilePhotoUrl,
            'rating' => $starRating,
            'date' => $updateTime,
            'snippet' => $comment,
        );

        insertGoogleReview($data);
    }
}












