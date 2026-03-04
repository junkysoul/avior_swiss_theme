<?php

require_once __DIR__.'/send_avior_order.php';

add_action('wp_ajax_avior_order_form', 'avior_order_form');
add_action('wp_ajax_nopriv_avior_order_form', 'avior_order_form');
function avior_order_form() {

    $is_avior_order = true;

    $data = array();
    $error = get_option('something_went_wrong_with_sending'.currentLanguageSlug());

    $data['result'] = 'error';
    $data['message'] = $error;

    if(isset($_POST['action'])){
        unset($_POST['action']);
    }

    if (!empty($_POST)) {

        $order_meta = array('avior_order_status' => 'processing', 'language' => strtoupper(currentLanguageSlug()));

        $dataOrder = array(
            'page',
            'color',
            'email',
            'product',
            'buyer',
            'firmname',
            'name',
            'surname',
            'postal_code',
            'city',
            'address',
            'mobile_phone',
            'tel',
            'message',
            'presentation',
            'accessories',
            'distribution',
            'age',
        );

        $email = get_option('mail_to');

        $templateType = 'avior_order';
        if((isset($_POST['color']) && $_POST['color']) || (isset($_POST['product']) && strtolower($_POST['product']) == 'zoe' || strtolower($_POST['product']) == 'Zoe')){
            $is_avior_order = false;
            $templateType = 'avior_zoe_order';
            $email = get_option('zoe_orders_admin');
        }

        $templates = composeEmail($templateType);

        $adminMailSubject = $templates['admin']['subject'];
        $adminMailBody = $templates['admin']['body'];

        $userMailSubject = $templates['user']['subject'];
        $userMailBody = $templates['user']['body'];

        $headers = array(
            'content-type: text/html',
        );

        $email = trim($email);

        $user_email = '';
        $user_full_name = '';
        $product_image = '';
        $avior_order_title = '';
        $color = '';
        $product_name = '';

        foreach($dataOrder as $k){
            $value = '-';

            if(isset($_POST[$k]) && $_POST[$k]){
                $value = htmlspecialchars($_POST[$k]);
            }

            if($k == 'email' && $value != '-'){
                $user_email = $value;
                $user_email = trim($user_email);
            }

            if($k == 'buyer' && $value != '-'){
                $value = trim($value);
                if($value == 'female'){
                    $value = 'Frau';
                } elseif($value == 'male'){
                    $value = 'Mann';
                } elseif($value == 'firm') {
                    $value = 'Firma';
                }
            }

            if($k == 'color' && $value != '-'){
                $color = $value;
                $color = trim($color);
            }

            if($k == 'name' && $value != '-'){
                $user_full_name .= $value;
            }

            if($k == 'surname' && $value != '-'){
                if($user_full_name){
                    $user_full_name .= ' ';
                }
                $user_full_name .= $value;
            }

            if($k == 'product' && $value != '-'){
                $product_name = $value;
                $product_name = trim($product_name);
                $avior_order_title .= $value;
                if(strtolower($value) == 'atlantis' || strtolower($value) == 'Atlantis'){
                    $product_image = get_template_directory_uri().'/images/atlantis-mail.png';
                } else if(strtolower($value) == 'poseidon' || strtolower($value) == 'Poseidon'){
                    $product_image = get_template_directory_uri().'/images/poseidon-mail.png';
                } else if(strtolower($value) == 'iris' || strtolower($value) == 'Iris'){
                    $product_image = get_template_directory_uri().'/images/iris-mail.png';
                } else if(strtolower($value) == 'zoe' || strtolower($value) == 'Zoe'){
                    $zoe_color = 'Black';
                    $product_image = get_template_directory_uri().'/images/zoe-black-mail.png';
                    if($color == 'white'){
                        $zoe_color = 'White';
                        $product_image = get_template_directory_uri().'/images/zoe-white-mail.png';
                    }
                    $avior_order_title.= ' '.$zoe_color;
                }
                $adminMailBody = str_replace('{{product_image}}', $product_image, $adminMailBody);
            }

            if($k == 'page'){
                if(strtolower($value) == 'home' || $value == 'Home'){
                    $adminMailBodyValue = 'Hauptseite';
                    $value = $value.' page';
                } else {
                    $value = $value[0].strtolower(substr($value, 1, strlen($value))).' page';
                    $adminMailBodyValue = $value;
                }
                $adminMailBody = str_replace('{{'.$k.'}}', $adminMailBodyValue, $adminMailBody);
            } else if($k == 'presentation' || $k == 'accessories' || $k == 'distribution'){
                $adminMailBodyValue = 'Nein';
                if($value == 'Yes'){
                    $adminMailBodyValue = 'Ja';
                }
                $adminMailBody = str_replace('{{'.$k.'}}', $adminMailBodyValue, $adminMailBody);
            } else {
                $adminMailBody = str_replace('{{'.$k.'}}', $value, $adminMailBody);
            }

            $order_meta[$k] = $value;
        }


        if($avior_order_title){
            $avior_order_title = $avior_order_title.' - '.$user_full_name;
        } else {
            $avior_order_title = $user_full_name;
        }

        $post_type = 'avior_order';
        if($product_name == 'Zoe' || $product_name == 'zoe'){
            $post_type = 'zoe_order';
        }

        $avior_order_title = sanitize_text_field($avior_order_title);

        $post_data = array(
            'post_title' => $avior_order_title,
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => $post_type,
            'post_author' => 1,
            'meta_input' => $order_meta
        );

        $orderID = wp_insert_post($post_data);

        if(!is_wp_error($orderID)){
            $post_update = array(
                'ID'         => $orderID,
                'post_title' => '#'.$orderID. ' '.$avior_order_title
            );
            wp_update_post(wp_slash($post_update));
            $adminMailBody = str_replace('{{order_id}}', $orderID, $adminMailBody);
            $adminMailBody = str_replace('{{order_link}}', get_edit_post_link($orderID), $adminMailBody);
        }

        $adminMailBody = str_replace('{{language}}', strtoupper(currentLanguageSlug()), $adminMailBody);


        if(!$is_avior_order){
            $result = wp_mail(array($email), $_POST['product'].' Neue Anfrag', $adminMailBody, $headers);
            if($result){
                $data['result'] = 'success';
                $data['message'] = '';
            }
        } else {
            avior_product_send(get_option('avior_order_admin_email'), $_POST['product'].' Neue Anfrag', $adminMailBody);
        }


        if($user_email){
            if(!$user_full_name){
                $user_full_name = 'User';
            }
            $userMailBody = str_replace('{{username}}', $user_full_name, $userMailBody);

            if(!$is_avior_order){
                $mailed = wp_mail($user_email, $userMailSubject, $userMailBody, $headers);
            } else {
                avior_product_send($user_email, $userMailSubject, $userMailBody);
            }

        }

    }

    wp_send_json($data);
}

