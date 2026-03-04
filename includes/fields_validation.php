<?php

function requiredFieldValidation($array, $key, $name){
    $error = '';
    if(array_key_exists($key, $array)){
        $value = $array[$key];
        if($value === ''){
            $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . $name . '</strong>' );
        }
    }
    return $error;
}

function postcodeValidation($array, $key, $name){
    $error = '';
    $country  = 'CH';
    if(array_key_exists($key, $array)){
        $value = $array[$key];
        if($value === ''){
            $notice = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . $name . '</strong>' );
            $error = $notice;
        } else if ( ! WC_Validation::is_postcode( $value, $country ) ) {
            switch ( $country ) {
                case 'IE':
                    $error = sprintf( __( '%1$s is not valid. You can look up the correct Eircode <a target="_blank" href="%2$s">here</a>.', 'woocommerce' ), '<strong>' . $name . '</strong>', 'https://finder.eircode.ie' );
                    break;
                default:
                    $error = sprintf( __( 'Invalid %s', 'woocommerce' ), '<strong>' . $name . '</strong>' );
            }
        }
    }

    return $error;
}

function emailValidation($array, $key, $name){
    $error = '';
    if(array_key_exists($key, $array)){
        $value = $array[$key];
        if($value === ''){
            $error = sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . $name . '</strong>' );
        } else if(!is_email($value)){
            $error = sprintf( __( 'Invalid %s', 'woocommerce' ), $name );
        }
    }
    return $error;
}

function phoneValidation($array, $key, $name){
    $error = '';
    if(array_key_exists($key, $array)){
        $value = $array[$key];
        if(! WC_Validation::is_phone($value)){
            $error = sprintf( __( 'Invalid %s', 'woocommerce' ), $name );
        }
    }
    return $error;
}
