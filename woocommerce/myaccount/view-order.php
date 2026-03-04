<?php
/**
 * View Order
 *
 * Shows the details of a particular order on the account page.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/view-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.0.0
 */

defined( 'ABSPATH' ) || exit;

$languageSlug = pll_current_language();
$itemNumeralOption = get_option('general_numerals_item_'.$languageSlug);
$itemsNumeralOption = get_option('general_numerals_items_'.$languageSlug);
$notes = $order->get_customer_order_notes();
$order_id = $order->get_id();

$status = $order->get_status();
$orderStatus = esc_html(wc_get_order_status_name($order->get_status()));
$paidStatus = '';

if($status == 'pending'){
    $orderStatus = get_option('general_general_terms_not_finished_' . $languageSlug);
    $paidStatus = get_option('general_general_terms_pending_payment_' . $languageSlug);
} else if($status == 'completed' || $status == 'processing'){
    $orderStatus = esc_html(wc_get_order_status_name($order->get_status()));
    $paidStatus = get_option('general_general_terms_paid_' . $languageSlug);
}

$discount = $order->get_total_discount();

$shippingPrice =  $order->get_shipping_total();
$shippingPrice = floatval($shippingPrice);

$orderSubtotal = $order->get_subtotal();

$orderTotal = $order->get_total();
$orderTotal = floatval($orderTotal);

$paymentMethod = $order->get_payment_method();

$shipping_first_name = $order->get_shipping_first_name();
$shipping_last_name = $order->get_shipping_last_name();
$shipping_company = $order->get_shipping_company();
$shipping_address_1 = $order->get_shipping_address_1();
$shipping_address_2 = $order->get_shipping_address_2();
$shipping_city = $order->get_shipping_city();
$shipping_state = $order->get_shipping_state();
$shipping_postcode = $order->get_shipping_postcode();
$shipping_country = $order->get_shipping_country();

$billing_first_name = $order->get_billing_first_name();
$billing_last_name = $order->get_billing_last_name();
$billing_company = $order->get_billing_company();
$billing_address_1 = $order->get_billing_address_1();
$billing_address_2 = $order->get_billing_address_2();
$billing_city = $order->get_billing_city();
$billing_state = $order->get_billing_state();
$billing_postcode = $order->get_billing_postcode();
$billing_country = $order->get_billing_country();

$correspondAddresses = true;
if($billing_first_name && $billing_last_name && $billing_address_1 && $billing_postcode && $billing_city && ($shipping_first_name != $billing_first_name || $shipping_last_name != $billing_last_name || $shipping_address_1 != $billing_address_1 || $shipping_postcode != $billing_postcode || $shipping_city != $billing_city)){
    $correspondAddresses = false;
}

$icons = getPaymentIcons($paymentMethod);
$chosenGatewayIcons = '';
if($icons){
    $chosenGatewayIcons = '<div class="payment-icons">';
    foreach ($icons as $icon){
        $chosenGatewayIcons.= '<div class="p-icon">';
        $chosenGatewayIcons.= $icon;
        $chosenGatewayIcons.= '</div>';
    }
    $chosenGatewayIcons.= '</div>';
}

if($shippingPrice == 0){
    $shippingPriceStr = 0;
} else {
    $shippingPriceStr = get_woocommerce_currency_symbol().' '.number_format($shippingPrice, 2, '.', ' ');
}

?>

<style>
    .b-b {
        display: none;
    }
</style>

<div class="container my-account-container">

    <?php
    echo '<div class="woocommerce-notices-wrapper avior-wrapper">';
    wc_print_notices();
    echo '</div>';
    ?>

    <div class="view-order-back">
        <button class="b-b" onclick="history.back()">
            <img src="<?= get_template_directory_uri() ?>/icons/menu-arrow.svg" alt="">
            <span><?=get_option('general_general_terms_all_orders_'.$languageSlug);?></span>
        </button>
        <a class="b-a" href="<?php echo esc_url( wc_get_account_endpoint_url('orders') ); ?>">
            <img src="<?= get_template_directory_uri() ?>/icons/menu-arrow.svg" alt="">
            <span><?=get_option('general_general_terms_all_orders_'.$languageSlug);?></span>
        </a>
    </div>

    <script>
        if (document.referrer.indexOf(window.location.host) === -1){
            document.querySelector('.b-b').style.display = 'none';
            document.querySelector('.b-a').style.display = 'flex';
        } else {
            document.querySelector('.b-b').style.display = 'flex';
            document.querySelector('.b-a').style.display = 'none';
        }
    </script>