$data_avior_order = array(
    'Page' => 'page',
    'Product' => 'product',
    'Buyer' => 'buyer',
    'Email' => 'email',
    'Firm name' => 'firmname',
    'Fist Name' => 'name',
    'Last Name' => 'surname',
    'Postal Code' => 'postal_code',
    'City' => 'city',
    'Address' => 'address',
    'Mobile Phone' => 'mobile_phone',
    'Phone' => 'tel',
    'Message' => 'message',
    'Presentation' => 'presentation',
    'Accessories' => 'accessories',
    'Distribution' => 'distribution',
    'Language' => 'language'
);

$data_zoe_order = array(
    'Product' => 'product',
    'Color' => 'color',
    'Email' => 'email',
    'Fist Name' => 'name',
    'Last Name' => 'surname',
    'Age' => 'age',
    'Postal Code' => 'postal_code',
    'City' => 'city',
    'Address' => 'address',
    'Mobile Phone' => 'mobile_phone',
    'Message' => 'message',
    'Language' => 'language'
);


function avior_order_meta_boxes($object)
{
    wp_nonce_field(basename(__FILE__), "avior_order_nonce");

    global $data_avior_order;

    ?>
    <div class="avior-order-data">
        <table>

            <?php foreach ($data_avior_order as $k=>$v): ?>
                <tr>
                    <td><?= $k ?>:</td>
                    <td>
                        <input name="<?= $v ?>" type="text" value="<?= get_post_meta($object->ID, $v, true) ?>">
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <td>Status:</td>
                <td>
                    <?php $avior_order_status = get_post_meta($object->ID, "avior_order_status", true); ?>
                    <select name="avior_order_status" >
                        <option <?php if($avior_order_status == 'processing'): echo 'selected'; endif; ?> value="processing">Processing</option>
                        <option <?php if($avior_order_status == 'finished'): echo 'selected'; endif; ?> value="finished">Finished</option>
                        <option <?php if($avior_order_status == 'cancelled'): echo 'selected'; endif; ?> value="cancelled">Cancelled</option>
                    </select>
                </td>
            </tr>

        </table>

    </div>
    <?php
}

