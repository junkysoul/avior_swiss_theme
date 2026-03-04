<?php

function avior_tr_product($translated_post_id, $translate_from, $translate_to){

    global $wpdb;
    $newID = 0;

    $translated_post_id = intval($translated_post_id);

    $product = wc_get_product($translated_post_id);

    $origVariations = array();

    if($product){

        $catsToTranslate = get_the_terms($translated_post_id, 'product_cat');

        $primaryCategoryToTranslate = 0;
        if(get_post_meta($translated_post_id, '_yoast_wpseo_primary_product_cat', true)){
            $primaryCategoryToTranslate = get_post_meta($translated_post_id, '_yoast_wpseo_primary_product_cat', true);
            $primaryCategoryToTranslate = pll_get_term($primaryCategoryToTranslate, $translate_to);
        }



        $attributes = $product->get_attributes();
        $attributesToTranslate = array();

        if(is_array($attributes) && count($attributes)){
            foreach ($attributes as $k=> $attribute){
                $data = $attribute->get_data();
                if(is_array($data) && count($data)){
                    if(getByKey($data, 'is_visible') && getByKey($data, 'is_variation')){

                        $taxName = getByKey($data, 'name');
                        $id = getByKey($data, 'id');
                        $options = getByKey($data, 'options');

                        $attributesToTranslate[] = $data;

                    }
                }
            }
        }

        $childrenToDelete = array();
        $variationsOriginal = array();

        if ($product->is_type('variable') && $product->get_available_variations()) {

            $variations = $product->get_available_variations();
            foreach ($variations as $k=>$variation) {

                $variationID = $variation['variation_id'];
                $origVariations[$k] = $variationID;

                if ($variationID) {
                    $childrenToDelete[] = $variationID;

                    $attributes = $variation['attributes'];

                    $images = get_post_meta($variationID, 'rtwpvg_images', true);
                    $imageStyles = get_post_meta($variationID, 'image_styles', true);

                    $sliderStyle = '';
                    if (get_post_meta($variationID, 'slider_style', true)) {
                        $sliderStyle = get_post_meta($variationID, 'slider_style', true);
                    }

                    $variation['rtwpvg_images'] = $images;
                    $variation['image_styles'] = $imageStyles;
                    $variation['slider_style'] = $sliderStyle;

                    $variationsOriginal[] = $variation;
                }

            }
        }

        $result = duplicateProduct($product);

        $newID = array_key_exists('duplicated_id', $result) ? $result['duplicated_id'] : '';
        $newSlug = array_key_exists('original_slug', $result) ? $result['original_slug'] : '';
        $newName = array_key_exists('original_name', $result) ? $result['original_name'] : '';

        if($newID){

            $newProduct = wc_get_product($newID);

            $newAttributes = get_post_meta($newID, '_product_attributes', true);
            $newTaxonomyTerms = array();

            if(count($attributesToTranslate)){
                foreach ($attributesToTranslate as $atr){
                    $name = getByKey($atr, 'name');
                    $is_taxonomy = getByKey($atr, 'is_taxonomy');
                    $is_variation = getByKey($atr, 'is_variation');
                    if($is_taxonomy){
                        $options = getByKey($atr, 'options');
                        if(is_array($options) && count($options)){
                            foreach ($options as $option){
                                $newTaxonomyTerms[$name][] = $option;
                                $query = "DELETE FROM `wp_term_relationships` WHERE `wp_term_relationships`.`object_id` = '{$newID}' AND `wp_term_relationships`.`term_taxonomy_id` = '{$option}'";
                                $wpdb->query($query);
                            }

                        }
                    }
                }
            }

            pll_set_post_language($newID, $translate_to);
            $postdata = [
                'ID' => $newID,
                'post_title' => $newName,
                'post_name' => $newSlug,
                'post_status' => 'private'
            ];

            $updated_post_id = wp_update_post(wp_slash($postdata));

            if ( is_wp_error($updated_post_id) ) {
                wp_delete_post($newID, true);
            }
            else {
                $translations = pll_get_post_translations($translated_post_id);
                $translations[$translate_to] = $updated_post_id;
                pll_save_post_translations($translations);
            }

            if ($newProduct->is_type('variable') && $newProduct->get_available_variations()) {

                $newVariations = $newProduct->get_available_variations();
                foreach ($newVariations as $k=>$variation) {

                    if(is_array($origVariations) && array_key_exists($k, $origVariations)){
                        $variationID = $variation['variation_id'];
                        pll_set_post_language($variationID, $translate_to);

                        $translations = pll_get_post_translations($origVariations[$k]);
                        $translations[$translate_to] = $variationID;
                        pll_save_post_translations($translations);
                    }

                }
            }

            $uncategorized = getUncategorizedTerms($translate_to);

            if(count($uncategorized) == 1){
                setProductCategory($newID, $uncategorized[0]);
            }

            $newProductCats = get_the_terms($newID, 'product_cat');
            if(is_array($newProductCats) && count($newProductCats)){
                foreach ($newProductCats as $k => $v){
                    $tID = $v->term_id;
                    if($tID != getByKey($uncategorized, 0)){
                        deleteProductCategory($newID, $tID);
                    }
                }
            }

            $existingAttributes = array();

            if(is_array($newTaxonomyTerms) && count($newTaxonomyTerms)){
                foreach ($newTaxonomyTerms as $k => $v){
                    if(is_array($v) && count($v)){
                        $order = 0;
                        foreach ($v as $term_id){
                            $tr_id = pll_get_term($term_id, $translate_to);
                            if($tr_id){
                                if(insertGlobalAttributeValue($newID, $tr_id, $order)){
                                    $existingAttributes[$k][] = $tr_id;
                                    $order++;
                                }
                            }
                        }
                    }
                }
            }

            $catsToAssign = array();
            if(is_array($catsToTranslate) && count($catsToTranslate)){
                foreach ($catsToTranslate as $k => $v){
                    $tID = $v->term_id;
                    $tID = pll_get_term($tID, $translate_to);
                    if($tID){
                        $catsToAssign[] = $tID;
                    }

                }
            }

            if(count($catsToAssign)){
                foreach ($catsToAssign as $catToAssign){
                    setProductCategory($newID, $catToAssign);
                }
                if(count($uncategorized) == 1){
                    deleteProductCategory($newID, $uncategorized[0]);
                }
            }

            if($primaryCategoryToTranslate){
                update_post_meta($newID, '_yoast_wpseo_primary_product_cat', $primaryCategoryToTranslate);
            }

        }

    }

    return $newID;
}