<div class="view-order-head account-head">
    <h1><?php echo get_option('general_general_terms_order_' . $languageSlug); ?></h1>

    <div class="order-data <?php echo $status; ?>">
        <span class="order-data-el order-data-number">N <?=$order_id?></span>
        <div class="order-data-el"><span><?=$orderStatus?></span><img src="<?= get_template_directory_uri() ?>/icons/box.svg" alt=""></div>
        <?php if($status != 'failed' && $status != 'cancelled'): ?>
            <div class="order-data-el"><span><?=$paidStatus?></span><img src="<?= get_template_directory_uri() ?>/icons/card_light.svg" alt=""></div>
        <?php endif; ?>
    </div>
</div>

<div class="view-order-self">
    <div class="checkout-double">
        <div class="checkout-double-el checkout-double-left">

            <div class="cart-checkout-item-container without-margin">
                <div class="delivery-option">
                    <div class="stage-title-border-bottom margin-bottom">
                        <h2><?= get_option('cart_checkout_delivery_option_' . $languageSlug) ?></h2>
                    </div>

                    <div class="delivery-option-info">
                        <img src="<?= get_template_directory_uri() ?>/icons/car.svg" alt="">

                        <?php $orderDate = $order->get_date_modified()->getTimestamp(); ?>
                        <p class="delivery-date"><?= getDeliveryDate($orderDate); ?></p>

                        <p class="delivery-name"><?= get_option('cart_checkout_standard_delivery_' . $languageSlug) ?></p>
                        <p class="delivery-self"><span class="delivery-title"><?= get_option('cart_cart_shipping_' . $languageSlug) ?>:</span><span class="delivery-cost"><?=$shippingPriceStr?></span></p>
                    </div>
                </div>
            </div>

            <div class="cart-checkout-item-container checkout-order-review-cont">
                <div class="checkout-order-review">
                    <div class="woocommerce-cart-items">
                        <?php
                        if (count($order->get_items()) > 1):
                            $itemsNumeral = $itemsNumeralOption;
                        else:
                            $itemsNumeral = $itemNumeralOption;
                        endif;
                        ?>
                        <div class="stage-title-border-bottom margin-bottom">
                            <h2><?=$itemsNumeral?></h2>
                        </div>
                        <?php
                        $count = 1;
                        foreach ($order->get_items() as $item_key => $item) {

                            $product_id = $item->get_product_id();
                            $variation_id = $item->get_variation_id();
                            $_product = $item->get_product();

                            $regular_price = $_product->get_regular_price();
                            $price = $_product->get_price();

                            $qty = $item->get_quantity();
                            $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($item) : '', $item, $item_key);

                            $variationData = array();

                            if($variation_id){
                                $variationData = getVariationData($_product, $languageSlug);
                            }

                            ?>
                            <div class="woocommerce-cart-form__cart-item">

                                <div class="item-in-cart">

                                    <?php

                                    $subTotalPrice = $item->get_subtotal();
                                    $totalPrice = $item->get_total();

                                    $sale = 0;

                                    if ($variation_id) {
                                        $imageID = get_post_meta($variation_id, '_thumbnail_id', true);
                                        $thumbnail = wp_get_attachment_image_url($imageID, 'full');
                                        if (!$thumbnail) {
                                            $thumbnail = get_the_post_thumbnail_url($product_id, 'full');
                                        }

                                    } else {
                                        $thumbnail = get_the_post_thumbnail_url($product_id, 'full');
                                    }


                                    if($thumbnail): ?>
                                        <div class="it-thumb" style="background-image: url('<?php echo $thumbnail; ?>')"></div>
                                    <?php endif; ?>

                                    <div class="it-info">
                                        <div class="it-info-main">

                                            <div class="info-main-first">

                                                <div class="info-main-first-big info-main-first-item">
                                                    <?php if (getPrimaryProductCategory($product_id)): ?>
                                                        <div class="it-cat">
                                                            <a href="<?= getPrimaryProductCategory($product_id)['link'] ?>" class="cart-it-cat"><?= getPrimaryProductCategory($product_id)['name'] ?></a>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="product-name" data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
                                                        <?php
                                                        if (!$product_permalink) {
                                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $item, $item_key) . '&nbsp;');
                                                        } else {
                                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), get_the_title($product_id)), $item, $item_key));
                                                        }
                                                        ?>
                                                    </div>

                                                    <?php if ($variationData): ?>
                                                        <div class="product-variation">
                                                            <?php foreach ($variationData as $var): ?>
                                                                <div class="product-variation-el">
                                                                    <span class="product-variation-el-name"><?php echo $var['attr_name']; ?>:</span>
                                                                    <span class="product-variation-el-value"><?php echo $var['attr_value']; ?></span>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="info-main-first-little info-main-first-item">
                                                    <div class="product-quantity" data-title="<?php esc_attr_e('Quantity', 'woocommerce'); ?>">
                                                        <div class="view-qty"><?php echo $qty; ?></div>
                                                    </div>
                                                </div>

                                            </div>


                                        </div>

                                        <div class="item-in-cart-bottom">

                                            <div class="item-in-cart-prices product-subtotal-desc">
                                                <div class="price">
                                                    <span><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($subTotalPrice, 2, '.', ' '); ?></span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <?php
                            if($count != count($order->get_items())){ ?>
                                <div class="cart-items-sep"></div>
                            <?php }
                            $count++;
                        } ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="checkout-double-el checkout-double-right">
            <div class="checkout-double-right-inner">

                <div class="cart-checkout-item-container">
                    <div class="stage-title-border-bottom margin-bottom">
                        <h2><?php esc_html_e( 'Cart totals', 'woocommerce' ); ?></h2>
                    </div>
                    <div class="edited-data-customer-personal">

                        <div class="order-total-el">
                            <span class="order-total-el-title"><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></span>
                            <span class="order-total-el-price"><?=get_woocommerce_currency_symbol()?> <?=number_format($orderSubtotal, 2, '.', ' ');?></span>
                        </div>

                        <?php if($discount): ?>
                            <div class="order-total-el">
                                <span class="order-total-el-title"><?php esc_html_e( 'Discount', 'woocommerce' ); ?></span>
                                <span class="order-total-el-price">-<?=get_woocommerce_currency_symbol()?> <?=number_format($discount, 2, '.', ' ');?></span>
                            </div>
                        <?php endif; ?>
                        <div class="order-total-el">
                            <span class="order-total-el-title"><?php echo get_option('cart_cart_shipping_'.$languageSlug); ?></span>
                            <span class="order-total-el-price"><?=$shippingPriceStr?></span>
                        </div>

                        <div class="order-total-sep"></div>

                        <div class="order-total-el total-el">
                            <span class="order-total-el-title"><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
                            <span class="order-total-el-price"><?=get_woocommerce_currency_symbol()?> <?=number_format($orderTotal, 2, '.', ' ');?></span>
                        </div>

                    </div>
                </div>

                <div class="cart-checkout-item-container">
                    <div class="stage-title-border-bottom margin-bottom">
                        <h2><?= get_option('user_fields_personal_data_shipping_address_' . $languageSlug) ?></h2>
                    </div>
                    <div class="edited-data-customer-personal">
                        <p class="c-firstname-lastname"><?php echo $shipping_first_name; ?> <?php echo $shipping_last_name; ?></p>
                        <p class="c-address"><?php echo $shipping_address_1; ?></p>
                        <p class="c-postcode-city"><?php echo $shipping_postcode; ?> <?php echo $shipping_city; ?></p>
                        <p class="c-country"><?= get_option('general_general_terms_switzerland_' . $languageSlug) ?></p>
                    </div>
                </div>

                <div class="cart-checkout-item-container">

                    <div class="stage-title-border-bottom margin-bottom <?php if($correspondAddresses): echo 'min-margin'; endif; ?>">
                        <h2><?= get_option('user_fields_personal_data_billing_address_' . $languageSlug) ?></h2>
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

                <div class="cart-checkout-item-container p-method">
                    <div class="second-step-title edit-stage-data stage-title-border-bottom margin-bottom">
                        <h2><?= get_option('cart_checkout_payment_method_' . $languageSlug) ?></h2>
                    </div>
                    <div class="p-method-s">
                        <?php echo $chosenGatewayIcons; ?>
                    </div>
                </div>

                <div class="cart-checkout-item-container">
                    <div class="order-view-buttons">
                        <!--<button class="not-selected"><?/*= get_option('general_general_terms_invoice_received_' . $languageSlug) */?></button>-->
                        <button data-order-id="<?= $order_id ?>" data-user-id="<?= get_current_user_id(); ?>" data-order-link="<?php echo esc_url($order->get_edit_order_url()) ?>"  class="order-support-ticket-button not-selected"><?= get_option('general_general_terms_contact_support_' . $languageSlug) ?></button>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

</div>



<?php /*if ( $notes ) : */?><!--
	<h2><?php /*esc_html_e( 'Order updates', 'woocommerce' ); */?></h2>
	<ol class="woocommerce-OrderUpdates commentlist notes">
		<?php /*foreach ( $notes as $note ) : */?>
		<li class="woocommerce-OrderUpdate comment note">
			<div class="woocommerce-OrderUpdate-inner comment_container">
				<div class="woocommerce-OrderUpdate-text comment-text">
					<p class="woocommerce-OrderUpdate-meta meta"><?php /*echo date_i18n( esc_html__( 'l jS \o\f F Y, h:ia', 'woocommerce' ), strtotime( $note->comment_date ) ); */?></p>
					<div class="woocommerce-OrderUpdate-description description">
						<?php /*echo wpautop( wptexturize( $note->comment_content ) ); */?>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>
		</li>
		<?php /*endforeach; */?>
	</ol>
--><?php /*endif; */?>

<?php /*do_action( 'woocommerce_view_order', $order_id ); */?>
