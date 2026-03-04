<?php
/**
 * Output a single payment method
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/payment-method.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$languageSlug = pll_current_language();
$paymentAliases = array(
    'stripe' => 'credit_card',
    'igfw_invoice_gateway' => 'invoice',
    'paypal' => 'paypal'
);

?>

<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?>">

    <div class="payment-top">

        <input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" />

        <label class="payment-t" data-method="<?php echo esc_attr( $gateway->id ); ?>" for="payment_method_<?php echo esc_attr( $gateway->id ); ?>">

            <?php $alias = getByKey($paymentAliases, $gateway->id) ?>
            <?php if($alias && get_option('general_General_terms_'.$alias.'_'.$languageSlug)): ?>
                <span class="payment-name"><?php echo get_option('general_General_terms_'.$alias.'_'.$languageSlug); ?></span>
            <?php else: ?>
                <span class="payment-name"><?php echo $gateway->get_title(); ?></span>
            <?php endif; ?>

            <?php if(getPaymentIcons($gateway->id)): ?>

                <div class="payment-icons">
                    <?php
                    $icons = getPaymentIcons($gateway->id);
                    foreach ($icons as $icon): ?>
                        <div class="p-icon">
                            <?php echo $icon; ?>
                        </div>
                    <?php endforeach;
                    ?>
                </div>

            <?php else: ?>
                <?php echo $gateway->get_icon(); ?>
            <?php endif; ?>

        </label>
    </div>

    <style>
        .payment_box.visible-always {
            display: block!important;
        }
        .payment_box {
            display: none;
        }
    </style>

    <?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
        <div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?> <?php if($gateway->id == 'stripe'): echo 'visible-always'; endif; ?>"
             <?php if ( ! $gateway->chosen ) :
             /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>

             <?php endif; /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>>

            <?php
            if($gateway->id == 'stripe'){
                $gatewayStripe = new Stripe_Payment_fields();
                $gatewayStripe->payment_fields();
            } else if($gateway->id == 'paypal') {
                $gatewayPayPalStandard = new WC_Gateway_Paypal_With_Avior_Description();
                $gatewayPayPalStandard->payment_fields();
            } else {
                $gateway->payment_fields();
            }
            ?>

        </div>
    <?php endif; ?>


</li>
