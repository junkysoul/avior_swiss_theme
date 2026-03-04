<?php
/**
 * Add payment method form form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-add-payment-method.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.3.0
 */

defined('ABSPATH') || exit;

$languageSlug = pll_current_language();
global $wpdb;

$saved_methods = wc_get_customer_saved_methods_list(get_current_user_id());
$has_methods = (bool)$saved_methods;
$types = wc_get_account_payment_methods_types();

do_action('woocommerce_before_account_payment_methods', $has_methods); ?>

<div class="account-payments-container">
    <?php if ($has_methods) : ?>
        <div class="account-saved-methods">
            <?php

            $methods = array();

            $userID = get_current_user_id();

            $query = "SELECT * from `wp_woocommerce_payment_tokens` join `wp_woocommerce_payment_tokenmeta` on wp_woocommerce_payment_tokens.token_id=wp_woocommerce_payment_tokenmeta.payment_token_id where wp_woocommerce_payment_tokens.user_id={$userID}";
            $methodsData = $wpdb->get_results($query, 'ARRAY_A');

            if ($methodsData) {
                foreach ($methodsData as $data) {
                    if (is_array($data) && array_key_exists('token_id', $data) && array_key_exists('meta_key', $data) && array_key_exists('meta_value', $data)) {
                        $id = $data['token_id'];
                        $methods[$id][$data['meta_key']] = $data['meta_value'];
                    }
                }
            }

            $id = 0;
            $card_type = '';
            $expiry_year = '';
            $expiry_month = '';
            $last4 = '';
            foreach ($methods as $k => $v) {
                $id = $k;
                if (array_key_exists('last4', $v)) {
                    $last4 = $v['last4'];
                }
                if (array_key_exists('expiry_year', $v)) {
                    $expiry_year = $v['expiry_year'];
                }
                if (array_key_exists('expiry_month', $v)) {
                    $expiry_month = $v['expiry_month'];
                }
                if (array_key_exists('card_type', $v)) {
                    $card_type = $v['card_type'];
                }
                if ($expiry_year && strlen($expiry_year) == 4) {
                    $expiry_year = substr($expiry_year, 2);
                }

                ?>

                <?php if ($card_type): ?>

                    <div class="account-saved-method account-method-<?= $id ?>" data-id="<?= $id ?>">

                        <div class="saved-method-el">
                            <div class="saved-method-title <?= $card_type ?>">
                                <span><?php echo get_option('general_general_terms_credit_card_' . $languageSlug); ?></span>

                                <?php if ($card_type == 'visa' || $card_type == 'mastercard'): ?>
                                    <div class="saved-method-img">
                                <?php endif; ?>

                                    <?php
                                    $filePath = get_template_directory_uri().'/icons/' . $card_type . '.svg';
                                    if (!file_exists(get_template_directory() . '/icons/' . $card_type . '.svg')):
                                        $filePath = get_template_directory_uri().'/icons/credit-card.svg';
                                    endif;
                                    ?>

                                <img src="<?= $filePath ?>" alt="">

                                <?php if ($card_type == 'visa' || $card_type == 'mastercard'): ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="saved-method-body">

                                <div class="body-input-el number-el">
                                    <span class="body-input-title"><?php echo get_option('general_general_terms_credit_cart_number_' . $languageSlug); ?></span>
                                    <div class="body-input-data">
                                        <span>**** **** **** <?= $last4 ?></span>
                                    </div>
                                </div>

                                <div class="body-input-el expires-el">
                                    <span class="body-input-title"><?php echo get_option('general_general_terms_validity_' . $languageSlug); ?></span>
                                    <div class="body-input-data">
                                        <span><?= $expiry_month ?> / <?= $expiry_year ?></span>
                                    </div>
                                </div>

                                <div class="it-d-icon not-selected delete-saved-method" data-id="<?= $id ?>">
                                    <img src="<?= get_template_directory_uri() ?>/icons/trash-bin-red.svg" alt="">
                                    <span><?php echo get_option('general_general_terms_remove_this_card_' . $languageSlug); ?></span>
                                </div>

                            </div>
                        </div>

                    </div>

                <?php endif; ?>

            <?php } ?>
        </div>
    <?php else : ?>
        <!--<p class="woocommerce-Message woocommerce-Message--info woocommerce-info"><?php /*esc_html_e('No saved methods found.', 'woocommerce'); */ ?></p>-->
    <?php endif; ?>

    <?php do_action('woocommerce_after_account_payment_methods', $has_methods); ?>
    <?php if ($available_gateways = WC()->payment_gateways->get_available_payment_gateways()) : ?>

        <form id="add_payment_method" class="hidden" method="post">
            <div id="payment" class="woocommerce-Payment">
                <ul class="woocommerce-PaymentMethods payment_methods methods">
                    <?php
                    if (count($available_gateways)) {
                        current($available_gateways)->set_current();
                    }
                    foreach ($available_gateways as $gateway) {
                        ?>
                        <li class="woocommerce-PaymentMethod woocommerce-PaymentMethod--<?php echo esc_attr($gateway->id); ?> payment_method_<?php echo esc_attr($gateway->id); ?>">
                            <input style="display: none;" id="payment_method_<?php echo esc_attr($gateway->id); ?>"
                                   type="radio" class="input-radio" name="payment_method"
                                   value="<?php echo esc_attr($gateway->id); ?>" <?php checked($gateway->chosen, true); ?> />
                            <label style="display: none;"
                                   for="payment_method_<?php echo esc_attr($gateway->id); ?>"><?php echo wp_kses_post($gateway->get_title()); ?><?php echo wp_kses_post($gateway->get_icon()); ?></label>
                            <?php
                            if ($gateway->has_fields() || $gateway->get_description()) {
                                echo '<div class="woocommerce-PaymentBox woocommerce-PaymentBox--' . esc_attr($gateway->id) . ' payment_box payment_method_' . esc_attr($gateway->id) . '" style="display: none;">';
                                if ($gateway->id == 'stripe') {
                                    $gatewayStripe = new Stripe_Payment_fields();
                                    $gatewayStripe->payment_fields();
                                } else {
                                    $gateway->payment_fields();
                                }
                                echo '</div>';
                            }
                            ?>
                        </li>
                        <?php
                    }
                    ?>
                </ul>

                <?php do_action('woocommerce_add_payment_method_form_bottom'); ?>

                <div class="form-row">
                    <?php wp_nonce_field('woocommerce-add-payment-method', 'woocommerce-add-payment-method-nonce'); ?>
                    <button type="submit" class="woocommerce-Button woocommerce-Button--alt button alt" id="place_order"
                            value="<?php esc_attr_e('Add payment method', 'woocommerce'); ?>"><?php esc_html_e('Add payment method', 'woocommerce'); ?></button>
                    <input type="hidden" name="woocommerce_add_payment_method" id="woocommerce_add_payment_method"
                           value="1"/>
                </div>
            </div>
        </form>

        <div class="account-add-method">
            <div class="account-add-method-button not-selected" id="account-add-method-button">
                <img src="<?= get_template_directory_uri() ?>/icons/plus-blue.svg" alt="">
                <span class=""><?php echo get_option('general_general_terms_add_new_payment_method_' . $languageSlug); ?></span>
            </div>
        </div>

        <!--<a class="button" href="<?php /*echo esc_url( wc_get_endpoint_url( 'add-payment-method' ) ); */ ?>"><?php /*esc_html_e( 'Add payment method', 'woocommerce' ); */ ?></a>-->
    <?php endif; ?>
</div>


