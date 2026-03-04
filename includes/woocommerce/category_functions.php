<?php

function getSingleCategoryInfo($categoryID, $imagesStyle){

    if($imagesStyle == 'colored'){
        $imageStyle = '';
        $imageKey = 'colored_background_image';
    } else {
        $imageKey = 'transparent_background_image';
        $imageStyle = $imagesStyle;
    }

    $term = get_term($categoryID, 'product_cat');
    $image = get_field($imageKey, $term);

    if(!$image){
        if($imageKey == 'transparent_background_image'){
            $image = get_field('colored_background_image', $term);
            $imageStyle = '';
        } else {
            $image = get_field('transparent_background_image', $term);
            $imageStyle = 'white_with_border';
        }
    }
    $name = $term->name;
    $link = get_term_link($term);
    $short_description = get_field('short_description', $term);
    return array('name' => $name, 'link' => $link, 'image' => $image, 'image_style' => $imageStyle, 'short_description' => $short_description);
}

function categoriesInfoFromArray($array = array(), $imageStyle = 'colored'){

    $result = array();
    foreach ($array as $term){
        $result[] = getSingleCategoryInfo($term, $imageStyle);
    }
    return $result;

}

function getMainParentCat($catID){
    $result = 0;
    $parentID = wp_get_term_taxonomy_parent_id($catID,'product_cat');
    if($parentID == 0){
        $result = $catID;
    } else {
        $currentCat = wp_get_term_taxonomy_parent_id($parentID,'product_cat');
        if($currentCat == 0){
            $result = $parentID;
        } else {
            $catID = $currentCat;
            $parentID = wp_get_term_taxonomy_parent_id($currentCat,'product_cat');
            if($parentID == 0){
                $result = $catID;
            }
        }

    }
    return $result;
}

function getCategoriesInfoFromArrayIDs($array = array(), $imagesStyle = 'colored'){
    $result = array();
    if($array){
        foreach ($array as $termID){
            $term = get_term( $termID, 'product_cat' );
            $result[] = getSingleCategoryInfo($term, $imagesStyle);
        }
    }

    return $result;
}

function getCategoryGroup($mainCategory = false, $imageStyle = 'colored', $primaryRelatedCategories = array()){

    $count = 9;
    $result = array();
    $termIDs = array();
    if($primaryRelatedCategories){
        $termIDs = $primaryRelatedCategories;
    }
    $parent = getMainParentCat($mainCategory);
    if($parent == 61){
        $parent = 65;
        $count = 8;
    }

    if(count($termIDs) < $count){

        $additionalCount = $count - count($termIDs);

        $excludeArr = getUncategorizedTerms();
        foreach ($termIDs as $id){
            $excludeArr[] = $id;
        }

        if($parent != 65){
            $excludeArr[] = $mainCategory;
        }

        $additionalTerms = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'child_of' => $parent,
            'exclude' => $excludeArr,
            'fields' => 'ids',
            'number' => $additionalCount
        ]);

        foreach ($additionalTerms as $id){
            $termIDs[] = $id;
        }

        if(count($termIDs) < $count){
            $additionalCount = $count - count($termIDs);
            foreach ($termIDs as $id){
                $excludeArr[] = $id;
            }
            $additionalTerms = get_terms([
                'taxonomy' => 'product_cat',
                'hide_empty' => true,
                'exclude' => $excludeArr,
                'fields' => 'ids',
                'number' => $additionalCount
            ]);

            foreach ($additionalTerms as $id){
                $termIDs[] = $id;
            }
        }
        $termIDs = array_slice($termIDs, 0, 9);
    }

    foreach ($termIDs as $term){
        $result[] = getSingleCategoryInfo($term, $imageStyle);
    }
    return $result;
}

function getUncategorizedTerms($lang = ''){
    $uncategorizedArr = array();
    $arr = array(
        'taxonomy' => 'product_cat',
        'numbers' => -1,
        'hide_empty' => false,
    );
    if($lang){
        $arr['lang'] = $lang;
    }
    $terms = get_terms($arr);
    foreach ($terms as $term){
        if(stripos($term->slug, 'uncategorized') !== false || stripos($term->slug, 'uncategorized') !== false){
            $uncategorizedArr[] = $term->term_id;
        }
    }
    return $uncategorizedArr;
}
