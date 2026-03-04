<?php $languageSlug = pll_current_language(); ?>

<?php

$itemNumeralOption = get_option('general_numerals_item_' . $languageSlug);
$itemsNumeralOption = get_option('general_numerals_items_' . $languageSlug);

?>
<div class="woocommerce-cart-items">
    <?php
    if (WC()->cart->get_cart_contents_count() > 1):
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
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
        $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

        if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
            $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);

            $variationData = array();

            if(gettype($_product) == 'object' && get_class($_product) == 'WC_Product_Variation'){
                $variationData = getVariationData($_product, $languageSlug);
            }

            ?>
            <div class="woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">

                <div class="item-in-cart">

                    <?php

                    if(gettype($_product) == 'object' && get_class($_product) == 'WC_Product_Variation'){
                        $imageID = get_post_meta($_product->get_id(), '_thumbnail_id', true);
                        $thumbnail = wp_get_attachment_image_url( $imageID, 'full' );
                        if(!$thumbnail){
                            $thumbnail = get_the_post_thumbnail_url( $product_id, 'full' );
                        }
                    } else {
                        $thumbnail = get_the_post_thumbnail_url( $product_id, 'full' );
                    }

                    $regular_price = $_product->get_regular_price();
                    $price = $_product->get_price();

                    if($thumbnail): ?>
                        <div class="it-thumb" style="background-image: url('<?php echo $thumbnail; ?>')">
                            <?php if($regular_price != $price && floatval($regular_price)): ?>
                                <div class="it-label">SALE <?php echo ceil((($regular_price - $price)/$regular_price)*100); ?>%</div>
                            <?php endif; ?>
                        </div>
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
                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key) . '&nbsp;');
                                        } else {
                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), get_the_title($product_id)), $cart_item, $cart_item_key));
                                        }

                                        do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);

                                        // Meta data.
                                        echo wc_get_formatted_cart_item_data($cart_item); // PHPCS: XSS ok.

                                        // Backorder notification.
                                        if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id));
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

                                        <?php
                                        $minValue = 1;
                                        $maxValue = 10;
                                        ?>

                                        <select class="item-cart-qty"
                                                name="cart[<?php echo $cart_item_key; ?>][qty]">
                                            <?php for ($i = $minValue; $i <= $maxValue; $i++): ?>
                                                <option <?php if ($i == $cart_item['quantity']): echo 'selected'; endif; ?>
                                                    value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                            <?php endfor; ?>
                                        </select>

                                    </div>
                                </div>

                            </div>


                            <div class="product-subtotal product-subtotal-mob" data-title="<?php esc_attr_e('Subtotal', 'woocommerce'); ?>">
                                <div class="product-subtotal-price">
                                    <div class="subtotal-price <?php if($regular_price != $price): echo 'sale-price'; endif; ?>">
                                        <?php $priceSub = ($_product->get_price())*$cart_item['quantity']; ?>
                                        <?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($priceSub, 2, '.', ' '); ?>
                                    </div>

                                    <?php if($regular_price != $price && floatval($regular_price)): ?>
                                        <span class="reg-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($regular_price*$cart_item['quantity'], 2, '.', ' '); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="item-in-cart-bottom">

                            <div class="item-in-cart-prices product-subtotal-desc">

                                <div class="price <?php if($regular_price != $price): echo 'sale-price'; endif; ?>">
                                    <span><?php $priceSub = ($_product->get_price())*$cart_item['quantity']; ?>
                                        <?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($priceSub, 2, '.', ' '); ?></span>
                                </div>

                                <?php if($regular_price != $price && floatval($regular_price)): ?>
                                    <div class="regular-price">
                                        <span class="reg-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($regular_price*$cart_item['quantity'], 2, '.', ' '); ?></span>
                                    </div>
                                <?php endif; ?>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <?php
            if($count != count(WC()->cart->get_cart())){ ?>
                <div class="cart-items-sep"></div>
            <?php }
        }
        $count++;
    }
    ?>
</div>
