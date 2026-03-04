<?php
/**
 * Empty cart page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-empty.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

/*
 * @hooked wc_empty_cart_message - 10
 */

?>

<div class="empty-cart-container container" style="max-height: 0; overflow: hidden;">
    <?php
    echo '<div class="avior-notice"><div class="woocommerce-notices-wrapper avior-wrapper">';
    wc_print_notices();
    echo '</div></div>';
    ?>

    <?php
    echo '<div class="avior-notice cart-empty-avior-notice">';
    echo '<div class="cart-empty woocommerce-info">' . wp_kses_post( apply_filters( 'wc_empty_cart_message', __( 'Your cart is currently empty.', 'woocommerce' ) ) ) . '</div>';
    echo '</div>';
    ?>
</div>

<?php

global $wpdb;
$query = "SELECT * FROM `wp_postmeta` WHERE meta_value = 'avior-cart-empty.php'";
$emptyPageRow = $wpdb->get_row($query, ARRAY_A);



if($emptyPageRow && is_array($emptyPageRow) && array_key_exists('post_id', $emptyPageRow)){

    $emptyPageID = intval($emptyPageRow['post_id']);

    $lang = currentLanguageSlug();
    $emptyPageID = pll_get_post($emptyPageID, $lang);

    global $post;

    setup_postdata($emptyPageID);

    $content_markup = '';
    $blocks = parse_blocks(get_the_content());
    foreach ($blocks as $block) {
        $content_markup .= render_block($block);
    }

    echo apply_filters('the_content', $content_markup);

    wp_reset_postdata();


} else {
    echo 'empty cart page not found';
}

?>


