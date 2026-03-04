<?php
/**
 * The template for displaying the footer
 *
 */

?>

<?php
$langSlug = currentLanguageSlug();
?>

<footer id="footer" class="site-footer">
    <div class="footer-top">
        <div class="footer-top-el footer-top-top">
            <div class="container footer-top-container">
                <div class="footer-top-el-s">
                    <a href="<?= get_home_url() ?>">
                        <img src="<?= get_template_directory_uri() ?>/icons/logo-white.svg" alt="">
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-top-sections-separator container">
            <div class="footer-top-s-line"></div>
        </div>
        <div class="footer-top-el footer-top-center">
            <div class="container footer-top-container">
                <div class="footer-top-el-s">
                    <div class="f-el social">
                        <a target="_blank" href="https://www.facebook.com/aviorswiss">
                            <img src="<?= get_template_directory_uri() ?>/icons/facebook.svg" alt="">
                        </a>
                        <a target="_blank" href="https://www.instagram.com/aviorswiss/">
                            <img src="<?= get_template_directory_uri() ?>/icons/instagram.svg" alt="">
                        </a>
                        <a target="_blank" href="https://www.pinterest.ch/avior_swiss/">
                            <img src="<?= get_template_directory_uri() ?>/icons/pinterest.svg" alt="">
                        </a>
                        <a target="_blank" href="https://www.tiktok.com/@aviorswiss">
                            <img src="<?= get_template_directory_uri() ?>/icons/tiktok.svg" alt="">
                        </a>
                        <a target="_blank" href="https://www.linkedin.com/company/avior-swiss">
                            <img src="<?= get_template_directory_uri() ?>/icons/linkedin.svg" alt="">
                        </a>
                        <a target="_blank" href="https://www.youtube.com/channel/UC0KbR8rdOJb8RFvF5w9Q--A">
                            <img src="<?= get_template_directory_uri() ?>/icons/youtube.svg" alt="">
                        </a>
                    </div>
                    <div class="footer-menu">
                        <nav>
                            <?php
                            wp_nav_menu( array(
                                'theme_location' => 'footer_menu',
                            ));
                            ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-top-sections-separator container">
            <div class="footer-top-s-line"></div>
        </div>
        <div class="footer-top-el footer-top-bottom">
            <div class="container footer-top-container">
                <div class="footer-top-el-s">
                    <div class="footer-contacts">
                        <div class="footer-contacts-container">
                            <div class="footer-contacts-el footer-contacts-el-l">
                                <img src="<?= get_template_directory_uri() ?>/icons/flat.svg" alt="">
                                <div class="f-contact-el f-contact-el-m-b">
                                    <?= get_option('footer_footer_els_address_'.$langSlug); ?>
                                </div>
                                <div class="f-contact-el">
                                    <?= get_option('footer_footer_els_schedule_'.$langSlug); ?>
                                </div>
                            </div>
                        </div>
                        <div class="footer-contacts-container">
                            <div class="footer-contacts-el footer-contacts-el-c">
                                <img src="<?= get_template_directory_uri() ?>/icons/phone-receiver.svg" alt="">
                                <div class="f-contact-el">
                                    <?php $tel = get_option('footer_footer_els_phone_'.$langSlug); ?>
                                    <?php
                                    $telToPrint = $tel;
                                    $tel = str_replace(' ', '', $tel);
                                    $tel = str_replace(')', '', $tel);
                                    $tel = str_replace('(', '', $tel);
                                    $tel = str_replace('-', '', $tel);
                                    ?>
                                    <a href="tel:<?= $tel; ?>"><?= $telToPrint; ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="footer-contacts-container">
                            <div class="footer-contacts-el footer-contacts-el-r">
                                <img src="<?= get_template_directory_uri() ?>/icons/footer-mail.svg" alt="">
                                <div class="f-contact-el">
                                    <a href="mailto:<?= get_option('footer_footer_els_email_'.$langSlug); ?>"><?= get_option('footer_footer_els_email_'.$langSlug); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-el footer-bottom-top">
            <div class="footer-b-el">
                <p>Alle Preise inkl. USt., zzgl. Versand</p>
                <p>Versandarten</p>
                <img src="<?= get_template_directory_uri() ?>/icons/DHL_Logo.svg" alt="">
            </div>
        </div>
        <div class="footer-bottom-sections-separator">
            <div class="footer-bottom-line"></div>
        </div>
        <div class="footer-bottom-el footer-bottom-bottom">
            <p>Zahlungsmethoden</p>
            <div class="f-b-pays">
                <img src="<?= get_template_directory_uri() ?>/icons/visa-icon.svg" alt="">
                <img src="<?= get_template_directory_uri() ?>/icons/master-card.svg" alt="">
                <img src="<?= get_template_directory_uri() ?>/icons/paypal.svg" alt="">
            </div>
        </div>
    </div>
</footer>

</div>



