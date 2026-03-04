<?php
/**
 * Order details table shown in emails.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-order-details.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 3.7.0
 */

defined( 'ABSPATH' ) || exit;

$text_align = is_rtl() ? 'right' : 'left';

?>


<div class="start-content" style="font-size: 15px;">
    <?php do_action( 'woocommerce_email_before_order_table', $order, $sent_to_admin, $plain_text, $email ); ?>
</div>
<?php

if ($sent_to_admin) { ?>
    <h2>
        <a style="text-decoration: underline;" class="link" href="<?php echo esc_url($order->get_edit_order_url()) ?>">
            Edit order (for admin only)
        </a>
    </h2>

<?php } ?>

<?php do_action( 'woocommerce_email_after_order_table', $order, $sent_to_admin, $plain_text, $email );

$languageSlug = currentLanguageSlug();
$itemNumeralOption = get_option('general_numerals_item_'.$languageSlug);
$itemsNumeralOption = get_option('general_numerals_items_'.$languageSlug);
if (count($order->get_items()) > 1):
    $itemsNumeral = $itemsNumeralOption;
else:
    $itemsNumeral = $itemNumeralOption;
endif;

?>

</div>

<?php if(!$sent_to_admin && $order->get_payment_method() == 'igfw_invoice_gateway' && $order->get_status() != 'completed'): ?>
    <!-- requisites -->
    <div style="margin: 15px auto 20px auto; max-width: 600px; padding: 0!important;">
        <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#009FE3; width:100%; ">
            <tbody>
            <tr>
                <td style="direction:ltr;font-size:0px; padding: 20px 25px 10px 25px;text-align:center; box-sizing: border-box;">
                    <div class="mj-column-per-100 mj-outlook-group-fix white-color" style="box-sizing: border-box; max-width: 100%; font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%; padding: 0!important;">
                        <p style="color: #ffffff;font-size: 15px;line-height: 150%;">
                           <?= get_option('emails_invoice_section_invoice_text_'.$languageSlug); ?>
                        </p>
                    </div>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
    <!-- end requisites -->
<?php endif; ?>

<div class="body_content_inner">
<!-- products -->

<!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" role="presentation" style="width:100%;" width="100%" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
<div  style="margin:0px auto; max-width:600px;">

    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
        <tbody>
        <tr>
            <td style="direction:ltr;font-size:0px;padding:0;text-align:center;">


                <div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

                    <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                        <tbody>

                        <?php if(!$order->get_payment_method() == 'igfw_invoice_gateway'): ?>
                            <tr>
                                <td align="center" style="font-size:0px; padding:10px 0 30px 0; word-break:break-word;">
                                    <p style="border-top:solid 1px #D8D8D8;font-size:1px;margin:0px auto;width:100%;"></p>



                                </td>
                            </tr>
                        <?php endif; ?>

                        <tr>
                            <td align="left" style="font-size:0px;padding:12px 0 10px 0;word-break:break-word;">
                                <div style="text-transform:capitalize;  font-size:16px;font-weight:600;line-height:24px;text-align:left;color:#303133;">
                                    <?=$itemsNumeral?>
                                </div>
                            </td>
                        </tr>

                        </tbody>
                    </table>

                </div>


            </td>
        </tr>
        </tbody>
    </table>

</div>


<div  class="products-table" style="margin:0px auto; max-width:600px;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
        <tbody>
        <tr>
            <td style="direction:ltr;font-size:0px;padding:0;text-align:center;">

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

    <div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                            <tbody>
                            <tr>
                                <td align="left" style="font-size:0px;padding: 10px 0;word-break:break-word;">
                                    <table cellpadding="0" cellspacing="0" width="100%" border="0" style="color:#303133;font-size:13px;line-height:22px;table-layout:auto;width:100%;border:none;">
                                        <tr>
                                            <td width="100px" style="background-image: url('<?php echo $thumbnail; ?>');background-repeat: no-repeat;background-position: center center; background-size: contain;  position: relative; border-radius: 4px; border: 1px solid #D8D8D8; height: 150px; padding: 0!important; text-align: center; vertical-align: bottom;">

                                                <?php if($on_sale): ?>
                                                    <span style="display:block;text-align: center; margin-bottom: 6px; padding: 6px 0; background-color: #D02A3F; color: #fff; font-size: 14px; line-height: 14px; font-weight: 500; width: 100%;">SALE&nbsp;<?php echo ceil((($regular_price - $price)/$regular_price)*100); ?>%</span>
                                                <?php endif; ?>

                                            </td>
                                            <td style="padding: 0 10px 0 12px; text-align: left; vertical-align: text-top;">
                                                <?php if (getPrimaryProductCategory($product_id)): ?>
                                                    <p style="margin: 0 0 10px 0; font-size: 13px; line-height: 16px;">
                                                        <a style="color: #303133; text-decoration: none;" href="<?= getPrimaryProductCategory($product_id)['link'] ?>" target="_blank"><?= getPrimaryProductCategory($product_id)['name'] ?></a>
                                                    </p>
                                                <?php endif; ?>
                                                <p style="margin: 0 0 15px 0; font-size: 15px; line-height: 17px; font-weight: 600;">
                                                    <?php
                                                    if (!$product_permalink) {
                                                        echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $item, $item_key) . '&nbsp;');
                                                    } else {
                                                        echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a style="color: #303133; text-decoration: none;" href="%s">%s</a>', esc_url($product_permalink), get_the_title($product_id)), $item, $item_key));
                                                    }
                                                    ?>
                                                </p>
                                                <?php if ($variationData): ?>
                                                <?php foreach ($variationData as $var): ?>
                                                            <p style="color: #303133; margin: 0 0 15px 0; font-size: 13px; line-height: 16px"><?php echo $var['attr_name']; ?>: <span style="font-weight:600;margin-left:3px;"><?php echo $var['attr_value']; ?></span></p>
                                                <?php endforeach; ?>
                                                <?php endif; ?>
                                                <p style="color: #303133; margin: 0 0 5px 0; font-size: 13px; line-height: 16px"><?php esc_attr_e('Quantity', 'woocommerce'); ?>: <span style="font-weight:600;margin-left:3px;"><?php echo $qty; ?></span></p>

                                                <p class="mob-width-screen-price" style="display:none; color: #303133; margin: 0; font-size: 15px; line-height: 18px; font-weight: 500;">
                                                    <?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($subTotalPrice, 2, '.', ' '); ?>
                                                </p>
                                            </td>

                                            <td class="full-width-screen-price" style="padding: 0; text-align: right; vertical-align: text-top;">
                                                <p style="<?php if($on_sale): ?>color: #D02A3F;<?php else: ?>color: #303133;<?php endif; ?> margin: 0 0 5px 0; font-size: 15px; line-height: 18px; font-weight: 600; white-space: nowrap;">
                                                    <?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($subTotalPrice, 2, '.', ' '); ?>
                                                </p>
                                                <?php if($on_sale): ?>
                                                    <p style="color: #303133; margin: 0 0 5px 0; font-size: 13px; line-height: 15px; font-weight: 600; white-space: nowrap; text-decoration: line-through;">
                                                        <?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($regular_price*$qty, 2, '.', ' '); ?>
                                                    </p>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </table>


                                </td>
                            </tr>

                            </tbody>
                        </table>

                    </div>

