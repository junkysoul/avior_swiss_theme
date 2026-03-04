<?php

$order = $args['order'];
$orderID = $order->get_id();
$is_admin = $args['is_admin'];
$lang = get_post_meta($orderID, 'language', true);
$languageSlug = currentLanguageSlug();
$billing_first_name  = get_post_meta($orderID, '_billing_first_name', true);
$billing_last_name   = get_post_meta($orderID, '_billing_last_name', true);
$fullName = $billing_first_name;
if($billing_last_name){
    $fullName .= ' '.$billing_last_name;
}

?>



<?php if ($is_admin) { ?>

    <?php

    $email_heading = __('New Order: #{order_number}', 'woocommerce');
    $email_text = sprintf(__('You’ve received the following order from %s:', 'woocommerce'), $fullName);
    if ($order->get_status() == 'completed') {
        $email_heading = __('Completed order', 'woocommerce');
        $email_text = __('Completed order', 'woocommerce').' #'.$orderID;
    }
    $email_heading = str_replace('{order_number}', $orderID, $email_heading);

    ?>


    <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
        <tr>
            <td align="left" style="padding-left:25px;padding-right:25px;">

                <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
                    <tbody>
                    <tr>
                        <td align="left" style="font-size:18px;font-weight:600;line-height:24px;text-align:left;color:#303133;">
                            <h1 style="font-size:18px;font-weight:600;line-height:22px;text-align:left;color:#303133; margin: 0; padding: 0;">
                                <?php echo $email_heading; ?>
                            </h1>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="14" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
                    <tbody>
                    <tr>
                        <td align="left" style="text-align:left;font-size:15px; line-height: 150%; color:#303133; font-weight:400;">
                            <?php echo $email_text; ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="14" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>


                <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
                    <tbody>
                    <tr>
                        <td align="left" style="font-size: 16px; text-decoration: underline; text-align: left; color: #009fe3!important; font-weight: 600;">
                            <a style="font-size: 16px; text-decoration: underline; text-align: left; color: #009fe3!important; font-weight: 600;" class="link"
                               href="<?php echo esc_url($order->get_edit_order_url()) ?>">
                                Edit order (for admin only)
                            </a>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="14" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                <?php
                if ($order->get_payment_method() == 'igfw_invoice_gateway') { ?>
                    <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
                        <tbody>
                        <tr>
                            <td align="left" style="font-weight:600;color:#e8213a;text-align:left;font-size:15px;">
                                Note: this order requires an invoice
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="14" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>
                <?php } ?>

            </td>
        </tr>
        </tbody>
    </table>


<?php } else { ?>

    <?php

    $email_text = '';
    $email_heading = __('Thank you for your order', 'woocommerce');
    if ($order->get_payment_method() == 'igfw_invoice_gateway' && $order->get_status() != 'completed') {
        $email_heading = __('Your invoice for order #{order_number}', 'woocommerce');
    }

    if($order->get_status() == 'completed'){
        $email_heading = __('Your {site_title} order is now complete', 'woocommerce');
        $email_text = __('We have finished processing your order.', 'woocommerce');
        $email_text .= '&nbsp;';
        $email_text = __('Thanks for shopping with us.', 'woocommerce');
    } else {
        $email_text = sprintf(__('Hello %s,', 'woocommerce'), $billing_first_name);
        $email_text .= '<br>';
        $email_text .= sprintf(__("Just to let you know &mdash; we've received your order #%s, and it is now being processed:", 'woocommerce'), $orderID);
        $email_text .= '&nbsp;';
        $email_text .= '<a style="color: #009fe3;" href="'.$order->get_view_order_url().'">'.__("Order", 'woocommerce').'</a>';
    }

    $email_heading = str_replace('{order_number}', $orderID, $email_heading);
    $email_heading = str_replace('{site_title}', 'AVIOR SWISS', $email_heading);

    ?>

    <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
        <tr>
            <td align="left" style="padding-left:25px;padding-right:25px;">


                <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
                    <tbody>
                    <tr>
                        <td align="left" style="font-size:18px;font-weight:600;line-height:24px;text-align:left;color:#303133;">
                            <h1 style="font-size:18px;font-weight:600;line-height:22px;text-align:left;color:#303133; margin: 0; padding: 0;">
                                <?php echo $email_heading; ?>
                            </h1>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="14" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>



                <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
                    <tbody>
                    <tr>
                        <td align="left" style="text-align:left;font-size:15px; line-height: 150%; color:#303133; font-weight:400;">
                            <?php echo $email_text; ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="14" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>


            </td>
        </tr>
        </tbody>
    </table>

    <?php

    if ($order->get_payment_method() == 'igfw_invoice_gateway' && $order->get_status() != 'completed') { ?>
        <!-- invoice section -->
        <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="15" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>
        <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
            <tbody>
            <tr>
                <td bgcolor="#009fe3" align="left" style="padding-left:25px;padding-right:25px; background: linear-gradient(#009fe3, #009fe3); background-color: rgb(0,159,227);">

                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                    <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0" role="presentation">
                        <tbody>
                        <tr>
                            <td align="left" style="color: #ffffff;font-size: 15px;line-height: 150%;">
                                <?= get_option('emails_invoice_section_invoice_text_'.$languageSlug); ?>
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                </td>
            </tr>
            </tbody>
        </table>
        <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="15" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>
        <!-- end invoice section -->
    <?php } ?>

<?php } ?>


