<?php $languageSlug = pll_current_language(); ?>
<div class="popup-container popup-container-remove" data-action="" data-action-id="">
    <div class="popup-overlay"></div>
    <div class="popup-content">

        <div class="popup-content-s">

            <div class="popup-processing hidden">
                <span class="process-spinner">
                    <span class="spinner-icon"></span>
                </span>
            </div>

            <img src="<?= get_template_directory_uri() ?>/icons/trash-bin-red.svg" alt="" class="popup-img">
            <p class="popup-text"></p>
            <div class="popup-buttons">
                <button class="p-cancel not-selected"><?php echo get_option('general_general_terms_cancel_' . $languageSlug); ?></button>
                <button class="p-confirm not-selected"><?php echo get_option('general_general_terms_remove_' . $languageSlug); ?></button>
            </div>
        </div>

    </div>
</div>

<div class="popup-container popup-container-ticket">
    <div class="popup-overlay"></div>
    <div class="popup-content">

        <div class="popup-content-s">
            <div class="popup-processing hidden">
                <span class="process-spinner">
                    <span class="spinner-icon"></span>
                </span>
            </div>
            <div class="ticket-s">
                <form>

                    <div class="customer-fields">
                        <div class="c-field">
                            <label for=""><?php echo get_option('general_general_terms_subject_' . $languageSlug); ?>*</label>
                            <input required name="subject" type="text" placeholder="<?php echo get_option('general_general_terms_subject_' . $languageSlug); ?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?php echo get_option('user_fields_personal_data_phone_' . $languageSlug); ?></label>
                            <input name="phone" type="tel" placeholder="<?php echo get_option('user_fields_personal_data_phone_' . $languageSlug); ?>">
                        </div>
                        <div class="c-field">
                            <label for=""><?php echo get_option('general_general_terms_message_' . $languageSlug); ?>*</label>
                            <textarea required name="message" placeholder="<?php echo get_option('general_general_terms_message_' . $languageSlug); ?>"></textarea>
                        </div>
                    </div>
                    <input name="action" type="hidden" value="avior_support_ticket">
                    <input name="order_id" type="hidden">

                    <div class="popup-buttons">
                        <button type="button" class="p-cancel not-selected"><?php echo get_option('general_general_terms_cancel_' . $languageSlug); ?></button>
                        <button type="submit" class="p-confirm not-selected"><?php echo get_option('general_general_terms_send_' . $languageSlug); ?></button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<div class="popup-container popup-container-youtube">
    <div class="popup-overlay"></div>
    <div class="popup-youtube-content">
        <div class="close-youtube-popup not-selected">
            <img src="<?= get_template_directory_uri() ?>/icons/close-white.svg" alt="">
        </div>
        <iframe src="" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>
    </div>
</div>

<div class="popup-container popup-container-out-of-stock">
    <div class="popup-overlay"></div>

    <div class="popup-content">

        <div class="popup-close not-selected">
            <img src="<?= get_template_directory_uri() ?>/icons/light-close.svg" alt="">
        </div>

        <div class="popup-content-s">

            <div class="pr-del-item">

                <div class="popup-close not-selected">
                    <img src="<?= get_template_directory_uri() ?>/icons/light-close.svg" alt="">
                </div>

                <div class="el-cont">
                    <div class="el-l el">
                        <img src="<?= get_template_directory_uri() ?>/icons/out_of_stock.svg" alt="">
                    </div>
                    <div class="el-l el-two-els">
                        <p class="delivery-text"><?= get_option('general_general_terms_product_out_of_stock_'.$languageSlug); ?></p>
                        <p><?= get_option('general_general_terms_we_expect_delivery_soon_'.$languageSlug); ?></p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<?php

$regions = array(
    'ch' => array(
        'name' => 'Switzerland',
        'languages' => array(
            'de' => 'Deutsch',
            'en' => 'English',
            'it' => 'Italiano',
            'fr' => 'Français'
        )
    ),

    /*'de' => array(
        'name' => 'Germany',
        'languages' => array(
            'de' => 'Deutsch',
            'en' => 'English',
        )
    ),

    'at' => array(
        'name' => 'Austria',
        'languages' => array(
            'de' => 'Deutsch',
            'en' => 'English',
        )
    ),

    'fr' => array(
        'name' => 'France',
        'languages' => array(
            'fr' => 'Français'
        )
    ),

    'it' => array(
        'name' => 'Italy',
        'languages' => array(
            'it' => 'Italiano'
        )
    ),

    'ua' => array(
        'name' => 'Ukraine',
        'languages' => array(
            'ua' => 'Українська',
            'en' => 'English',
        )
    ),*/
);

$regionsData = array();
foreach ($regions as $key=>$region){
    $regionData[$key] = $region['name'];
}

