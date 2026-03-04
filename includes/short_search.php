<?php

add_action('wp_ajax_short_search', 'short_search');
add_action('wp_ajax_nopriv_short_search', 'short_search');
function short_search(){
    $data = array();
    $data['result'] = 'empty';
    if(isset($_POST['str'])){
        $s = $_POST['str'];
        $posts = queryPosts('', $s, false, 'total_sales', 'desc', 0, 5, true);
        if(count($posts)){
            $data['result'] = 'not_empty';
            $html = '';
            foreach ($posts as $post){
                $html .= '<div class="result-item"><a class="result-item-el" data-description="'.$post['name'].'" href="'.$post['link'].'">'.$post['name'].'</a></div>';
            }
            $data['html'] = $html;
        }
    }
    wp_send_json($data);
}
