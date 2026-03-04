<?php

if ( isset( $_COOKIE[ PLL_COOKIE ] ) && pll_current_language() !== $_COOKIE[ PLL_COOKIE ] ) {
    add_action( 'wp_enqueue_scripts', 'lang_is_switched' );
}

add_action( 'wp_enqueue_scripts', 'lang_is_switched' );
function lang_is_switched() {
    $currentLang = pll_current_language();
    if(isset($_COOKIE[PLL_COOKIE])){
        $prevLang = $_COOKIE[PLL_COOKIE];
        if($currentLang && $currentLang != $prevLang){
            translateFavorites($currentLang);
            translateCart($currentLang);
        }
    }

}

function translateFavorites($currentLang){
    $translatedFavorites = array();
    $userFavorites = getFavorites();
    $userID = get_current_user_id();

    if(is_array($userFavorites) && count($userFavorites)){
        foreach ($userFavorites as $item){
            $tr_pr = pll_get_post($item, $currentLang);
            if($tr_pr){
                $translatedFavorites[] = $tr_pr;
            }
        }
    }

    if($userID){
        update_user_meta($userID, 'favorites', $translatedFavorites);
    }
    setcookie('favorites', serialize($translatedFavorites), time() + +60*60*24, '/');
}

function translateCart($currentLang){
    $cart = WC()->cart->get_cart();

    if(is_array($cart) && count($cart)){
        foreach ($cart as $cartItem){
            $key = getByKey($cartItem, 'key');
            $product_id = getByKey($cartItem, 'product_id');
            $variation_id = getByKey($cartItem, 'variation_id');
            $quantity = getByKey($cartItem, 'quantity');

            if($key && $product_id && $quantity){

                WC()->cart->remove_cart_item($key);

                $tr_product_id = pll_get_post($product_id, $currentLang);

                if($tr_product_id){
                    if($variation_id){
                        $tr_variation_id = pll_get_post($variation_id, $currentLang);
                    } else {
                        $tr_variation_id = 0;
                    }

                    WC()->cart->add_to_cart($tr_product_id, $quantity, $tr_variation_id);
                }
            }
        }
    }
}
