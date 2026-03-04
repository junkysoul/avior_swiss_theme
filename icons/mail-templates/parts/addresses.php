<?php

$order = $args['order'];
$is_admin = $args['is_admin'];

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


<!-- addresses -->
<table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
    <tbody>
    <tr>
        <td align="center" style="padding-left:15px;padding-right:15px;">

            <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="30" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>


            <table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
                <tbody>
                <tr>

                    <td align="left">

                        <table border="0" cellpadding="0" cellspacing="0" width="100%"
                               style="display:inline-block;vertical-align:top; max-width:304px;width:100%; padding:0; margin:0;"
                               role="presentation">
                            <tbody>
                            <tr>
                                <td align="left" valign="top" style="padding-right:10px; padding-left:10px">

                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true">

                                        <tbody>
                                        <tr>
                                            <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:600;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                <?php esc_html_e( 'Billing address', 'woocommerce' ); ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                <?php echo $billing_first_name; ?>&nbsp;<?php echo $billing_last_name ?>
                                            </td>
                                        </tr>

                                        <?php if($billing_address_1): ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <?php echo $billing_address_1; ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($billing_city): ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <?php echo $billing_postcode; ?>&nbsp;<?php echo $billing_city ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($order->get_billing_country() == 'CH'): ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <?php echo get_option('general_general_terms_switzerland_' . $languageSlug); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if ( $order->get_billing_phone() ) : ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <a style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133!important;text-decoration: none;" rel="noopener noreferrer" href="tel:<?php echo esc_html( $order->get_billing_phone() ); ?>"><?php echo esc_html( $order->get_billing_phone() ); ?></a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if ( $order->get_billing_email() ) : ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <a style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133!important;text-decoration: none;" rel="noopener noreferrer" href="mailto:<?php echo esc_html( $order->get_billing_email() ); ?>"><?php echo esc_html( $order->get_billing_email() ); ?></a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        </tbody>

                                    </table>

                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="15" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <table border="0" cellpadding="0" cellspacing="0" width="100%"
                               style="display:inline-block;vertical-align:top; max-width: 250px;width:100%; padding:0; margin:0;"
                               role="presentation">
                            <tbody>
                            <tr>
                                <td align="left" valign="top" style="padding-right:10px; padding-left:10px">

                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true">

                                        <tbody>

                                        <tr>
                                            <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:600;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                <?php esc_html_e( 'Shipping address', 'woocommerce' ); ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                <?php echo $shipping_first_name; ?>&nbsp;<?php echo $shipping_last_name ?>
                                            </td>
                                        </tr>


                                        <?php if($shipping_address_1): ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <?php echo $shipping_address_1; ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($shipping_city): ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <?php echo $shipping_postcode; ?>&nbsp;<?php echo $shipping_city ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($order->get_shipping_country() == 'CH'): ?>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" style="font-size:15px;font-weight:400;line-height:20px;text-align:left;color:#303133; padding-bottom: 10px;">
                                                    <?php echo get_option('general_general_terms_switzerland_' . $languageSlug); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        </tbody>

                                    </table>

                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="20" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                                </td>
                            </tr>
                            </tbody>
                        </table>

                    </td>

                </tr>
                </tbody>
            </table>

        </td>
    </tr>
    </tbody>
</table>
<!-- end addresses -->



