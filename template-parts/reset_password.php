<?php
/**
 * Edit account form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-edit-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

$languageSlug = pll_current_language();

$resetKey = $args['resetKey'];
$resetLogin = $args['resetLogin'];

?>


<div class="container my-account-container">

    <div class="res-c">

        <?php
        echo '<div class="woocommerce-notices-wrapper avior-wrapper">';
        wc_print_notices();
        echo '</div>';
        ?>

        <div class="account-head">
            <h1><?php echo get_option('login_register_login_register_reset_password_form_' . $languageSlug); ?></h1>
        </div>

        <div class="reset-password-form">
            <form id="reset-password-form" action="" data-account-redirect="<?=get_permalink(get_option('woocommerce_myaccount_page_id'))?>">

                <div class="register-inner active">

                    <div class="reset-password-container">

                        <form class="login-register-el login-form-el toggled-register-el toggled-register-el-top-active">

                            <div class="customer-fields">

                                <input type="hidden" name="reset_key" value="<?=$resetKey?>">
                                <input type="hidden" name="reset_login" value="<?=$resetLogin?>">

                                <div class="c-field">
                                    <label for="email"><?php echo get_option('login_register_login_register_new_password_' . $languageSlug); ?></label>
                                    <div class="r-field">
                                        <input type="password" autocomplete="on" placeholder="<?php echo get_option('login_register_login_register_new_password_' . $languageSlug); ?>" required="" name="new_pass" value="">
                                    </div>
                                </div>

                                <div class="c-field">
                                    <label for="password"><?php echo get_option('login_register_login_register_repeat_new_password_' . $languageSlug); ?></label>
                                    <div class="r-field">
                                        <input autocomplete="on" type="password" placeholder="<?php echo get_option('login_register_login_register_repeat_new_password_' . $languageSlug); ?>" required="" name="repeat_pass" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="reg-info">
                                <img src="<?= get_template_directory_uri() ?>/icons/info-small.svg" alt=""><span><?php echo get_option('notices_register_password_count_of_characters_' . $languageSlug); ?></span>
                            </div>

                            <div class="reg-el-b">
                                <p class="not-selected submit-button"><?php echo get_option('general_general_terms_submit_' . $languageSlug); ?></p>
                            </div>
                        </form>

                    </div>
                </div>

            </form>
        </div>
    </div>




</div>

