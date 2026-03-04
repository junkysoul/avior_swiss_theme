<?php
/**
 * My Account main page
 *
 */

defined( 'ABSPATH' ) || exit;


$_COOKIE['avior_redirect'] = '';

$languageSlug = pll_current_language();
$userID = get_current_user_id();


$userName = '';
if(get_user_meta($userID, 'first_name', true)){
    $userName = get_user_meta($userID, 'first_name', true);
} else if(get_user_meta($userID, 'billing_first_name', true)){
    $userName =  get_user_meta($userID, 'billing_first_name', true);
} else if($userName =  get_user_meta($userID, 'nickname', true)){
    $userName =  get_user_meta($userID, 'nickname', true);
}

$userLastName = '';
if(get_user_meta($userID, 'last_name', true)){
    $userLastName = get_user_meta($userID, 'last_name', true);
} else if(get_user_meta($userID, 'billing_last_name', true)){
    $userLastName =  get_user_meta($userID, 'billing_last_name', true);
}

$userProfileString = get_option('user_fields_personal_data_profile_of_user_name_' . $languageSlug);
if($userName && $userProfileString){
    $userProfileTitle = str_replace('{name}', $userName, $userProfileString);
} else {
    $userProfileTitle = "user's profile";
}


$shipping_first_name = get_user_meta($userID, 'shipping_first_name', true);
$shipping_last_name  = get_user_meta($userID, 'shipping_last_name', true);
$shipping_company    = get_user_meta($userID, 'shipping_company', true);
$shipping_address_1  = get_user_meta($userID, 'shipping_address_1', true);
$shipping_address_2  = get_user_meta($userID, 'shipping_address_2', true);
$shipping_city       = get_user_meta($userID, 'shipping_city', true);
$shipping_state      = get_user_meta($userID, 'shipping_state', true);
$shipping_postcode   = get_user_meta($userID, 'shipping_postcode', true);
$shipping_country    = get_user_meta($userID, 'shipping_country', true);

$billing_first_name  = get_user_meta($userID, 'billing_first_name', true);
$billing_last_name   = get_user_meta($userID, 'billing_last_name', true);
$billing_company     = get_user_meta($userID, 'billing_company', true);
$billing_address_1   = get_user_meta($userID, 'billing_address_1', true);
$billing_address_2   = get_user_meta($userID, 'billing_address_2', true);
$billing_city        = get_user_meta($userID, 'billing_city', true);
$billing_state       = get_user_meta($userID, 'billing_state', true);
$billing_postcode    = get_user_meta($userID, 'billing_postcode', true);
$billing_country     = get_user_meta($userID, 'billing_country', true);

$billing_email       = get_user_meta($userID, 'billing_email', true);
$billing_phone       = get_user_meta($userID, 'billing_phone', true);



$existShippingData = false;
if($shipping_first_name && $shipping_last_name && $shipping_address_1 && $shipping_postcode && $shipping_city){
    $existShippingData = true;
}


$existBillingData = false;
if($billing_first_name && $billing_last_name && $billing_address_1 && $billing_postcode && $billing_city){
    $existBillingData = true;
}


$correspondAddresses = true;
if($existBillingData && ($shipping_first_name != $billing_first_name || $shipping_last_name != $billing_last_name || $shipping_address_1 != $billing_address_1 || $shipping_postcode != $billing_postcode || $shipping_city != $billing_city)){
    $correspondAddresses = false;
}



?>

<div class="container my-account-container">

    <?php
    echo '<div class="woocommerce-notices-wrapper avior-wrapper">';
    wc_print_notices();
    echo '</div>';
    ?>

    <div class="account-top-center-container">
        <?php get_template_part('template-parts/account-top-center'); ?>
    </div>


    <div class="account-grid-items it-m it-m-bottom">
        <div class="account-grid-item saved-method-container">
            <div class="it-title border-bottom payments-title">
                <div class="it-title-flex">
                    <h2 class="account-title"><?php echo get_option('general_general_terms_saved_payments_' . $languageSlug); ?></h2>
                    <img class="not-selected" src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                </div>
            </div>
            <?php wc_get_template( 'myaccount/account-payments.php' ); ?>
        </div>
        <div class="account-grid-item">
        </div>
    </div>

    <div class="logout-link-sep"></div>

    <div class="logout-link">
        <a href="<?php echo esc_url( wc_get_account_endpoint_url('customer-logout') ); ?>"><?php echo get_option('general_general_terms_log_out_' . $languageSlug); ?></a>
    </div>

</div>
