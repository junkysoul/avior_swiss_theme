<?php

function set_column($columns){
    $num = 2;
    $new_columns = array(
        'category_page' => 'Category page',
    );
    unset($columns['description']);
    return array_slice( $columns, 0, $num ) + $new_columns + array_slice( $columns, $num );
}
add_filter('manage_edit-product_cat_columns','set_column');

function fill_column($deprecated,$column_name,$term_id)
{
    if ($column_name == 'category_page') {

        $term = get_term($term_id, 'product_cat');

        $pageID = '';
        $pageObjectsArray = get_field('page_for_show', $term);

        if(is_array($pageObjectsArray) && count($pageObjectsArray)){
            $pageID = $pageObjectsArray[0];
        }

        if($pageID && get_post_type($pageID) == 'category_page' && get_post_status($pageID) != 'trash'){

            $pageTitle = get_the_title($pageID);
            if(!$pageTitle){
                $pageTitle = get_post_field('post_name', $pageID);
            }

            echo '<strong><a href="/wp-admin/post.php?post='.$pageID.'&action=edit">'.$pageTitle.'</a></strong>';

        } else {
            if(stripos($term->slug, 'uncategorized') === false){
                echo '<a style="display: inline-block; padding: 3px" data-id="'.$term_id.'" class="add_category_page" href="/"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="12" height="12" x="0" y="0" viewBox="0 0 341.4 341.4" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><polygon points="192,149.4 192,0 149.4,0 149.4,149.4 0,149.4 0,192 149.4,192 149.4,341.4 192,341.4 192,192 341.4,192 341.4,149.4" fill="#2271b1"  class=""></polygon></g></svg></a>';
            }
        }
    }
}
add_filter ('manage_product_cat_custom_column', 'fill_column', 10,3);


add_action( 'trashed_post', 'trash_category_page' );
function trash_category_page($post_ID){
    if(get_post_type($post_ID) == 'category_page'){

        $name = 'page_for_show';
        $taxonomy = 'product_cat';
        $fieldID = getFieldID($name, null, $taxonomy);

        $terms = get_terms(array(
            'taxonomy' => 'product_cat',
            'numbers' => -1,
            'hide_empty' => false,
            'lang' => '',
            'fields' => 'ids',
        ));

        foreach ($terms as $term_id){
            $term = get_term($term_id, 'product_cat');
            $pageObjectsArray = get_field('page_for_show', $term);
            if (is_array($pageObjectsArray) && count($pageObjectsArray)) {
                $pageForShowID = $pageObjectsArray[0];
                if($pageForShowID == $post_ID && $fieldID){
                    update_term_meta($term_id, $name, array());
                }
            }
        }

        wp_delete_post($post_ID, true);
    }
}

add_action( 'untrashed_post', 'untrash_category_page', 10, 2 );
function untrash_category_page($post_ID, $previous_status){
    if(get_post_type($post_ID) == 'category_page'){

        $update_status = array(
            'post_type' => 'category_page',
            'ID' => $post_ID,
            'post_status' => 'private'
        );
        wp_update_post($update_status);

        $name = 'category_for_show';
        $postType = 'category_page';
        $fieldID = getFieldID($name, $postType, null);
        if($fieldID){
            update_post_meta($post_ID, $name, '');
            update_post_meta($post_ID, '_'.$name, $fieldID);
        }

    }
}

add_action('updated_post_meta', 'update_page_for_show', 10, 4);
function update_page_for_show( $meta_id, $object_id, $meta_key, $_meta_value ){
    if(get_post_type($object_id) == 'category_page' && $meta_key == 'category_for_show'){

        $categoryPage = $_meta_value;

        $name = 'page_for_show';
        $taxonomy = 'product_cat';
        $fieldID = getFieldID($name, null, $taxonomy);

        $terms = get_terms( array(
            'taxonomy' => 'product_cat',
            'numbers' => -1,
            'hide_empty' => false,
            'lang' => '',
            'fields' => 'ids',
        ));

        foreach ($terms as $term_id){
            $term = get_term($term_id, 'product_cat');
            $pageObjectsArray = get_field('page_for_show', $term);
            if (is_array($pageObjectsArray) && count($pageObjectsArray)) {
                $pageForShowID = $pageObjectsArray[0];
                if(($pageForShowID == $object_id) && $fieldID){
                    update_term_meta($term_id, $name, '');
                }
            }
        }

        if($categoryPage){
            update_term_meta($categoryPage, $name, array($object_id));
            update_term_meta($categoryPage, '_'.$name, $fieldID);
        }
    }
}

add_action('transition_post_status', 'public_category_page', 10, 3);
function public_category_page($new_status, $old_status, $post) {
    if('category_page' === $post->post_type){
        if ($new_status == 'publish' && $old_status != 'trash') {
            $update_status = array(
                'post_type' => 'category_page',
                'ID' => $post->ID,
                'post_status' => 'private'
            );
            wp_update_post($update_status);
        }
    }
}

