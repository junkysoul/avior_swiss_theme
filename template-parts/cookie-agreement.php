<?php

$languageSlug = pll_current_language();

if(!isset($_COOKIE['necessary_cookie']) || $_COOKIE['necessary_cookie'] == '0'){ ?>
    <div class="cookie-agreement-extended">
        <div class="cookie-agreement-extended-inner">
            <div class="inner-header">
                <div class="logo inner-header-el">
                    <img src="<?= get_template_directory_uri() ?>/icons/site-logo.svg" alt="">
                </div>
                <div class="close not-selected inner-header-el">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="512" height="512" x="0" y="0" viewBox="0 0 426.667 426.667" style="enable-background:new 0 0 512 512" xml:space="preserve">
                    <polygon points="426.667,59.733 366.933,0 213.333,153.6 59.733,0 0,59.733 153.6,213.333 0,366.933 59.733,426.667 213.333,273.067 366.933,426.667 426.667,366.933 273.067,213.333" fill="#303133"></polygon>
                </svg>
                </div>
            </div>
            <div class="inner-content-outer">
                <div class="inner-content">
                    <div class="inner-content-section">
                        <h4><?=get_option('cookies_cookies_text_cookie_preferences_'.$languageSlug)?></h4>
                        <p><?=get_option('cookies_cookies_text_cookie_preferences_text_'.$languageSlug)?></p>
                        <p class="min-margin">
                            <?php
                            $string = get_option('cookies_cookies_text_cookie_policy_anchor_'.$languageSlug);
                            $string = str_replace('&quot;', '"', $string);
                            $string = str_replace('""', '"', $string);
                            echo $string;
                            ?>
                        </p>
                        <button class="top-margin all cookie-settings-button" type="button">
                            <?=get_option('cookies_cookies_buttons_allow_all_'.$languageSlug)?>
                            <span class="process-spinner hidden">
                                <span class="spinner-icon"></span>
                            </span>
                        </button>
                    </div>
                    <div class="inner-content-section">
                        <div class="inner-content-heading">
                            <h4><?=get_option('cookies_cookies_text_necessary_cookies_'.$languageSlug)?></h4>
                            <span><?=get_option('cookies_cookies_text_always_on_'.$languageSlug)?></span>
                        </div>

                        <p><?=get_option('cookies_cookies_text_necessary_cookies_text_'.$languageSlug)?></p>
                    </div>
                    <div class="inner-content-section">
                        <div class="inner-content-heading">
                            <h4><?=get_option('cookies_cookies_text_customer_preferences_cookies_'.$languageSlug)?></h4>
                            <span><?=get_option('cookies_cookies_text_always_on_'.$languageSlug)?></span>
                        </div>

                        <p><?=get_option('cookies_cookies_text_customer_preferences_cookies_text_'.$languageSlug)?></p>
                    </div>
                    <div class="inner-content-section">

                        <div class="inner-content-heading">
                            <h4><?=get_option('cookies_cookies_text_targeting_or_advertising_cookies_'.$languageSlug)?></h4>
                            <span class="checkbox-cookie">
                                <input class="targeting-cookie" type="checkbox">
                                <span class="mark off"><?=get_option('cookies_cookies_text_off_'.$languageSlug)?></span>
                                <span class="mark on"><?=get_option('cookies_cookies_text_on_'.$languageSlug)?></span>
                                <span class="custom-checkbox"></span>
                        </span>
                        </div>

                        <p><?=get_option('cookies_cookies_text_targeting_or_advertising_cookies_text_'.$languageSlug)?></p>
                    </div>
                </div>
            </div>

            <div class="inner-footer">
                <button class="selected cookie-settings-button" type="button">
                    <?=get_option('cookies_cookies_buttons_allow_selected_only_'.$languageSlug)?>
                    <span class="process-spinner hidden">
                        <span class="spinner-icon"></span>
                    </span>
                </button>
            </div>
        </div>
    </div>
    <div class="cookie-agreement">
        <div class="cookie-agreement-container">
            <div class="cookie-agreement-inner">
                <h3><?=get_option('cookies_cookies_text_we_use_cookies_'.$languageSlug)?></h3>
                <p>
                    <?php
                    $string = get_option('cookies_cookies_text_we_use_cookies_text_'.$languageSlug);
                    $string = str_replace('&quot;', '"', $string);
                    $string = str_replace('""', '"', $string);
                    echo $string;
                    ?>
                </p>
                <div class="cookie-agreement-buttons">
                    <button class="info" type="button"><?=get_option('cookies_cookies_buttons_let_me_choose_'.$languageSlug)?></button>
                    <button class="all cookie-settings-button" type="button">
                        <?=get_option('cookies_cookies_buttons_that_s_ok_'.$languageSlug)?>
                        <span class="process-spinner hidden">
                            <span class="spinner-icon"></span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php }

?>


