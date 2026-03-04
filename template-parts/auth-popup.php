<?php
$icon='<img src="'.get_template_directory_uri().'/assets/img/user-icon.svg" alt="user">';
?>

<div class="auth-popup-bg" style="display:none;">
    <div class="auth_popup">
        <span class="close"><img src="<?=get_template_directory_uri()?>/assets/img/close.svg" alt="close"></span>
        <div class="auth-top">
            <div class="fw-col-md-12">
                <div class="top fw-row">
                    <?= poti_login(__('ANMELDEN','avior'), $icon) ?>
                </div>
            </div>
        </div>
        <div class="fw-col-md-12">
            <div class="top fw-row">
                <div class="cart-actions">
                    <div class="cart-price clear">
                        <h4 class="bold"><?=__('NEU BEI AVIOR SWISS','avior')?></h4>
                    </div>
                    <div class="hidden-register" style="display:none;">
                        <?php echo poti_register(__('ANMELDEN','avior'), $icon) ?>
                    </div>
                    <a class="open_hidden-register" href="/mein-account/?register"><?=__('Registrieren','avior')?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .auth-popup-bg {
        position: fixed;
        left: 0;
        top: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .auth_popup h3 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #24272a;
        font-family: bicyclette,sans-serif!important;
        font-weight: 600;
        font-size: 26px;
        font-weight: 700;
        text-transform: uppercase;
        padding-left: 50px;
    }
    .auth_popup h4 {
        color: #24272a;
        font-size: 18px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .auth_popup {
        max-width: 100%;
        width: 755px;
        box-shadow: 2px 4px 4px rgba(0, 0, 0, 0.5);
        border: 1px solid #979797;
        background-color: #ffffff;
        position: relative;
        text-align: center;
        overflow: auto;
        max-height: 85vh;
    }
    .auth-top {
        max-width: 555px;
        margin: 0 auto;
        margin-top: 60px;
    }
    .auth_popup .fields {
        text-align: left;
    }
    .auth_popup input, .auth_popup label{
        padding-left: 50px;
        width: 100%;
    }
    .auth_popup .u-date-grid input,  .auth_popup .u-date-grid label{
        padding: 0;
    }
    .auth_popup .poti_forms a {
        margin: 10px auto;
        margin-bottom: 35px;
    }
    .auth_popup .cart-actions a {
        max-width: 428px;
        margin: 12px auto 30px auto;
        color: #24272a;
        font-family: bicyclette,sans-serif!important;
        font-weight: 400;
        padding: 10px;
        font-size: 24px;
        font-weight: 400;
        text-transform: uppercase;
        transition: .3s;
    }
    .auth_popup .cart-actions a:hover {
        opacity: .5;
    }
    .auth_popup .close {
        position: absolute;
        right: 20px;
        top: 20px;
        cursor: pointer;
    }
    .auth_popup .bottom {
        background-color: #e9e9e9;
        border-top: #979797;
    }
</style>