<?php

function getAttributeData($key, $value, $langSlug){

    global $wpdb;

    $result = array();

    $taxonomy = str_replace('attribute_', '', $key);

    $term_obj = get_term_by('slug', $value, $taxonomy);

    if(gettype($term_obj) == 'object'){
        $termID = $term_obj->term_id;
        $termName = $term_obj->name;
        $langName = get_term_meta($termID, '_term_translation_name_' . $langSlug, true);
        if ($langName) {
            $termName = $langName;
        }

        $taxonomy_details = get_taxonomy($taxonomy);
        $taxSlug = $taxonomy_details->name;
        $taxName = $taxonomy_details->labels->singular_name;
        $langTaxSlug = str_replace('pa_', '', $taxSlug);
        $metaKey = 'attr_name_'.$langSlug.'_'.$langTaxSlug;
        $getValueQuery = "SELECT `translation_value` from `wp_avior_translations` WHERE `translation_key` = '{$metaKey}';";
        $valueRow = $wpdb->get_row( $getValueQuery );
        if($valueRow){
            $taxLangName = $valueRow->translation_value;
            if($taxLangName){
                $taxName = $valueRow->translation_value;
            }
        }

        $result = array('attr_name' => $taxName, 'attr_value' => $termName, 'tax' => $taxonomy, 'term' => $value, 'id' => $termID);
    }

    return $result;

}
