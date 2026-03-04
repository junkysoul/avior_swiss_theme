<?php

function updateGoogleReviews(){
    require_once ('wp-content/themes/avior_swiss/includes/task_scheduler/google_reviews.php');
}

if (!wp_next_scheduled('update_google_reviews')) {
    wp_schedule_event( time(), 'daily', 'update_google_reviews' );
}
add_action ('update_google_reviews', 'updateGoogleReviews', 10);

function getGoogleReviews($endPoint, $token, $nextPageToken = ''){
    $reviews = array();
    $reviewsData = aviorCurl($endPoint, $token, false, $nextPageToken);
    if($reviewsData['code'] === 200){
        $response = $reviewsData['response'];
        $response = json_decode($response, true);
        if(is_array($response)){
            if (array_key_exists('reviews', $response) && is_array($response['reviews'])) {
                foreach ($response['reviews'] as $review){
                    $reviews[] = $review;
                }
            }
            if(array_key_exists('nextPageToken', $response)){
                $nextPageToken = $response['nextPageToken'];
                if($nextPageToken){
                    $reviewsTemp = getGoogleReviews($endPoint, $token, $nextPageToken);
                    foreach ($reviewsTemp as $review){
                        $reviews[] = $review;
                    }
                }
            }
        }

    }
    return $reviews;
}

function aviorCurl($endPoint, $token, $post = false, $nextPageToken = '', $bodyParams = array()){
    $curl = curl_init();

    if($nextPageToken){
        $endPoint .= '?pageToken='.$nextPageToken;
    }

    curl_setopt($curl, CURLOPT_URL, $endPoint);
    curl_setopt($curl, CURLOPT_POST, $post);

    if($post && count($bodyParams)){
        $bodyParams = http_build_query($bodyParams);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($curl, CURLOPT_POSTFIELDS, $bodyParams);
    }

    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);

    $headers = array(
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json',
    );
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($curl);
    $code = curl_getinfo($curl)['http_code'];
    curl_close($curl);

    return array('response' => $response, 'code' => $code);
}

function setTokensData($token_data, $prefix = 'google_reviews_'){
    if (is_array($token_data) && array_key_exists('access_token', $token_data)) {
        foreach ($token_data as $key => $value) {
            $key = $prefix . $key;
            update_option($key, $value);
        }
        echo '<p>tokens were set</p>';
    }
}

function insertGoogleReview($array = array()){
    if(count($array)){

        $review_id = addslashes(getByKey($array, 'review_id'));
        $review_name = getByKey($array, 'review_name');
        $review_link = getByKey($array, 'review_link');

        $user_name = addslashes(getByKey($array, 'user_name'));
        $user_link = getByKey($array, 'user_link');
        $user_thumbnail = getByKey($array, 'user_thumbnail');


        $rating = getByKey($array, 'rating');
        $date = getByKey($array, 'date');
        $snippet = addslashes(getByKey($array, 'snippet'));

        global $wpdb;
        $query = "INSERT INTO `wp_avior_google_reviews` (`ID`, `review_id`, `review_name`, `review_link`, `user_name`, `user_link`, `user_thumbnail`, `rating`, `date`, `snippet`) 
        VALUES (NULL, '{$review_id}', '{$review_name}', '{$review_link}', '{$user_name}', '{$user_link}', '{$user_thumbnail}', '{$rating}', '{$date}', '{$snippet}');";
        $wpdb->query($query);
    }
}

function requestReviews(){

    require_once ('wp-content/themes/avior_swiss/serp_api/google-search-results.php');
    require_once ('wp-content/themes/avior_swiss/serp_api/restclient.php');

    $data_id = '';
    $next = '';
    $api_key = $_ENV["REVIEWS_API_KEY"];

    $query = [
        "engine" => "google_maps",
        "q" => "avior swiss ag",
        "ll" => "@47.37024704102691, 8.54004137319349,15.1z",
        "type" => "search",
    ];

    $search = new GoogleSearch($api_key);
    $result = $search->get_json($query);
    if ($result) {
        $data_id = $result->place_results->data_id;
    }
    if ($data_id):

        $query = [
            "engine" => "google_maps_reviews",
            "data_id" => $data_id,
            "sort_by" => "newestFirst"
        ];

        $search = new GoogleSearch($api_key);
        $result = $search->get_json($query);

        if ($result):

            clearTable('wp_avior_google_reviews');

            if (property_exists($result, 'reviews')):
                $reviews = $result->reviews;

                if(is_array($reviews)):
                    foreach ($reviews as $review):

                        $user = getFromObjectByKey($review, 'user');
                        $userName = getFromObjectByKey($user, 'name');
                        $userLink = getFromObjectByKey($user, 'link');
                        $userThumbnail = getFromObjectByKey($user, 'thumbnail');

                        $link = getFromObjectByKey($review, 'link');
                        $rating = getFromObjectByKey($review, 'rating');
                        $date = getFromObjectByKey($review, 'date');
                        $snippet = getFromObjectByKey($review, 'snippet');

                        $r = array(
                            'user_name' =>  $userName,
                            'user_link' =>  $userLink,
                            'user_thumbnail' =>  $userThumbnail,
                            'review_link' =>  $link,
                            'rating' =>  $rating,
                            'date' => datetime_from_time_elapsed($date),
                            'snippet' =>  $snippet,
                        );

                        insertGoogleReview($r);

                    endforeach;
                endif;

            endif;

            if (property_exists($result, 'serpapi_pagination') && property_exists($result->serpapi_pagination, 'next')):
                $next = $result->serpapi_pagination->next;
            endif;


        endif;

    endif;
    if($next):
        getReviews($next, 0, $api_key);
    endif;
}

