<?php

$languages = getLanguages();

function translations_page_add() {
    add_menu_page(
        'Translations',
        'Translations',
        'manage_options',
        'translations-page',
        'output_translations',
        'dashicons-admin-site',
        3
    );
}

add_action('admin_menu', 'translations_page_add');

$translationsOptions = array(

    'general' => array(
        'tab_title' => 'General',
        'items' => array(

            'General_terms' => array(
                'title' => 'General_terms',
                'options' => array(
                    'switzerland',
                    'region',
                    'language',
                    'submit',
                    'remove',
                    'undone',
                    'cancel',
                    'remove_this_card',
                    'remove_this_address',
                    'add_new_address',
                    'new_shipping_address',
                    'make_specify_billing_address',
                    'specify_billing_address',
                    'change_password',
                    'saved_payments',
                    'personal_information',
                    'more_from_category',
                    'order',
                    'orders',
                    'all_orders',
                    'order_date',
                    'order_details',
                    'invoice_received',
                    'pay_with_invoice',
                    'contact_support',
                    'paid',
                    'pending_payment',
                    'not_finished',
                    'cart_orders',
                    'processing_orders',
                    'finished_orders',
                    'failed_orders',
                    'log_out',
                    'my_cart',
                    'add_to_cart',
                    'confirm',
                    'payment_method',
                    'add_new_payment_method',
                    'finished',
                    'save',
                    'further',
                    'optional',
                    'invoice',
                    'credit_card',
                    'new_credit_card',
                    'credit_cart_number',
                    'validity',
                    'card_verification_number',
                    'contact_details',
                    'go_to_category',
                    'send',
                    'send_now',
                    'sort_by',
                    'high_price',
                    'low_price',
                    'new',
                    'bestseller',
                    'no_results',
                    'returns',
                    'menu',
                    'shop',
                    'website_pages',
                    'shop_pages',
                    'visit_category',
                    'search',
                    'subject',
                    'message',
                    'play_video',
                    'color',
                    'additional_information',
                    'business_days',
                    'switch_language',
                    'product_out_of_stock',
                    'we_expect_delivery_soon'
                )
            ),

            'numerals' => array(
                'title' => 'Numerals',
                'options' => array(
                    'item',
                    'items',
                    'result',
                    'results',
                )
            ),

            'Wishlist' => array(
                'title' => 'Wishlist',
                'options' => array(
                    'wishlist',
                    'on_the_wishlist',
                    'not_on_the_wishlist',
                    'add_to_wishlist',
                )
            ),

            'Prices' => array(
                'title' => 'Prices',
                'options' => array(
                    'originally',
                )
            ),

            'Rating' => array(
                'title' => 'Rating',
                'options' => array(
                    'rating_string',
                )
            ),

        )
    ),

    'dates' => array(
        'tab_title' => 'Dates',
        'items' => array(

            'elapsed_time_formats' => array(
                'title' => 'Elapsed time formats',
                'options' => array(
                    'one',
                    'more_than_one',
                )
            ),

            'periods' => array(
                'title' => 'Periods',
                'options' => array(
                    'second',
                    'seconds',
                    'minute',
                    'minutes',
                    'hour',
                    'hours',
                    'day',
                    'days',
                    'week',
                    'weeks',
                    'month',
                    'months',
                    'year',
                    'years',
                )
            ),

            'days_of_week' => array(
                'title' => 'Days of week',
                'options' => array(
                    'monday',
                    'tuesday',
                    'wednesday',
                    'thursday',
                    'friday',
                    'saturday',
                    'sunday',
                )
            ),

            'parts_of_day' => array(
                'title' => 'Parts of day',
                'options' => array(
                    'morning',
                    'afternoon',
                    'evening',
                )
            ),

        )
    ),

    'login_register' => array(
        'tab_title' => 'Login/Register',
        'items' => array(

            'login_register' => array(
                'title' => 'Login/Register',
                'options' => array(
                    'registration',
                    'register',
                    'forgot_password',
                    'old_password',
                    'new_password',
                    'repeat_new_password',
                    'reset_session',
                    'i_m_new_here',
                    'welcome_back',
                    'reset_my_password',
                    'reset_password_form',
                    'reset_password_text'
                )
            ),

        )
    ),

    'user_fields' => array(
        'tab_title' => 'User fields',
        'items' => array(
            'personal_data' => array(
                'title' => 'Personal data',
                'options' => array(
                    'profile_of_user_name',
                    'male',
                    'female',
                    'man',
                    'woman',
                    'age',
                    'billing_address',
                    'shipping_address',
                    'address',
                    'street_and_house_number',
                    'first_name',
                    'last_name',
                    'company',
                    'firm_name',
                    'firm',
                    'postal_code',
                    'city',
                    'location',
                    'email',
                    'email_address',
                    'password',
                    'phone',
                    'phone_number',
                    'landline_phone',
                    'mobile_phone',
                    'marital_status',
                    'married',
                    'not_married',
                )
            ),
        )
    ),

    'orders' => array(
        'tab_title' => 'Orders',
        'items' => array(

            'avior' => array(
                'title' => 'Avior order',
                'options' => array(
                    'form_title',
                    'i_m_interested_in',
                    'ev_presentation',
                    'ev_accessories',
                    'ev_distribution',
                    'agree_text',
                )
            ),

            'zoe' => array(
                'title' => 'Zoe order',
                'options' => array(
                    'page_main_title',
                    'page_title',
                    'page_text',
                    'get_zoe',
                    'add_details',
                    'agree_text',
                    'black_or_white',
                    'black',
                    'white',

                )
            ),
        )
    ),

    'buttons' => array(
        'tab_title' => 'Button strings',
        'items' => array(
            'button_text_product' => array(
                'title' => 'Product block anchor/button text',
                'options' => array(
                    'anchor_text',
                    'button_text'
                )
            ),
            'button_text_category' => array(
                'title' => 'Category block anchor/button text',
                'options' => array(
                    'anchor_text',
                    'button_text'
                )
            ),
        )
    ),

    'product_page' => array(
        'tab_title' => 'Product page',
        'items' => array(
            'Titles' => array(
                'title' => 'Titles',
                'options' => array(
                    'characteristics_title',
                    'SKU',
                )
            ),
            'sliders' => array(
                'title' => 'Sliders',
                'options' => array(
                    'related_products',
                    'already_viewed',
                    'interesting_offers',
                    'related_categories'
                )
            ),

        )
    ),

    'cart' => array(
        'tab_title' => 'Cart/Checkout',
        'items' => array(
            'Cart' => array(
                'title' => 'Cart',
                'options' => array(
                    'cart',
                    'to_cart',
                    'remove',
                    'promo_code',
                    'add_promo_code',
                    'to_checkout',
                    'subtotal',
                    'total',
                    'shipping',
                    'estimated_delivery',
                    'we_accept',
                    'submit_order_and_proceed_to_payment',
                    'back_to_shopping',
                    'thank_you_for_your_purchase',
                    'you_might_also_like',
                )
            ),

            'Checkout' => array(
                'title' => 'Checkout',
                'options' => array(
                    'payment_method',
                    'corresponds_to_my_delivery_address',
                    'delivery_option',
                    'check_order',
                    'standard_delivery',
                    'buy_now',
                    'use_billing_address',
                    'invoice_gateway_description',
                    'paypal_gateway_description',
                )
            ),
        )
    ),

    'notices' => array(
        'tab_title' => 'Notices',
        'items' => array(
            'Checkout' => array(
                'title' => 'Checkout',
                'options' => array(
                    'package_is_ready_notice',
                    'thank_you_for_purchase',
                    'finish_message_about_email',
                    'checkout_final_agreement',
                    'password_should_not_contain_placeholder',
                )
            ),
            'myaccount' => array(
                'title' => 'My account',
                'options' => array(
                    'new_address_was_successfully_added',
                    'address_was_successfully_removed',
                    'your_contact_information_was_successfully_changed',
                )
            ),
            'register' => array(
                'title' => 'Register',
                'options' => array(
                    'password_count_of_characters',
                    'register_mail_subscription',
                    'something_went_wrong',
                    'you_are_logged_in',
                    'passwords_are_not_equal',
                    'password_was_successfully_changed'
                )
            ),
            'popups' => array(
                'title' => 'Popups',
                'options' => array(
                    'card_removing_confirmation',
                    'address_removing_confirmation',
                    'thank_you_for_contacting',
                    'we_will_contact_you_as_soon_as_possible'
                )
            )
        )
    ),

    'coming_soon' => array(
        'tab_title' => 'coming soon',
        'items' => array(
            'product' => array(
                'title' => 'coming soon items',
                'options' => array(
                    'coming_soon_title',
                    'coming_soon_subtitle'
                )
            ),

        )
    ),

    'emails' => array(
        'tab_title' => 'Emails',
        'items' => array(
            'invoice' => array(
                'title' => 'Invoice',
                'options' => array(
                    'section_invoice_text',
                )
            ),
            'avior_orders' => array(
                'title' => 'Avior orders',
                'options' => array(
                    'user_text_title',
                    'user_text',
                )
            ),

        )
    ),

    'cookies' => array(
        'tab_title' => 'cookies',
        'items' => array(
            'cookies_text' => array(
                'title' => 'cookies_text',
                'options' => array(
                    'cookie_policy_anchor',
                    'we_use_cookies',
                    'we_use_cookies_text',
                    'cookie_preferences',
                    'cookie_preferences_text',
                    'necessary_cookies',
                    'necessary_cookies_text',
                    'customer_preferences_cookies',
                    'customer_preferences_cookies_text',
                    'targeting_or_advertising_cookies',
                    'targeting_or_advertising_cookies_text',
                    'always_on',
                    'off',
                    'on'
                )
            ),

            'cookies_buttons' => array(
                'title' => 'cookies_buttons',
                'options' => array(
                    'let_me_choose',
                    'that_s_ok',
                    'allow_all',
                    'allow_selected_only'
                )
            ),
        )
    ),

    'footer' => array(
        'tab_title' => 'footer',
        'items' => array(
            'footer_els' => array(
                'title' => 'footer_elements',
                'options' => array(
                    'address',
                    'schedule',
                    'phone',
                    'email',
                )
            ),
        )
    ),


);

