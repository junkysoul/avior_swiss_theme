<?php

function getFavorites(){
    $userID = get_current_user_id();
    if($userID){
        $userFavorites = get_user_meta($userID, 'favorites', true);
        if(!$userFavorites){
            $userFavorites = array();
        }
    } else {
        if(isset($_COOKIE['favorites'])){
            $userFavorites = $_COOKIE['favorites'];
            $userFavorites = unserialize($userFavorites);
            if(!is_array($userFavorites)){
                $userFavorites = array();
            }
        } else {
            $userFavorites = array();
        }
    }
    return $userFavorites;
}

function setFavAfterLogin(){
    $userID = get_current_user_id();
    $userFavorites = array();
    if($userID){
        $DBFav = get_user_meta($userID, 'favorites', true);
        if(!$DBFav){
            $DBFav = array();
        }
        foreach ($DBFav as $item){
            $userFavorites[] = $item;
        }
    }
    if(isset($_COOKIE['favorites'])){
        $cookieFav = $_COOKIE['favorites'];
        $cookieFav = unserialize($cookieFav);
        if(is_array($cookieFav)){
            foreach ($cookieFav as $item){
                if (!in_array($item, $userFavorites)) {
                    $userFavorites[] = $item;
                }
            }
        }
    }
    if($userID){
        update_user_meta($userID, 'favorites', $userFavorites);
    }
}


function getFavoritesCount(){
    $favorites = getFavorites();
    return count($favorites);
}

function getFavoriteStatus($productID){
    $favorites = getFavorites();
    if(in_array(intval($productID), $favorites)){
        return true;
    } else {
        return false;
    }
}

function setFavorites($favorites, $productID, $action){
    if($action == 'add'){
        if(!in_array(intval($productID), $favorites)){
            $favorites[] = intval($productID);
        }
    } else if($action == 'remove'){
        if (($key = array_search($productID, $favorites)) !== false) {
            unset($favorites[$key]);
        }
    }
    return $favorites;
}


add_action('wp_ajax_add_to_favorite', 'add_to_favorite');
add_action('wp_ajax_nopriv_add_to_favorite', 'add_to_favorite');

function add_to_favorite(){

    $data = array();

    $productID = '';
    $action = $_POST['toDo'];
    if(isset($_POST['productID'])){
        $productID = $_POST['productID'];
    }
    if($productID){

        $userFavorites = getFavorites();
        $userFavorites = setFavorites($userFavorites, $productID, $action);
        $userID = get_current_user_id(); // 0 if not auth

        if($userID){
            update_user_meta($userID, 'favorites', $userFavorites);
        }
        setcookie('favorites', serialize($userFavorites), time() + +60*60*24, '/');

        $data['result'] = 'success';
        $data['count'] = count($userFavorites);

    } else {
        $data['result'] = 'failure';
    }

    wp_send_json($data);

}