add_action('wp_insert_post', 'update_cat_data', 10, 3);
function update_cat_data( $post_ID, $post, $update ){

    $category = get_field('category_for_show', $post_ID);

    if($category){
        $categoryPage = $category;

        $name = 'page_for_show';
        $taxonomy = 'product_cat';
        $fieldID = getFieldID($name, null, $taxonomy);

        $terms = get_terms( array(
            'taxonomy' => 'product_cat',
            'numbers' => -1,
            'hide_empty' => false,
            'lang' => '',
            'fields' => 'ids',
        ));

        foreach ($terms as $term_id){
            $term = get_term($term_id, 'product_cat');
            $pageObjectsArray = get_field('page_for_show', $term);
            if (is_array($pageObjectsArray) && count($pageObjectsArray)) {
                $pageForShowID = $pageObjectsArray[0];
                if(($pageForShowID == $post_ID) && $fieldID){
                    update_term_meta($term_id, $name, '');
                }
            }
        }

        if($categoryPage){
            update_term_meta($categoryPage, $name, array($post_ID));
            update_term_meta($categoryPage, '_'.$name, $fieldID);
        }
    }
}

/* edit product cat */
add_action('edited_'.'product_cat', 'edit_product_cat', 10, 2);
function edit_product_cat($term_id, $tt_id){

    $post_ID = '';
    $term = get_term($term_id, 'product_cat');
    $pageObjectsArray = get_field('page_for_show', $term);
    if (is_array($pageObjectsArray) && count($pageObjectsArray)) {
        $post_ID = $pageObjectsArray[0];
    }

    $name = 'category_for_show';
    $postType = 'category_page';
    $fieldID = getFieldID($name, $postType, null);

    if($fieldID){

        if(!$post_ID){

            $categoryPages = get_posts(array(
                'numberposts' => -1,
                'posts_per_page' => -1,
                'post_type' => 'category_page',
                'post_status' => 'publish,private,future,pending',
                'lang' => '',
                'fields' => 'ids',
            ));

            foreach ($categoryPages as $categoryPage){
                $catOfPage = get_field('category_for_show', $categoryPage);
                if($catOfPage == $term_id){
                    update_post_meta($categoryPage, $name, '');
                    update_post_meta($categoryPage, '_'.$name, $fieldID);
                }
            }

        } else {
            update_post_meta($post_ID, $name, $term_id);
            update_post_meta($post_ID, '_'.$name, $fieldID);
        }
    }

}

add_action( 'pre_delete_term', 'pre_product_cat_delete', 10, 2 );
function pre_product_cat_delete($term, $taxonomy){
    if($taxonomy == 'product_cat'){
        $term_id = $term;
        $term = get_term($term_id, 'product_cat');
        $pageObjectsArray = get_field('page_for_show', $term);
        if (is_array($pageObjectsArray) && count($pageObjectsArray)) {
            $pageForShowID = $pageObjectsArray[0];
            update_post_meta($pageForShowID, 'category_for_show', '');
        }
    }
}

add_filter('manage_edit-product_cat_sortable_columns', 'remove_sortable');
function remove_sortable($col) {
    unset($col['name']);
    unset($col['description']);
    unset($col['slug']);
    return $col;
}

/* category page register */
add_action( 'init', 'register_post_types' );
function register_post_types(){
    register_post_type( 'category_page', [
        'label'  => null,
        'labels' => [
            'name'               => 'Category pages',
            'singular_name'      => 'Category page',
            'add_new'            => 'Add',
            'add_new_item'       => 'Add',
            'edit_item'          => 'Edit category page',
            'new_item'           => 'New category page',
            'view_item'          => '',
            'search_items'       => 'Search category page',
            'not_found'          => 'Not found',
            'not_found_in_trash' => 'Not found in trash',
            'parent_item_colon'  => '',
            'menu_name'          => 'Category pages',
        ],
        'description'         => '',
        'public'              => true,
        'show_in_menu'        => null,
        'show_in_rest'        => true,
        'rest_base'           => null,
        'menu_position'       => null,
        'menu_icon'           => null,
        'hierarchical'        => false,
        'supports'            => [ 'title', 'editor' ],
        'taxonomies'          => [],
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'category_page'),
        'query_var'           => true,
    ]);
}

add_action('wp_ajax_add_category_page', 'add_category_page');
add_action('wp_ajax_nopriv_add_category_page', 'add_category_page');

