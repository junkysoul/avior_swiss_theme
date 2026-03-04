<?php

function printOrderDetails($orderID, $typeImageURL){
    $order = wc_get_order($orderID);
    $languageSlug = pll_current_language();

    $itemNumeralOption = get_option('general_numerals_item_'.$languageSlug);
    $itemsNumeralOption = get_option('general_numerals_items_'.$languageSlug);
    $amount = $order->get_item_count() - $order->get_item_count_refunded();
    if ($amount > 1):
        $itemsNumeral = $itemsNumeralOption;
    else:
        $itemsNumeral = $itemNumeralOption;
    endif;

    echo '<a class="user-orders-items" href="'.esc_url( $order->get_view_order_url() ).'">';

    echo '<div class="order-items-el"><div class="user-orders-items-top">';
    echo '<img src="'.$typeImageURL.'" alt=""><span>N '.$orderID.'</span>';
    echo '</div>';
    echo '<span class="order-date">'.wc_format_datetime($order->get_date_created()).'</span>';
    echo '</div>';

    echo '<div class="order-items-el s-el">';
    echo '<div class="orders-items-img">';

    foreach ($order->get_items() as $item_key => $item) :

        $product_id = $item->get_product_id();
        $variation_id = $item->get_variation_id();

        if ($variation_id) {
            $imageID = get_post_meta($variation_id, '_thumbnail_id', true);
            $thumbnail = wp_get_attachment_image_url($imageID, 'full');
            if (!$thumbnail) {
                $thumbnail = get_the_post_thumbnail_url($product_id, 'full');
            }
        } else {
            $thumbnail = get_the_post_thumbnail_url($product_id, 'full');
        }

        echo '<div class="orders-item-img" style="background-image: url(' . $thumbnail . ')"></div>';

    endforeach;


    echo '</div>';

    echo '<div class="order-details">';
    echo '<span class="order-amount">'.$amount.' '.$itemsNumeral.'</span>';
    $total = number_format($order->get_total(), 2, '.', ' ');
    echo '<span class="order-price">'.get_woocommerce_currency_symbol().' '.$total.'</span>';
    echo '</div>';
    echo '</div>';

    echo '</a>';
}
