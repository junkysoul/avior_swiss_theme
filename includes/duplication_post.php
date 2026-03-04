<?php

function duplicateProduct($product){

    $result = array();

    if(!$product){
        return array();
    }

    $productName = $product->get_name();
    $productSlug = $product->get_slug();

    $wc_adp = new Avior_Duplicate_Product;
    $dproduct = $wc_adp->product_duplicate($product);
    $dID = $dproduct->get_id();
    if($dID){
        $result = array(
            'duplicated_id' => $dID,
            'original_slug' => $productSlug,
            'original_name' => $productName
        );
    }
    return $result;
}

function duplicatePost($post_id, $translate = false){

    global $wpdb;

    $new_post_id = 0;
    $origTitle = '';
    $origName = '';

    $post = get_post( $post_id );

    $current_user = wp_get_current_user();
    $new_post_author = $current_user->ID;

    if (isset( $post ) && $post != null) {

        $origTitle = $post->post_title;
        $origName = $post->post_name;

        $args = array(
            'comment_status' => $post->comment_status,
            'ping_status'    => $post->ping_status,
            'post_author'    => $new_post_author,
            'post_content'   => $post->post_content,
            'post_excerpt'   => $post->post_excerpt,
            'post_name'      => $post->post_name,
            'post_parent'    => $post->post_parent,
            'post_password'  => $post->post_password,
            'post_status'    => 'draft',
            'post_title'     => $post->post_title,
            'post_type'      => $post->post_type,
            'to_ping'        => $post->to_ping,
            'menu_order'     => $post->menu_order
        );

        $new_post_id = wp_insert_post( $args );

        if(!is_wp_error($new_post_id)){
            $taxonomies = get_object_taxonomies($post->post_type);
            foreach ($taxonomies as $taxonomy) {
                $post_terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'slugs'));
                wp_set_object_terms($new_post_id, $post_terms, $taxonomy, false);
            }

            $post_meta_infos = $wpdb->get_results("SELECT meta_key, meta_value FROM $wpdb->postmeta WHERE post_id=$post_id");
            if (count($post_meta_infos)!=0) {
                $sql_query = "INSERT INTO $wpdb->postmeta (post_id, meta_key, meta_value) ";
                foreach ($post_meta_infos as $meta_info) {
                    $meta_key = $meta_info->meta_key;
                    if( $meta_key == '_wp_old_slug' ) continue;
                    $meta_value = addslashes($meta_info->meta_value);
                    $sql_query_sel[]= "SELECT $new_post_id, '$meta_key', '$meta_value'";
                }
                $sql_query.= implode(" UNION ALL ", $sql_query_sel);
                $wpdb->query($sql_query);
            }

            if(!$translate){
                update_post_meta($new_post_id, 'category_for_show', '');
            }

        } else {
            $new_post_id = 0;
        }

    }

    if($new_post_id){
        return array(
            'duplicated_id' => $new_post_id,
            'original_slug' => $origName,
            'original_name' => $origTitle
        );
    } else {
        return false;
    }

}