function avior_tr_post($translated_post_id, $translate_from, $translate_to){
    global $wpdb;
    $newID = 0;
    $post = get_post($translated_post_id);
    $type = get_post_type($translated_post_id);

    if($post){

        $result = duplicatePost($translated_post_id, true);
        if($result){

            $newID = array_key_exists('duplicated_id', $result) ? $result['duplicated_id'] : '';
            $newSlug = array_key_exists('original_slug', $result) ? $result['original_slug'] : '';
            $newName = array_key_exists('original_name', $result) ? $result['original_name'] : '';

            pll_set_post_language($newID, $translate_to);

            if($type == 'post' || $type == 'page' || $type == 'category_page'){
                $newContent = aviorTranslateContent($newID, $translate_from, $translate_to);
                $post_update = array(
                    'ID' => $newID,
                    'post_content' => $newContent,
                );
                wp_update_post(wp_slash($post_update));
            }

            if(get_post_type($newID) == 'category_page'){

                $cat_id = get_field('category_for_show', $translated_post_id);

                $tr_id = pll_get_term($cat_id, $translate_to);
                if($tr_id){

                    update_post_meta($newID, 'category_for_show', $tr_id);

                    $name = 'page_for_show';
                    $taxonomy = 'product_cat';
                    $fieldID = getFieldID($name, null, $taxonomy);

                    $terms = get_terms( array(
                        'taxonomy' => 'product_cat',
                        'numbers' => -1,
                        'hide_empty' => false,
                        'lang' => $translate_to,
                        'fields' => 'ids',
                    ));

                    foreach ($terms as $term_id){
                        $term = get_term($term_id, 'product_cat');
                        $pageObjectsArray = get_field('page_for_show', $term);
                        if (is_array($pageObjectsArray) && count($pageObjectsArray)) {
                            $pageForShowID = $pageObjectsArray[0];
                            if(($pageForShowID == $newID) && $fieldID){
                                update_term_meta($term_id, $name, '');
                            }
                        }
                    }
                    update_term_meta($tr_id, $name, array($newID));
                    update_term_meta($tr_id, '_'.$name, $fieldID);
                }
            }

            $postdata = [
                'ID' => $newID,
                'post_title' => $newName,
                'post_name' => $newSlug,
                'post_status' => 'private'
            ];

            if($type == 'wp_block'){
                $postdata['post_status'] = 'publish';
            }

            $updated_post_id = wp_update_post(wp_slash($postdata));


            if (is_wp_error($updated_post_id)) {
                wp_delete_post($newID, true);
            }
            else {
                $translations = pll_get_post_translations($translated_post_id);
                $translations[$translate_to] = $updated_post_id;
                pll_save_post_translations($translations);
            }

        }
    }

    return $newID;

}

