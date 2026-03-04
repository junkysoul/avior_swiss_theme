<?php

$languageSlug = pll_current_language();
$userFavorites = getFavorites();

?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php if(is_array($userFavorites) && count($userFavorites)): ?>

        <div class="container favorites-container">

            <div class="account-page favorites">

                <h1><?php echo get_option('general_wishlist_wishlist_' . $languageSlug); ?></h1>

                <div class="wishlist-items">
                    <?php $products = productsInfoFromIDsArray($userFavorites); ?>
                    <!-- favorites-grid -->
                    <div class="full-width-products-grid">
                        <div class="full-width-products-grid-cont">

                            <div class="full-width-products-grid-self">

                                <div class="products-grid products-grid-odd">

                                    <?php $count = 1; ?>
                                    <?php foreach ($products as $product): ?>

                                    <?php $isVariable = false; ?>

                                        <div class="products-slider-item appearance-custom-item <?php if ($product['colors']): echo 'has-colors'; endif; ?>">

                                            <div class="slider-item-img <?php echo $product['image_style']; ?> <?php echo $product['currentImageStyle']; ?>">

                                                <?php
                                                $variations = array();

                                                if (array_key_exists('colorsImage', $product) && is_array($product['colorsImage']) && count($product['colorsImage']) > 1) {
                                                    $isVariable = true;
                                                    $variations = $product['colorsImage'];
                                                } ?>
                                                <div class="item-images-slider">
                                                    <?php
                                                    if ($isVariable): ?>
                                                        <?php $countInner = 1;
                                                        foreach ($variations as $variation): ?>
                                                            <div data-variation="<?= $variation['variation_id'] ?>"
                                                                 class="slider-item-img fav-pr-image no-border contain <?php if ($countInner == 1): echo 'active'; endif; ?>" style="background-image: url('<?= $variation['image']; ?>')"></div>
                                                            <?php $countInner++; endforeach; ?>
                                                    <?php else: ?>
                                                        <div class="slider-item-img fav-pr-image contain no-border contain" style="background-image: url('<?= getByKey($product, 'image'); ?>')"></div>
                                                    <?php endif; ?>
                                                </div>

                                                <div data-id="<?php echo $product['id']; ?>"
                                                     class="add-favorite-button add-favorite <?php if ($product['favorite_buttons_style'] != $product['favorite_style'] && $product['favorite_style']): echo $product['favorite_style']; else: echo $product['favorite_buttons_style']; endif; ?> <?php if (getFavoriteStatus($product['id'])): echo 'active'; endif; ?>">
                                                    <svg xml:space="preserve" width="24" height="24" viewBox="0 0 24 24"
                                                         fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z"
                                                              stroke-width="2"/>
                                                    </svg>
                                                </div>
                                                <a class="item-link" href="<?php echo $product['link']; ?>"></a>
                                                <?php echo $product['label']; ?>
                                            </div>
                                            <div class="slider-item-name">
                                                <a href="<?php echo $product['link']; ?>"><?php echo $product['name']; ?></a>
                                            </div>


                                            <?php if ($isVariable): ?>
                                                <div class="slider-item-colors appearance-custom-colors">
                                                    <?php $countInner = 1;
                                                    foreach ($variations as $variation): ?>
                                                        <div data-variation="<?= $variation['variation_id']; ?>" class="item-color not-selected <?php if ($countInner == 1): echo 'active'; endif; ?>">
                                                            <span class="color-pin" style="background-color: <?= $variation['color']; ?>; border: 1px solid <?= $variation['border_color'] ?>;"></span>
                                                        </div>
                                                    <?php $countInner++; endforeach; ?>
                                                </div>
                                            <?php endif; ?>


                                            <?php if ($product['description']): ?>
                                                <div class="slider-item-description">
                                                    <p class="to-crop"
                                                       data-description="<?= esc_attr($product['description']); ?>"><?= $product['description']; ?></p>
                                                </div>
                                            <?php endif; ?>


                                            <div class="fav-price-button">

                                                <?php if (array_key_exists('prices', $product) && is_array($product['prices'])): ?>

                                                    <?php $pricesData = $product['prices']; ?>

                                                    <?php $countInner = 1;
                                                    foreach ($pricesData as $priceData):
                                                        $regular_price = $priceData['regular_price'];
                                                        $price = $priceData['price']; ?>
                                                        <div class="item-price slider-item-price <?php if ($countInner == 1): echo 'active'; endif; ?>" data-variation="<?php echo $priceData['variation_id']; ?>">
                                                            <?php
                                                            if ($regular_price != $price): ?>
                                                                <p class="priced">
                                                                    <?php echo get_woocommerce_currency_symbol(); ?>&nbsp;<?php echo number_format($price, 2, '.', ' '); ?>
                                                                </p>
                                                                <p class="std-price">
                                                                    <?php echo get_woocommerce_currency_symbol(); ?>&nbsp;<?php echo number_format($regular_price, 2, '.', ' '); ?>
                                                                </p>
                                                            <?php else: ?>
                                                                <p><?php echo get_woocommerce_currency_symbol(); ?>&nbsp;<?php echo number_format($price, 2, '.', ' '); ?></p>
                                                            <?php endif;
                                                            ?>
                                                        </div>
                                                        <?php $countInner++; endforeach; ?>
                                                <?php endif; ?>

                                                <div class="fav-add-to-cart not-selected add-to-cart-button"
                                                     data-product="<?php echo $product['id']; ?>"
                                                     data-variation="<?= $product['first_variation'] ?>">
                                                    <span><?php echo get_option('general_general_terms_add_to_cart_' . $languageSlug); ?></span>
                                                    <img src="<?= get_template_directory_uri() ?>/icons/cart.svg" alt="">
                                                    <span class="process-spinner hidden">
                                                            <span class="spinner-icon"></span>
                                                        </span>
                                                </div>
                                            </div>

                                        </div>
                                        <?php $count++; ?>
                                    <?php endforeach; ?>

                                </div>

                            </div>

                        </div>
                    </div>
                    <!-- end favorites-grid  -->
                </div>

            </div>

        </div>

        <?php endif; ?>


        <?php if(!is_array($userFavorites) || !count($userFavorites)): ?>

            <?php
            global $wpdb;
            $query = "SELECT * FROM `wp_postmeta` WHERE meta_key = '_wp_page_template' AND meta_value = 'avior-favorites-empty.php'";
            $emptyPageRow = $wpdb->get_row($query, ARRAY_A);

            if($emptyPageRow && is_array($emptyPageRow) && array_key_exists('post_id', $emptyPageRow)){

                $emptyPageID = intval($emptyPageRow['post_id']);

                $lang = currentLanguageSlug();
                $emptyPageID = pll_get_post($emptyPageID, $lang);

                global $post;
                setup_postdata($emptyPageID);

                $content_markup = '';
                $blocks = parse_blocks(get_the_content());
                foreach ($blocks as $block) {
                    $content_markup .= render_block($block);
                }

                echo $content_markup;
                wp_reset_postdata();


            } else {
                echo 'Empty favorites page not found';
            }
            ?>

        <?php endif; ?>

    </main>
</div>
