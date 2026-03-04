<?php

add_action('wp_ajax_avior_query_posts', 'avior_query_posts');
add_action('wp_ajax_nopriv_avior_query_posts', 'avior_query_posts');
function avior_query_posts(){
    $filter = '';
    $s = '';
    $alternate = '';
    $term_id = '';

    $orderby = '';
    $order = '';

    $data = array();

    if(isset($_POST['filter']) && $_POST['filter']){
        $filter = $_POST['filter'];
    }
    if(isset($_POST['s']) && $_POST['s']){
        $s = $_POST['s'];
        $data['s'] = $s;
    }
    if(isset($_POST['alternate']) && $_POST['alternate']){
        $alternate = $_POST['alternate'];
    }
    if(isset($_POST['term_id']) && $_POST['term_id']){
        $term_id = $_POST['term_id'];
    }

    if($filter == 'high_price'){
        $orderby = 'price';
        $order = 'desc';
    } elseif($filter == 'low_price'){
        $orderby = 'price';
        $order = 'asc';
    } elseif($filter == 'new'){
        $orderby = 'date';
        $order = 'desc';
    } elseif($filter == 'bestseller'){
        $orderby = 'total_sales';
        $order = 'desc';
    }

    $data['orderby'] = $orderby;
    $data['order'] = $order;

    $results = queryPosts($filter, $s, $alternate, '', '', $term_id);

    ob_start();
    get_template_part( 'template-parts/search-cat-grid', null, array( 'gridProducts' => $results ));
    $data['html'] = ob_get_clean();

    wp_send_json($data);
}
