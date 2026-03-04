<?php
/**
 * Lost password reset form.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-reset-password.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.5
 */

defined( 'ABSPATH' ) || exit;

$resetKey = $args['key'];
$resetLogin = $args['login'];

$key_check = check_password_reset_key($args['key'], $args['login']);
if( is_wp_error($key_check) ){
    $errors = $key_check->errors;
    get_template_part('template-parts/register', null, array( 'restore_pass' => false ));
}
else {
    get_template_part('template-parts/reset_password', null, array( 'resetKey' => $resetKey, 'resetLogin' => $resetLogin ));
}
?>



