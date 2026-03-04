<?php
/**
 * The header for our theme
 *
 */
?>
<?php

if(function_exists('is_checkout') && is_checkout() && !get_current_user_id()){
    setcookie('avior_redirect', 'checkout', time()+60*60*60, '/');
    $accountUrl = get_permalink(get_option('woocommerce_myaccount_page_id'));
    wp_redirect($accountUrl);
    exit;
}

if(is_account_page() && get_current_user_id()):
    global $wp;
    $wp->query_vars['add-payment-method'] = '';
endif;

$languageSlug = pll_current_language();
$currentRegion = getRegion();
$userID = get_current_user_id();

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0,user-scalable=0"/>
    <meta name="format-detection" content="telephone=no">
	<link rel="profile" href="https://gmpg.org/xfn/11" />
    <?php if($languageSlug == 'ua'): ?>
        <link rel="stylesheet" href="<?= get_template_directory_uri() ?>/css/fonts_ua.css">
    <?php else: ?>
        <link rel="stylesheet" href="<?= get_template_directory_uri() ?>/css/fonts.css">
    <?php endif; ?>
    <style>
        .item-in-cart .product-quantity select {
            background: url('<?= get_template_directory_uri() ?>/icons/menu-arrow.svg') no-repeat calc(100% - 12px);
        }
        .woocommerce-error::after, .woocommerce-info::after, .woocommerce-message::after {
            background-image: url('<?= get_template_directory_uri() ?>/icons/close-icon.svg');
        }
        .woocommerce-error::before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/icon_not_error.svg');
        }
        .woocommerce-info::before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/icon_not_info.svg');
        }
        .woocommerce-message::before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/icon_not_approved.svg');
        }
        .woocommerce-checkout #payment div.payment_box #stripe-payment-data .form-row.woocommerce-SavedPaymentMethods-saveNew input:checked + label:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/checkbox.svg');
        }
        label.payment-t:before, .woocommerce-checkout #payment div.payment_box .woocommerce-SavedPaymentMethods .woocommerce-SavedPaymentMethods-new label:before, .woocommerce-checkout #payment div.payment_box .woocommerce-SavedPaymentMethods .woocommerce-SavedPaymentMethods-token label:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/inactive-radio-dropped-form.svg');
        }
        .woocommerce-checkout #payment div.payment_box .woocommerce-SavedPaymentMethods .woocommerce-SavedPaymentMethods-new input.active:checked + label:before,
        .woocommerce-checkout #payment div.payment_box .woocommerce-SavedPaymentMethods .woocommerce-SavedPaymentMethods-token input.active:checked + label:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/active-radio-dropped-form.svg');
        }
        .payment-top input:checked + label:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/active-radio-dropped-form.svg');
        }
        .reg-agree input:checked + label:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/checkbox.svg');
        }
        .dropped-form .radio-buttons label:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/inactive-radio-dropped-form.svg');
        }
        .dropped-form .radio-buttons input:checked + label:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/active-radio-dropped-form.svg');
        }
        .dropped-form .checkboxes-item input:checked + label.checks:before {
            background-image: url('<?= get_template_directory_uri() ?>/icons/checkbox.svg');
        }
    </style>

    <?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<?php

/*echo '<pre>';
$cron_jobs = get_option( 'cron' );
var_dump($cron_jobs);
echo '</pre>';*/

$postType = get_post_type();
if($postType == 'category_page'){
    global $wp_query;
    $wp_query->set_404();
    status_header( 404 );
    get_template_part( 404 );
    exit();
}

$search = '';
if(isset($_GET['search']) && is_page_template('search.php')){
    $search = $_GET['search'];
}

$proven_expert_average = get_option('proven_expert_rating');
$proven_expert_reviews_count = get_option('proven_expert_reviews_count');
$proven_expert_reviews_count = intval($proven_expert_reviews_count);

