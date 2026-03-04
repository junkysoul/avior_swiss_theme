<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.8.0
 */

defined( 'ABSPATH' ) || exit; ?>


<?php
$languageSlug = pll_current_language();
$cartCategories = array();
$cartProducts = array();
$itemNumeralOption = get_option('general_numerals_item_'.$languageSlug);
$itemsNumeralOption = get_option('general_numerals_items_'.$languageSlug);
?>

<div class="woocommerce-cart-container woocommerce-grey-container-outer container">

    <div class="woocommerce-grey-container-inner">

        <div class="cart-content">

            <?php
            echo '<div class="woocommerce-notices-wrapper avior-wrapper">';
            wc_print_notices();
            echo '</div>';
            ?>

            <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
                <?php do_action('woocommerce_before_cart_table'); ?>
                <div class="shop_table shop_table_responsive cart woocommerce-cart-form__contents cart-container">

                    <div class="cart-left cart-gr-item">
                        <div class="cart-checkout-item-container">
                            <div class="cart-head">
                                <h1 class="cart-title"><?php echo get_option('cart_cart_cart_'.$languageSlug); ?></h1>
                                <?php
                                if (WC()->cart->get_cart_contents_count() > 1):
                                    $itemsNumeral = $itemsNumeralOption;
                                else:
                                    $itemsNumeral = $itemNumeralOption;
                                endif;
                                ?>
                                <span class="all-cart-quantity">(<?=WC()->cart->get_cart_contents_count()?> <?=$itemsNumeral?>)</span>
                            </div>
                            <div class="woocommerce-cart-items">
                                <?php
                                $count = 1;
                                foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                                    $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                                    $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                                    $cartProducts[] = $product_id;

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
                                                                        <?php
                                                                        if (($key = array_search(getPrimaryProductCategory($product_id)['id'], $cartCategories)) === false) {
                                                                            $cartCategories[] = getPrimaryProductCategory($product_id)['id'];
                                                                        }
                                                                        ?>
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

                                                                    <select class="item-cart-qty cart-q"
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
                                                                    <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // PHPCS: XSS ok.?>
                                                                </div>

                                                                <?php if($regular_price != $price && floatval($regular_price)): ?>
                                                                    <span class="reg-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($regular_price*$cart_item['quantity'], 2, '.', ' '); ?></span>
                                                                <?php endif; ?>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="item-in-cart-bottom">

                                                        <div class="item-in-cart-actions">
                                                            <div class="it-info-remove-s">
                                                                <div class="product-remove product-remove-desc">
                                                                    <?php
                                                                    echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                                        'woocommerce_cart_item_remove_link',
                                                                        sprintf(
                                                                            '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s"><img src="'. get_template_directory_uri() .'/icons/trash-bin.svg" alt=""><span>'.get_option('cart_cart_remove_' . $languageSlug).'</span></a>',
                                                                            esc_url(wc_get_cart_remove_url($cart_item_key)),
                                                                            esc_html__('Remove this item', 'woocommerce'),
                                                                            esc_attr($product_id),
                                                                            esc_attr($_product->get_sku())
                                                                        ),
                                                                        $cart_item_key
                                                                    );
                                                                    ?>
                                                                </div>
                                                            </div>

                                                            <div class="it-info-sep-s">|</div>

                                                            <div class="it-info-favorite-s not-selected">
                                                                <div data-id="<?php echo $product_id ?>" class="add-favorite-button add-favorite grey <?php if(getFavoriteStatus($product_id)): echo 'active'; endif; ?>">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z">
                                                                    </svg>
                                                                </div>
                                                                <span><?php echo get_option('general_wishlist_on_the_wishlist_'.$languageSlug); ?></span>
                                                            </div>
                                                        </div>

                                                        <div class="item-in-cart-prices product-subtotal-desc">

                                                            <div class="price <?php if($regular_price != $price): echo 'sale-price'; endif; ?>">
                                                                <span><?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?></span>
                                                            </div>

                                                            <?php if($regular_price != $price && floatval($regular_price)): ?>
                                                                <div class="regular-price">
                                                                    <span class="regular-price-title"><?php echo get_option('general_prices_originally_'.$languageSlug); ?>:</span> <span class="reg-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($regular_price*$cart_item['quantity'], 2, '.', ' '); ?></span>
                                                                </div>
                                                            <?php endif; ?>

                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="product-remove product-remove-mob">
                                                    <?php
                                                    echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                        'woocommerce_cart_item_remove_link',
                                                        sprintf(
                                                            '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s"><img src="'. get_template_directory_uri() .'/icons/trash-bin.svg" alt=""></a>',
                                                            esc_url(wc_get_cart_remove_url($cart_item_key)),
                                                            esc_html__('Remove this item', 'woocommerce'),
                                                            esc_attr($product_id),
                                                            esc_attr($_product->get_sku())
                                                        ),
                                                        $cart_item_key
                                                    );
                                                    ?>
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

                        <div class="cart-checkout-item-container">
                            <div class="cart-delivery">
                                <h2><?php echo get_option('cart_cart_estimated_delivery_'.$languageSlug); ?></h2>
                                <div class="cart-delivery-info">
                                    <img src="<?= get_template_directory_uri() ?>/icons/car.svg" alt=""><span><?= getDeliveryDate(); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="cart-checkout-item-container">
                            <div class="cart-payment-methods">
                                <h2><?php echo get_option('cart_cart_we_accept_'.$languageSlug); ?></h2>
                                <div class="cart-payment-methods-items">
                                    <div class="cart-payment-method">
                                        <img src="<?= get_template_directory_uri() ?>/icons/visa-icon.svg" alt="">
                                    </div>
                                    <div class="cart-payment-method">
                                        <img src="<?= get_template_directory_uri() ?>/icons/master-card.svg" alt="">
                                    </div>
                                    <div class="cart-payment-method">
                                        <img src="<?= get_template_directory_uri() ?>/icons/paypal.svg" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="cart-right cart-gr-item">

                        <div class="cart-right-inner">

                            <div class="cart-checkout-item-container">
                                <?php wc_get_template('cart/cart-totals.php'); ?>
                            </div>

                            <?php if (wc_coupons_enabled()) { ?>
                                <div class="cart-checkout-item-container cart-coupon-c">

                                    <div class="cart-promo-codes">

                                        <div class="actions promo-codes-actions">

                                            <div class="coupon coupon-fields-toggled">
                                                <div class="coupon-apply-title not-selected">
                                                    <span><?php echo get_option('cart_cart_promo_code_' . $languageSlug); ?> (<?php echo get_option('general_general_terms_optional_' . $languageSlug); ?>)</span><img src="<?= get_template_directory_uri() ?>/icons/menu-arrow.svg" alt="">
                                                </div>

                                                <div class="coupon-apply-cont">
                                                    <input type="text" name="coupon_code" class="coupon_code input-text"
                                                           id="coupon_code" value=""
                                                           placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>"/>
                                                    <button class="apply_coupon" type="submit" class="button"
                                                            name="apply_coupon"
                                                            value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_attr_e('Apply coupon', 'woocommerce'); ?></button>
                                                    <?php do_action('woocommerce_cart_coupon'); ?>
                                                </div>

                                            </div>

                                        </div>

                                    </div>
                                </div>
                            <?php } ?>

                            <?php do_action('woocommerce_cart_actions'); ?>
                            <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>

                            <div class="cart-checkout-item-c-update" style="display: none;">
                                <div class="cart-update-button">
                                    <button type="submit" class="button" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update cart', 'woocommerce'); ?></button>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <?php do_action('woocommerce_after_cart_table'); ?>
            </form>

        </div>

    </div>

