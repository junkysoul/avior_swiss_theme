<?php

function getByKey($array, $key){
    if(is_array($array) && array_key_exists($key, $array)){
        return $array[$key];
    } else {
        return '';
    }
}

function getLanguages(){
    if (function_exists('pll_languages_list')) {
        $languagesObject = pll_languages_list(array('fields' => array()));
        $languageArray = array();
        foreach ($languagesObject as $language){
            $languageArray[$language->slug] = $language->name;
        }
        return $languageArray;
    }
}

function loginUser($user){
    wp_clear_auth_cookie();
    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, true);
    do_action('wp_login', $user->user_login, $user);
    setFavAfterLogin();
}

function getYoutubeVideoID($URL){
    $videoID = '';
    $youtube_link = $URL;
    $youtubePattern = '/(https?:\/\/(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)([\S]{11}))/i';
    preg_match_all($youtubePattern, $youtube_link, $matches);
    if (array_key_exists(4, $matches) && array_key_exists(0, $matches[4])):
        $videoID = $matches[4][0];
    endif;
    return $videoID;
}

function getFromObjectByKey($object, $key = ''){
    $value = '';
    if ($object && property_exists($object, $key)):
        $value = $object->{$key};
    endif;
    return $value;
}

function clearTable($tableName = ''){
    if($tableName){
        global $wpdb;
        $query = "DELETE FROM ".$tableName." WHERE 1;";
        $wpdb->query($query);
    }
}

function currentLanguageSlug(){
    $slug = 'de';
    if(function_exists('pll_current_language') && pll_current_language()){
        $slug = pll_current_language();
    }
    return $slug;
}

function getImageShape($file, $ratio = 0.75){
    $shape = '';
    $sizeData = @getimagesize($file);
    if($sizeData){
        $width = $sizeData[0];
        $height = $sizeData[1];
        if($width/$height <= $ratio){
            $shape = 'vertical';
        } else {
            $shape = 'horizontal';
        }
    }
    return $shape;
}

function getFieldID($fieldName, $postType = null, $taxonomy = null){

    $name = $fieldName;
    if($postType){
        $relationshipKey = 'post_type';
        $relationshipValue = $postType;
    } else {
        $relationshipKey = 'taxonomy';
        $relationshipValue = $taxonomy;
    }
    $relationshipArray = array($relationshipKey => $relationshipValue);
    $fieldID = '';
    $groups = acf_get_field_groups($relationshipArray);
    if($groups){
        foreach ($groups as $group){
            $groupKey = $group['key'];
            $acf_fields = acf_get_fields($groupKey);
            if($acf_fields){
                foreach ($acf_fields as $field){
                    if($field['name'] == $name){
                        $fieldID = $field['key'];
                    }
                }
            }
        }
    }
    return $fieldID;
}

function getUserGender(){
    $userID = get_current_user_id();
    $gender = '';
    if($userID){
        $gender = get_user_meta($userID, 'user_gender', true);
    } else {
        if(isset($_COOKIE['user_gender'])){
            $gender = $_COOKIE['user_gender'];
        }
    }
    return $gender;
}

function getStylesStrings($arrow = array(), $media = false){

    $result = array(
        'top' => 'auto',
        'bottom' => 'auto',
        'left' => 'auto',
        'right' => 'auto',
        'transform' => 'none',
        'width' => 50,
        'height' => 50,
        'len' => 70,
        'rotate' => 'none',
    );

    $position = '';

    $top = getByKey($arrow, 'top');
    if($top){
        $result['top'] =  $top.'%';
        $position .= 'top: '.$top.'%;';
    }
    $bottom = getByKey($arrow, 'bottom');
    if($bottom){
        $result['bottom'] =  $bottom.'%';
        $position .= 'bottom: '.$bottom.'%;';
    }
    $left = getByKey($arrow, 'left');
    if($left){
        $result['left'] =  $left.'%';
        $position .= 'left: '.$left.'%;';
    }
    $right = getByKey($arrow, 'right');
    if($right){
        $result['right'] =  $right.'%';
        $position .= 'right: '.$right.'%;';
    }

    $result['position'] = $position;

    $tan = $arrow['height']/$arrow['width'];
    $len = sqrt(pow($arrow['height'], 2) + pow($arrow['width'], 2));
    $len = $len.'px';
    $result['len'] = $len;

    $height = $arrow['height'].'px';
    $width = $arrow['width'].'px';
    $result['height'] = $height;
    $result['width'] = $width;

    $angle = atan($tan)*63.6619772368;
    $rotate = 'rotate('.$arrow['rotate_direction'].$angle.'deg)';

    $result['rotate'] = $rotate;

    return $result;

}