function aviorTranslateContent($translated_post_id, $translate_from, $translate_to){

    $post = get_post($translated_post_id);
    $content = $post->post_content;

    if(has_blocks($content)){

        $blocks = parse_blocks($post->post_content);
        if(is_array($blocks) && count($blocks)){
            foreach ($blocks as $block){
                if(array_key_exists('blockName', $block) && $block['blockName'] == 'core/block' && array_key_exists('attrs', $block) && is_array($block['attrs'])){
                    if(array_key_exists('ref', $block['attrs'])){
                        $blockID = $block['attrs']['ref'];
                        $translations = pll_get_post_translations($blockID);

                        $removePattern = "|<!-- wp:block {\"ref\":".$blockID."} /-->?\n?\s|";
                        $replacePattern = "|<!-- wp:block {\"ref\":".$blockID."} /-->|";

                        $pattern = $removePattern;
                        $replacement = '';

                        if(!array_key_exists($translate_to, $translations)){
                            $newBlockID = avior_tr_post($blockID, $translate_from, $translate_to);
                            if($newBlockID){
                                $pattern = $replacePattern;
                                $replacement = "<!-- wp:block {\"ref\":".$newBlockID."} /-->";
                            }
                        } else {
                            if($translations[$translate_to] != $blockID && $translations[$translate_to]){
                                $newBlockID = $translations[$translate_to];
                                $pattern = $replacePattern;
                                $replacement = "<!-- wp:block {\"ref\":".$newBlockID."} /-->";
                            }
                        }

                        $content = preg_replace($pattern, $replacement, $content);

                    }
                }
            }
        }
    }

    return $content;
}

function update_acf_product_translations_meta($post_id) {
    if(get_post_type($post_id) == 'product'){

        $product = wc_get_product($post_id);
        if($product){

            $acfMeta = array(
                'colored_gallery' => get_field('colored_gallery', $post_id, false),
                'slider_style' => get_field('slider_style', $post_id, false),
                'colored_background_image' => get_field('colored_background_image', $post_id, false),
                'transparent_background_image' => get_field('transparent_background_image', $post_id, false),
                'custom_image' => get_field('custom_image', $post_id, false),
                'show_label' => get_field('show_label', $post_id, false),
                'image_to_display' => get_field('image_to_display', $post_id, false),
                'menu_image' => get_field('menu_image', $post_id, false),
            );

            $translations = pll_get_post_translations($post_id);
            if(is_array($translations) && count($translations)){
                foreach ($translations as $k=>$v) {
                    if($v != $post_id){
                        foreach ($acfMeta as $meta_key=>$meta_value){
                            update_field($meta_key, $meta_value, $v);
                        }
                    }
                }
            }
        }

    }
}
add_action('acf/save_post', 'update_acf_product_translations_meta', 999);


