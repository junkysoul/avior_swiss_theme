<?php
/**
 * Orders
 *
 * Shows orders on the account page.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/orders.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.7.0
 */

defined( 'ABSPATH' ) || exit;

$languageSlug = pll_current_language();
$itemNumeralOption = get_option('general_numerals_item_'.$languageSlug);
$itemsNumeralOption = get_option('general_numerals_items_'.$languageSlug);

do_action( 'woocommerce_before_account_orders', $has_orders );

$has_orders_account = false;

$userID = get_current_user_id();

$notFinishedOrders = get_posts(array(
    'numberposts' => -1,
    'posts_per_page' => -1,
    'post_type' => 'shop_order',
    'post_status' => 'wc-processing,wc-pending',
    'fields' => 'ids',
    'meta_query' => array(
        array(
            'key'   => '_customer_user',
            'value' => $userID,
        )
    )
));

$finishedOrders = get_posts(array(
    'numberposts' => -1,
    'posts_per_page' => -1,
    'post_type' => 'shop_order',
    'post_status' => 'wc-completed',
    'fields' => 'ids',
    'meta_query' => array(
        array(
            'key'   => '_customer_user',
            'value' => $userID,
        )
    )
));

$failedOrders = get_posts(array(
    'numberposts' => -1,
    'posts_per_page' => -1,
    'post_type' => 'shop_order',
    'post_status' => 'wc-failed,wc-cancelled',
    'fields' => 'ids',
    'meta_query' => array(
        array(
            'key'   => '_customer_user',
            'value' => $userID,
        )
    )
));

if(WC()->cart->get_cart_contents_count() || $notFinishedOrders || $finishedOrders || $failedOrders){
    $has_orders_account = true;
}
?>

<div class="container my-account-container">

<?php if ($has_orders_account) : ?>

