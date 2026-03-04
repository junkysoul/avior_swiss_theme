<?php

function getVariationsData($productID, $langSlug = ''){

    if(!$langSlug){
        $langSlug = pll_current_language();
    }

    $variationsData = array();
    global $product;

    setup_postdata($productID);

    $variations = $product->get_available_variations();

    foreach ($variations as $variation):

        $variationID = $variation['variation_id'];
        $variationToPush = array('product_id' => $productID, 'variation_id' => $variationID, 'display_price' => $variation['display_price'], 'display_regular_price' => $variation['display_regular_price'], 'attributes' => array());

        $attributes = $variation['attributes'];

        foreach ($attributes as $key => $value) {
            if(getAttributeData($key, $value, $langSlug)){
                $variationToPush['attributes'][] = getAttributeData($key, $value, $langSlug);
            }
        }

        $variationsData[] = $variationToPush;

    endforeach;

    wp_reset_postdata();

    return $variationsData;
}

function getVariationData($variation, $langSlug){
    $variationData = array();

    $attributes = $variation->get_attributes();
    foreach ($attributes as $key => $value) {
        $variationData[] = getAttributeData($key, $value, $langSlug);
    }
    return $variationData;
}