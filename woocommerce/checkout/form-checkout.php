<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
    return;
}

remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);

$userID = get_current_user_id();
$languageSlug = pll_current_language();
global $wpdb;

$orderButtonText = get_option('cart_cart_submit_order_and_proceed_to_payment_' . $languageSlug);


$correspondAddresses = true;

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

$email       = get_user_meta($userID, 'billing_email', true);
$phone       = get_user_meta($userID, 'billing_phone', true);



$existShippingData = false;
if($shipping_first_name && $shipping_last_name && $shipping_address_1 && $shipping_postcode && $shipping_city){
    $existShippingData = true;
}

$existBillingData = false;
if($billing_first_name && $billing_last_name && $billing_address_1 && $billing_postcode && $billing_city){
    $existBillingData = true;
}

if($existBillingData && ($shipping_first_name != $billing_first_name || $shipping_last_name != $billing_last_name || $shipping_address_1 != $billing_address_1 || $shipping_postcode != $billing_postcode || $shipping_city != $billing_city)){
    $correspondAddresses = false;
}

$customerFieldsBilling = array(
    'first_name' => array('label' => get_option('user_fields_personal_data_first_name_'.$languageSlug), 'v_name' => 'b_first_name', 'name' => 'billing_first_name', 'code' => 'first_name', 'required' => true, 'id' => 'name', 'autocomplete' => 'name', 'value' => $billing_first_name),
    'last_name' => array('label' => get_option('user_fields_personal_data_last_name_'.$languageSlug), 'v_name' => 'b_last_name', 'name' => 'billing_last_name', 'code' => 'last_name', 'required' => true, 'id' => 'surname', 'autocomplete' => 'surname', 'value' => $billing_last_name),
    'address' => array('label' => get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug), 'v_name' => 'b_address_1', 'name' => 'billing_address_1', 'code' => 'address', 'required' => true, 'id' => 'address', 'autocomplete' => 'address', 'value' => $billing_address_1),
    'company' => array('label' => get_option('user_fields_personal_data_company_'.$languageSlug), 'v_name' => 'b_company', 'name' => 'billing_company', 'code' => 'company', 'required' => false, 'id' => 'company', 'autocomplete' => 'company', 'value' => $billing_company),
    'postcode' => array('label' => get_option('user_fields_personal_data_postal_code_'.$languageSlug), 'v_name' => 'b_postcode', 'name' => 'billing_postcode', 'code' => 'postcode', 'required' => true, 'id' => 'postal-code', 'autocomplete' => 'postal-code', 'value' => $billing_postcode),
    'city' => array('label' => get_option('user_fields_personal_data_city_'.$languageSlug), 'v_name' => 'b_city', 'name' => 'billing_city', 'code' => 'city', 'required' => true, 'id' => 'city', 'autocomplete' => 'city', 'value' => $billing_city),
);

$customerFieldsShipping = array(
    'first_name' => array('label' => get_option('user_fields_personal_data_first_name_'.$languageSlug), 'v_name' => 's_first_name', 'name' => 'shipping_first_name', 'code' => 'first_name', 'required' => true, 'id' => 'name', 'autocomplete' => 'name', 'value' => $shipping_first_name),
    'last_name' => array('label' => get_option('user_fields_personal_data_last_name_'.$languageSlug), 'v_name' => 's_last_name', 'name' => 'shipping_last_name', 'code' => 'last_name', 'required' => true, 'id' => 'surname', 'autocomplete' => 'surname', 'value' => $shipping_last_name),
    'address' => array('label' => get_option('user_fields_personal_data_street_and_house_number_'.$languageSlug), 'v_name' => 's_address_1', 'name' => 'shipping_address_1', 'code' => 'address', 'required' => true, 'id' => 'address', 'autocomplete' => 'address', 'value' => $shipping_address_1),
    'company' => array('label' => get_option('user_fields_personal_data_company_'.$languageSlug), 'v_name' => 's_company', 'name' => 'shipping_company', 'code' => 'company', 'required' => false, 'id' => 'company', 'autocomplete' => 'company', 'value' => $shipping_company),
    'postcode' => array('label' => get_option('user_fields_personal_data_postal_code_'.$languageSlug), 'v_name' => 's_postcode', 'name' => 'shipping_postcode', 'code' => 'postcode', 'required' => true, 'id' => 'postal-code', 'autocomplete' => 'postal-code', 'value' => $shipping_postcode),
    'city' => array('label' => get_option('user_fields_personal_data_city_'.$languageSlug), 'v_name' => 's_city', 'name' => 'shipping_city', 'code' => 'city', 'required' => true, 'id' => 'city', 'autocomplete' => 'city', 'value' => $shipping_city),
);