add_filter('updated_post_meta', 'update_product_translations_meta', 10, 4);
function update_product_translations_meta($meta_id, $object_id, $meta_key, $meta_value)
{

    if (get_post_type($object_id) == 'product' && !wp_get_post_parent_id($object_id)) {

        $product = wc_get_product($object_id);
        if ($product) {

            global $wpdb;

            $translations = pll_get_post_translations($object_id);

            if (is_array($translations) && count($translations)) {

                if ($meta_key == '_yoast_wpseo_primary_product_cat') {

                    $_yoast_wpseo_primary_product_cat = $meta_value;
                    if ($_yoast_wpseo_primary_product_cat) {

                        foreach ($translations as $k => $v) {
                            if ($v != $object_id) {
                                $tr_id = pll_get_term(intval($_yoast_wpseo_primary_product_cat), $k);
                                if ($tr_id) {
                                    $query = "SELECT `wp_postmeta`.`meta_value` FROM `wp_postmeta` WHERE post_id = '{$v}' AND meta_key = '_yoast_wpseo_primary_product_cat';";
                                    $result = $wpdb->get_row($query, ARRAY_A);
                                    if (is_array($result) && array_key_exists('meta_value', $result)) {
                                        $query = "UPDATE `wp_postmeta` SET meta_value = '{$tr_id}' WHERE post_id = '{$v}' AND meta_key = '_yoast_wpseo_primary_product_cat';";
                                    } else {
                                        $query = "INSERT INTO `wp_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`) VALUES (NULL, '{$v}', '_yoast_wpseo_primary_product_cat', '{$tr_id}');";
                                    }
                                    $wpdb->query($query);
                                }
                            }
                        }
                    }

                }

                if(!$product->is_type('variable')){
                    if ($meta_key == '_price') {

                        $_price = $meta_value;
                        $_regular_price = get_post_meta($object_id, '_regular_price', true);
                        $_sale_price = '';
                        if (floatval($_price) != floatval($_regular_price)) {
                            $_sale_price = $_price;
                        }
                        foreach ($translations as $k => $v) {
                            if ($v != $object_id) {

                                $query = "SELECT `wp_postmeta`.`meta_value` FROM `wp_postmeta` WHERE post_id = '{$v}' AND meta_key = '_regular_price';";
                                $result = $wpdb->get_row($query, ARRAY_A);
                                if (is_array($result) && array_key_exists('meta_value', $result)) {
                                    $query = "UPDATE `wp_postmeta` SET meta_value = '{$_regular_price}' WHERE post_id = '{$v}' AND meta_key = '_regular_price';";
                                } else {
                                    $query = "INSERT INTO `wp_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`) VALUES (NULL, '{$v}', '_regular_price', '{$_regular_price}');";
                                }
                                $wpdb->query($query);


                                $query = "SELECT `wp_postmeta`.`meta_value` FROM `wp_postmeta` WHERE post_id = '{$v}' AND meta_key = '_price';";
                                $result = $wpdb->get_row($query, ARRAY_A);
                                if (is_array($result) && array_key_exists('meta_value', $result)) {
                                    $query = "UPDATE `wp_postmeta` SET meta_value = '{$_price}' WHERE post_id = '{$v}' AND meta_key = '_price';";
                                } else {
                                    $query = "INSERT INTO `wp_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`) VALUES (NULL, '{$v}', '_price', '{$_price}');";
                                }
                                $wpdb->query($query);


                                if ($_sale_price) {
                                    $query = "SELECT `wp_postmeta`.`meta_value` FROM `wp_postmeta` WHERE post_id = '{$v}' AND meta_key = '_sale_price';";
                                    $result = $wpdb->get_row($query, ARRAY_A);
                                    if (is_array($result) && array_key_exists('meta_value', $result)) {
                                        $query = "UPDATE `wp_postmeta` SET meta_value = '{$_sale_price}' WHERE post_id = '{$v}' AND meta_key = '_sale_price';";
                                    } else {
                                        $query = "INSERT INTO `wp_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`) VALUES (NULL, '{$v}', '_sale_price', '{$_sale_price}');";
                                    }
                                    $wpdb->query($query);
                                } else {
                                    $query = "DELETE FROM `wp_postmeta` WHERE post_id = '{$v}' AND meta_key = '_sale_price';";
                                    $wpdb->query($query);
                                }

                            }
                        }

                    }
                }

            }

        }
    }
}


