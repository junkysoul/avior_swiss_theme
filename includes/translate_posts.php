<?php


function translate_post_as_private(){
    global $wpdb;
    if (! ( isset( $_GET['from_post']) || isset( $_POST['from_post'])  || ( isset($_REQUEST['action']) && 'translate_post_as_private' == $_REQUEST['action'] ) ) ) {
        wp_die('No post to duplicate has been supplied!');
    }

    if ( !isset($_GET['translate_nonce']) || !wp_verify_nonce( $_GET['translate_nonce'], '_wpnonce' ))
        return;

    $post_id = (isset($_GET['from_post']) ? absint( $_GET['from_post'] ) : absint( $_POST['from_post'] ));
    $translate_to = (isset($_GET['translate_to']) ? $_GET['translate_to'] : $_POST['translate_to']);
    $translate_from = pll_get_post_language($post_id);
    $post_type = (isset($_GET['post_type']) ? $_GET['post_type'] : $_POST['post_type'] );



    if($post_id && $translate_to && $translate_from && $post_type){

        if($post_type == 'product'){
            $newID = avior_tr_product($post_id, $translate_from, $translate_to);
        } else {
            $newID = avior_tr_post($post_id, $translate_from, $translate_to);
        }

        if($newID){
            wp_redirect( admin_url( 'post.php?action=edit&post=' . $newID ) );
        } else {
            wp_redirect( admin_url( 'edit.php?post_type='. $post_type  ) );
        }
        exit;


    } else {
        wp_die('Not enough data');
    }



}
add_action( 'admin_action_translate_post_as_private', 'translate_post_as_private' );



