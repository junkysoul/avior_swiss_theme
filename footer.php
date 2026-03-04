<?php
/**
 * The template for displaying the footer
 *
 */

?>


<?php if ((function_exists('is_checkout') && is_checkout()) || is_page_template('register.php') || (strpos($_SERVER['REQUEST_URI'], 'my-account') !== false && !get_current_user_id())): ?>
    <?php get_template_part('short-footer') ?>
<?php else: ?>
    <?php get_template_part('default-footer') ?>
<?php endif; ?>


<?php get_template_part('template-parts/popups') ?>
<?php get_template_part('template-parts/cookie-agreement') ?>
<!-- end cookie agreement -->

<?php wp_footer(); ?>

</body>
</html>