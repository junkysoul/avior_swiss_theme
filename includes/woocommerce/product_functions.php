<?php

function getPrimaryProductCategory($productID){
    $categoryID = get_post_meta($productID, '_yoast_wpseo_primary_product_cat', true);
    $categoryID = intval($categoryID);
    if(!$categoryID){
        $terms = get_the_terms($productID, 'product_cat');
        foreach ($terms as $term){
            if($term->parent == 0){
                $categoryID = $term->term_id;
                break;
            }
        }
    }
    $categoryLink = '';
    $catName = '';

    if(!$categoryID){
        $terms = get_the_terms( $productID, 'product_cat' );
        if(is_array($terms) && count($terms)){
            foreach ($terms as $term) {
                if($categoryID == '' || $term->parent){
                    $categoryID = $term->term_id;
                }
            }
        }
    }

    if($categoryID){
        $term = get_term( $categoryID, 'product_cat');
        $catName = (is_object($term) && property_exists($term, 'name')) ? $term->name : '';
        $categoryLink = get_term_link($categoryID, 'product_cat');
    }
    if($categoryLink && $categoryID){
        return array('id' => intval($categoryID), 'name' => $catName, 'link' => $categoryLink);
    } else {
        return null;
    }
}

function addProductsToGroup($currentIDs, $catID = false, $excludeProductID = false, $addCount = 0, $includeCustomImages = false){
    $excludeArray = $currentIDs;
    if($excludeProductID && is_array($excludeProductID)){
        foreach ($excludeProductID as $prID){
            $excludeArray[] = $prID;
        }
    }
    $query = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'numberposts' => $addCount,
        'orderby' => 'rand',
        'fields' => 'ids',
        'meta_query' => array(
            array(
                'key'     => '_price',
                'value'   => '',
                'compare' => '!=',
            )
        )
    );
    $query['exclude'] = implode(',', $excludeArray);
    if($catID){
        $query['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $catID,
            )
        );
    }
    $addedProducts = get_posts($query);

    $result = array_merge($currentIDs, $addedProducts);

    if(count($addedProducts) < $addCount){
        $addCount = $addCount - count($addedProducts);
        $query = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'numberposts' => $addCount,
            'orderby' => 'rand',
            'fields' => 'ids',
            'exclude' => implode(',', $result),
            'meta_query' => array(
                array(
                    'key'     => '_price',
                    'value'   => '',
                    'compare' => '!=',
                )
            )
        );
        $addedProducts = get_posts($query);
        $result = array_merge($result, $addedProducts);
    }

    return $result;
}