$customerEmail = array(
    'email' => array('label' => get_option('user_fields_personal_data_email_'.$languageSlug), 'v_name' => 'b_email', 'name' => 'billing_email', 'code' => 'email', 'required' => true, 'id' => 'email', 'autocomplete' => 'email', 'value' => $email),
);

$customerFieldsPhone = array(
    'phone' => array('label' => get_option('user_fields_personal_data_phone_'.$languageSlug), 'name' => 'billing_phone', 'code' => 'phone', 'required' => false, 'id' => 'billing_phone', 'autocomplete' => 'tel', 'value' => $phone),
);

$chosenGatewayIcons = '';
if ( WC()->cart->needs_payment() ) {
    $available_gateways = WC()->payment_gateways()->get_available_payment_gateways();
    WC()->payment_gateways()->set_current_gateway( $available_gateways );
} else {
    $available_gateways = array();
}
if ( ! empty( $available_gateways ) ) {
    foreach ( $available_gateways as $gateway ) {
        if($gateway->chosen){
            $icons = getPaymentIcons($gateway->id);
            $chosenGatewayIcons = '<div class="payment-icons">';
            foreach ($icons as $icon){
                $chosenGatewayIcons.= '<div class="p-icon">';
                $chosenGatewayIcons.= $icon;
                $chosenGatewayIcons.= '</div>';
            }
            $chosenGatewayIcons.= '</div>';
        }
    }
}

if(WC()->cart->get_shipping_total() == 0){
    $shippingPriceStr = 0;
} else {
    $shippingPriceStr = get_woocommerce_currency_symbol().' '.number_format(WC()->cart->get_shipping_total(), 2, '.', ' ');
}

$activeStage = 2;
$activeStep = 1;

if($existShippingData && $email){
    $activeStage = 3;
}


?>

<style>
    .checkout-footer-menu {
        display: none;
    }
</style>