function add_avior_order_meta_boxes()
{
    add_meta_box("avior_order_meta", "Order data", "avior_order_meta_boxes", "avior_order", "advanced", "high", null);
}
add_action("add_meta_boxes", "add_avior_order_meta_boxes");

function save_avior_order($postID, $post, $update)
{
    if (!isset($_POST["avior_order_nonce"]) || !wp_verify_nonce($_POST["avior_order_nonce"], basename(__FILE__)))
        return $postID;

    if (!current_user_can("edit_post", $postID))
        return $postID;

    $slug = "avior_order";
    if ($slug != $post->post_type)
        return $postID;

    global $data_avior_order;

    foreach ($data_avior_order as $v):
        if (isset($_POST[$v])) {
            update_post_meta($postID, $v, $_POST[$v]);
        }
    endforeach;

    if (isset($_POST["avior_order_status"])) {
        update_post_meta($postID, "avior_order_status", $_POST["avior_order_status"]);
    }
}
add_action("save_post", "save_avior_order", 10, 3);

add_action('admin_menu', function () {
    global $menu;
    $journeyPosts = get_posts(
        array(
            'post_type' => 'avior_order',
            'numberposts' => -1,
            'post_status' => 'any',
            'fields' => 'ids',
            'meta_query' => array(
                array(
                    'key' => 'avior_order_status',
                    'value' => 'processing',
                    'compare' => '='
                )
            )
        )
    );
    $count = count($journeyPosts);
    $menu_item = wp_list_filter(
        $menu,
        array(2 => 'edit.php?post_type=avior_order')
    );
    if (!empty($menu_item)) {
        $menu_item_position = key($menu_item);
        if ($count) {
            $menu[$menu_item_position][0] .= ' <span class="awaiting-mod">' . $count . '</span>';
        }
    }
});

function zoe_order_meta_boxes($object)
{
    wp_nonce_field(basename(__FILE__), "avior_order_nonce");

    global $data_zoe_order;

    ?>
    <div class="avior-order-data">
        <table>

            <?php foreach ($data_zoe_order as $k=>$v): ?>
                <tr>
                    <td><?= $k ?>:</td>
                    <td>
                        <input name="<?= $v ?>" type="text" value="<?= get_post_meta($object->ID, $v, true) ?>">
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <td>Status:</td>
                <td>
                    <?php $avior_order_status = get_post_meta($object->ID, "avior_order_status", true); ?>
                    <select name="avior_order_status" >
                        <option <?php if($avior_order_status == 'processing'): echo 'selected'; endif; ?> value="processing">Processing</option>
                        <option <?php if($avior_order_status == 'finished'): echo 'selected'; endif; ?> value="finished">Finished</option>
                        <option <?php if($avior_order_status == 'cancelled'): echo 'selected'; endif; ?> value="cancelled">Cancelled</option>
                    </select>
                </td>
            </tr>

        </table>

    </div>
    <?php
}

function add_zoe_order_boxes()
{
    add_meta_box("zoe_order_meta", "Order data", "zoe_order_meta_boxes", "zoe_order", "advanced", "high", null);
}
add_action("add_meta_boxes", "add_zoe_order_boxes");

function save_zoe_order($postID, $post, $update)
{
    if (!isset($_POST["avior_order_nonce"]) || !wp_verify_nonce($_POST["avior_order_nonce"], basename(__FILE__)))
        return $postID;

    if (!current_user_can("edit_post", $postID))
        return $postID;

    $slug = "zoe_order";
    if ($slug != $post->post_type)
        return $postID;

    global $data_zoe_order;

    foreach ($data_zoe_order as $v):
        if (isset($_POST[$v])) {
            update_post_meta($postID, $v, $_POST[$v]);
        }
    endforeach;

    if (isset($_POST["avior_order_status"])) {
        update_post_meta($postID, "avior_order_status", $_POST["avior_order_status"]);
    }
}
add_action("save_post", "save_zoe_order", 10, 3);