function add_category_page()
{

    $id = '';
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
    }
    if ($id) {

        $id = intval($id);

        $term_name = get_term($id)->name;
        $language = pll_get_term_language($id);
        $categoryTitle = $term_name;

        $userID = get_current_user_id();

        $post_data = array(
            'post_type' => 'category_page',
            'post_title' => $categoryTitle,
            'post_status' => 'private',
            'post_author' => $userID,
        );

        $post_id = wp_insert_post($post_data);

        if($post_id){
            pll_set_post_language($post_id, $language);

            $name = 'category_for_show';
            $postType = 'category_page';
            $fieldID = getFieldID($name, $postType, null);
            if($fieldID){
                update_post_meta($post_id, $name, $id);
                update_post_meta($post_id, '_'.$name, $fieldID);
            }

            $name = 'page_for_show';
            $taxonomy = 'product_cat';
            $fieldID = getFieldID($name, null, $taxonomy);
            if($fieldID){
                update_term_meta($id, $name, '');
                update_term_meta($id, $name, array($post_id));
                update_term_meta($id, '_'.$name, $fieldID);
            }

            echo '/wp-admin/post.php?post='.$post_id.'&action=edit';

        } else {
            echo '';
        }

    } else {
        echo '';
    }

    wp_die();

}

add_action('add_meta_boxes', 'cc_gutenberg_register_files');
function cc_gutenberg_register_files() {
    $screen = get_current_screen();
    if($screen->post_type == 'category_page'){
        wp_register_script(
            'cc-block-script',
            get_template_directory_uri() .'/js/block-script.js',
            array( 'wp-blocks', 'wp-edit-post' )
        );
        register_block_type( 'cc/ma-block-files', array(
            'editor_script' => 'cc-block-script'
        ));
        echo '<style>.components-editor-notices__snackbar{display: none!important;}</style>';
    }
}

add_filter('post_row_actions', 'category_page_remove_actions', 10, 2);
function category_page_remove_actions( $actions, $post ) {
    if( $post->post_type == 'category_page' ) {
        unset($actions['inline hide-if-no-js']);
        unset($actions['view']);
    }
    return $actions;
}

add_filter( 'display_post_states', 'language_status_category_page', 10, 2 );
function language_status_category_page( $post_states, $post ){
    if(get_post_type($post->ID) == 'category_page'){
        $language = pll_get_post_language($post->ID);
        $busy = '(free)';
        if(get_field('category_for_show', $post->ID)){
            $busy = '(used)';
        }
        echo ' &mdash; ';
        echo "<span class='post-state'>".strtoupper($language).' '.$busy."</span>";
    } else {
        return $post_states;
    }
}

add_filter('acf/fields/taxonomy/query/name=category_for_show', 'filter_category_page_edit', 10, 3);
function filter_category_page_edit($args, $field, $post_id) {

    $terms = get_terms(array(
        'taxonomy' => 'product_cat',
        'numbers' => -1,
        'hide_empty' => false,
        'fields' => 'ids'
    ));

    $allTerms = array();

    foreach ($terms as $term){
        if(strtolower(get_term($term)->slug) != 'uncategorized'){
            $allTerms[] = $term;
        }
    }

    $categoryPages = get_posts( array(
        'numberposts' => -1,
        'posts_per_page' => -1,
        'post_type' => 'category_page',
        'post_status' => 'publish,private,future,pending',
        'fields' => 'ids',
        'post__not_in' => array($post_id)
    ));

    $existCats = array();

    foreach ($categoryPages as $categoryPage){
        $category = get_field('category_for_show', $categoryPage);
        if($category != null && intval($category)){
            $existCats[] = $category;
        }
    }

    $include = array_diff($allTerms, $existCats);

    $args['include'] = $include;
    $args['hide_empty'] = false;
    return $args;
}

add_filter('acf/fields/relationship/query/name=page_for_show', 'filter_category_edit', 10, 3);
function filter_category_edit($args, $field, $post_id) {

    if($post_id){

        $currentLang = pll_current_language();
        $exclude_ids = array();
        $terms = get_terms( array(
            'taxonomy' => 'product_cat',
            'numbers' => -1,
            'hide_empty' => false,
            'lang' => array($currentLang),
            'fields' => 'ids',
        ));

        $post_id = str_replace('term_', '', $post_id);

        foreach ($terms as $term){
            if($term != $post_id){
                $term = get_term($term, 'product_cat');
                $pageObjectsArray = get_field('page_for_show', $term);

                if(is_array($pageObjectsArray) && count($pageObjectsArray)){
                    $pageID = $pageObjectsArray[0];
                    $exclude_ids[] = $pageID;
                }
            }
        }

        $languagesArr = array();
        $languages = getLanguages();

        foreach ($languages as $k => $v){
            if($k != $currentLang){
                $languagesArr[] = $k;
            }
        }

        $categoryPages = get_posts( array(
            'numberposts' => -1,
            'posts_per_page' => -1,
            'post_type' => 'category_page',
            'post_status' => 'publish,private,future,pending',
            'fields' => 'ids',
            'lang' => $languagesArr,
        ));

        $exclude_ids = array_merge($exclude_ids, $categoryPages);
        $args['exclude'] = $exclude_ids;
    }
    return $args;
}


add_filter('pll_translate_post_meta', 'translate_post_meta', 10, 3);
function translate_post_meta($value, $key, $lang) {
    $newValue = '';
    if ('category_for_show' === $key) {
        $newValue = pll_get_term($value, $lang);
    }
    return $newValue;
}