<div class="checkout-container woocommerce-grey-container-outer container" data-max-stage="<?= $activeStage ?>" data-max-step="1" data-stage="<?= $activeStage ?>" data-step="<?= $activeStep ?>" data-current-stage="2">

    <div class="woocommerce-grey-container-inner">

        <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

            <?php
            echo '<div class="avior-notice"><div class="woocommerce-notices-wrapper avior-wrapper">';
            wc_print_notices();
            echo '</div></div>';
            ?>

            <div class="checkout-stage-indicator">
                <div class="checkout-stages">

                    <div class="checkout-stage-el has-done" data-stage-number="1" style="z-index: 1;">
                        <div class="checkout-stage-number not-selected">
                            <span>1</span>
                            <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                        </div>
                        <span class="checkout-stage-name"><?=get_option('login_register_login_register_registration_'.$languageSlug) ?></span>
                    </div>

                    <div class="checkout-stage-el to-stage <?php if($activeStage == 2): echo 'active'; endif; ?>" data-stage-number="2" data-step-number="2" style="z-index: 2;">
                        <div class="checkout-stage-number not-selected">
                            <span>2</span>
                            <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                        </div>
                        <span class="checkout-stage-name"><?=get_option('user_fields_personal_data_address_'.$languageSlug) ?></span>
                    </div>

                    <div class="checkout-stage-el to-stage <?php if($activeStage == 3): echo 'active'; endif; ?>" data-stage-number="3" data-step-number="1" style="z-index: 3;">
                        <div class="checkout-stage-number not-selected">
                            <span>3</span>
                            <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                        </div>
                        <span class="checkout-stage-name"><?=get_option('general_general_terms_payment_method_'.$languageSlug) ?></span>
                    </div>

                    <div class="checkout-stage-el to-stage <?php if($activeStage == 4): echo 'active'; endif; ?>" data-stage-number="4" data-step-number="1" style="z-index: 4;">
                        <div class="checkout-stage-number not-selected">
                            <span>4</span>
                            <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                        </div>
                        <span class="checkout-stage-name"><?=get_option('general_general_terms_confirm_'.$languageSlug) ?></span>
                    </div>

                    <div class="checkout-stage-el <?php if($activeStage == 5): echo 'active'; endif; ?>" data-stage-number="5" style="z-index: 5;">
                        <div class="checkout-stage-number not-selected">
                            <span>5</span>
                            <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                        </div>
                        <span class="checkout-stage-name"><?=get_option('general_general_terms_finished_'.$languageSlug) ?></span>
                    </div>

                </div>
            </div>


            <div class="cart-checkout-item-container without-margin" data-stage="4">

                <div class="stage-title-border-bottom last-stage-top">
                    <h2><?= get_option('cart_checkout_check_order_' . $languageSlug) ?></h2>
                    <div class="checkout-submit-b">
                        <p class="checkout-submit-b-button not-selected"><?php echo esc_html( get_option('cart_checkout_buy_now_' . $languageSlug) ); ?></p>
                    </div>
                </div>

            </div>

            <div class="cart-checkout-item-container without-margin" data-stage="2" data-step="1">
                <div class="checkout-step stage-el stage-2 step-1 margin-top">
                    <?php
                    if ($checkout->get_checkout_fields()) : ?>

                        <?php do_action('woocommerce_checkout_before_customer_details'); ?>

                        <div class="step-title first-step-title">
                            <h2><?= get_option('user_fields_personal_data_shipping_address_' . $languageSlug) ?></h2>
                        </div>

                        <div class="customer-fields">
                            <div class="customer-fields-el">

                                <div class="c-field gender-field">

                                    <div class="user-gender-select">
                                        <div class="user-gender-select-cont not-selected">
                                            <div class="user-gender-select-el female" data-select="female">
                                                <span><?= get_option('user_fields_personal_data_woman_' . $languageSlug) ?></span>
                                            </div>
                                            <div class="user-gender-select-el male" data-select="male">
                                                <span><?= get_option('user_fields_personal_data_man_' . $languageSlug) ?></span>
                                            </div>

                                            <div class="user-gender-select-border"></div>
                                            <div class="gender-thumb <?php if(getUserGender()): echo getUserGender(); else: echo 'female'; endif; ?>"></div>
                                        </div>

                                    </div>

                                    <select name="user_gender" id="user_gender" style="display: none;">
                                        <option value="female" <?php if(getUserGender() == 'female'): echo 'selected'; endif; ?>><?= get_option('user_fields_personal_data_female_' . $languageSlug) ?></option>
                                        <option value="male" <?php if(getUserGender() == 'male'): echo 'selected'; endif; ?>><?= get_option('user_fields_personal_data_male_' . $languageSlug) ?></option>
                                    </select>

                                    <?php if($existBillingData && !$existShippingData): ?>
                                        <p class="not-selected checkout-insert-data"><?= get_option('cart_checkout_use_billing_address_' . $languageSlug) ?></p>
                                    <?php endif; ?>

                                </div>

                                <div class="checkout-main-user-fields v-shipping-fields">
                                    <?php foreach ($customerFieldsShipping as $field): ?>
                                        <div class="c-field">
                                            <label for=""><?= $field['label'] ?><?php if ($field['required']): echo '*'; endif; ?></label>
                                            <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                                                   placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                                                   name="<?= $field['v_name'] ?>"
                                                   value="<?= $field['value']; ?>">
                                        </div>
                                    <?php endforeach; ?>

                                    <?php foreach ($customerEmail as $field): ?>
                                        <div class="c-field">
                                            <label for=""><?= $field['label'] ?><?php if ($field['required']): echo '*'; endif; ?></label>
                                            <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                                                   placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                                                   name="<?= $field['v_name'] ?>"
                                                   value="<?= $field['value']; ?>">
                                        </div>
                                    <?php endforeach; ?>

                                    <div class="c-field default-country">
                                        <div class="default-country-field">
                                            <span><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></span>
                                            <input data-value="<?= get_option('general_general_terms_switzerland_' . $languageSlug) ?>" type="hidden" name="billing_country" id="billing_country" value="CH"
                                                   autocomplete="country" class="country_to_state" readonly="readonly">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <?php do_action('woocommerce_checkout_after_customer_details'); ?>

                        <div class="stage-submit save-button stage-next-button">
                            <p class="not-selected stage-submit-button enabled st-all" data-stage="2" data-step="1" data-go-to-stage="2" data-go-to-step="2">
                                <?= get_option('general_general_terms_save_' . $languageSlug) ?>
                            </p>
                        </div>

                    <?php endif; ?>
                </div>
            </div>

            <div class="hidden-inputs" style="display: none;">
                <input checked id="ship-to-different-address-checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" type="checkbox" name="ship_to_different_address" value="1">
                <?php foreach ($customerFieldsBilling as $field): ?>
                    <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                           placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                           name="<?= $field['name'] ?>" id="<?= $field['name'] ?>"
                           value="<?= $field['value']; ?>">
                <?php endforeach; ?>
                <?php foreach ($customerEmail as $field): ?>
                    <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                           placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                           name="<?= $field['name'] ?>"
                           value="<?= $field['value']; ?>">
                <?php endforeach; ?>
                <?php foreach ($customerFieldsShipping as $field): ?>
                    <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                           placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                           name="<?= $field['name'] ?>" id="<?= $field['name'] ?>"
                           value="<?= $field['value']; ?>">
                <?php endforeach; ?>
                <input data-value="<?= get_option('general_general_terms_switzerland_' . $languageSlug) ?>" type="hidden" name="shipping_country" id="shipping_country" value="CH"
                       autocomplete="country" class="country_to_state" readonly="readonly">
            </div>

            <div class="cart-checkout-item-container without-margin" data-stage="2" data-step="2">
                <div class="checkout-step stage-el margin-top">
                    <div class="checkout-grid">

                        <div class="checkout-grid-el">

                            <div class="user-saved-data">

                                <div class="data-group data-group-s data-group-shipping">
                                    <div class="second-step-title edit-stage-data stage-title-border-bottom">
                                        <h2><?= get_option('user_fields_personal_data_shipping_address_' . $languageSlug) ?></h2>
                                        <div data-term="shipping" data-action="open" data-go-to-stage="2" data-go-to-step="1" class="edit-icon edit-fields-checkout not-selected">
                                            <img src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                                        </div>
                                    </div>

                                    <div class="edited-fields it-ed">

                                        <div class="edit-edited-fields hidden">
                                            <div class="customer-fields">
                                                <div class="customer-fields-el">
                                                    <div class="checkout-main-user-fields step-2-shipping">
                                                        <?php foreach ($customerFieldsShipping as $field): ?>
                                                            <div class="c-field">
                                                                <label for=""><?= $field['label'] ?><?php if ($field['required']): echo '*'; endif; ?></label>
                                                                <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                                                                       placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                                                                       name="<?= $field['v_name'] ?>"
                                                                       value="<?= $field['value']; ?>">
                                                            </div>
                                                        <?php endforeach; ?>
                                                        <?php foreach ($customerEmail as $field): ?>
                                                            <div class="c-field">
                                                                <label for=""><?= $field['label'] ?><?php if ($field['required']): echo '*'; endif; ?></label>
                                                                <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                                                                       placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                                                                       name="<?= $field['v_name'] ?>"
                                                                       value="<?= $field['value']; ?>">
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="close-on-open">
                                            <div class="edited-data-d edited-data-customer-personal">
                                                <p class="c-firstname-lastname"><?php echo $shipping_first_name; ?> <?php echo $shipping_last_name; ?></p>
                                                <p class="c-address"><?php echo $shipping_address_1; ?></p>
                                                <p class="c-postcode-city"><?php echo $shipping_postcode; ?> <?php echo $shipping_city; ?></p>
                                                <p class="c-country"><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></p>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="data-group last">
                                    <div class="second-step-title edit-stage-data stage-title-border-bottom">
                                        <h2><?= get_option('general_general_terms_contact_details_' . $languageSlug) ?></h2>
                                    </div>

                                    <div class="edited-data-d edited-data-customer-personal">
                                        <p class="c-email"><?php echo $email; ?></p>
                                    </div>
                                </div>

                            </div>

                            <div class="step-fields">
                                <div class="customer-fields customer-phone">
                                    <?php foreach ($customerFieldsPhone as $field): ?>
                                        <div class="c-field">
                                            <label for=""><?= $field['label'] ?><?php if ($field['required']): echo '*'; endif; ?> (<?php echo get_option('general_general_terms_optional_' . $languageSlug); ?>)</label>
                                            <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                                                   placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                                                   name="<?= $field['name'] ?>"
                                                   value="<?= $field['value']; ?>">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if(get_option('notices_checkout_package_is_ready_notice_' . $languageSlug)): ?>
                                    <p class="step-fields-info"><?= get_option('notices_checkout_package_is_ready_notice_' . $languageSlug) ?></p>
                                <?php endif; ?>
                            </div>

                        </div>


                        <div class="checkout-grid-el">

                            <div class="data-group data-group-s data-group-billing">

                                <div class="second-step-title edit-stage-data stage-title-border-bottom">
                                    <h2><?= get_option('user_fields_personal_data_billing_address_' . $languageSlug) ?></h2>
                                    <div data-term="billing" data-action="open" data-go-to-stage="2" data-go-to-step="1" class="edit-icon edit-fields-checkout not-selected">
                                        <img src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                                    </div>
                                </div>

                                <div class="edited-fields it-ed">

                                    <div class="edit-edited-fields hidden">
                                        <div class="customer-fields">
                                            <div class="customer-fields-el">
                                                <div class="checkout-main-user-fields step-2-billing">
                                                    <?php foreach ($customerFieldsBilling as $field): ?>
                                                        <div class="c-field">
                                                            <label for=""><?= $field['label'] ?><?php if ($field['required']): echo '*'; endif; ?></label>
                                                            <input type="text" autocomplete="<?= $field['autocomplete'] ?>"
                                                                   placeholder="<?= $field['label'] ?>" <?php if ($field['required']): echo 'required'; endif; ?>
                                                                   name="<?= $field['v_name'] ?>"
                                                                   value="<?= $field['value']; ?>">
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="close-on-open billing-section-data">
                                        <div class="edited-data-d edited-data-customer-personal billing-address-data <?php if($correspondAddresses): echo 'hidden'; endif; ?>">
                                            <p class="c-billing-firstname-lastname"><?php echo $billing_first_name; ?> <?php echo $billing_last_name; ?></p>
                                            <p class="c-billing-address"><?php echo $billing_address_1; ?></p>
                                            <p class="c-billing-postcode-city"><?php echo $billing_postcode; ?> <?php echo $billing_city; ?></p>
                                            <p class="c-billing-country"><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></p>
                                        </div>

                                        <div class="billing-message <?php if(!$correspondAddresses): echo 'hidden'; endif; ?>">
                                            <p class="b-m-t"><?= get_option('cart_checkout_corresponds_to_my_delivery_address_' . $languageSlug) ?></p>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="stage-submit further-button stage-next-button">
                                <p class="not-selected stage-submit-button enabled st-all" data-stage="2" data-step="2" data-go-to-stage="3" data-go-to-step="0">
                                    <?= get_option('general_general_terms_further_' . $languageSlug) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="checkout-double" data-stage="3" data-stage-plus="4">
                <div class="checkout-double-el checkout-double-left">

                    <div class="cart-checkout-item-container without-margin" data-stage="4">
                        <div class="delivery-option">
                            <div class="stage-title-border-bottom margin-bottom">
                                <h2><?= get_option('cart_checkout_delivery_option_' . $languageSlug) ?></h2>
                            </div>
                            <div class="delivery-option-info">
                                <img src="<?= get_template_directory_uri() ?>/icons/car.svg" alt="">

                                <p class="delivery-date"><?= getDeliveryDate(); ?></p>
                                <p class="delivery-name"><?= get_option('cart_checkout_standard_delivery_' . $languageSlug) ?></p>
                                <p class="delivery-self"><span class="delivery-title"><?= get_option('cart_cart_shipping_' . $languageSlug) ?>:</span><span class="delivery-cost"><?=$shippingPriceStr?></span></p>
                            </div>
                        </div>
                    </div>

                    <div class="cart-checkout-item-container checkout-order-review-cont" data-stage="4">
                        <div class="checkout-order-review">
                            <?php wc_get_template('checkout/only-items.php'); ?>
                        </div>
                    </div>


                    <div class="cart-checkout-item-container payments-item" data-stage="3">
                        <div class="checkout-payments">
                            <?php
                            wc_get_template(
                                'checkout/payment.php',
                                array(
                                    'checkout'           => WC()->checkout(),
                                    'available_gateways' => $available_gateways,
                                )
                            );
                            ?>
                        </div>
                    </div>

                </div>
                <div class="checkout-double-el checkout-double-right">
                    <div class="checkout-double-right-inner">

                        <div class="cart-checkout-item-container p-method" data-stage="4">
                            <div class="second-step-title edit-stage-data stage-title-border-bottom margin-bottom">
                                <h2><?= get_option('user_fields_personal_data_shipping_address_' . $languageSlug) ?></h2>
                                <div data-term="shipping" data-action="go" data-go-to-stage="2" data-go-to-step="2" class="edit-icon edit-fields-checkout not-selected">
                                    <img src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                                </div>
                            </div>
                            <div class="edited-data-customer-personal">
                                <p class="c-firstname-lastname"><?php echo $shipping_first_name; ?> <?php echo $shipping_last_name; ?></p>
                                <p class="c-address"><?php echo $shipping_address_1; ?></p>
                                <p class="c-postcode-city"><?php echo $shipping_postcode; ?> <?php echo $shipping_city; ?></p>
                                <p class="c-country"><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></p>
                            </div>
                        </div>

                        <div class="cart-checkout-item-container p-method" data-stage="4">
                            <div class="second-step-title edit-stage-data stage-title-border-bottom margin-bottom">
                                <h2><?= get_option('user_fields_personal_data_billing_address_' . $languageSlug) ?></h2>
                                <div data-term="billing" data-action="go" data-go-to-stage="2" data-go-to-step="2"
                                     class="edit-icon edit-fields-checkout not-selected">
                                    <img src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                                </div>
                            </div>


                            <div class="billing-section-data">
                                <div class="edited-data-d edited-data-customer-personal billing-address-data <?php if($correspondAddresses): echo 'hidden'; endif; ?>">
                                    <p class="c-billing-firstname-lastname"><?php echo $billing_first_name; ?> <?php echo $billing_last_name; ?></p>
                                    <p class="c-billing-address"><?php echo $billing_address_1; ?></p>
                                    <p class="c-billing-postcode-city"><?php echo $billing_postcode; ?> <?php echo $billing_city; ?></p>
                                    <p class="c-billing-country"><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></p>
                                </div>

                                <div class="billing-message <?php if(!$correspondAddresses): echo 'hidden'; endif; ?>">
                                    <p class="b-m-t"><?= get_option('cart_checkout_corresponds_to_my_delivery_address_' . $languageSlug) ?></p>
                                </div>
                            </div>

                        </div>

                        <div class="cart-checkout-item-container p-method" data-stage="4">
                            <div class="second-step-title edit-stage-data stage-title-border-bottom margin-bottom">
                                <h2><?= get_option('cart_checkout_payment_method_' . $languageSlug) ?></h2>
                                <div data-action="go" data-go-to-stage="3" data-go-to-step="0" class="edit-icon edit-fields-checkout not-selected">
                                    <img src="<?= get_template_directory_uri() ?>/icons/edit_light.svg" alt="">
                                </div>
                            </div>
                            <div class="p-method-s">
                                <?php echo $chosenGatewayIcons; ?>
                            </div>
                        </div>

                        <div class="cart-checkout-item-container coupon-checkout-cont" data-stage="4">
                            <div class="coupon-checkout">
                                <p class="checkout-coupon-head">
                                    <span class="checkout-coupon-title"><?php echo get_option('cart_cart_promo_code_' . $languageSlug); ?></span> <span class="checkout-coupon-optional">(<?php echo get_option('general_general_terms_optional_' . $languageSlug); ?>)</span>
                                </p>
                                <div class="checkout-coupon-els">
                                    <input type="text" name="coupon_code_checkout" class="input-text" placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" id="coupon_code_checkout" value="">
                                    <p class="checkout-coupon-b not-selected"><?php esc_attr_e('Apply coupon', 'woocommerce'); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="cart-checkout-item-container" data-stage="3" data-stage-plus="4">
                            <div class="checkout-total">
                                <div id="order_review" class="woocommerce-checkout-review-order">
                                    <?php do_action( 'woocommerce_checkout_order_review' ); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="checkout-submit-real" style="display: none;">
                <?php $orderButtonText = get_option('cart_cart_submit_order_and_proceed_to_payment_'.$languageSlug); ?>

                <?php do_action( 'woocommerce_review_order_before_submit' ); ?>
                <?php echo apply_filters( 'woocommerce_order_button_html', '<button type="submit" class="button alt" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $orderButtonText ) . '" data-value="' . esc_attr( $orderButtonText ) . '">' . esc_html( $orderButtonText ) . '</button>' ); // @codingStandardsIgnoreLine ?>
                <?php do_action( 'woocommerce_review_order_after_submit' ); ?>
            </div>

        </form>

        <div class="cart-checkout-item-container" style="display: none;">
            <form class="checkout_coupon woocommerce-form-coupon" method="post" style="">
                <p class="checkout-coupon-head">
                    <span class="checkout-coupon-title"><?php echo get_option('cart_cart_promo_code_' . $languageSlug); ?></span> <span class="checkout-coupon-optional">(<?php echo get_option('general_general_terms_optional_' . $languageSlug); ?>)</span>
                </p>
                <div class="checkout-coupon-els">
                    <input type="text" name="coupon_code" class="input-text" placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" id="coupon_code" value="">
                    <button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_attr_e('Apply coupon', 'woocommerce'); ?></button>
                </div>
            </form>
        </div>

    </div>

</div>

<script>

    jQuery(document).ready(function($) {

        let themePath = '<?= get_template_directory_uri(); ?>';

        let paymentMethodsIcon = {
            'stripe': '<div class="payment-icons"><div class="p-icon"><img class="visa-icon" src="'+ themePath +'/icons/visa-icon.svg" alt=""></div><div class="p-icon"><img src="'+ themePath +'/icons/master-card.svg" alt=""></div></div>',
            'paypal': '<div class="payment-icons"><div class="p-icon"><img class="paypal-icon" src="'+ themePath +'/icons/paypal.svg" alt=""></div></div>',
            'igfw_invoice_gateway': '<div class="payment-icons"><div class="p-icon"><div class="ic-img"><span class="ic-title">'+'<?php echo get_option('general_General_terms_invoice_'.$languageSlug) ?>'+'</span><div class="ic-add"><span></span><span></span></div></div></div></div>'
        };

        let billingData = {
            'billing_first_name': '<?php echo get_user_meta($userID, 'billing_first_name', true); ?>',
            'billing_last_name': '<?php echo get_user_meta($userID, 'billing_last_name', true); ?>',
            'billing_company': '<?php echo get_user_meta($userID, 'billing_company', true); ?>',
            'billing_address_1': '<?php echo get_user_meta($userID, 'billing_address_1', true); ?>',
            'billing_city': '<?php echo get_user_meta($userID, 'billing_city', true); ?>',
            'billing_state': '<?php echo get_user_meta($userID, 'billing_state', true); ?>',
            'billing_postcode': '<?php echo get_user_meta($userID, 'billing_postcode', true); ?>',
            'billing_email': '<?php echo get_user_meta($userID, 'billing_email', true); ?>',
        };

        document.addEventListener('click', function(e){
            let target = e.target;
            if(target.closest('.payment-t')){
                let method = target.closest('.payment-t').getAttribute('data-method');
                let showMethodCont = document.querySelector('.p-method-s');
                if(method && showMethodCont){
                    if(paymentMethodsIcon.hasOwnProperty(method)){
                        $(showMethodCont).empty();
                        $(showMethodCont).append(paymentMethodsIcon[method]);
                    }
                }
            }
            else if(target.closest('.stripe-radio')){
                let showMethodCont = document.querySelector('.p-method-s');
                $(showMethodCont).empty();
                $(showMethodCont).append(paymentMethodsIcon['stripe']);
            }
            else if(target.closest('.checkout-insert-data')){
                let shippingFields = document.querySelector('.v-shipping-fields');
                let s_first_name = shippingFields.querySelector('[name="s_first_name"]');
                let s_last_name = shippingFields.querySelector('[name="s_last_name"]');
                let s_address_1 = shippingFields.querySelector('[name="s_address_1"]');
                let s_company = shippingFields.querySelector('[name="s_company"]');
                let s_postcode = shippingFields.querySelector('[name="s_postcode"]');
                let s_city = shippingFields.querySelector('[name="s_city"]');
                let b_email = shippingFields.querySelector('[name="b_email"]');

                if(s_first_name){
                    s_first_name.value = billingData.billing_first_name;
                }
                if(s_last_name){
                    s_last_name.value = billingData.billing_last_name;
                }
                if(s_address_1){
                    s_address_1.value = billingData.billing_address_1;
                }
                if(s_company){
                    s_company.value = billingData.billing_company;
                }
                if(s_postcode){
                    s_postcode.value = billingData.billing_postcode;
                }
                if(s_city){
                    s_city.value = billingData.billing_city;
                }
                if(b_email){
                    b_email.value = billingData.billing_email;
                }
            }
        });
    });
</script>

<?php
do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

