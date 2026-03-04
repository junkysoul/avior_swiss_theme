<?php
/**
 * The template for displaying the footer
 *
 */

?>

<footer id="footer" class="site-footer">
    <div class="checkout-footer-container container">
        <div class="checkout-footer-menu">
            <div class="footer-menu-self">
                <nav>
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'footer_checkout',
                    ));
                    ?>
                </nav>
            </div>
        </div>

        <div class="checkout-footer-logo">
            <div class="checkout-footer-logo-self">
                <img src="<?= get_template_directory_uri() ?>/icons/checkout-logo.svg" alt="">
            </div>
        </div>
    </div>
</footer>

</div>

<?php wp_footer(); ?>

</body>
</html>