function getSingleProductInfo($productID, $imageStyle = 'colored', $includeCustomImages = false, $variationsColorsImages = false){

    setup_postdata($productID);

    global $product;
    if(!$product){
        $product = wc_get_product($productID);
    }

    $colors = '';
    $colorsInner = '';
    $firstVariationID = 0;
    $prices = array();

    $image = '';
    $currentImageStyle = '';
    $favoriteStyle = '';

    $variationsImages = array();
    $primaryCategoryData = getPrimaryProductCategory($productID);

    $sale = false;

    $name =  '';
    $link = '';
    $description = '';
    $price = '';
    $regular_price = '';
    $labelEl = '';

    if($product){
        if($product->is_type('variable') && $product->get_available_variations()){

            $variationsData = getVariationsData($productID, pll_current_language());
            $regular_price = $variationsData[0]['display_regular_price'];
            $firstVariationID = $variationsData[0]['variation_id'];
            $price = $variationsData[0]['display_price'];
            foreach ($variationsData as $prData):

                $attributes = $prData['attributes'];
                $variationID = $prData['variation_id'];

                $regular_price_variation = get_post_meta($variationID, '_regular_price', true);
                $price_variation = get_post_meta($variationID, '_price', true);

                $sale_variation = 0;

                if($regular_price_variation != $price_variation){
                    $sale_variation = ceil((($regular_price_variation - $price_variation)/$regular_price_variation)*100);
                }

                $prices[$variationID] = ['variation_id' => $variationID, 'regular_price' => $regular_price_variation, 'price' => $price_variation, 'sale_variation' => $sale_variation];

                $colorImageID = get_post_meta($prData['variation_id'], '_thumbnail_id', true);
                $colorImageURL = wp_get_attachment_image_url( $colorImageID, 'full' );

                foreach ($attributes as $attribute) {
                    if ($attribute['tax'] == 'pa_color') {
                        $color_code = get_term_meta($attribute['id'], 'color_code', true);
                        $border_color_code = get_term_meta($attribute['id'], 'border_color_code', true);
                        $variationsImages[$variationID] = array('variation_id' => $variationID, 'color' => $color_code, 'border_color' => $border_color_code, 'image' => $colorImageURL);
                        $colorsInner .= '<span data-variation="'.$variationID.'" class="color-pin" style="border-color: ' . $border_color_code . '; background-color: ' . $color_code . ';"></span>';
                    }
                }

            endforeach;

        } else {
            $regular_price = $product->get_regular_price();
            $price = $product->get_price();
            $prices[] = array('regular_price' => $regular_price, 'price' => $price);
        }

        if($colorsInner){
            $colors .= '<div class="slider-item-colors">';
            $colors .= $colorsInner;
            $colors .= '</div>';
        }

        if($product->is_on_sale()){
            $sale = true;
        }

        $productLabel = get_field('show_label', $productID);

        if($productLabel == 'sale' && $regular_price && $price){
            if($regular_price != $price):
                $sale = ceil((($regular_price - $price)/$regular_price)*100);
                $labelEl = '<div class="product-label label-sale">sale '.$sale.'%</div>';
            endif;
        } else if($productLabel == 'new'){
            $labelEl = '<div class="product-label label-new">new</div>';
        } else if($productLabel == 'bio'){
            $labelEl = '<div class="product-label label-bio">bio 100%</div>';
        }

        $name =  get_the_title($productID);
        $link = get_the_permalink($productID);

        $description = '';
        $info = get_field('product_info_elements', $productID);
        if($info){
            if(array_key_exists(1, $info) && array_key_exists('product_info_element', $info[1]) && array_key_exists('text', $info[1]['product_info_element'])){
                $description = $info[1]['product_info_element']['text'];
            }
        }

        mb_internal_encoding('UTF-8');

        $description = mb_substr($description, 0, 180);
        if($description){
            $description .= '...';
        }

        $productsImages = get_field('colored_gallery', $productID);
        $sliderPrimaryImage = get_field('image_to_display', $productID);


        $imageArray = array();
        if($includeCustomImages && get_field('custom_image', $productID)){
            $imageArray = array(
                'image' => get_field('custom_image', $productID),
                'image_styles' => 'cover'
            );
            $favoriteStyle = 'light';
        } else if(is_array($productsImages) && count($productsImages) && !$product->is_type('variable')){
            if($sliderPrimaryImage == 'first_always' || $imageStyle == 'white' || $imageStyle == 'white_with_border' || !array_key_exists(1, $productsImages) || !array_key_exists('image', $productsImages[1])){
                $imageArray = $productsImages[0];
            }
            else if(array_key_exists(1, $productsImages) && array_key_exists('image', $productsImages[1])){
                $imageArray = $productsImages[1];
            }
        } else {
            $image = get_the_post_thumbnail_url($product->get_id(), 'full');
            $currentImageStyle = 'contain';
            $favoriteStyle = 'dark';
        }

        if($imageArray){
            $image = $imageArray['image'];
            $currentImageStyle = $imageArray['image_styles'];
            if($currentImageStyle == 'inherit' || !$currentImageStyle){
                $currentImageStyle = '';
            }
            if($currentImageStyle == 'contain'){
                $favoriteStyle = 'dark';
            }
        }
    }

    $result = array(
        'id' => $productID,
        'first_variation' => $firstVariationID,
        'name' => $name,
        'link' => $link,
        'description' => $description,
        'price' => floatval($price),
        'regular_price' => floatval($regular_price),
        'label' => $labelEl,
        'image' => $image,
        'colors' => $colors,
        'currentImageStyle' => $currentImageStyle,
        'favorite_style' => $favoriteStyle,
        'sale' => $sale,
        'colorsImage' => $variationsImages,
        'primaryCategory' => $primaryCategoryData,
        'prices' => $prices
    );

    wp_reset_postdata();

    return $result;
}

