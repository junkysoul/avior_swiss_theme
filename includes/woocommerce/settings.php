<?php

remove_action( 'before_woocommerce_pay', 'woocommerce_output_all_notices', 10 );
add_filter( 'woocommerce_should_load_paypal_standard', '__return_true' );