$currentRegion = getRegion();

$currentRegionName = '';
if(array_key_exists($currentRegion, $regions)){
    $currentRegionName = $regions[$currentRegion]['name'];
}

?>

<div class="popup-container popup-switch-language" data-current-region="<?= $currentRegion; ?>" data-current-language="<?= $languageSlug; ?>">
    <div class="popup-overlay"></div>
    <div class="popup-content">

        <div class="popup-close not-selected">
            <img src="/wp-content/themes/avior_swiss/icons/light-close.svg" alt="">
        </div>

        <div class="popup-content-s">

            <div class="popup-processing hidden">
                <span class="process-spinner">
                    <span class="spinner-icon"></span>
                </span>
            </div>

            <div class="languages-select">
                <span class="languages-select-title"><?= get_option('general_general_terms_switch_language_' . $languageSlug); ?></span>

                <?php $selectID = 1; ?>

                <div class="languages-select-items">

                    <span class="select-title"><?= get_option('general_general_terms_region_' . $languageSlug); ?></span>

                    <div class="region r-l-select-outer">

                        <div class="not-selected region-value languages-select-value" data-id="<?= $selectID; ?>" data-value="<?= $currentRegion; ?>">
                            <span class="r-l-select-name"><?= $currentRegionName; ?></span>
                            <img src="/wp-content/themes/avior_swiss/icons/menu-arrow.svg" alt="">
                        </div>
                        <div class="region-select r-l-select-outer-inner">
                            <?php $count = 1; foreach ($regionData as $slug => $name): ?>
                                <?php
                                if ($currentRegion == $slug):
                                    $activeClass = 'selected';
                                    if ($count == 1):
                                        $activeClass .= ' first-active';
                                    elseif ($count == count($regionData)):
                                        $activeClass .= ' last-active';
                                    endif;
                                else:
                                    $activeClass = '';
                                endif;
                                ?>
                                <div class="not-selected region-select-item r-l-select-item <?php if ($activeClass): echo $activeClass; endif; ?>" data-id="<?= $count; ?>" data-name="<?= $name ?>" data-value="<?= $slug ?>">
                                    <?= $name ?>
                                </div>
                                <?php $count++; endforeach; ?>
                        </div>

                    </div>



                    <?php if(count($regions)): ?>
                        <span class="select-title"><?= get_option('general_general_terms_language_' . $languageSlug); ?></span>
                    <?php endif; ?>

                    <?php $selectID++; foreach ($regions as $key => $value): ?>

                        <?php $languages = $value['languages']; ?>

                        <div class="language r-l-select-outer <?php if($currentRegion == $key): echo 'active'; endif; ?>" data-region="<?= $key ?>">



                            <?php
                            if ($key == $currentRegion):
                                $langSlug = $languageSlug;
                                $langName = $languages[$languageSlug];
                            else:
                                $langSlug = array_key_first($languages);
                                $langName = $languages[$langSlug];
                            endif;
                            ?>

                            <div class="<?php if (count($languages) <= 1): echo 'inactive'; endif; ?> not-selected language-value languages-select-value" data-id="<?= $selectID; ?>" data-value="<?= $langSlug; ?>">
                                <span class="r-l-select-name"><?= $langName; ?></span>
                                <?php if(count($languages) > 1): ?>
                                    <img src="/wp-content/themes/avior_swiss/icons/menu-arrow.svg" alt="">
                                <?php endif; ?>
                            </div>

                            <?php if (count($languages) > 1): ?>

                                <?php
                                $regionMatching = false;
                                if ($key == $currentRegion):
                                    $regionMatching = true;
                                endif;
                                ?>

                                <div class="language-select r-l-select-outer-inner">
                                    <?php $count = 1; foreach ($languages as $slug => $language): ?>

                                        <?php
                                        if ($languageSlug == $slug):
                                            $activeClass = 'selected';
                                            if ($count == 1):
                                                $activeClass .= ' first-active';
                                            elseif ($count == count($languages)):
                                                $activeClass .= ' last-active';
                                            endif;
                                        else:
                                            $activeClass = '';
                                        endif;

                                        ?>

                                        <div class="not-selected language-select-item r-l-select-item <?php if ($regionMatching): if($activeClass): echo $activeClass; endif; elseif($count == 1): echo 'selected first-active'; endif; ?>" data-id="<?= $count; ?>" data-name="<?= $language ?>" data-value="<?= $slug ?>">
                                            <?= $language ?>
                                        </div>
                                        <?php $count++; endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php $selectID++; endforeach; ?>

                </div>
            </div>


            <div class="popup-buttons">
                <button class="p-confirm not-selected"><?php echo get_option('general_general_terms_save_' . $languageSlug); ?></button>
            </div>
        </div>

    </div>
</div>