<?php

$itemNumeralOption = get_option('general_numerals_item_'.$languageSlug);
$itemsNumeralOption = get_option('general_numerals_items_'.$languageSlug);
if (count($order->get_items()) > 1):
    $itemsNumeral = $itemsNumeralOption;
else:
    $itemsNumeral = $itemNumeralOption;
endif;

?>

<!-- order_details -->

<table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="20" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

<table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
    <tbody>
    <tr>
        <td align="left" style="padding-left:25px;padding-right:25px; text-transform:capitalize;font-size:16px;font-weight:600;line-height:20px;text-align:left;color:#303133;">
            <?=$itemsNumeral?>
        </td>
    </tr>
    </tbody>
</table>

<table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

<table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
    <tbody>
    <tr>
        <td align="center" style="padding-left:15px;padding-right:15px;">

            <?php foreach ($order->get_items() as $item_key => $item) { ?>

                <?php

                $product_id = $item->get_product_id();
                $variation_id = $item->get_variation_id();
                $_product = $item->get_product();
                $qty = $item->get_quantity();
                $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($item) : '', $item, $item_key);

                $variationData = array();

                if($variation_id){
                    $variationData = getVariationData($_product, $languageSlug);
                }

                if ($variation_id) {
                    $imageID = get_post_meta($variation_id, '_thumbnail_id', true);
                    $thumbnail = wp_get_attachment_image_url($imageID, 'full');
                    if (!$thumbnail) {
                        $thumbnail = get_the_post_thumbnail_url($product_id, 'full');
                    }
                } else {
                    $thumbnail = get_the_post_thumbnail_url($product_id, 'full');
                }

                $subTotalPrice = $item->get_subtotal();
                $totalPrice = $item->get_total();

                $regular_price = $_product->get_regular_price();
                $regular_price = floatval($regular_price);
                $price = $_product->get_price();
                $price = floatval($price);

                $on_sale = false;
                if($regular_price != $price && $regular_price && number_format($regular_price*$qty, 2, '.', ' ') != number_format($subTotalPrice, 2, '.', ' ')){
                    $on_sale = true;
                }

                ?>


                <!-- order one product -->
                <table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
                    <tbody>
                    <tr>

                        <td align="left" width="100px" style="width: 100px; max-width: 100px; padding-left: 10px; padding-right: 5px;">

                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                   style="display:inline-block;vertical-align:top; max-width:100px;width:100px;height: 150px; padding:0; margin:0;"
                                   role="presentation">
                                <tbody>
                                <tr>
                                    <td align="left" valign="top" style="padding: 0px;">

                                        <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true">

                                            <tbody>
                                            <tr>
                                                <td aria-hidden="true" align="left" valign="top" width="100px" height="150px" style="width: 100px; border-collapse:separate;background-image: url('<?php echo $thumbnail; ?>');background-repeat: no-repeat;background-position: center center; background-size: contain;  position: relative; border-radius: 4px; border: 1px solid #D8D8D8; height: 150px; padding: 0px!important; text-align: center; vertical-align: bottom;">

                                                    <?php if($on_sale): ?>
                                                        <span style="display:block;text-align: center; margin-bottom: 6px; padding: 6px 0; background-color: #D02A3F; color: #fff; font-size: 14px; line-height: 14px; font-weight: 500; width: 100%;">SALE&nbsp;<?php echo ceil((($regular_price - $price)/$regular_price)*100); ?>%</span>
                                                    <?php endif; ?>

                                                </td>
                                            </tr>
                                            </tbody>

                                        </table>


                                    </td>
                                </tr>
                                </tbody>
                            </table>

                        </td>

                        <td align="justify" valign="top" style="padding-left: 5px; padding-right: 10px;">

                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                   style="display:inline-block;vertical-align:top; padding:0; margin:0; max-width: 250px"
                                   role="presentation">
                                <tbody>


                                <?php if (getPrimaryProductCategory($product_id)): ?>
                                    <tr>
                                        <td align="left" valign="top" style="margin: 0px; padding-bottom: 10px;font-size:13px;line-height:16px; font-weight: 400; color: #303133!important;">
                                            <a style="color: #303133!important;text-decoration: none;font-size:13px;line-height:16px" href="<?= getPrimaryProductCategory($product_id)['link'] ?>"><?= getPrimaryProductCategory($product_id)['name'] ?></a>
                                        </td>
                                    </tr>
                                <?php endif; ?>


                                <?php
                                if (!$product_permalink) { ?>
                                    <tr>
                                        <td class="mob-text" align="left" valign="top" style="color: #303133!important; margin: 0px; padding-bottom: 10px;font-size:15px;line-height:17px; font-weight: 600;">
                                            <?php echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $item, $item_key) . '&nbsp;'); ?>
                                        </td>
                                    </tr>
                                <?php } else { ?>
                                    <tr>
                                        <td class="mob-text" align="left" valign="top" style="margin: 0px; padding-bottom: 10px;font-size:15px;line-height:17px; font-weight: 600;">
                                            <?php echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a style="color: #303133!important;text-decoration: none;font-size:15px;line-height:17px; font-weight: 600;" href="%s">%s</a>', esc_url($product_permalink), get_the_title($product_id)), $item, $item_key)); ?>
                                        </td>
                                    </tr>
                                <?php }
                                ?>


                                <?php if ($variationData): ?>
                                    <?php foreach ($variationData as $var): ?>
                                        <tr>
                                            <td align="left" valign="top" style="color: #303133!important; margin: 0px; padding-bottom: 10px;font-size:13px;line-height:16px; font-weight: 400;">
                                                <?php echo $var['attr_name']; ?>:&nbsp;<span style="font-size:13px;line-height:16px; font-weight: 600;"><?php echo $var['attr_value']; ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>


                                <tr>
                                    <td align="left" valign="top" style="color: #303133!important; margin: 0px; padding-bottom: 10px;font-size:13px;line-height:16px; font-weight: 400;">
                                        <?php esc_attr_e('Quantity', 'woocommerce'); ?>:&nbsp;<span style="font-size:13px;line-height:16px; font-weight: 600;"><?php echo $qty; ?></span>
                                    </td>
                                </tr>


                                </tbody>
                            </table>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                   style="display:inline-block;vertical-align:top; padding:0; margin:0;"
                                   role="presentation">
                                <tbody>

                                <tr>
                                    <td align="right" valign="top" style="<?php if($on_sale): ?>color: #D02A3F!important;<?php else: ?>color: #303133!important;<?php endif; ?> margin:0px; padding-bottom: 5px; text-align: right; font-size:15px;line-height:18px;font-weight:600;white-space:nowrap">
                                        <?php echo get_woocommerce_currency_symbol(); ?>&nbsp;<?php echo number_format($subTotalPrice, 2, '.', ' '); ?>
                                    </td>
                                </tr>

                                <?php if($on_sale): ?>
                                    <tr>
                                        <td align="left" valign="top" style="color:#303133!important;margin:0px; padding: 0px; text-align: left; font-size:13px;line-height:15px;font-weight:600;white-space:nowrap;text-decoration:line-through">
                                            <?php echo get_woocommerce_currency_symbol(); ?>&nbsp;<?php echo number_format($regular_price*$qty, 2, '.', ' '); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                </tbody>
                            </table>

                        </td>

                    </tr>
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="20" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>
                <!-- order one product -->

            <?php } ?>

        </td>
    </tr>
    </tbody>
