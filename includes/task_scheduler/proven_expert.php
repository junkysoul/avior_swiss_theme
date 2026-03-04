<?php

function updateProvenExpertData(){
    $userName = $_ENV['PROVEN_EXPERT_USERNAME'];
    $apiKey = $_ENV['PROVEN_API_KEY'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://www.provenexpert.com/api/v1/rating/summary/get');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $userName.':'.$apiKey);
    curl_setopt($ch, CURLOPT_POST, 1);

    $json = curl_exec($ch);
    $result = json_decode($json);
    curl_close($ch);

    if(property_exists($result, 'status') && $result->status == 'success'){
        if(property_exists($result, 'ratingValue')){
            $average_rating = $result->ratingValue;
            $average_rating = number_format(floatval($average_rating), 2, '.', ',');
            if($average_rating){
                update_option('proven_expert_rating', $average_rating);
            }
        }
        if(property_exists($result, 'reviewCount')){
            $reviews_count = $result->reviewCount;
            if($reviews_count){
                update_option('proven_expert_reviews_count', $reviews_count);
            }
        }
    }
}

if (!wp_next_scheduled('update_proven_expert')) {
    wp_schedule_event( time(), 'daily', 'update_proven_expert' );
}
add_action ('update_proven_expert', 'updateProvenExpertData', 10);












