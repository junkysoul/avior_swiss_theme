<?php
/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.7.0
 */

defined( 'ABSPATH' ) || exit;

$languageSlug = pll_current_language();
?>


<div class="woocommerce-order">

    <div class="woocommerce-grey-container-outer woocommerce-order-container container">

        <div class="woocommerce-grey-container-inner">

            <div class="thankyou-avior-content">

                <div class="checkout-stage-indicator">
                    <div class="checkout-stages">

                        <div class="checkout-stage-el has-done" data-stage="1" style="z-index: 1;">
                            <div class="checkout-stage-number">
                                <span>1</span>
                                <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                            </div>
                            <span class="checkout-stage-name"><?=get_option('login_register_login_register_registration_'.$languageSlug) ?></span>
                        </div>

                        <div class="checkout-stage-el has-done" data-stage="2" style="z-index: 2;">
                            <div class="checkout-stage-number">
                                <span>2</span>
                                <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                            </div>
                            <span class="checkout-stage-name"><?=get_option('user_fields_personal_data_address_'.$languageSlug) ?></span>
                        </div>

                        <div class="checkout-stage-el has-done" data-stage="3" style="z-index: 3;">
                            <div class="checkout-stage-number">
                                <span>3</span>
                                <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                            </div>
                            <span class="checkout-stage-name"><?=get_option('general_general_terms_payment_method_'.$languageSlug) ?></span>
                        </div>

                        <div class="checkout-stage-el has-done" data-stage="4" style="z-index: 4;">
                            <div class="checkout-stage-number">
                                <span>4</span>
                                <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                            </div>
                            <span class="checkout-stage-name"><?=get_option('general_general_terms_confirm_'.$languageSlug) ?></span>
                        </div>

                        <div class="checkout-stage-el active" data-stage="5" style="z-index: 5;">
                            <div class="checkout-stage-number">
                                <span>5</span>
                                <img class="has-done" src="<?= get_template_directory_uri() ?>/icons/check-symbol.svg" alt="">
                            </div>
                            <span class="checkout-stage-name"><?=get_option('general_general_terms_finished_'.$languageSlug) ?></span>
                        </div>

                    </div>
                </div>

                <?php
                if ($order) :

                    do_action('woocommerce_before_thankyou', $order->get_id());
                    ?>

                    <?php if ($order->has_status('failed')) : ?>

                    <div class="thankyou-avior">
                        <p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php esc_html_e('Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce'); ?></p>
                        <p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions">
                            <a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>"
                               class="button pay"><?php esc_html_e('Pay', 'woocommerce'); ?></a>
                            <?php if (is_user_logged_in()) : ?>
                                <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"
                                   class="button pay"><?php esc_html_e('My account', 'woocommerce'); ?></a>
                            <?php endif; ?>
                        </p>
                    </div>

                <?php else : ?>

                    <?php
                    $ThanksMessage = get_option('notices_checkout_thank_you_for_purchase_' . $languageSlug);

                    $userEmail = $order->get_billing_email();
                    $finishMessage = get_option('notices_checkout_finish_message_about_email_' . $languageSlug);
                    $finishMessage = str_replace('{email}', $userEmail, $finishMessage);
                    ?>

                    <div class="thankyou-avior">

                        <div class="thankyou-avior-top">
                            <div class="thankyou-avior-top-self">
                                <p><?php echo $ThanksMessage; ?></p>
                            </div>
                        </div>

                        <div class="thankyou-avior-notice">
                            <div class="thankyou-avior-notice-self">
                                <p><?php echo $finishMessage; ?></p>
                            </div>
                        </div>

                        <div class="thankyou-avior-to-shop">
                            <a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
                                <img src="<?= get_template_directory_uri() ?>/icons/cart.svg" alt="">
                                <span><?php echo get_option('cart_cart_back_to_shopping_'.$languageSlug) ?></span>
                            </a>
                        </div>
                    </div>

                <?php endif; ?>

                <?php else : ?>

                    <div class="thankyou-avior">
                        <p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received"><?php echo apply_filters('woocommerce_thankyou_order_received_text', esc_html__('Thank you. Your order has been received.', 'woocommerce'), null); ?></p>
                        <div class="thankyou-avior-to-shop">
                            <a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
                                <img src="<?= get_template_directory_uri() ?>/icons/cart.svg" alt="">
                                <span><?php echo get_option('cart_cart_back_to_shopping_'.$languageSlug) ?></span>
                            </a>
                        </div>
                    </div>

                <?php endif; ?>


            </div>


        </div>

    </div>

</div>
