<?php

function deleteProductCategory($productID, $termID){
    global $wpdb;

    $query = "DELETE FROM `wp_term_relationships` WHERE `wp_term_relationships`.`object_id` = '{$productID}' AND `wp_term_relationships`.`term_taxonomy_id` = '{$termID}';";
    $result = $wpdb->query($query);

    return $result;
}

function setProductCategory($productID, $termID){
    global $wpdb;
    $query = "INSERT INTO `wp_term_relationships` (`object_id`, `term_taxonomy_id`, `term_order`) VALUES ('{$productID}', '{$termID}', '0');";
    $result = $wpdb->query($query);

    return $result;
}

function insertGlobalAttributeValue($productID, $termID, $order = 0){
    global $wpdb;

    $query = "INSERT INTO `wp_term_relationships` (`object_id`, `term_taxonomy_id`, `term_order`) VALUES ('{$productID}', '{$termID}', '{$order}');";
    $result = $wpdb->query($query);

    return $result;
}
