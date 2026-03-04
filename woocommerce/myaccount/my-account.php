<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * My Account navigation.
 *
 * @since 2.6.0
 */


$languageSlug = pll_current_language();
$userID = get_current_user_id();
$userName = get_user_meta($userID, 'first_name', true);
if(!$userName){
    $userName =  get_user_meta($userID, 'shipping_first_name', true);
}
if(!$userName){
    $userName =  get_user_meta($userID, 'nickname', true);
}
$userProfileString = get_option('user_fields_personal_data_profile_of_user_name_' . $languageSlug);
if($userName && $userProfileString){
    $userProfileTitle = str_replace('{name}', $userName, $userProfileString);
} else {
    $userProfileTitle = "user's profile";
}

if ( is_account_page() ) {
    $endpoint = WC()->query->get_current_endpoint();
    if($endpoint == 'add-payment-method'){
        wc_get_template( 'myaccount/account-main.php' );
    }
}



?>

<?php
do_action( 'woocommerce_account_content' );
?>


