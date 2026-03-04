<?php
/**
 * Email Addresses
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-addresses.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 5.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$text_align = is_rtl() ? 'right' : 'left';
$address    = $order->get_formatted_billing_address();
$shipping   = $order->get_formatted_shipping_address();
$orderID = $order->get_id();

$languageSlug = currentLanguageSlug();

$shipping_first_name = get_post_meta($orderID, '_shipping_first_name', true);
$shipping_last_name  = get_post_meta($orderID, '_shipping_last_name', true);
$shipping_address_1  = get_post_meta($orderID, '_shipping_address_1', true);
$shipping_city       = get_post_meta($orderID, '_shipping_city', true);
$shipping_postcode   = get_post_meta($orderID, '_shipping_postcode', true);

$billing_first_name  = get_post_meta($orderID, '_billing_first_name', true);
$billing_last_name   = get_post_meta($orderID, '_billing_last_name', true);
$billing_address_1   = get_post_meta($orderID, '_billing_address_1', true);
$billing_city        = get_post_meta($orderID, '_billing_city', true);
$billing_postcode    = get_post_meta($orderID, '_billing_postcode', true);

$billing_email       = get_post_meta($orderID, '_billing_email', true);
$billing_phone       = get_post_meta($orderID, '_billing_phone', true);



?>

<table class="mail-addr" cellspacing="0" cellpadding="0" style="width: 100%; vertical-align: top; margin-bottom: 5px; padding:0;" border="0">
	<tr>
		<td style="text-align:<?php echo esc_attr( $text_align ); ?>; border:0; padding:0;" valign="top" width="50%">

            <!-- addresses -->
            <div  style="margin:0px auto;max-width:600px;">

                <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
                    <tbody>
                    <tr>
                        <td style="direction:ltr; font-size:0px; padding: 0; text-align:center;">

                            <div class="mj-column-per-100 mj-outlook-group-fix address-wrapper grey-color" style="font-size:0;line-height:0;text-align:left;display:inline-block;width:100%;direction:ltr;">

                                <div class="mj-column-per-50 mj-outlook-group-fix address-col" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:50%;">

                                    <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                        <tbody>
                                        <!-- address head -->
                                        <tr>
                                            <td align="left" class="address-el" style="font-size:0px;padding:20px 0 0 0;word-break:break-word;margin-bottom:5px;">
                                                <p style="font-size:15px;font-weight:600;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                    <?php esc_html_e( 'Billing address', 'woocommerce' ); ?>
                                                </p>
                                            </td>
                                        </tr>
                                        <!-- end address head --><!-- address body -->

                                        <tr>
                                            <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                    <?php echo $billing_first_name; ?>&nbsp;<?php echo $billing_last_name ?>
                                                </p>
                                            </td>
                                        </tr>

                                        <?php if($billing_address_1): ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <?php echo $billing_address_1; ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($billing_city): ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <?php echo $billing_postcode; ?>&nbsp;<?php echo $billing_city ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($order->get_billing_country() == 'CH'): ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <?php echo get_option('general_general_terms_switzerland_' . $languageSlug); ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if ( $order->get_billing_phone() ) : ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0 ;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <?php echo wc_make_phone_clickable( $order->get_billing_phone() ); ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if ( $order->get_billing_email() ) : ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <a rel="noopener noreferrer" href="mailto:<?php echo esc_html( $order->get_billing_email() ); ?>"><?php echo esc_html( $order->get_billing_email() ); ?></a>
                                                    </p>
                                                </td>
                                            </tr>

                                        <?php endif; ?>
                                        <!-- end address body -->
                                        </tbody>
                                    </table>

                                </div>

                                <div class="mj-column-per-50 mj-outlook-group-fix address-col" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:50%;">
                                    <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                        <tbody>
                                        <!-- address head -->
                                        <tr>
                                            <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                <p style="padding:20px 0 0 0;font-size:15px;font-weight:600;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                    <?php esc_html_e( 'Shipping address', 'woocommerce' ); ?>
                                                </p>
                                            </td>
                                        </tr>
                                        <!-- end address head -->
                                        <!-- address body -->
                                        <tr>
                                            <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                    <?php echo $shipping_first_name; ?>&nbsp;<?php echo $shipping_last_name ?>
                                                </p>
                                            </td>
                                        </tr>

                                        <?php if($shipping_address_1): ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <?php echo $shipping_address_1; ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($shipping_city): ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <?php echo $shipping_postcode; ?>&nbsp;<?php echo $shipping_city ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($order->get_shipping_country() == 'CH'): ?>
                                            <tr>
                                                <td align="left" class="address-el" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <p style="font-size:15px;font-weight:400;line-height:24px;text-align:left;color:#303133;margin-bottom:5px;">
                                                        <?php echo get_option('general_general_terms_switzerland_' . $languageSlug); ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <!-- end address body -->
                                        </tbody>
                                    </table>

                                </div>

                            </div>

                        </td>
                    </tr>
                    </tbody>
                </table>

            </div>

            <!-- end addresses -->
        </td>
	</tr>
</table>



