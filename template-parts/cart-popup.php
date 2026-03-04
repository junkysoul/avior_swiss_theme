<?php
$languageSlug = pll_current_language();
?>
<div class="cart-content-body-top cart-content-body-el shadow">
    <span><?php echo get_option('cart_cart_cart_' . $languageSlug); ?></span>
</div>
<div class="cart-content-body-center cart-content-body-el">
    <div class="cart-content-items">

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
                $price = $_product->get_price(); ?>

                <div class="cart-content-item">

                    <div class="popup-item-actions hidden">
                        <div class="popup-item-actions-notice">
                        </div>
                        <div class="process-spinner">
                            <span class="spinner-icon"></span>
                        </div>
                    </div>

                    <div class="cart-content-item-flex">

                        <?php if($thumbnail): ?>
                            <div class="it-thumb" style="background-image: url('<?php echo $thumbnail; ?>')"></div>
                        <?php endif; ?>

                        <div class="cart-content-item-right">
                            <div class="cart-content-item-right-top">
                                <div class="cart-content-item-center">
                                    <?php if (getPrimaryProductCategory($product_id)): ?>
                                        <div class="it-cat">
                                            <?php $cartCategories[] = getPrimaryProductCategory($product_id)['id']; ?>
                                            <a href="<?= getPrimaryProductCategory($product_id)['link'] ?>"
                                               class="cart-it-cat"><?= getPrimaryProductCategory($product_id)['name'] ?></a>
                                        </div>
                                    <?php endif; ?>

                                    <div class="cart-content-title" data-description="<?=esc_html(get_the_title($product_id))?>">
                                        <?= get_the_title($product_id) ?>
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
                                    <div class="cart-content-qty">
                                        <span><?php esc_attr_e('Quantity', 'woocommerce'); ?>: <?= $cart_item['quantity'] ?></span>
                                    </div>
                                </div>
                                <div class="cart-content-item-end">
                                    <span class="<?php if ($regular_price != $price): echo 'sale-price'; endif; ?> display-price">
                                        <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
                                    </span>
                                    <?php if ($regular_price != $price && floatval($regular_price)): ?>
                                        <span class="reg-price">
                                            <?php echo get_woocommerce_currency_symbol(); ?>&nbsp;<?php echo number_format($regular_price * $cart_item['quantity'], 2, '.', ' '); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="cart-content-item-right-bottom">
                                <p class="cart-fav add-favorite <?php if (getFavoriteStatus($product_id)): echo 'active'; endif; ?>" data-id="<?=$product_id?>">
                                    <span class="add-el not-selected"><?php echo get_option('general_wishlist_on_the_wishlist_'.$languageSlug); ?></span>
                                    <span class="remove-el not-selected"><?php echo get_option('general_wishlist_not_on_the_wishlist_'.$languageSlug); ?></span>
                                </p>
                                <span class="it-info-sep-s">|</span>
                                <p class="cart-popup-remove" data-key="<?= $cart_item_key ?>" data-id="<?=$product_id?>" data-variation-id="<?=0?>">
                                    <span class="not-selected"><?=get_option('cart_cart_remove_' . $languageSlug)?></span>
                                </p>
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
</div>
<div class="cart-content-body-bottom cart-content-body-el">
    <div class="c-c-n">
        <?php
        if(WC()->cart->get_shipping_total() == 0){
            $shippingPriceStr = 0;
        } else {
            $shippingPriceStr = get_woocommerce_currency_symbol().' '.number_format(WC()->cart->get_shipping_total(), 2, '.', ' ');
        }
        ?>
        <div class="cart-content-body-delivery cart-content-b">
            <span class="cart-content-b-w"><?php echo get_option('cart_cart_shipping_' . $languageSlug); ?></span>
            <span class="cart-content-b-n"><?php echo $shippingPriceStr; ?></span>
        </div>
        <div class="cart-content-body-total cart-content-b">
            <span class="cart-content-b-w"><?php esc_html_e('Total', 'woocommerce'); ?></span>
            <span class="cart-content-b-n"><?php wc_cart_totals_order_total_html(); ?></span>
        </div>
    </div>
    <div class="to-cart-button">
        <a href="<?php echo wc_get_cart_url(); ?>"><?php echo get_option('cart_cart_to_cart_' . $languageSlug); ?></a>
    </div>
</div>