function queryPosts($filter = '', $s = '', $alternate = false, $orderby = 'total_sales', $order = 'desc', $term_id = 0, $limit = 0, $short = false){

    if($filter == 'high_price'){
        $orderby = '_price';
        $order = 'desc';
    } elseif($filter == 'low_price'){
        $orderby = '_price';
        $order = 'asc';
    } elseif($filter == 'new'){
        $orderby = 'date';
        $order = 'desc';
    } elseif($filter == 'bestseller'){
        $orderby = 'total_sales';
        $order = 'desc';
    }

    $result = array();

    $searchQuery = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'numberposts' => -1,
        'post_per_page' => -1,
        'order'             => $order,
        'fields' => 'ids',
        'meta_query' => array(
            array(
                'key'     => '_price',
                'value'   => '',
                'compare' => '!=',
            )
        )
    );

    if($limit){
        $searchQuery['numberposts'] = $limit;
    }

    if($s && strlen($s) > 2){
        $searchQuery['s'] = $s;
    }

    if($orderby != 'date'){
        $searchQuery['meta_key'] = $orderby;
        $searchQuery['orderby'] = 'meta_value_num';
    } else {
        $searchQuery['orderby'] = $orderby;
    }

    if($term_id){
        $searchQuery['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $term_id,
            )
        );
    }

    $ids = get_posts($searchQuery);

    if($ids){
        $count = 1;
        foreach ($ids as $id){
            if(!$short){
                if($alternate && $count%4 == 0){
                    $imageStyle = 'colored';
                } else {
                    $imageStyle = 'white_with_border';
                }
                $item = getSingleProductInfo($id, $imageStyle);
                $item['image_style'] = $imageStyle;
                $favStyle = 'light';
                if($imageStyle == 'white_with_border'){
                    $favStyle = 'dark';
                }
                $item['favorite_buttons_style'] = $favStyle;
                $result[] = $item;
                $count++;
            } else {
                $name = get_the_title($id);
                $link = get_the_permalink($id);
                $result[] = array('name' => esc_html($name), 'link' => $link);
            }

        }
    }
    return $result;
}

function getDeliveryDate($fromTime = false){ //$fromTime in timestamp format

    $languageSlug = currentLanguageSlug();

    $daysOfWeek = array(
        0 => 'sunday',
        1 => 'monday',
        2 => 'tuesday',
        3 => 'wednesday',
        4 => 'thursday',
        5 => 'friday',
        6 => 'saturday',
        7 => 'sunday',
    );

    if(!$fromTime){
        $fromTime = time();
    }

    $deliveryTime = get_option('estimated_delivery_time');
    if(!$deliveryTime){
        $deliveryTime = 2;
    }
    $deliveryTime = intval($deliveryTime);

    $deliveryGap = get_option('estimated_delivery_gap');
    if(!$deliveryGap){
        $deliveryGap = 2;
    }
    $deliveryGap = intval($deliveryGap);

    $deliveryStartTimestamp = $fromTime + $deliveryTime*86400;
    $deliveryGapTimestamp = $deliveryGap*86400;
    $deliveryEndTimestamp = $deliveryStartTimestamp + $deliveryGapTimestamp;

    $startDate = date('d.m.', $deliveryStartTimestamp);
    $endDate = date('d.m.', $deliveryEndTimestamp);

    $startDayOfWeek = date('w', $deliveryStartTimestamp);
    $endDayOfWeek = date('w', $deliveryEndTimestamp);

    $startDayOfWeekName = $daysOfWeek[intval($startDayOfWeek)];
    $endDayOfWeekName = $daysOfWeek[intval($endDayOfWeek)];

    $startDayOfWeekName = get_option('dates_days_of_week_'.$startDayOfWeekName.'_' . $languageSlug);
    $endDayOfWeekName = get_option('dates_days_of_week_'.$endDayOfWeekName.'_' . $languageSlug);

    return $startDayOfWeekName.','.'&nbsp;'.$startDate.' - '.$endDayOfWeekName.','.'&nbsp;'.$endDate;
}