<div class="all-user-orders">

    <?php if(WC()->cart->get_cart_contents_count()):

        $date = date('d F Y');
        $amount = WC()->cart->get_cart_contents_count();

        if ($amount > 1):
            $itemsNumeral = $itemsNumeralOption;
        else:
            $itemsNumeral = $itemNumeralOption;
        endif;

        ?>
        <div class="user-orders cart-orders">
            <h2 class="account-title"><?php echo get_option('general_general_terms_cart_orders_' . $languageSlug); ?></h2>

            <a class="user-orders-items" href="<?php echo wc_get_cart_url(); ?>">
                <div class="order-items-el">
                    <div class="user-orders-items-top">
                        <img src="<?= get_template_directory_uri() ?>/icons/cart.svg" alt=""><span><?php echo get_option('general_general_terms_not_finished_' . $languageSlug); ?></span>
                    </div>
                    <span class="order-date"><?php echo $date; ?></span>
                </div>
                <div class="order-items-el s-el">
                    <div class="orders-items-img">
                        <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :

                            $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                            if(gettype($_product) == 'object' && get_class($_product) == 'WC_Product_Variation'){
                                $imageID = get_post_meta($_product->get_id(), '_thumbnail_id', true);
                                $thumbnail = wp_get_attachment_image_url( $imageID, 'full' );
                                if(!$thumbnail){
                                    $thumbnail = get_the_post_thumbnail_url( $product_id, 'full' );
                                }
                            } else {
                                $thumbnail = get_the_post_thumbnail_url( $product_id, 'full' );
                            }

                            ?>

                            <div class="orders-item-img" style="background-image: url('<?php echo $thumbnail; ?>')"></div>

                        <?php endforeach; ?>
                    </div>
                    <div class="order-details">
                        <span class="order-amount"><?=$amount?> <?=$itemsNumeral?></span>
                        <span class="order-price"><?=get_woocommerce_currency_symbol()?> <?=number_format(WC()->cart->get_subtotal(), 2, '.', ' ');?></span>
                    </div>
                </div>
            </a>

        </div>
    <?php endif; ?>


    <?php if($notFinishedOrders): ?>
        <div class="user-orders processing-orders">
            <h2 class="account-title"><?php echo get_option('general_general_terms_processing_orders_' . $languageSlug); ?></h2>

            <?php foreach ($notFinishedOrders as $orderID): ?>
                <?php printOrderDetails($orderID, get_template_directory_uri().'/icons/car-orders.svg'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


    <?php if ($finishedOrders): ?>
        <div class="user-orders finished-orders">
            <h2 class="account-title"><?php echo get_option('general_general_terms_finished_orders_' . $languageSlug); ?></h2>

            <?php foreach ($finishedOrders as $orderID): ?>
                <?php printOrderDetails($orderID, get_template_directory_uri().'/icons/box-orders.svg'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


    <?php if($failedOrders): ?>
        <div class="user-orders failed-orders">
            <h2 class="account-title"><?php echo get_option('general_general_terms_failed_orders_' . $languageSlug); ?></h2>

            <?php foreach ($failedOrders as $orderID): ?>
                <?php printOrderDetails($orderID, get_template_directory_uri().'/icons/box-orders.svg'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


</div>

    <!--<table class="woocommerce-orders-table woocommerce-MyAccount-orders shop_table shop_table_responsive my_account_orders account-orders-table">
        <thead>
        <tr>
            <?php /*foreach (wc_get_account_orders_columns() as $column_id => $column_name) : */?>
                <th class="woocommerce-orders-table__header woocommerce-orders-table__header-<?php /*echo esc_attr($column_id); */?>">
                    <span class="nobr"><?php /*echo esc_html($column_name); */?></span></th>
            <?php /*endforeach; */?>
        </tr>
        </thead>

        <tbody>
        <?php
/*        foreach ($customer_orders->orders as $customer_order) {
            $order = wc_get_order($customer_order);
            $item_count = $order->get_item_count() - $order->get_item_count_refunded();
            */?>
            <tr class="woocommerce-orders-table__row woocommerce-orders-table__row--status-<?php /*echo esc_attr($order->get_status()); */?> order">
                <?php /*foreach (wc_get_account_orders_columns() as $column_id => $column_name) : */?>
                    <td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-<?php /*echo esc_attr($column_id); */?>"
                        data-title="<?php /*echo esc_attr($column_name); */?>">
                        <?php /*if (has_action('woocommerce_my_account_my_orders_column_' . $column_id)) : */?>
                            <?php /*do_action('woocommerce_my_account_my_orders_column_' . $column_id, $order); */?>

                        <?php /*elseif ('order-number' === $column_id) : */?>
                            <a href="<?php /*echo esc_url($order->get_view_order_url()); */?>">
                                <?php /*echo esc_html(_x('#', 'hash before order number', 'woocommerce') . $order->get_order_number()); */?>
                            </a>

                        <?php /*elseif ('order-date' === $column_id) : */?>
                            <time datetime="<?php /*echo esc_attr($order->get_date_created()->date('c')); */?>"><?php /*echo esc_html(wc_format_datetime($order->get_date_created())); */?></time>

                        <?php /*elseif ('order-status' === $column_id) : */?>
                            <?php /*echo esc_html(wc_get_order_status_name($order->get_status())); */?>

                        <?php /*elseif ('order-total' === $column_id) : */?>
                            <?php
/*                            echo wp_kses_post(sprintf(_n('%1$s for %2$s item', '%1$s for %2$s items', $item_count, 'woocommerce'), $order->get_formatted_order_total(), $item_count));
                            */?>

                        <?php /*elseif ('order-actions' === $column_id) : */?>
                            <?php
/*                            $actions = wc_get_account_orders_actions($order);

                            if (!empty($actions)) {
                                foreach ($actions as $key => $action) {
                                    echo '<a href="' . esc_url($action['url']) . '" class="woocommerce-button button ' . sanitize_html_class($key) . '">' . esc_html($action['name']) . '</a>';
                                }
                            }
                            */?>
                        <?php /*endif; */?>
                    </td>
                <?php /*endforeach; */?>
            </tr>
            <?php
/*        }
        */?>
        </tbody>
    </table>

    <?php /*do_action('woocommerce_before_account_orders_pagination'); */?>

    <?php /*if (1 < $customer_orders->max_num_pages) : */?>
        <div class="woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination">
            <?php /*if (1 !== $current_page) : */?>
                <a class="woocommerce-button woocommerce-button--previous woocommerce-Button woocommerce-Button--previous button"
                   href="<?php /*echo esc_url(wc_get_endpoint_url('orders', $current_page - 1)); */?>"><?php /*esc_html_e('Previous', 'woocommerce'); */?></a>
            <?php /*endif; */?>

            <?php /*if (intval($customer_orders->max_num_pages) !== $current_page) : */?>
                <a class="woocommerce-button woocommerce-button--next woocommerce-Button woocommerce-Button--next button"
                   href="<?php /*echo esc_url(wc_get_endpoint_url('orders', $current_page + 1)); */?>"><?php /*esc_html_e('Next', 'woocommerce'); */?></a>
            <?php /*endif; */?>
        </div>
    --><?php /*endif; */?>

<?php else : ?>
    <div class="no-orders-notice">
        <h2 class="account-title"><?php esc_html_e('No order has been made yet.', 'woocommerce'); ?></h2>

        <div class="thankyou-avior-to-shop">
            <a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
                <img src="<?= get_template_directory_uri() ?>/icons/cart.svg" alt="">
                <span><?php echo get_option('cart_cart_back_to_shopping_'.$languageSlug) ?></span>
            </a>
        </div>
    </div>
<?php endif; ?>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>

</div>