function getReviews($next_url = '', $count = 0, $api_key = ''){
    $count++;
    if($count <= 20){
        if($next_url){
            $next_url = $next_url.'&api_key='.$api_key;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $next_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($ch, CURLOPT_HEADER, false);
            $data = curl_exec($ch);
            $code = curl_getinfo($ch)['http_code'];
            curl_close($ch);
            if($data && $code == 200){

                $data = json_decode($data, ARRAY_A);
                if(array_key_exists('reviews', $data)){
                    $reviews = $data['reviews'];
                    if(is_array($reviews) && count($reviews)){
                        foreach ($reviews as $review){

                            $user = getByKey($review, 'user');
                            $userName = getByKey($user, 'name');
                            $userLink = getByKey($user, 'link');
                            $userThumbnail = getByKey($user, 'thumbnail');

                            $link = getByKey($review, 'link');
                            $rating = getByKey($review, 'rating');
                            $date = getByKey($review, 'date');
                            $snippet = getByKey($review, 'snippet');

                            $r = array(
                                'user_name' =>  $userName,
                                'user_link' =>  $userLink,
                                'user_thumbnail' =>  $userThumbnail,
                                'review_link' =>  $link,
                                'rating' =>  $rating,
                                'date' => datetime_from_time_elapsed($date),
                                'snippet' =>  $snippet,
                            );
                            insertGoogleReview($r);
                        }
                    }
                }

                if(array_key_exists('serpapi_pagination', $data) && array_key_exists('next', $data['serpapi_pagination'])){
                    $next_url = $data['serpapi_pagination']['next'];
                    if($data['serpapi_pagination']['next_page_token']){
                        getReviews($next_url, $count, $api_key);
                    }
                }
            }
        }
    }
}

function getReviewsFromTable(){
    global $wpdb;
//    $wpdb_main = new wpdb( 'root', 'root', 'avior', 'localhost' );
//
//    if(!empty($wpdb_main->error))
//        return array();

    $query = "SELECT * FROM `wp_avior_google_reviews` WHERE `rating` >= 4 ORDER BY ID ASC";
    return $wpdb->get_results($query, ARRAY_A);
}

function getOriginalText($string){
    mb_internal_encoding('UTF-8');
    if(strpos($string, '(Original)') !== false){
        $offset = strpos($string, '(Original)');
        $string = substr($string, $offset, strlen($string));
        $string = str_replace('(Original)', '', $string);
        $string = trim($string);
    }

    if(strpos($string, '(Translated by Google)') !== false){
        $offset = strpos($string, '(Translated by Google)');
        if($offset != 0){
            $string = substr($string, 0, $offset - 1);
        }
        $string = str_replace('(Translated by Google)', '', $string);
        $string = trim($string);
    }

    if(strlen($string) > 100){
        $string = mb_substr($string, 0, 97);
        $string = rtrim($string);
        $string = rtrim($string, ',');
        $string = rtrim($string, '-');
        $string = rtrim($string, '?');
        $string .= '...';
    }
    return $string;
}

function time_elapsed_string($timestamp) {

    $languageSlug = currentLanguageSlug();
    $elapsed_string = '';
    $timestamp = intval($timestamp);
    $now = time();
    $elapse = $now - $timestamp;
    $periods = array(
        'year' => 31104000,
        'month' => 2592000,
        'week' =>   604800,
        'day' => 86400,
        'hour' => 3600,
        'minute' => 60,
        'second' => 1
    );
    foreach ($periods as $k=>$v){
        $number = $elapse/$v;
        if($number >= 1){
            $number = floor($number);
            if($number == 1){
                $number = 'a';
            }
            $period = $k;
            if($number > 1){
                $stringFormat = get_option('dates_elapsed_time_formats_more_than_one_'.$languageSlug);
                $period = $period . 's';
            } else {
                $stringFormat = get_option('dates_elapsed_time_formats_one_'.$languageSlug);
            }
            $period = get_option('dates_periods_'.$period.'_'.$languageSlug);
            $string = str_replace('{number}', $number, $stringFormat);
            $string = str_replace('{period}', $period, $string);
            $string = str_replace('{periods}', $period, $string);
            $elapsed_string = $string;
            break;
        }
    }
    return $elapsed_string;
}

function datetime_from_time_elapsed($elapsed_string) {

    $datetime = null;

    $elapsed_string = trim($elapsed_string);
    $pattern = '/^(a|\d{1,3})\s/';
    preg_match($pattern, $elapsed_string, $matches);
    if(count($matches) && array_key_exists(1, $matches)){
        $number = $matches[1];
        if($number == 'a'){
            $number = 1;
        } else {
            $number = intval($number);
        }
        $elapsed_string = preg_replace($pattern, '', $elapsed_string);
        $elapsed_string = trim($elapsed_string);
        $pattern = '/(second|minute|hour|day|week|month|year)/';
        preg_match($pattern, $elapsed_string, $matches);
        if(count($matches) && array_key_exists(1, $matches)){
            $period = $matches[1];
            $period_in_seconds = 0;
            if ($period == 'second') {
                $period_in_seconds = 1;
            } else if ($period == 'minute') {
                $period_in_seconds = 60;
            } else if ($period == 'hour') {
                $period_in_seconds = 3600;
            } else if ($period == 'day') {
                $period_in_seconds = 86400;
            } else if ($period == 'week') {
                $period_in_seconds = 604800;
            } else if ($period == 'month') {
                $period_in_seconds = 2592000;
            } else if ($period == 'year') {
                $period_in_seconds = 31104000;
            }
            $elapsed_in_seconds = $period_in_seconds*$number;
            if($elapsed_in_seconds){
                $datetime = time() - $elapsed_in_seconds;
            }
        }
    }

    return $datetime;
}


