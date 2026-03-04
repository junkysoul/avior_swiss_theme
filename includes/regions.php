<?php

function getRegion(){
    $region = get_option('region_code');
    if(!$region){
        $region = 'ch';
    }
    return $region;
}
