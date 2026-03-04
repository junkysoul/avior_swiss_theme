<?php

$languageSlug = pll_current_language();
$gridProducts = $args['gridProducts'];

if (count($gridProducts)): ?>
    <!-- full-width-products-grid -->
    <div class="full-width-products-grid">

        <div class="container">
            <div class="full-width-products-grid-cont">

                <div class="full-width-products-grid-self">

                    <div class="products-grid products-grid-odd grid-search">

                        <?php $count = 1; ?>
                        <?php foreach ($gridProducts as $product): ?>

                            <div class="products-slider-item <?php if ($product['colors']): echo 'has-colors'; endif; ?>">
                                <div class="slider-item-img <?php echo $product['image_style']; ?> <?php echo $product['currentImageStyle']; ?>" style="background-image: url('<?php echo $product['image']; ?>')">
                                    <div data-id="<?php echo $product['id']; ?>" class="add-favorite-button add-favorite <?php if ($product['favorite_buttons_style'] != $product['favorite_style'] && $product['favorite_style']): echo $product['favorite_style']; else: echo $product['favorite_buttons_style']; endif; ?> <?php if (getFavoriteStatus($product['id'])): echo 'active'; endif; ?>">
                                        <svg xml:space="preserve" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z" stroke-width="2"/>
                                        </svg>
                                    </div>
                                    <a class="item-link" href="<?php echo $product['link']; ?>"></a>
                                    <?php echo $product['label']; ?>
                                </div>
                                <div class="slider-item-name">
                                    <a href="<?php echo $product['link']; ?>"><?php echo $product['name']; ?></a>
                                </div>
                                <?php if ($product['colors']): ?>
                                    <?php echo $product['colors']; ?>
                                <?php endif; ?>
                                <?php if ($product['description']): ?>
                                    <div class="slider-item-description">
                                        <p class="to-crop" data-description="<?= esc_attr($product['description']); ?>"><?= $product['description']; ?></p>
                                    </div>
                                <?php endif; ?>
                                <?php $sale = $product['sale']; ?>
                                <div class="slider-item-price">
                                    <p class="<?php if ($sale): echo 'priced'; endif; ?>"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($product['price'], 2, '.', ' '); ?></p>
                                    <?php if ($sale): ?>
                                        <p class="std-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($product['regular_price'], 2, '.', ' '); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php $count++; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- end full-width-products-grid -->
<?php else: ?>
    <div class="container no-results">
        <p class="no-results"><?php echo get_option('general_general_terms_no_results_' . $languageSlug); ?></p>
    </div>
<?php endif; ?>