foreach ($translationsOptions as $trOptionKey=>$trOptionValue){

    $options = $trOptionValue['items'];

    foreach ($options as $k=>$opt){
        if (count($opt['options'])) {
            foreach ($opt['options'] as $option) {
                foreach ($languages as $languageCode => $languageName) {
                    $optionName = $trOptionKey . '_' . $k . '_'. $option . '_'.  $languageCode;
                    add_option( $optionName );
                }
            }
        }
    }

}

function output_translations(){
    global $translationsOptions;
    $languages = getLanguages();

    ?>
    <div class="translations-page">

        <?php if(isset($_COOKIE['active_tab'])){
            $activeTab = $_COOKIE['active_tab'];
        } else {
            $activeTab = array_key_first($translationsOptions);
        } ?>

        <?php if (isset($_POST['_wpnonce'])) {

            if (wp_verify_nonce($_POST['_wpnonce'], 'update_translations')):

                foreach ($translationsOptions as $trOptionKey => $trOptionValue) {

                    $options = $trOptionValue['items'];

                    foreach ($options as $k=>$opt){
                        if (count($opt['options'])) {
                            foreach ($opt['options'] as $option) {
                                foreach ($languages as $languageCode => $languageName) {
                                    $optionName = $trOptionKey . '_' . $k . '_' . $option . '_' .  $languageCode;
                                    if (isset($_POST[$optionName])) {
                                        $val = stripslashes($_POST[$optionName]);
                                        $val = str_replace("'", '&apos;', $val);
                                        $val = str_replace('"', '&quot;', $val);
                                        update_option($optionName, $val);
                                    }
                                }
                            }
                        }
                    }
                }

            endif;

        } ?>

        <h1 style="font-size:23px;font-weight:400;margin:0;padding:9px 0 4px;line-height:1.3;">Site translations</h1>

        <div class="translations-flex">
            <div class="translations-tabs">

                <?php foreach ($translationsOptions as $trOptionKey => $trOptionValue) : ?>

                    <a data-tab="<?php echo $trOptionKey; ?>" class="translations-tab <?php if ($activeTab == $trOptionKey): echo 'active'; endif; ?>" href="#"><?php echo $trOptionValue['tab_title']; ?></a>

                <?php endforeach; ?>

            </div>

            <?php

            $currentFolder = '';
            $path = parse_url($_SERVER['REQUEST_URI']);
            if(is_array($path) && array_key_exists('path', $path)){
                $path = $path['path'];
                $path = trim($path);
                $path = ltrim($path, '/');
                $path = rtrim($path, '/');
                $data = explode('/', $path);
                if(is_array($data) && array_key_exists(0, $data) && strlen($data[0]) == 2){
                    $currentFolder = '/'.$data[0];
                }
            }

            ?>

            <form method="POST" action="<?= $currentFolder ?>/wp-admin/admin.php?page=translations-page">

                <input type="hidden" name="option_page" value="translations-page">
                <?php wp_nonce_field('update_translations'); ?>

                <?php foreach ($translationsOptions as $trOptionKey => $trOptionValue): ?>

                    <div class="translations-tab-content <?php if ($activeTab == $trOptionKey): echo 'active'; endif; ?>"
                         id="<?php echo $trOptionKey; ?>">

                        <?php $options = $trOptionValue['items']; ?>

                        <?php if (count($options)): ?>

                            <?php foreach ($options as $k => $opt): ?>

                                <div class="translate-section">

                                    <div class="section-title">
                                        <h3 style="font-weight:500;"><?php echo $opt['title']; ?></h3>
                                    </div>

                                    <?php foreach ($opt['options'] as $option) : ?>

                                        <div class="section-el">
                                            <p><?php echo str_replace('_', ' ', $option); ?></p>
                                            <div class="section-data">

                                                <?php foreach ($languages as $languageCode => $languageName) :
                                                    $optionName = $trOptionKey . '_' . $k . '_' . $option . '_' . $languageCode; ?>
                                                    <div class="el-text">
                                                        <label for="<?php echo $optionName; ?>"><?php echo $languageName; ?></label>
                                                        <textarea id="<?php echo $optionName; ?>"
                                                                  name="<?php echo $optionName; ?>"><?php echo get_option($optionName); ?></textarea>
                                                    </div>

                                                <?php endforeach; ?>

                                            </div>
                                        </div>

                                        <div class="section-sep"></div>

                                    <?php endforeach; ?>

                                </div>

                                <div class="main-section-sep"></div>

                            <?php endforeach; ?>


                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <?php submit_button(); ?>
            </form>
        </div>

    </div>
    <?php
}