add_action('admin_menu', function () {
    global $menu;
    $posts = get_posts(
        array(
            'post_type' => 'zoe_order',
            'numberposts' => -1,
            'post_status' => 'any',
            'fields' => 'ids',
            'meta_query' => array(
                array(
                    'key' => 'avior_order_status',
                    'value' => 'processing',
                    'compare' => '='
                )
            )
        )
    );
    $count = count($posts);
    $menu_item = wp_list_filter(
        $menu,
        array(2 => 'edit.php?post_type=zoe_order')
    );
    if (!empty($menu_item)) {
        $menu_item_position = key($menu_item);
        if ($count) {
            $menu[$menu_item_position][0] .= ' <span class="awaiting-mod">' . $count . '</span>';
        }
    }
});

function add_avior_order_admin_column($columns)
{
    return array_merge(
        array_slice($columns, 0, 2, true),
        [
            'status' => 'Status',
        ],
        array_slice($columns, 2, null, true)
    );
}

function render_avior_order_admin_column($column, $journeyID)
{
    if ('status' === $column) {
        $avior_order_status = get_post_meta($journeyID, 'avior_order_status', true);
        $statuses = array(
            'processing' => 'Processing',
            'finished' => 'Finished',
            'canceled' => 'Canceled'
        );
        if (array_key_exists($avior_order_status, $statuses)) {
            $status = $statuses[$avior_order_status];
        } else {
            $status = '&mdash;';
        }
        echo wp_kses_data($status);
    }
}

if (is_admin()) {
    add_filter('manage_avior_order_posts_columns', 'add_avior_order_admin_column');
    add_action('manage_avior_order_posts_custom_column', 'render_avior_order_admin_column', 10, 2);
    add_filter('manage_zoe_order_posts_columns', 'add_avior_order_admin_column');
    add_action('manage_zoe_order_posts_custom_column', 'render_avior_order_admin_column', 10, 2);
}


/* avior orders register */
add_action( 'init', 'register_avior_orders' );
function register_avior_orders(){
    register_post_type( 'avior_order', [
        'label'  => null,
        'labels' => [
            'name'               => 'Avior orders',
            'singular_name'      => 'Avior order',
            'add_new'            => 'Add',
            'add_new_item'       => 'Add',
            'edit_item'          => 'Edit Avior order',
            'new_item'           => 'New Avior order',
            'view_item'          => '',
            'search_items'       => 'Search Avior order',
            'not_found'          => 'Not found',
            'not_found_in_trash' => 'Not found in trash',
            'parent_item_colon'  => '',
            'menu_name'          => 'Avior orders',
        ],
        'public' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'exclude_from_search' => true,
        'show_in_nav_menus' => false,
        'has_archive' => false,
        'rewrite' => false,
        'show_in_menu'        => null,
        'show_in_rest'        => true,
        'rest_base'           => null,
        'menu_position'       => null,
        'menu_icon'           => 'dashicons-star-filled',
        'hierarchical'        => false,
        'supports'            => ['title'],
        'taxonomies'          => [],
        'query_var'           => true,
    ]);

    register_post_type( 'zoe_order', [
        'label'  => null,
        'labels' => [
            'name'               => 'Zoe orders',
            'singular_name'      => 'Zoe order',
            'add_new'            => 'Add',
            'add_new_item'       => 'Add',
            'edit_item'          => 'Edit Zoe order',
            'new_item'           => 'New Zoe order',
            'view_item'          => '',
            'search_items'       => 'Search Zoe order',
            'not_found'          => 'Not found',
            'not_found_in_trash' => 'Not found in trash',
            'parent_item_colon'  => '',
            'menu_name'          => 'Zoe orders',
        ],

        'public' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'exclude_from_search' => true,
        'show_in_nav_menus' => false,
        'has_archive' => false,
        'rewrite' => false,
        'show_in_menu'        => null,
        'show_in_rest'        => true,
        'rest_base'           => null,
        'menu_position'       => null,
        'menu_icon'           => 'dashicons-star-empty',
        'hierarchical'        => false,
        'supports'            => ['title'],
        'taxonomies'          => [],
        'query_var'           => true,
    ]);
}

add_action('admin_menu', 'add_avior_order_mailer_settings');
function add_avior_order_mailer_settings(){

    add_submenu_page(
        'edit.php?post_type=avior_order',
        'Mailer settings',
        'Mailer settings',
        'manage_options',
        'avior_order_mailer_settings',
        'avior_order_mailer_settings'
    );

}