</table>
<!-- end order_details -->


<!-- payment details -->
<table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
    <tbody>
    <tr>
        <td align="center" style="padding-left:25px;padding-right:25px;">

            <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="15" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

            <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="1" style="font-size:1px;line-height:1px; border-top:solid 1px #D8D8D8;"></td></tr></tbody></table>

            <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

            <table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
                <tbody>
                <tr>

                    <td align="left" style="padding: 0px;">

                        <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true">

                            <tbody>

                            <?php

                            $item_totals = $order->get_order_item_totals();

                            if ( $item_totals ) {
                                $i = 0;
                                foreach ( $item_totals as $total ) {
                                    $i++;
                                    ?>

                                    <tr>
                                        <td width="120px" aria-hidden="true" align="left" valign="top" style="color: #303133!important;padding-left: 0; padding-right: 12px; padding-bottom: 15px; text-align:left;vertical-align:text-top;font-size:13px;line-height:16px;">
                                            <?php echo wp_kses_post( $total['label'] ); ?>
                                        </td>

                                        <td aria-hidden="true" align="right" valign="top" style="color: #303133!important;padding-left: 0; padding-right: 0; padding-bottom: 15px; text-align:right;vertical-align:text-top;font-size:15px;line-height:16px;">
                                            <?php echo wp_kses_post( $total['value'] ); ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }

                            ?>

                            <tr>
                                <td width="120px" aria-hidden="true" align="left" valign="top" style="color: #303133!important;padding-left: 0; padding-right: 12px; padding-bottom: 15px; text-align:left;vertical-align:text-top;font-size:13px;line-height:16px;">
                                    <?php echo __('Order', 'woocommerce') ; ?>:
                                </td>

                                <td aria-hidden="true" align="right" valign="top" style="color: #303133!important;padding-left: 0; padding-right: 0; padding-bottom: 15px; text-align:right;vertical-align:text-top;font-size:15px;line-height:16px;">
                                    <?php echo '#'.$order->get_order_number(); ?>
                                </td>
                            </tr>


                            <tr>
                                <td width="120px" aria-hidden="true" align="left" valign="top" style="color: #303133!important;padding-left: 0; padding-right: 12px; padding-bottom: 15px; text-align:left;vertical-align:text-top;font-size:13px;line-height:16px;">
                                    <?php echo get_option('general_general_terms_order_date_'.$languageSlug); ?>:
                                </td>

                                <td aria-hidden="true" align="right" valign="top" style="color: #303133!important;padding-left: 0; padding-right: 0; padding-bottom: 15px; text-align:right;vertical-align:text-top;font-size:15px;line-height:16px;">
                                    <?php echo wc_format_datetime($order->get_date_created()); ?>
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
<!-- end payment details -->