if($proven_expert_average && $proven_expert_reviews_count): ?>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org/",
            "@type": "Product",
            "name": "avior-swiss.com",
            "description": "Chemiefreies und ökologisches Reinigen! AVIOR SWISS bietet nachhaltige und vielseitige Lösungen für besseres Raumklima und mehr Lebensqualität für eine Gesellschaft, in der die Atemluft in geschlossenen Räumen den Menschen unterschiedlichste gesundheitliche Probleme bereitet. Ein schnell wachsendes Team hochqualifizierter Berater unterstützt und begleitet private Haushalte und gewerbliche Kunden bei der Situations-Analyse und bietet mit dem Reinigungssystem EV eine flexible Lösung ohne Folgekosten. Durch die Urkraft des Wassers schafft AVIOR SWISS ein optimales, natürliches Raumklima, das der Gesundheit der Atemwege dient, Allergiker befreit durchatmen lässt und Kindern eine optimale Entwicklung ermöglicht.",
            "aggregateRating": {
                "@type": "AggregateRating",
                "reviewCount": "<?= $proven_expert_reviews_count ?>",
                "ratingValue": "<?= $proven_expert_average ?>",
                "bestRating": 5,
                "worstRating": 1
            },
            "image":"https://images.provenexpert.com/3b/11/053c013fa7064bee47fb4f7d95ed/avior-swiss_full_1592568437.jpg"
        }
    </script>

<?php endif; ?>

<script>
    /* global translations */
    popupAction = '';
    translations = {
        'card_removing_confirmation': '<?php echo get_option('notices_popups_card_removing_confirmation_' . $languageSlug); ?>',
        'address_removing_confirmation': '<?php echo get_option('notices_popups_address_removing_confirmation_' . $languageSlug); ?>',
    };
    /* end global translations */

    /* admin ajax url */
    ajaxurl = '<?= admin_url('admin-ajax.php') ?>';
    /* end admin ajax url */

    /* global vars */
    currentLanguage = '<?= $languageSlug ?>';
    currentRegion = '<?= $currentRegion ?>';
    /* end global vars */

    function loaderShow(){
        let loader = document.querySelector('.loader');
        if(loader && loader.classList.contains('hidden') && !loader.classList.contains('already-hidden')){
            loader.classList.remove('hidden');
            loader.classList.add('visible');
        }
    }
    function loaderHide() {
        let loader = document.querySelector('.loader');
        if (loader && loader.classList.contains('visible')) {
            loader.style.opacity = 0;
            setTimeout(function () {
                loader.classList.remove('visible');
                loader.classList.add('hidden');
            }, 800);
        }
    }
</script>

