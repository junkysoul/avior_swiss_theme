<?php if (is_user_logged_in()): ?>
    <div class="auth active">
        <a href="<?=avior_get_login_page()?>">
            <img src="<?=get_template_directory_uri()?>/assets/img/auth-active.svg" alt="login">
        </a>
        <div class="auth-menu">
            <div class="clear">
                <div class="right"><span class="header-cart-container-close"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12"><g><g><path d="M11.667.53l-.53-.53-5.304 5.303L.53 0 0 .53l5.303 5.304L0 11.136l.53.53 5.303-5.303 5.304 5.303.53-.53-5.303-5.304z"></path></g></g></svg></span></div>
            </div>
            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu-3',
                'menu_id'        => 'Auth user menu',
            ) );
            ?>
        </div>
    </div>
<?php else: ?>
    <div class="auth">
        <a class="open_auth_popup" href="<?=avior_get_login_page()?>">
            <img src="<?=get_template_directory_uri()?>/assets/img/auth-disable.svg" alt="login">
        </a>
    </div>
<?php endif; ?>