</div>

<div class="cart-related">

    <?php

    $relatedProducts = array();
    $cartCatCount = count($cartCategories);

    $allCount = 9;
    $eachCatCount = ceil($allCount/$cartCatCount);

    $parentCats = array();

    $alreadyAddedIDs = $cartProducts;

    foreach ($cartCategories as $cat){
        $parent = getMainParentCat($cat);
        if (($key = array_search($parent, $parentCats)) === false) {
            $parentCats[] = $parent;
        }
        $items = getProductGroup($cat, $alreadyAddedIDs, false, $eachCatCount, $imageStyle = 'colored', true);
        foreach ($items as $item){
            $relatedProducts[] = $item;
            $alreadyAddedIDs[] = $item['id'];
        }
    }

    $moreFromStr = get_option('general_general_terms_more_from_category_'.$languageSlug);

    ?>

    <div class="cart-related-el cart-related-slider">
        <!-- full-width-products-slider products category slider without image -->
        <div class="full-width-products-slider-container border-bottom-title full-width-products-slider-with-only-title">

            <div class="container example-container"></div>

            <div class="slider-with-only-title-container slider-full-container">
                <div class="info">
                    <h3 class="cart-c-title">
                        <?=get_option('cart_cart_you_might_also_like_'.$languageSlug)?>
                        <span class="info-bottom-el"></span>
                    </h3>
                </div>
            </div>

            <div class="sl-container slider-full-container">
                <div class="full-width-products-slider">

                    <div class="full-width-products-slider-self">
                        <div class="left-arr products-slider-arr">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6" style="background: rgb(59, 204, 129);">
                                <path fill="#ffffff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                                <path fill="#ffffff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                            </svg>
                        </div>
                        <div class="right-arr products-slider-arr not-selected" style="background: rgb(59, 204, 129);">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                                <path fill="#ffffff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                                <path fill="#ffffff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                            </svg>
                        </div>
                        <div class="products-slider-container">
                            <div class="products-slider products-slider-wide">

                                <?php foreach ($relatedProducts as $sliderProductItem): ?>
                                    <div class="products-slider-item <?php if($sliderProductItem['colors']): echo 'has-colors'; endif; ?>">
                                        <div class="slider-item-img <?php echo $sliderProductItem['currentImageStyle']; ?>" style="background-image: url('<?php echo $sliderProductItem['image'] ?>')">
                                            <div data-id="<?php echo $sliderProductItem['id'] ?>"
                                                 class="add-favorite-button add-favorite <?php if('light' != $sliderProductItem['favorite_style'] && $sliderProductItem['favorite_style']): echo $sliderProductItem['favorite_style']; else: echo 'light'; endif; ?> <?php if (getFavoriteStatus($sliderProductItem['id'])): echo 'active'; endif; ?>">
                                                <svg xml:space="preserve" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z" stroke-width="2"/>
                                            </svg>
                                            </div>
                                            <a class="item-link" href="<?php echo $sliderProductItem['link']; ?>"></a>
                                            <?php echo $sliderProductItem['label']; ?>
                                        </div>
                                        <div class="slider-item-name">
                                            <a href="<?php echo $sliderProductItem['link']; ?>"><?php echo $sliderProductItem['name']; ?></a>
                                        </div>
                                        <?php if($sliderProductItem['colors']): ?>
                                            <?php echo $sliderProductItem['colors']; ?>
                                        <?php endif; ?>
                                        <?php if ($sliderProductItem['description']): ?>
                                            <div class="slider-item-description">
                                                <p class="to-crop" data-description="<?= esc_attr($sliderProductItem['description']); ?>"><?= $sliderProductItem['description']; ?></p>
                                            </div>
                                        <?php endif; ?>
                                        <div class="slider-item-price">
                                            <?php if($sliderProductItem['sale']): ?>
                                                <p class="priced" style="color: #F13C54;"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                                <p class="std-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['regular_price'], 2, '.', ' '); ?></p>
                                            <?php else: ?>
                                                <p><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end full-width-products-slider products category slider without image -->
    </div>

    <?php
    $menuData = array();
    foreach ($parentCats as $parentCat){

        if(($parentCat == 63 || $parentCat == 312 || $parentCat == 314 || $parentCat == 403)){
            continue;
        }

        $menuData[$parentCat]['name'] = get_term($parentCat, 'product_cat')->name;
        $menuData[$parentCat]['link'] = get_term_link($parentCat);

        $term = get_term($parentCat, 'product_cat');
        $additionalPages = get_field('site_pages_to_appear', $term);

        if(is_array($additionalPages) && count($additionalPages)){
            foreach ($additionalPages as $page){
                $page = $page['page'];
                if($page){
                    $pageID = $page['page'][0];
                    if($pageID){
                        $image = $page['menu_item_image'];
                        $pageLink = get_the_permalink($pageID);
                        if($page['menu_item_name']){
                            $menuItemName = $page['menu_item_name'];
                        } else {
                            $menuItemName = get_the_title($pageID);
                        }
                        $menuData[$parentCat]['subcategories'][$parentCat] = array(
                            'name' => $menuItemName,
                            'image' => $image,
                            'link' => $pageLink
                        );
                    }
                }
            }
        }

        $args = array(
            'taxonomy' => 'product_cat',
            'numbers' => -1,
            'parent' => intval($parentCat),
            'hide_empty' => false,
            'lang' => array($languageSlug),
        );

        $subcategories  = get_terms($args);

        if($subcategories){

            foreach ($subcategories as $subcategory){
                $menuData[$parentCat]['subcategories'][$subcategory->term_id] = array(
                    'name' => $subcategory->name
                );
                $link = get_term_link($subcategory->term_id);
                $imageID = get_term_meta( $subcategory->term_id, 'thumbnail_id', true );
                if($imageID){
                    $image = wp_get_attachment_image_src( $imageID, 'full');
                    $menuData[$parentCat]['subcategories'][$subcategory->term_id]['image'] = $image[0] ;
                }
                $menuData[$parentCat]['subcategories'][$subcategory->term_id]['link'] = $link;

                $args = array(
                    'taxonomy' => 'product_cat',
                    'numbers' => -1,
                    'parent' => $subcategory->term_id,
                    'hide_empty' => false,
                    'lang' => array($languageSlug),
                );
            }

        } else {
            $products = get_posts( array(
                'numberposts' => 10,
                'posts_per_page' => -1,
                'post_type' => 'product',
                'post_status' => 'publish',
                'fields' => 'ids',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'term_id',
                        'terms' => $parentCat
                    )
                )
            ));
            if($products){
                foreach ($products as $product){
                    $name = get_the_title($product);
                    $image = get_field('menu_image', $product);
                    $link = get_the_permalink($product);
                    $menuData[$parentCat]['products'][$product]['name'] = $name;
                    $menuData[$parentCat]['products'][$product]['link'] = $link;
                    $menuData[$parentCat]['products'][$product]['image'] = $image;
                }
            }
        }
    }

    ?>

    <?php if(count($menuData)): ?>
    <div class="cart-related-el cart-related-grid container bottom-categories-menu-container">
        <div class="toggle-categories-menu-self">
            <?php foreach ($menuData as $item): ?>
                <div class="toggle-categories-menu-item">

                    <div class="cart-category-menu-title">
                        <h3><?= str_replace('{category}', $item['name'], $moreFromStr) ?></h3>
                    </div>

                    <div class="category-menu-body-container">
                        <div class="category-menu-body">
                            <div class="subcategories-or-products">
                                <?php $items = array();
                                $productsBranch = false;
                                if (array_key_exists('products', $item)) {
                                    $items = $item['products'];
                                    $productsBranch = true;
                                } else {
                                    $items = $item['subcategories'];
                                }
                                ?>
                                <?php foreach ($items as $subItem): ?>

                                    <div class="menu-sub-item-body menu-sub-item cl1 <?=$subItem['name']?>">

                                        <a href="<?php echo $subItem['link'] ?>" class="not-selected menu-sub-item-head-toggle menu-sub-item-head <?php if(array_key_exists('subcategories', $subItem)): echo 'active'; endif; ?> <?php if($productsBranch): echo 'product-cat-link'; endif; ?>">
                                            <div class="sub-item-image">
                                                <img src="<?php echo $subItem['image'] ?>" alt="">
                                            </div>
                                            <span class="cat-menu-title"><?php echo $subItem['name'] ?></span>
                                        </a>


                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


    </div>
</div>