<div id="page" class="site">

    <header id="header" class="site-header">
        <div class="site-branding-container">
            <div class="site-branding header-container container">
                <div class="site-branding-s <?php if($currentRegion != 'ch'): echo 'other-region'; endif; ?>">
                    <div class="site-branding-el el-search">

                        <div class="languages-switcher">
                            <div class="languages-switcher-button not-selected">
                                <img src="<?= get_template_directory_uri() ?>/icons/flag_<?= $currentRegion ?>.svg" alt="">
                                <span><?= $languageSlug ?></span>
                            </div>
                        </div>

                        <?php if($currentRegion == 'ch'): ?>
                            <div class="main-search-cont">
                                <div class="search-cont">
                                    <form class="search-form <?php if($search): echo 'opened'; endif; ?>" action="/search" method="get">
                                        <input name="orderby" type="hidden" value="total_sales">
                                        <input name="order" type="hidden" value="desc">
                                        <input autocomplete="off" minlength="3" name="search" type="text" placeholder="<?=strtoupper(get_option('general_general_terms_search_'.$languageSlug)); ?>" value="<?php echo $search; ?>">
                                        <div class="result"></div>
                                        <span class="search-button">
                                        <img class="opened" src="<?= get_template_directory_uri() ?>/icons/close-icon.svg" alt="">
                                        <img class="closed" src="<?= get_template_directory_uri() ?>/icons/header-search.svg" alt="">
                                    </span>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                    <a href="<?= get_home_url() ?>" class="site-logo">
                        <img src="<?= get_template_directory_uri() ?>/icons/menu-logo-blue.svg" alt="">
                    </a>
                    <div class="site-branding-el el-buttons">

                        <?php if($currentRegion == 'ch'): ?>
                            <div class="header-buttons">
                                <a href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ); ?>"><img src="<?= get_template_directory_uri() ?>/icons/profile.svg" alt=""></a>

                                <a class="fav-link header-info-link" href="/ch/<?= $languageSlug ?>/favorites">
                                    <img src="<?= get_template_directory_uri() ?>/icons/favorite.svg" alt="">
                                    <?php $favQty = getFavoritesCount(); ?>
                                    <span class="info-link-number fav-qty <?php if(!$favQty): echo 'hidden'; endif; ?>"><?php echo $favQty; ?></span>
                                </a>

                                <div class="cart-icon-h">
                                    <?php $qty = WC()->cart->get_cart_contents_count(); ?>
                                    <a class="cart-link header-info-link <?php if($qty): echo 'active'; endif; ?>" href="<?php echo wc_get_cart_url(); ?>">
                                        <img src="<?= get_template_directory_uri() ?>/icons/cart.svg" alt="">
                                        <span class="info-link-number pr-qty <?php if(!$qty): echo 'hidden'; endif; ?>"><?php echo $qty; ?></span>
                                    </a>
                                    <div class="cart-popup">
                                        <div class="cart-content-top"></div>
                                        <div class="cart-content-body">

                                            <div class="process-spinner">
                                                <span class="spinner-icon"></span>
                                            </div>

                                            <div class="cart-inner-content">
                                                <div class="cart-content-body-top cart-content-body-el shadow">
                                                    <span><?php echo get_option('cart_cart_cart_' . $languageSlug); ?></span>
                                                </div>
                                                <div class="cart-content-body-center cart-content-body-el">
                                                    <div class="cart-content-items">

                                                        <?php
                                                        $count = 1;
                                                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                                                            $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                                                            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                                                            if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
                                                                $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);

                                                                $variationData = array();

                                                                if(gettype($_product) == 'object' && get_class($_product) == 'WC_Product_Variation'){
                                                                    $variationData = getVariationData($_product, $languageSlug);
                                                                }

                                                                if(gettype($_product) == 'object' && get_class($_product) == 'WC_Product_Variation'){
                                                                    $imageID = get_post_meta($_product->get_id(), '_thumbnail_id', true);
                                                                    $thumbnail = wp_get_attachment_image_url( $imageID, 'full' );
                                                                    if(!$thumbnail){
                                                                        $thumbnail = get_the_post_thumbnail_url( $product_id, 'full' );
                                                                    }
                                                                } else {
                                                                    $thumbnail = get_the_post_thumbnail_url( $product_id, 'full' );
                                                                }

                                                                $regular_price = $_product->get_regular_price();
                                                                $price = $_product->get_price(); ?>

                                                                <div class="cart-content-item">

                                                                    <div class="popup-item-actions hidden">
                                                                        <div class="popup-item-actions-notice">
                                                                        </div>
                                                                        <div class="process-spinner">
                                                                            <span class="spinner-icon"></span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="cart-content-item-flex">

                                                                        <?php if($thumbnail): ?>
                                                                            <div class="it-thumb" style="background-image: url('<?php echo $thumbnail; ?>')"></div>
                                                                        <?php endif; ?>

                                                                        <div class="cart-content-item-right">
                                                                            <div class="cart-content-item-right-top">
                                                                                <div class="cart-content-item-center">
                                                                                    <?php if (getPrimaryProductCategory($product_id)): ?>
                                                                                        <div class="it-cat">
                                                                                            <?php $cartCategories[] = getPrimaryProductCategory($product_id)['id']; ?>
                                                                                            <a href="<?= getPrimaryProductCategory($product_id)['link'] ?>"
                                                                                               class="cart-it-cat"><?= getPrimaryProductCategory($product_id)['name'] ?></a>
                                                                                        </div>
                                                                                    <?php endif; ?>

                                                                                    <div class="cart-content-title" data-description="<?=esc_html(get_the_title($product_id))?>">
                                                                                        <?= get_the_title($product_id) ?>
                                                                                    </div>

                                                                                    <?php if ($variationData): ?>
                                                                                        <div class="product-variation">
                                                                                            <?php foreach ($variationData as $var): ?>
                                                                                                <div class="product-variation-el">
                                                                                                    <span class="product-variation-el-name"><?php echo $var['attr_name']; ?>:</span>
                                                                                                    <span class="product-variation-el-value"><?php echo $var['attr_value']; ?></span>
                                                                                                </div>
                                                                                            <?php endforeach; ?>
                                                                                        </div>
                                                                                    <?php endif; ?>
                                                                                    <div class="cart-content-qty">
                                                                                        <span><?php esc_attr_e('Quantity', 'woocommerce'); ?>: <?= $cart_item['quantity'] ?></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="cart-content-item-end">
                                                                            <span class="<?php if ($regular_price != $price): echo 'sale-price'; endif; ?> display-price">
                                                                                <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
                                                                            </span>
                                                                                    <?php if ($regular_price != $price && floatval($regular_price)): ?>
                                                                                        <span class="reg-price"><?php echo get_woocommerce_currency_symbol(); ?>&nbsp;<?php echo number_format($regular_price * $cart_item['quantity'], 2, '.', ' '); ?></span>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                            </div>

                                                                            <div class="cart-content-item-right-bottom">
                                                                                <p class="cart-fav add-favorite <?php if (getFavoriteStatus($product_id)): echo 'active'; endif; ?>" data-id="<?=$product_id?>">
                                                                                    <span class="add-el not-selected"><?php echo get_option('general_wishlist_on_the_wishlist_'.$languageSlug); ?></span>
                                                                                    <span class="remove-el not-selected"><?php echo get_option('general_wishlist_not_on_the_wishlist_'.$languageSlug); ?></span>
                                                                                </p>
                                                                                <span class="it-info-sep-s">|</span>
                                                                                <p class="cart-popup-remove" data-key="<?= $cart_item_key ?>" data-id="<?=$product_id?>" data-variation-id="<?=0?>">
                                                                                    <span class="not-selected"><?=get_option('cart_cart_remove_' . $languageSlug)?></span>
                                                                                </p>
                                                                            </div>
                                                                        </div>


                                                                    </div>


                                                                </div>

                                                                <?php
                                                                if($count != count(WC()->cart->get_cart())){ ?>
                                                                    <div class="cart-items-sep"></div>
                                                                <?php }
                                                            }
                                                            $count++;
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="cart-content-body-bottom cart-content-body-el">
                                                    <div class="c-c-n">
                                                        <?php
                                                        if(WC()->cart->get_shipping_total() == 0){
                                                            $shippingPriceStr = 0;
                                                        } else {
                                                            $shippingPriceStr = get_woocommerce_currency_symbol().' '.number_format(WC()->cart->get_shipping_total(), 2, '.', ' ');
                                                        }
                                                        ?>
                                                        <div class="cart-content-body-delivery cart-content-b">
                                                            <span class="cart-content-b-w"><?php echo get_option('cart_cart_shipping_' . $languageSlug); ?></span>
                                                            <span class="cart-content-b-n cart-shipping-value"><?php echo $shippingPriceStr; ?></span>
                                                        </div>
                                                        <div class="cart-content-body-total cart-content-b">
                                                            <span class="cart-content-b-w"><?php esc_html_e('Total', 'woocommerce'); ?></span>
                                                            <span class="cart-content-b-n cart-total-value"><?php wc_cart_totals_order_total_html(); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="to-cart-button">
                                                        <a href="<?php echo wc_get_cart_url(); ?>"><?php echo get_option('cart_cart_to_cart_' . $languageSlug); ?></a>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="main-menu-button">
                            <div class="hamburger s-hamburger">
                                <span class="s-hamburger-line"></span>
                                <span class="s-hamburger-line"></span>
                                <span class="s-hamburger-line"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if($currentRegion == 'ch'): ?>
                    <div class="site-branding-s-mob">
                        <div class="mob-l" <?php if($search): ?>style="z-index: 1;"<?php endif; ?>>
                            <div class="main-menu-button">
                                <div class="hamburger s-hamburger">
                                    <span class="s-hamburger-line"></span>
                                    <span class="s-hamburger-line"></span>
                                    <span class="s-hamburger-line"></span>
                                </div>
                            </div>
                        </div>
                        <div class="mob-r" <?php if($search): ?>style="z-index: 2;"<?php endif; ?>>
                            <div class="main-search-cont">
                                <div class="search-cont">
                                    <form class="search-form <?php if($search): echo 'opened'; endif; ?>" action="/search" method="get">
                                        <input name="orderby" type="hidden" value="total_sales">
                                        <input name="order" type="hidden" value="desc">
                                        <input autocomplete="off" minlength="3" name="search" type="text" placeholder="<?=get_option('general_general_terms_search_'.$languageSlug) ?>" value="<?php echo $search; ?>">
                                        <div class="result"></div>
                                        <span class="search-button">
                                        <img class="opened" src="<?= get_template_directory_uri() ?>/icons/close-icon.svg" alt="">
                                        <img class="closed" src="<?= get_template_directory_uri() ?>/icons/header-search.svg" alt="">
                                    </span>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="search-mob-cont"></div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <div class="cart-popup-mob-container">
            <div class="cart-popup-mob">
                <div class="mob-cart-popup-top">
                    <div class="mob-cart-popup-top-text">
                        <span class="mob-cart-popup-title"><?php echo get_option('cart_cart_cart_' . $languageSlug); ?></span>
                    </div>
                    <div class="mob-popup-icon">
                        <img src="<?= get_template_directory_uri() ?>/icons/cart.svg" alt="">
                        <span class="info-link-number pr-qty <?php if(!$qty): echo 'hidden'; endif; ?>"><?php echo $qty; ?></span>
                    </div>
                </div>
                <a href="<?php echo wc_get_cart_url(); ?>"><?php echo get_option('cart_cart_to_cart_' . $languageSlug); ?></a>
            </div>
        </div>

        <div class="main-menu-nav">
            <div class="main-menu-nav-container header-container container">
                <div class="menus <?php if($currentRegion != 'ch'): echo 'other-region'; endif; ?>">

                    <div class="menu-items">

                        <div class="menu-item menu-item-main">
                            <div class="menu-item-head items-list-only <?php if($currentRegion != 'ch'): echo 'other-region'; endif; ?>">

                                <span><?php echo get_option('general_general_terms_website_pages_'.$languageSlug); ?></span>

                                <?php if($currentRegion == 'ch'): ?>
                                    <img src="<?= get_template_directory_uri() ?>/icons/menu-arrow.svg" alt="">
                                <?php endif; ?>

                            </div>
                            <div class="menu-it-container">
                                <nav class="menu-item-elements">
                                    <?php
                                    wp_nav_menu( array(
                                        'theme_location' => 'header_main_menu',
                                    ));
                                    ?>
                                </nav>
                            </div>

                        </div>

                        <?php if($currentRegion == 'ch'): ?>
                            <div class="menu-item menu-item-shop">
                                <div class="menu-item-head items-toggle-only">
                                    <span><?php echo get_option('general_general_terms_shop_pages_'.$languageSlug); ?></span><img src="<?= get_template_directory_uri() ?>/icons/menu-arrow.svg" alt="">
                                </div>
                                <div class="menu-it-container">
                                    <nav class="menu-item-elements">
                                        <?php
                                        $theme_locations = get_nav_menu_locations();
                                        $menuID = 0;
                                        $itemsHeaderMenu = array();

                                        $menu_obj = get_term( $theme_locations['header_shop_menu'], 'nav_menu' );
                                        if($menu_obj){
                                            $menuID = $menu_obj->term_id;
                                            $itemsHeaderMenu = wp_get_nav_menu_items( $menuID, [
                                                'output_key'  => 'menu_order',
                                            ]);
                                        }
                                        ?>
                                        <div class="menu-header-shop-menu-container">
                                            <ul id="menu-header-shop-menu" class="menu">
                                                <li id="menu-item-shop">
                                                    <div class="header-menu-shop">
                                                        <div class="toggle-categories-menu">
                                                            <div class="toggle-categories-menu-self">
                                                                <?php get_template_part('template-parts/bottom-categories-menu');  ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>

                </div>
                <div class="menu-logo">
                    <a href="<?= get_home_url() ?>"><img src="<?= get_template_directory_uri() ?>/icons/menu-logo-blue.svg" alt=""></a>
                </div>
            </div>
        </div>
    </header>