add_action( 'post_updated', 'update_product_translations', 10, 3 );
function update_product_translations( $post_id, $post_after, $post_before ){
    if(get_post_type($post_id) == 'product'){
        $product = wc_get_product($post_id);
        if($product){

            $meta = array(
                'total_sales' => get_post_meta($post_id, 'total_sales', true),
                '_thumbnail_id' => get_post_meta($post_id, '_thumbnail_id', true),
                '_stock' => get_post_meta($post_id, '_stock', true),
                '_stock_status' => get_post_meta($post_id, '_stock_status', true),
                '_wc_average_rating' => get_post_meta($post_id, '_wc_average_rating', true),
                '_wc_review_count' => get_post_meta($post_id, '_wc_review_count', true),
            );


            if ($product->is_type('variable')) {
                foreach ($product->get_children() as $child_id) {

                    $child = wc_get_product($child_id);

                    if($child){
                        $variationMeta = array(
                            '_regular_price' => get_post_meta($child_id, '_regular_price', true),
                            '_price' => get_post_meta($child_id, '_price', true),
                            'total_sales' => get_post_meta($child_id, 'total_sales', true),

                            'attribute_pa_color' => get_post_meta($child_id, 'attribute_pa_color', true),

                            '_thumbnail_id' => get_post_meta($child_id, '_thumbnail_id', true),

                            '_stock' => get_post_meta($child_id, '_stock', true),
                            '_stock_status' => get_post_meta($child_id, '_stock_status', true),
                            '_wc_average_rating' => get_post_meta($child_id, '_wc_average_rating', true),
                            '_wc_review_count' => get_post_meta($child_id, '_wc_review_count', true),

                            'rtwpvg_images' => get_post_meta($child_id, 'rtwpvg_images', true),
                            'image_styles' => get_post_meta($child_id, 'image_styles', true),
                            'slider_style' => get_post_meta($child_id, 'slider_style', true),

                            'image_to_display' => get_post_meta($child_id, 'image_to_display', true),
                        );

                        $_sale_price = get_post_meta($child_id, '_sale_price', true);

                        $status = get_post_status($child_id);

                        $translations = pll_get_post_translations($child_id);
                        if(is_array($translations) && count($translations)){
                            foreach ($translations as $k=>$v) {

                                if($v != $child_id){

                                    if($_sale_price && $_sale_price != $variationMeta['_regular_price']){
                                        $variationMeta['_sale_price'] = $_sale_price;
                                        $variationMeta['_price'] = $_sale_price;
                                    } else {
                                        unset($variationMeta['_sale_price']);
                                        delete_post_meta($v, '_sale_price');
                                    }

                                    foreach ($variationMeta as $meta_key=>$meta_value){
                                        update_post_meta($v, $meta_key, $meta_value);
                                    }
                                    $update_post = array(
                                        'ID' => $v,
                                        'post_status' => $status,
                                    );
                                    wp_update_post($update_post);
                                }
                            }
                        }
                    }
                }

            }

            $translations = pll_get_post_translations($post_id);
            if(is_array($translations) && count($translations)){
                foreach ($translations as $k=>$v) {
                    if($v != $post_id){
                        if($v != $post_id){
                            foreach ($meta as $meta_key=>$meta_value){
                                update_post_meta($v, $meta_key, $meta_value);
                            }
                        }
                    }
                }
            }
        }
    }
}
