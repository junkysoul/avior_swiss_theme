<?php
/**
 * My Account main page
 *
 */

defined( 'ABSPATH' ) || exit;


$_COOKIE['avior_redirect'] = '';

$languageSlug = pll_current_language();
$userID = get_current_user_id();

$userData = get_userdata($userID);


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

$shipping_email      = get_user_meta($userID, 'shipping_email', true);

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

<div class="account-top-container">
    <div class="account-head">
        <h1><?php echo $userProfileTitle; ?></h1>
    </div>

    <div class="account-head-items account-grid-items">
        <a class="account-head-item account-grid-item" href="<?php echo esc_url( wc_get_account_endpoint_url('orders') ); ?>">
            <img src="<?= get_template_directory_uri() ?>/icons/archive.svg" alt="">
            <span><?php echo get_option('general_general_terms_orders_' . $languageSlug); ?></span>
        </a>
        <a class="account-head-item account-grid-item" href="/favorites">
            <img src="<?= get_template_directory_uri() ?>/icons/favorite.svg" alt="">
            <span><?php echo get_option('general_wishlist_wishlist_' . $languageSlug); ?></span>
        </a>
    </div>
</div>
<div class="account-center-container">
    <div class="account-grid-items it-m it-m-center">
        <div class="account-grid-item personal-data-item">
            <div class="it-title border-bottom">
                <div class="it-title-flex">
                    <h2 class="account-title"><?php echo get_option('general_general_terms_personal_information_' . $languageSlug); ?></h2>
                    <img class="not-selected toggle-edit" src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                </div>
            </div>

            <div class="it-edit-container edit-edited-fields hidden">
                <div class="customer-fields">
                    <div class="c-field">
                        <label for=""><?=get_option('user_fields_personal_data_first_name_'.$languageSlug)?></label>
                        <input type="text" autocomplete="name" placeholder="<?=get_option('user_fields_personal_data_first_name_'.$languageSlug)?>" required="" name="first_name" value="<?=$userName?>">
                    </div>
                    <div class="c-field">
                        <label for=""><?=get_option('user_fields_personal_data_last_name_'.$languageSlug)?></label>
                        <input type="text" autocomplete="surname" placeholder="<?=get_option('user_fields_personal_data_last_name_'.$languageSlug)?>" required="" name="last_name" value="<?=$userLastName?>">
                    </div>
                    <div class="c-field">
                        <label for=""><?=get_option('user_fields_personal_data_phone_'.$languageSlug)?></label>
                        <input type="text" autocomplete="phone" placeholder="<?=get_option('user_fields_personal_data_phone_'.$languageSlug)?>" required="" name="billing_phone" value="<?=$billing_phone?>">
                    </div>

                    <p class="account-save-data save-personal-data not-selected"><?= get_option('general_general_terms_save_' . $languageSlug) ?></p>
                </div>
            </div>

            <div class="it-data close-on-open">
                <div class="it-d-s">
                    <div class="edited-data-d edited-data-customer-personal">
                        <p class="c-name"><?=$userName?> <?=$userLastName?></p>
                        <p class="c-email"><?= $userData->user_email; ?></p>
                        <p class="c-billing-phone toggle-el <?php if(!$billing_phone): echo 'hidden'; endif; ?>"><?=$billing_phone?></p>
                    </div>
                </div>
                <div class="it-d-icon not-selected reset-pass-button">
                    <a href="<?=esc_url( wc_get_endpoint_url( 'edit-account' ) )?>"></a>
                    <img src="<?= get_template_directory_uri() ?>/icons/lock-blue.svg" alt="">
                    <span><?php echo get_option('general_general_terms_change_password_' . $languageSlug); ?></span>
                </div>
            </div>
        </div>
        <div class="account-grid-item">

            <div class="it-title border-bottom">
                <div class="it-title-flex">
                    <h2 class="account-title"><?php echo get_option('user_fields_personal_data_address_' . $languageSlug); ?></h2>
                    <img class="not-selected toggle-edit complex_open" src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                </div>
            </div>

            <div class="address-item shipping">

                <div class="it-edit-container edit-edited-fields hidden">
                    <div class="customer-fields">
                        <div class="account-customer-fields-title">
                            <span><?=get_option('general_general_terms_new_shipping_address_'.$languageSlug)?></span>
                            <div class="close-account-customer-fields not-selected">
                                <img src="<?= get_template_directory_uri() ?>/icons/light-close.svg" alt="">
                            </div>
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_first_name_'.$languageSlug)?></label>
                            <input type="text" autocomplete="name" placeholder="<?=get_option('user_fields_personal_data_first_name_'.$languageSlug)?>" required="" name="shipping_first_name" value="<?=$shipping_first_name?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_last_name_'.$languageSlug)?></label>
                            <input type="text" autocomplete="last_name" placeholder="<?=get_option('user_fields_personal_data_last_name_'.$languageSlug)?>" required="" name="shipping_last_name" value="<?=$shipping_last_name?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug)?></label>
                            <input type="text" autocomplete="address" placeholder="<?=get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug)?>" required="" name="shipping_address_1" value="<?=$shipping_address_1?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_company_'.$languageSlug)?></label>
                            <input type="text" autocomplete="company" placeholder="<?=get_option('user_fields_personal_data_company_'.$languageSlug)?>" name="shipping_company" value="<?=$shipping_company?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_postal_code_'.$languageSlug)?></label>
                            <input type="text" autocomplete="postal-code" placeholder="<?=get_option('user_fields_personal_data_postal_code_'.$languageSlug)?>" required="" name="shipping_postcode" value="<?=$shipping_postcode?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_city_'.$languageSlug)?></label>
                            <input type="text" autocomplete="city" placeholder="<?=get_option('user_fields_personal_data_city_'.$languageSlug)?>" required="" name="shipping_city" value="<?=$shipping_city?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_email_'.$languageSlug)?></label>
                            <input type="text" autocomplete="email" placeholder="<?=get_option('user_fields_personal_data_email_'.$languageSlug)?>" required="" name="billing_email" value="<?=$billing_email?>">
                        </div>

                        <p class="account-save-data not-selected"><?= get_option('general_general_terms_save_' . $languageSlug) ?></p>
                    </div>
                </div>

                <div class="it-data close-on-open">
                    <div class="it-d-s">
                        <div class="edited-data-d edited-data-customer-personal">
                            <p class="edited-data-title"><?= get_option('user_fields_personal_data_shipping_address_' . $languageSlug) ?></p>

                            <div class="appear-data toggle-el <?php if(!$existShippingData): echo 'hidden'; endif; ?>">
                                <p class="c-name"><?= $shipping_first_name ?> <?= $shipping_last_name ?></p>
                                <p class="c-address"><?= $shipping_address_1 ?></p>
                                <p class="c-postcode-city"><?= $shipping_postcode ?> <?= $shipping_city ?></p>
                                <?php if($billing_email): ?>
                                    <p class="c-email"><?= $billing_email ?></p>
                                <?php endif; ?>
                                <p class="c-country"><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></p>
                            </div>

                        </div>
                    </div>

                    <div class="it-d-icon add-address toggle-el not-selected <?php if($existShippingData): echo 'hidden'; endif; ?>">
                        <img src="<?= get_template_directory_uri() ?>/icons/plus-blue.svg" alt="">
                        <span><?php echo get_option('general_general_terms_add_new_address_' . $languageSlug); ?></span>
                    </div>

                    <div class="it-d-icon delete-address toggle-el not-selected <?php if(!$existShippingData): echo 'hidden'; endif; ?>">
                        <img src="<?= get_template_directory_uri() ?>/icons/trash-bin-red.svg" alt="">
                        <span><?php echo get_option('general_general_terms_remove_this_address_' . $languageSlug); ?></span>
                    </div>
                </div>
            </div>


            <div class="address-item toggle-el billing <?php if(!$existShippingData && !$existBillingData): echo 'hidden'; endif; ?>">

                <div class="it-edit-container edit-edited-fields hidden">
                    <div class="customer-fields">
                        <div class="account-customer-fields-title">
                            <span><?=get_option('general_general_terms_specify_billing_address_'.$languageSlug)?></span>
                            <div class="close-account-customer-fields not-selected">
                                <img src="<?= get_template_directory_uri() ?>/icons/light-close.svg" alt="">
                            </div>
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_first_name_'.$languageSlug)?></label>
                            <input type="text" autocomplete="name" placeholder="<?=get_option('user_fields_personal_data_first_name_'.$languageSlug)?>" required="" name="billing_first_name" value="<?=$billing_first_name?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_last_name_'.$languageSlug)?></label>
                            <input type="text" autocomplete="last_name" placeholder="<?=get_option('user_fields_personal_data_last_name_'.$languageSlug)?>" required="" name="billing_last_name" value="<?=$billing_last_name?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug)?></label>
                            <input type="text" autocomplete="address" placeholder="<?=get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug)?>" required="" name="billing_address_1" value="<?=$billing_address_1?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_company_'.$languageSlug)?></label>
                            <input type="text" autocomplete="company" placeholder="<?=get_option('user_fields_personal_data_company_'.$languageSlug)?>" name="billing_company" value="<?=$billing_company?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_postal_code_'.$languageSlug)?></label>
                            <input type="text" autocomplete="postal-code" placeholder="<?=get_option('user_fields_personal_data_postal_code_'.$languageSlug)?>" required="" name="billing_postcode" value="<?=$billing_postcode?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?=get_option('user_fields_personal_data_city_'.$languageSlug)?></label>
                            <input type="text" autocomplete="city" placeholder="<?=get_option('user_fields_personal_data_city_'.$languageSlug)?>" required="" name="billing_city" value="<?=$billing_city?>">
                        </div>

                        <p class="account-save-data not-selected"><?= get_option('general_general_terms_save_' . $languageSlug) ?></p>
                    </div>
                </div>

                <div class="it-data close-on-open">

                    <div class="it-d-s">
                        <div class="edited-data-d edited-data-customer-personal">
                            <p class="edited-data-title"><?= get_option('user_fields_personal_data_billing_address_' . $languageSlug) ?></p>

                            <p class="c-correspond toggle-el <?php if((!$correspondAddresses && $existBillingData)): echo 'hidden'; endif; ?>"><?= get_option('cart_checkout_corresponds_to_my_delivery_address_' . $languageSlug) ?></p>

                            <div class="address-saved-els appear-data toggle-el <?php if(!$existBillingData || $correspondAddresses): echo 'hidden'; endif; ?>">
                                <p class="c-name"><?=$billing_first_name?> <?=$billing_last_name?></p>
                                <p class="c-address"><?=$billing_address_1?></p>
                                <p class="c-postcode-city"><?=$billing_postcode?> <?=$billing_city?></p>
                                <p class="c-country"><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="it-d-icon add-address not-selected <?php if($existBillingData && !$correspondAddresses): echo 'hidden'; endif; ?>">
                        <img src="<?= get_template_directory_uri() ?>/icons/edit-blue.svg" alt="">
                        <span><?php echo get_option('general_general_terms_make_specify_billing_address_' . $languageSlug); ?></span>
                    </div>

                    <div class="it-d-icon delete-address not-selected <?php if(!$existBillingData || $correspondAddresses): echo 'hidden'; endif; ?>">
                        <img src="<?= get_template_directory_uri() ?>/icons/trash-bin-red.svg" alt="">
                        <span><?php echo get_option('general_general_terms_remove_this_address_' . $languageSlug); ?></span>
                    </div>
                </div>
            </div>



        </div>
    </div>
</div>