function getProductGroup($catID = false, $excludeProductID = false, $recently = false, $limit = false, $imageStyle = 'colored', $includeCustomImages = false, $onlySelectedCategory = false, $assortment = false){

    $catID = intval($catID);

    $productIDs = array();
    $result = array();

    if($recently){
        if( !empty( $_COOKIE['woocommerce_recently_viewed'] )){

            $temp = explode('|', $_COOKIE['woocommerce_recently_viewed']);

            $lang = currentLanguageSlug();
            $recentlyProducts = array();

            foreach ($temp as $id){

                $id = intval($id);
                if(wc_get_product($id)){
                    $tr_id = pll_get_post($id, $lang);
                    if (($key = array_search($tr_id, $recentlyProducts)) === false) {
                        $recentlyProducts[] = $tr_id;
                    }
                }

                $productIDs = $recentlyProducts;
            }
        }

        if($excludeProductID && is_array($excludeProductID) && count($excludeProductID)){
            foreach ($excludeProductID as $prID){
                $key = array_search($prID, $productIDs);
                if($key){
                    unset($productIDs[$key]);
                }
            }
        }

        if($limit){
            $productIDs = array_slice($productIDs, 0, $limit);
            $addedCount = $limit - count($productIDs);
            if($addedCount > 0){
                $productIDs = addProductsToGroup($productIDs, $catID, $excludeProductID, $addedCount);
            }
        }

    } elseif(!$assortment) {

        $query = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'numberposts' => -1,
            'orderby' => 'rand',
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
            $query['numberposts'] = $limit;
        }
        if($excludeProductID && is_array($excludeProductID)){
            $query['exclude'] = implode(',', $excludeProductID);
        }
        if($catID){
            $query['tax_query'] = array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $catID,
                )
            );
        }

        $productIDs = get_posts($query);

        if($limit && !$onlySelectedCategory){
            $addedCount = $limit - count($productIDs);
            if($addedCount > 0){
                $productIDs = addProductsToGroup($productIDs, $catID, $excludeProductID, $addedCount);
            }
        }
    }

    if($limit && !$onlySelectedCategory){
        $addedCount = $limit - count($productIDs);
        if($addedCount > 0){
            $productIDs = addProductsToGroup($productIDs, false, $excludeProductID, $addedCount);
        }
    }

    /*var_dump($productIDs);*/

    foreach ($productIDs as $productID):
        $result[] = getSingleProductInfo($productID, $imageStyle, $includeCustomImages);
    endforeach;

    return $result;

}

function productsInfoFromIDsArray($array = array()){
    $result = array();
    if ($array && is_array($array) && count($array)) {
        foreach ($array as $id):

            $favorite_buttons_style = 'dark';
            $image_style = 'white_with_border';
            $productID = $id;

            if($productID && $image_style && $favorite_buttons_style){
                $arr = getSingleProductInfo($productID, $image_style);
                $arr['favorite_buttons_style'] = $favorite_buttons_style;
                $arr['image_style'] = $image_style;
                $result[] = $arr;
            }

        endforeach;
    }
    return $result;
}

function productsInfoFromArrayWithImages($array = array()){
    $result = array();
    if ($array && is_array($array) && count($array)) {
        foreach ($array as $data):

            $productID = '';

            if (is_array($data) && array_key_exists('product', $data) && array_key_exists(0, $data['product'])) {
                $productID = $data['product'][0];
            }

            if (array_key_exists('image_style', $data)) {
                $image_style = $data['image_style'];
            }

            $favorite_buttons_style = '';
            if (array_key_exists('favorite_buttons_style', $data)) {
                $favorite_buttons_style = $data['favorite_buttons_style'];
            }

            $includeCustomImages = '';
            if (array_key_exists('include_custom_images', $data)) {
                $includeCustomImages = $data['include_custom_images'];
            }

            if ($productID && $image_style && $favorite_buttons_style) {
                $arr = getSingleProductInfo($productID, $image_style, $includeCustomImages);
                $arr['favorite_buttons_style'] = $favorite_buttons_style;
                $arr['image_style'] = $image_style;
                $result[] = $arr;
            }

        endforeach;
    }
    return $result;
}

function productsInfoFromArray($array = array(), $imageStyle = 'colored', $includeCustomImages = false){
    $result = array();
    if($array && is_array($array) && count($array)){
        foreach ($array as $productID):
            $result[] = getSingleProductInfo($productID, $imageStyle, $includeCustomImages);
        endforeach;
    }
    return $result;
}
