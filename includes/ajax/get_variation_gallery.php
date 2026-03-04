<?php

add_action('wp_ajax_get_variation_gallery', 'get_variation_gallery');
add_action('wp_ajax_nopriv_get_variation_gallery', 'get_variation_gallery');
function get_variation_gallery(){
    $data = array();
    if(isset($_POST['variationID'])){
        $variationID = $_POST['variationID'];

        ob_start();
        get_template_part( 'template-parts/variation-slider', null, array( 'variationID' => $variationID ));
        $variationSlider = ob_get_clean();

        $data['result'] = 'success';
        $data['html'] = $variationSlider;
        $data['id'] = $variationID;
    }
    else {
        $data['result'] = 'failure';
    }
    wp_send_json($data);
}