function avior_order_mailer_settings(){ ?>

    <?php if (isset($_POST['_wpnonce'])) {

        if (wp_verify_nonce($_POST['_wpnonce'], 'avior_order_mailer')):

            if(isset($_POST['avior_order_client_id']) && $_POST['avior_order_client_id']){
                $value = $_POST['avior_order_client_id'];
                $value = trim($value);
                update_option('avior_order_client_id', $value);
            }

            if(isset($_POST['avior_order_client_secret']) && $_POST['avior_order_client_secret']){
                $value = $_POST['avior_order_client_secret'];
                $value = trim($value);
                update_option('avior_order_client_secret', $value);
            }

            if(isset($_POST['avior_order_admin_email']) && $_POST['avior_order_admin_email']){
                $value = $_POST['avior_order_admin_email'];
                $value = trim($value);
                update_option('avior_order_admin_email', $value);
            }

            if(isset($_POST['mail_to']) && $_POST['mail_to']){
                $value = $_POST['mail_to'];
                $value = trim($value);
                update_option('mail_to', $value);
            }

        endif;

    } ?>

    <div class="wrap">

        <?php

        $access_token = get_option('avior_order_access_token');
        $refresh_token = get_option('avior_order_refresh_token');
        $created = get_option('avior_order_created');
        $expires_in = get_option('avior_order_expires_in');
        $token_type = get_option('avior_order_token_type');

        $created = intval($created);
        $expires_in = intval($expires_in);

        $expired = false;
        if(time() > ($created + $expires_in)){
            $expired = true;
        }

        $creds = array(
            'access_token' => $access_token,
            'refresh_token' => $refresh_token,
            'created' => $created,
            'expires_in' => $expires_in,
            'token_type' => $token_type,
        );

        ?>

        <h1>Avior orders mailer</h1>

        <?php

        $refresh_token = get_option('avior_order_refresh_token');
        if(!$refresh_token){ ?>
            <div class="notice notice-error">
                <p>Refresh token is not found</p>
            </div>
        <?php }

        $clientID = get_option('avior_order_client_id');
        if(!$clientID){ ?>
            <div class="notice notice-error">
                <p>Client ID is not found</p>
            </div>
        <?php }

        $clientSecret = get_option('avior_order_client_secret');
        if(!$clientSecret){ ?>
            <div class="notice notice-error">
                <p>Client Secret is not found</p>
            </div>
        <?php } ?>


        <div class="mailer-section" style="margin-top: 15px;">
            <form method="POST" action="/wp-admin/edit.php?post_type=avior_order&page=avior_order_mailer_settings">
                <?php wp_nonce_field('avior_order_mailer'); ?>

                <table>
                    <tr>
                        <td><span style="font-weight: 500">Admin email (to)</span></td>
                        <td><input style="width: 300px;" value="<?= get_option('mail_to', ''); ?>" id="mail_to" name="mail_to" type="text"></td>
                    </tr>
                    <tr>
                        <td><span style="font-weight: 500">Admin email (from)</span></td>
                        <td><input style="width: 300px;" value="<?= get_option('avior_order_admin_email', 'anfrage@avior-swiss.com'); ?>" id="avior_order_admin_email" name="avior_order_admin_email" type="text"></td>
                    </tr>
                    <tr>
                        <td><label for="avior_order_client_id"><span style="font-weight: 500">Client ID</span></label></td>
                        <td><input style="width: 300px;" value="<?= get_option('avior_order_client_id', ''); ?>" id="avior_order_client_id" name="avior_order_client_id" type="text"></td>
                    </tr>
                    <tr>
                        <td><label for="avior_order_client_secret"><span style="font-weight: 500">Client Secret</span></label></td>
                        <td><input style="width: 300px;" value="<?= get_option('avior_order_client_secret', ''); ?>" id="avior_order_client_secret" name="avior_order_client_secret" type="password"></td>
                    </tr>
                </table>

                <?php submit_button(); ?>
            </form>
        </div>

        <div class="mailer-section">
            <?php if($clientID && $clientSecret){
                if($expired || !$access_token || !$refresh_token){
                    $redirectUri = get_template_directory_uri().'/includes/set_credentials.php';
                    ?>
                    <a class="avior-order-button avior-order-add-connection" href="<?= $redirectUri ?>">Set Tokens</a
                        <?php
                }
            } ?>
        </div>

    </div>
<?php }


function avior_orders_remove_wp_seo_meta_box() {
    remove_meta_box('wpseo_meta', 'avior_order', 'normal');
    remove_meta_box('wpseo_meta', 'zoe_order', 'normal');
}
add_action('add_meta_boxes', 'avior_orders_remove_wp_seo_meta_box', 100);
