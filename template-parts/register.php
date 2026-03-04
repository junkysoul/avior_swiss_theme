<?php


$languageSlug = pll_current_language();

$redirect = '';
if(isset($_COOKIE['avior_redirect']) && $_COOKIE['avior_redirect']){
    $redirect = $_COOKIE['avior_redirect'];
}

$restore_pass = $args['restore_pass'];

?>
<style>
    body {
        min-height: 101vh;
    }
</style>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <div class="reg-main-outer">

            <div class="container reg-container-f">

                <?php
                echo '<div class="woocommerce-notices-wrapper">';
                wc_print_notices();
                echo '</div>';
                ?>

                <div class="register-outer">


                    <div class="login-head toggled-register-el toggled-register-el-top-active <?php if($restore_pass): echo 'hidden'; endif; ?>">
                        <h3><?php echo get_option('login_register_login_register_welcome_back_' . $languageSlug); ?></h3>
                    </div>
                    <div class="reset-head toggled-register-el toggled-register-el-top-inactive <?php if(!$restore_pass): echo 'hidden'; endif; ?>">
                        <h3><?php echo get_option('login_register_login_register_reset_my_password_' . $languageSlug); ?></h3>
                        <p><?php echo get_option('login_register_login_register_reset_password_text_' . $languageSlug); ?></p>
                    </div>

                    <div class="change-reg-b">
                        <p class="not-selected open-login open-reg-button"><?php echo get_option('login_register_login_register_register_' . $languageSlug); ?></p>
                    </div>


                    <div class="register-inner active">

                        <div class="login-register-container">

                            <form class="login-register-el login-form-el toggled-register-el toggled-register-el-top-active <?php if($restore_pass): echo 'hidden'; endif; ?>">

                                <div class="customer-fields">
                                    <div class="c-field reg-c">

                                        <input type="hidden" name="redirect" value="<?php echo $redirect; ?>">

                                        <label for="email"><?php echo get_option('user_fields_personal_data_email_address_' . $languageSlug); ?></label>

                                        <div class="r-field">

                                            <div class="reg-c-l">
                                                <img src="<?= get_template_directory_uri() ?>/icons/mail.svg" alt="">
                                            </div>

                                            <input type="text" autocomplete="on" placeholder="<?php echo get_option('user_fields_personal_data_email_address_' . $languageSlug); ?>" required name="email" value="">
                                        </div>

                                    </div>

                                    <div class="c-field reg-c">

                                        <label for="password"><?php echo get_option('user_fields_personal_data_password_' . $languageSlug); ?></label>

                                        <div class="r-field">

                                            <div class="reg-c-l">
                                                <img src="<?= get_template_directory_uri() ?>/icons/lock.svg" alt="">
                                            </div>

                                            <div class="change-input-type not-selected">
                                                <img class="show" src="<?= get_template_directory_uri() ?>/icons/eye.svg" alt="">
                                                <img class="dont-show" src="<?= get_template_directory_uri() ?>/icons/blind-eye.svg" alt="">
                                            </div>

                                            <input autocomplete="on" type="password" placeholder="<?php echo get_option('user_fields_personal_data_password_' . $languageSlug); ?>" required name="password" value="">
                                        </div>

                                    </div>
                                </div>

                                <div class="reg-el-b">
                                    <p class="not-selected login-button"><?php echo get_option('login_register_login_register_register_' . $languageSlug); ?></p>
                                </div>
                            </form>


                            <form class="login-register-el reset-password-form-el toggled-register-el toggled-register-el-top-inactive <?php if(!$restore_pass): echo 'hidden'; endif; ?>">

                                <div class="customer-fields">
                                    <div class="c-field reg-c">

                                        <label for="email"><?php echo get_option('user_fields_personal_data_email_address_' . $languageSlug); ?></label>

                                        <div class="r-field">

                                            <div class="reg-c-l">
                                                <img src="<?= get_template_directory_uri() ?>/icons/mail.svg" alt="">
                                            </div>

                                            <input type="text" autocomplete="email" placeholder="<?php echo get_option('user_fields_personal_data_email_address_' . $languageSlug); ?>" required name="email" value="">
                                        </div>

                                    </div>

                                    <div class="reg-el-b">
                                        <p class="not-selected restore-button"><?php echo get_option('general_general_terms_send_' . $languageSlug); ?></p>
                                    </div>
                                </div>
                            </form>


                            <div class="forgot-el">
                                <p class="not-selected open-forgot toggled-register-el toggled-register-el-top-active"><?php echo get_option('login_register_login_register_forgot_password_' . $languageSlug); ?></p>
                                <p class="not-selected close-forgot toggled-register-el toggled-register-el-top-inactive hidden"><?php echo get_option('login_register_login_register_reset_session_' . $languageSlug); ?></p>
                            </div>

                        </div>
                    </div>

                </div>

            </div>


            <div class="reg-sep"></div>


            <div class="container">

                <div class="register-outer">

                    <div class="register-head">
                        <h3><?php echo get_option('login_register_login_register_i_m_new_here_' . $languageSlug); ?></h3>
                    </div>

                    <div class="change-reg-b active">
                        <p class="not-selected open-register open-reg-button"><?php echo get_option('login_register_login_register_registration_' . $languageSlug); ?></p>
                    </div>

                    <div class="register-inner">

                        <div class="login-register-container">

                            <form class="login-register-el register-form-el">
                                <div class="customer-fields">

                                    <input type="hidden" name="redirect" value="<?php echo $redirect; ?>">

                                    <div class="c-field">
                                        <label for="name"><?php echo get_option('user_fields_personal_data_first_name_' . $languageSlug); ?>*</label>
                                        <input type="text" autocomplete="on" placeholder="<?php echo get_option('user_fields_personal_data_first_name_' . $languageSlug); ?>" required name="name" value="">
                                    </div>

                                    <div class="c-field">
                                        <label for="last_name"><?php echo get_option('user_fields_personal_data_last_name_' . $languageSlug); ?>*</label>
                                        <input type="text" placeholder="<?php echo get_option('user_fields_personal_data_last_name_' . $languageSlug); ?>" required name="last_name" value="">
                                    </div>

                                    <div class="c-field">
                                        <label for="email"><?php echo get_option('user_fields_personal_data_email_address_' . $languageSlug); ?>*</label>
                                        <input type="text" placeholder="<?php echo get_option('user_fields_personal_data_email_address_' . $languageSlug); ?>" required name="email" value="">
                                    </div>

                                    <div class="c-field">
                                        <label for="password"><?php echo get_option('user_fields_personal_data_password_' . $languageSlug); ?>*</label>
                                        <input autocomplete="on" type="password" placeholder="<?php echo get_option('user_fields_personal_data_password_' . $languageSlug); ?>" required name="password" value="">
                                    </div>

                                </div>

                                <div class="reg-info">
                                    <img src="<?= get_template_directory_uri() ?>/icons/info-small.svg" alt=""><span><?php echo get_option('notices_register_password_count_of_characters_' . $languageSlug); ?></span>
                                </div>
                                <div class="reg-sep-b"></div>
                                <div class="reg-agree">
                                    <input name="reg_agree" id="reg_agree" type="checkbox" value="0">
                                    <label for="reg_agree"><?php echo get_option('notices_register_register_mail_subscription_' . $languageSlug); ?></label>
                                </div>

                                <div class="reg-el-b">
                                    <p class="not-selected register-button"><?php echo get_option('login_register_login_register_registration_' . $languageSlug); ?></p>
                                </div>
                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>



    </main>
</div>
