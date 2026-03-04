<?php

@ini_set('memory_limit' , '200M');
@ini_set('post_max_size' , '200M');
@ini_set('upload_max_filesize' , '200M');

add_filter( 'wp_mail_smtp_reports_emails_summary_is_disabled', '__return_true' );

global $enqueued_scripts;
add_action( 'wp_print_scripts', 'cyb_list_scripts' );
function cyb_list_scripts() {
    global $wp_scripts;
    global $enqueued_scripts;
    $enqueued_scripts = array();
    foreach( $wp_scripts->queue as $handle ) {
        $enqueued_scripts[] = array('name' => $wp_scripts->registered[$handle]->src, 'handle' => $handle);
    }
}
add_action( 'wp_head', function() {
    global $enqueued_scripts;
    /*echo '<pre>';
    var_dump( $enqueued_scripts );
    echo '</pre>';*/
});

//classes
require_once(__DIR__ . '/includes/woocommerce/classes/avior_duplicate_product.php');

require_once(__DIR__ . '/includes/utility.php');

require_once(__DIR__ . '/includes/google_reviews.php');

require_once(__DIR__ . '/includes/email_notifications.php');

require_once(__DIR__ . '/includes/setup.php');

require_once(__DIR__ . '/includes/delete_intermediate_image_sizes.php');

require_once(__DIR__ . '/includes/enable_svg_upload.php');

require_once(__DIR__ . '/includes/script_and_styles.php');

require_once(__DIR__ . '/includes/settings_customizer.php');

require_once(__DIR__ . '/includes/avior_support_ticket.php');

require_once(__DIR__ . '/includes/script_and_styles.php');

require_once(__DIR__ . '/includes/disable_updates.php');

require_once(__DIR__ . '/includes/duplicate_posts.php');

require_once(__DIR__ . '/includes/translate_posts.php');

require_once(__DIR__ . '/includes/avior_translations.php');

require_once(__DIR__ . '/includes/category_pages.php');

require_once(__DIR__ . '/includes/favorites.php');

require_once(__DIR__ . '/includes/get_cart_content.php');

require_once(__DIR__ . '/includes/restore_cart_item.php');

require_once(__DIR__ . '/includes/remove_from_cart.php');

require_once(__DIR__ . '/includes/add_to_cart.php');

require_once(__DIR__ . '/includes/get_account_top_center.php');

require_once(__DIR__ . '/includes/delete_address.php');

require_once(__DIR__ . '/includes/delete_saved_method.php');

require_once(__DIR__ . '/includes/avior_orders.php');

require_once(__DIR__ . '/includes/term_translations.php');

require_once(__DIR__ . '/includes/woocommerce/get_attribute_data.php');

require_once(__DIR__ . '/includes/woocommerce/get_variations_data.php');

require_once(__DIR__ . '/includes/woocommerce/checkout_cart_scripts.php');

require_once(__DIR__ . '/includes/woocommerce/update_order_user_meta.php');

require_once(__DIR__ . '/includes/woocommerce/order_admin_appearance.php');

require_once(__DIR__ . '/includes/woocommerce/checkout_update_qty.php');

require_once(__DIR__ . '/includes/fields_validation.php');

require_once(__DIR__ . '/includes/check_main_user_fields.php');

require_once(__DIR__ . '/includes/stripe.php');

require_once(__DIR__ . '/includes/woocommerce/settings.php');

require_once(__DIR__ . '/includes/viewed_products.php');

require_once(__DIR__ . '/includes/woocommerce/product_functions.php');

require_once(__DIR__ . '/includes/woocommerce/category_functions.php');

require_once(__DIR__ . '/includes/short_search.php');

require_once(__DIR__ . '/includes/ajax/query_posts.php');

require_once(__DIR__ . '/includes/account_actions.php');

require_once(__DIR__ . '/includes/login_register_actions.php');

require_once(__DIR__ . '/includes/woocommerce/replace_payment_methods.php');

require_once(__DIR__ . '/includes/ajax/get_variation_gallery.php');

require_once(__DIR__ . '/includes/ajax/set_customer_cookie.php');

require_once(__DIR__ . '/includes/woocommerce/order_details.php');

require_once(__DIR__ . '/includes/woocommerce/disabling.php');

require_once(__DIR__ . '/includes/email_disabling.php');

require_once(__DIR__ . '/includes/task_scheduler/proven_expert.php');

require_once(__DIR__ . '/includes/disabling.php');

require_once(__DIR__ . '/includes/woocommerce/woocommerce_db_queries.php');

require_once(__DIR__ . '/includes/duplication_post.php');

require_once(__DIR__ . '/includes/translation_post.php');

require_once(__DIR__ . '/includes/language_switching.php');

require_once(__DIR__ . '/includes/regions.php');

require_once(__DIR__ . '/includes/reusable_blocks_polylang.php');
