<?php } ?>

            </td>
        </tr>
        </tbody>
    </table>
    </div>
<!-- end products -->


<!-- products total -->
<div style="margin:0px auto;max-width:600px;">

    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
        <tbody>
        <tr>
            <td style="direction:ltr;font-size:0px;padding:0 0 10px 0;text-align:center;">

                <div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                    <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                        <tbody>

                        <tr>
                            <td align="center" style="font-size:0px; padding: 25px 0 25px 0; word-break:break-word;">
                                <p style="border-top:solid 1px #D8D8D8;font-size:1px;margin:0px auto;width:100%;"></p>
                            </td>
                        </tr>

                        <?php

                        $item_totals = $order->get_order_item_totals();

                        if ( $item_totals ) {
                            $i = 0;
                            foreach ( $item_totals as $total ) {
                                $i++;
                                ?>

                                <tr>
                                    <td align="left" style="font-size: 0px; padding: 0 0 10px 0!important; word-break:break-word;">
                                        <table cellpadding="0" cellspacing="0" width="100%" border="0" style="color:#303133;font-size:13px;line-height:22px;table-layout:auto;width:100%;border:none;">
                                            <tr>
                                                <td style="padding: 0 10px 0 0; text-align: left; vertical-align: text-top;">
                                                    <p style="color: #000000; margin: 0 0 5px 0; font-size: 14px; line-height: 16px; font-weight: 400;"><?php echo wp_kses_post( $total['label'] ); ?></p>
                                                </td>
                                                <td style="padding: 0 0 0 12px!important; text-align: right; vertical-align: text-top; font-size: 13px; line-height: 16px;">
                                                    <p style="margin: 0 0 5px 0; font-size: 15px; line-height: 18px; font-weight: 400;">
                                                        <?php echo wp_kses_post( $total['value'] ); ?>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>
                                <?php
                            }
                        }

                        ?>

                        <tr>
                            <td align="left" style="font-size: 0px; padding: 0 0 10px 0!important; word-break:break-word;">
                                <table cellpadding="0" cellspacing="0" width="100%" border="0" style="color:#303133;font-size:13px;line-height:22px;table-layout:auto;width:100%;border:none;">
                                    <tr>
                                        <td style="padding: 0 10px 0 0; text-align: left; vertical-align: text-top;">
                                            <p style="color: #000000; margin: 0 0 5px 0; font-size: 14px; line-height: 16px; font-weight: 400;">
                                                <?php echo __('Order', 'woocommerce') ; ?>:
                                            </p>
                                        </td>
                                        <td style="padding: 0 0 0 12px!important; text-align: right; vertical-align: text-top; font-size: 13px; line-height: 16px;">
                                            <p style="margin: 0 0 5px 0; font-size: 15px; line-height: 18px; font-weight: 400;">
                                                <?php echo '#'.$order->get_order_number(); ?>
                                            </p>
                                        </td>
                                    </tr>
                                </table>

                            </td>
                        </tr>

                        <tr>
                            <td align="left" style="font-size: 0px; padding: 0 0 10px 0!important; word-break:break-word;">
                                <table cellpadding="0" cellspacing="0" width="100%" border="0" style="color:#303133; font-size:13px;line-height:22px;table-layout:auto;width:100%;border:none;">
                                    <tr>
                                        <td style="padding: 0 10px 0 0; text-align: left; vertical-align: text-top;">
                                            <p style="color: #000000; margin: 0 0 5px 0; font-size: 14px; line-height: 16px; font-weight: 400;"><?php echo get_option('general_general_terms_order_date_'.$languageSlug); ?>:</p>
                                        </td>
                                        <td style="padding: 0 0 0 12px!important; text-align: right; vertical-align: text-top; font-size: 13px; line-height: 16px;">
                                            <p style="margin: 0 0 5px 0; font-size: 15px; line-height: 18px; font-weight: 500;">
                                                <?php echo wc_format_datetime($order->get_date_created()); ?>
                                            </p>
                                        </td>
                                    </tr>
                                </table>

                            </td>
                        </tr>

                        </tbody>
                    </table>

                </div>
            </td>
        </tr>
        </tbody>
    </table>

</div>
<!-- end products total -->

