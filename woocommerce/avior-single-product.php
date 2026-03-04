<?php

$object = get_queried_object();

$id = $object->ID;

$title = get_the_title($id);
$link = get_the_permalink($id);

$languageSlug = pll_current_language();

global $product;
$activeVariation = 0;
global $post;

$categoryData = getPrimaryProductCategory($id);
$categoryID = 0;
if($categoryData){
    $categoryID = $categoryData['id'];
}

$productData = array();
$variationsData = array();
$isVariationGallery = false;

$variationParams = array();
foreach ($_GET as $key=>$value){
    if(strpos($key, 'attribute_') === 0){
        $variationParams[str_replace('attribute_', '', $key)] = $value;
    }
}

$productLabel = get_field('show_label');
$labelEl = '';

if ($product->is_type('variable') && $product->get_available_variations()):

    $variationsData = getVariationsData($id, $languageSlug);

    foreach ($variationsData as $prData):
        $attributes = $prData['attributes'];
        $activeVariation = $prData['variation_id'];

        if(get_post_meta($prData['variation_id'], 'rtwpvg_images', true)){
            $isVariationGallery = true;
        }

        foreach ($attributes as $attribute) {
            if (!(array_key_exists($attribute['tax'], $variationParams) && $variationParams[$attribute['tax']] == $attribute['term'])) {
                $activeVariation = 0;
            }
        }
    endforeach;

endif;



$sliderStyle = get_field('slider_style');
$sliderImages = array();
$notEmptySliderImages = array();


if($activeVariation || ($product->is_type('variable') && $isVariationGallery)){

    $galleryID = 0;

    if($activeVariation){
        $galleryID = $activeVariation;
    } else {
        $galleryID = $variationsData[0]['variation_id'];
    }

    $images = get_post_meta($galleryID, 'rtwpvg_images', true);
    $imageStyles = get_post_meta($galleryID, 'image_styles', true);

    if(get_post_meta($galleryID, 'slider_style', true)){
        $sliderStyle = get_post_meta($galleryID, 'slider_style', true);
    }

    if($images){
        foreach ($images as $imageID) {
            $url = wp_get_attachment_image_url( $imageID, 'full' );
            if(is_array($imageStyles) && array_key_exists($imageID, $imageStyles) && $imageStyles[$imageID] != 'inherit'){
                $size = $imageStyles[$imageID];
            } else {
                $size = $sliderStyle;
            }
            $sliderImages[] = array('image' => $url, 'image_styles' => $size);
        }
    }

} else {
    $sliderImages = get_field('colored_gallery');
}

$sliderStyleClass = '';
$sliderFavoriteClass = 'light';
if($sliderStyle == 'contain'){
    $sliderStyleClass = 'light';
    $sliderFavoriteClass = 'dark';
} else if($sliderStyle == 'contain_with_border'){
    $sliderStyleClass = 'light border';
    $sliderFavoriteClass = 'dark';
}


if($sliderImages){
    foreach ($sliderImages as $sliderImage){
        if($sliderImage['image']){
            $notEmptySliderImages[] = $sliderImage;
        }
    }
    $sliderImages = $notEmptySliderImages;

    if(count($sliderImages) == 6){
        $additionalImages = $sliderImages;
        foreach ($additionalImages as $additionalImage){
            $sliderImages[] = $additionalImage;
        }
    }
}

if($productLabel == 'sale'){

    if (!$product->is_type('variable')) {
        $regular_price = $product->get_regular_price();
        $price = $product->get_price();
        if ($regular_price && $price && $regular_price != $price):
            $sale = ceil((($regular_price - $price) / $regular_price) * 100);
            $labelEl = '<div class="product-label label-sale">SALE ' . $sale . '%</div>';
        endif;
    } else {
        $labelEl = '';
        $count = 1;
        foreach ($variationsData as $variationData){
            $regular_price = $variationData['display_regular_price'];
            $price = $variationData['display_price'];

            $activeClass = '';
            if((!$activeVariation && $count == 1) || ($activeVariation == $variationData['variation_id'])){
                $activeClass = 'active';
            }

            if ($regular_price != $price):
                $sale = ceil((($regular_price - $price) / $regular_price) * 100);
                $labelEl .= '<div data-variation="'.$variationData['variation_id'].'" class="variation-label product-label label-sale '.$activeClass.'">SALE ' . $sale . '%</div>';
            endif;
            $count++;
        }
    }

} else if($productLabel == 'new'){
    $labelEl = '<div class="product-label label-new">new</div>';
} else if($productLabel == 'bio'){
    $labelEl = '<div class="product-label label-bio">bio 100%</div>';
}

?>

<div class="product-page">
    <div class="container page-product-container">
        <div class="product-main" <?php if($isVariationGallery): ?> data-is-variation-gallery="1" <?php endif; ?>>
            <div class="product-l pr-main-el">
                <?php if($sliderImages): ?>
                <div class="pr-main-flex">
                    <div class="pr-slider-mini-cont <?php echo $sliderStyleClass; ?>">
                        <div class="pr-slider-mini">
                            <?php $miniCount = 1; foreach ($sliderImages as $sliderImage): ?>
                                <?php $image = getByKey($sliderImage, 'image'); ?>
                                <?php $currentImageStyle = getByKey($sliderImage, 'image_styles');
                                if($currentImageStyle == 'inherit' || !$currentImageStyle){
                                    $currentImageStyle = '';
                                } ?>
                                <div class="slider-mini-item <?php if($miniCount == 1): echo 'active'; endif; ?>">
                                    <div class="slider-mini-item-img <?php echo $currentImageStyle; ?> <?php echo getImageShape($image); ?>">
                                        <img src="<?php echo $image; ?>" alt="">
                                    </div>
                                </div>
                            <?php $miniCount++; endforeach; ?>
                        </div>
                        <div class="next-button" onmousedown="return false">
                            <svg height="24px" width="24px" focusable="false" fill="#000" viewBox="0 0 24 24" aria-labelledby="chevron-down-2223" role="img" aria-hidden="false"><title id="chevron-down-2223">chevron-down</title><path d="M2.859 7.475a.75.75 0 0 1 1.06 0l7.55 7.55a.751.751 0 0 0 1.06 0l7.551-7.55a.75.75 0 1 1 1.061 1.06l-7.55 7.55a2.252 2.252 0 0 1-3.182 0l-7.55-7.55a.748.748 0 0 1 0-1.06z"></path></svg>
                        </div>
                    </div>
                    <div class="pr-slider-big <?php echo $sliderStyleClass; ?>">
                        <div data-id="<?php echo $id; ?>" class="add-favorite-button not-selected add-favorite <?php if (getFavoriteStatus($id)): echo 'active'; endif; ?> <?php echo $sliderFavoriteClass; ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z" stroke-width="2"></path>
                            </svg>
                        </div>
                        <?php echo $labelEl; ?>
                        <div class="big-slider-button button-prev not-selected <?php if(count($sliderImages) <= 1): echo 'hidden'; endif; ?>" onmousedown="return false">
                            <svg height="24px" width="24px" focusable="false" fill="#000" viewBox="0 0 24 24" aria-labelledby="previous-image" role="img" aria-hidden="false"><title id="previous-image">previous image</title><path d="M15.84 21.36a.748.748 0 0 1-.53-.22l-7.55-7.55a2.252 2.252 0 0 1 0-3.18l7.55-7.551a.75.75 0 1 1 1.06 1.06l-7.55 7.55a.751.751 0 0 0 0 1.061l7.55 7.55a.75.75 0 0 1-.53 1.28z"></path></svg>
                        </div>
                        <div class="big-slider-button button-next not-selected <?php if(count($sliderImages) <= 1): echo 'hidden'; endif; ?>" onmousedown="return false">
                            <svg height="24px" width="24px" focusable="false" fill="#000" viewBox="0 0 24 24" aria-labelledby="next-image" role="img" aria-hidden="false"><title id="next-image">next image</title><path d="M7.63 21.14a.75.75 0 0 1 0-1.06l7.55-7.55a.751.751 0 0 0 0-1.06L7.63 3.92a.75.75 0 1 1 1.06-1.061l7.55 7.55a2.252 2.252 0 0 1 0 3.182l-7.55 7.55a.748.748 0 0 1-1.06 0z"></path></svg>
                        </div>
                        <div class="pr-slider-big-self">
                            <?php foreach ($sliderImages as $sliderImage): ?>
                                <?php $image = $sliderImage['image']; ?>
                                <?php $currentImageStyle = getByKey($sliderImage, 'image_styles');
                                if($currentImageStyle == 'inherit' || !$currentImageStyle){
                                    $currentImageStyle = '';
                                } ?>
                                <div class="slider-big-item">
                                    <div class="big-item-img <?php echo $currentImageStyle; ?>" style="background-image: url('<?php echo $image; ?>')"></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="product-r pr-main-el">
                <div class="pr-page-info">
                    <?php if ($categoryData): ?>
                        <a href="<?= $categoryData['link'] ?>" class="pr-page-category"><?= $categoryData['name'] ?></a>
                    <?php endif; ?>

                    <h1 class="pr-page-product"><?php echo $title; ?></h1>

                    <?php
                    if ($product->is_type('variable') && $product->get_available_variations()): $count = 1; ?>

                        <div class="product-variations-price">

                            <?php foreach ($variationsData as $prData):

                                $display_regular_price = $prData['display_regular_price'];
                                $display_price = $prData['display_price'];
                                ?>

                                <div class="pr-page-price <?php if(!$activeVariation && $count == 1): echo 'active'; elseif($activeVariation == $prData['variation_id']): echo 'active'; endif; ?>" data-variation="<?php echo $prData['variation_id']; ?>">
                                    <?php
                                    if ($display_regular_price != $display_price): ?>
                                        <p class="price-current saled"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($display_price, 2, '.', ' '); ?></p>
                                        <p class="price-until-sale"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($display_regular_price, 2, '.', ' '); ?></p>
                                    <?php else: ?>
                                        <p class="price-current"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($display_price, 2, '.', ' '); ?></p>
                                    <?php endif;
                                    ?>
                                </div>

                            <?php $count++; endforeach; ?>

                        </div>


                    <?php elseif(!$product->is_type('variable')): ?>
                        <div class="pr-page-price active">
                            <?php
                            if ($product->is_on_sale()): ?>
                                <p class="price-current saled"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format(floatval($product->get_sale_price()), 2, '.', ' '); ?></p>
                                <p class="price-until-sale"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format(floatval($product->get_regular_price()), 2, '.', ' '); ?></p>
                            <?php else: ?>
                                <p class="price-current"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format(floatval($product->get_regular_price()), 2, '.', ' '); ?></p>
                            <?php endif;
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($product->is_type('variable') && $product->get_available_variations()): $count = 1; ?>

                    <?php $variationImages = ''; ?>

                        <div class="pr-page-variations">

                            <?php foreach ($variationsData as $prData):
                                $attributes = $prData['attributes'];
                                $attrValues = array();
                                foreach ($attributes as $attribute) {
                                    $activeClass = '';
                                    if((!$activeVariation && $count == 1) || ($activeVariation == $prData['variation_id'])){
                                        $activeClass = 'active';
                                    }
                                    $attrValues[] = $attribute['attr_value'];
                                    if($attribute['tax'] == 'pa_color'){
                                        $colorImageID = get_post_meta($prData['variation_id'], '_thumbnail_id', true);
                                        $url = wp_get_attachment_image_url( $colorImageID, 'full' );
                                        $variationImages .= '<div data-variation="'.$prData['variation_id'].'" class="not-selected color-image-wrapper '.$activeClass.'"><div class="color-image" style="background-image: url('.$url.');"></div></div>';
                                    }
                                }
                                if ($attrValues):?>
                                    <p data-variation="<?php echo $prData['variation_id']; ?>"
                                       class="pr-page-variation <?php if(!$activeVariation && $count == 1): echo 'active'; elseif($activeVariation == $prData['variation_id']): echo 'active'; endif; ?>"><?php echo implode(', ', $attrValues); ?></p>
                                <?php endif; ?>

                            <?php $count++; endforeach; ?>

                        </div>

                        <div class="color-images">
                            <?php echo $variationImages; ?>
                        </div>
                    <?php endif; ?>

                </div>

                <div class="pr-page-buttons-info single-product-buttons">

                    <div class="pr-buttons">

                        <?php if ($product->is_type('variable') && $product->get_available_variations()): $count = 1; ?>
                            <div class="pr-variations-button-container select-holder">

                                <select name="variation" class="pr-page-variation not-selected js-select">
                                    <?php foreach ($variationsData as $prData):

                                        $attributes = $prData['attributes'];
                                        $attrValues = array();
                                        foreach ($attributes as $attribute) {
                                            $attrValues[] = $attribute['attr_value'];
                                        }
                                        if ($attrValues):?>
                                            <option <?php if(!$activeVariation && $count == 1): echo 'selected'; elseif($activeVariation == $prData['variation_id']): echo 'selected'; endif; ?>
                                                    value="<?php echo $prData['variation_id']; ?>"><?php echo implode(', ', $attrValues); ?></option>
                                        <?php endif; ?>

                                    <?php $count++; endforeach; ?>
                                </select>
                                <input type="text" class="js-fake-input">

                            </div>
                        <?php endif; ?>

                        <?php if (($product->is_type('variable') && $product->get_available_variations()) || !$product->is_type('variable')): ?>
                            <div class="buy-favorite">
                                <p class="pr-add-to-cart-button add-to-cart-button product-page-button not-selected"
                                   data-product="<?php echo $id; ?>"
                                   data-variation="<?php if ($product->is_type('variable') && !$activeVariation && $product->get_available_variations()): echo $variationsData[0]['variation_id']; endif; ?>">
                                    <span><?php echo get_option('general_general_terms_add_to_cart_'.$languageSlug); ?></span>
                                    <span class="process-spinner hidden">
                                        <span class="spinner-icon"></span>
                                    </span>
                                </p>
                                <div data-id="<?php echo $id; ?>"
                                     class="add-favorite not-selected <?php if (getFavoriteStatus($id)): echo 'active'; endif; ?>">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z"
                                              stroke-width="1" stroke="#303133"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                    <div class="pr-delivery">

                        <div class="out-of-stock-info">
                            <div class="pr-delivery-info out-of-stock">
                                <div class="pr-del-item">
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


                        <div class="pr-delivery-info">
                            <div class="pr-del-item">
                                <div class="el-cont">
                                    <div class="el-l el">
                                        <img src="<?= get_template_directory_uri() ?>/icons/car.svg" alt="">
                                    </div>
                                    <div class="el-l el-two-els">
                                        <p class="delivery-text">2-5 <?= get_option('general_general_terms_business_days_'.$languageSlug); ?></p>
                                        <p><?= get_option('cart_checkout_standard_delivery_'.$languageSlug); ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="sep"></div>

                            <div class="pr-del-item">

                                <div class="el-cont">
                                    <div class="el-l el">
                                        <img src="<?= get_template_directory_uri() ?>/icons/Refund_back_light.svg" alt="">
                                    </div>
                                    <div class="el-l">
                                        <p class="delivery-text"><?php echo get_option('general_general_terms_returns_'.$languageSlug); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php $info = get_field('product_info_elements');
                    $attributesList = get_field('attributes_list'); ?>

                    <?php if ($info || ($attributesList && ($attributesList['list_title'] || $attributesList['list_elements']))): ?>
                        <div class="pr-page-buttons-info-info">

                            <div class="pr-page-sep"></div>

                            <?php if ($info): ?>
                                <div class="main-info-product-page">
                                    <?php foreach ($info as $element):

                                        $element = $element['product_info_element'];
                                        $elTitle = $element['title'];

                                        $elText = $element['text'];

                                        $showElCharacters = $element['show_characters_with_image'];
                                        $elCharacters = $element['characters_with_image']; ?>

                                        <div class="pr-page-info-section">
                                            <?php if ($elTitle): ?>
                                                <p class="info-section-head"><?php echo $elTitle; ?>:</p>
                                            <?php endif; ?>
                                            <?php if ($elText || $elCharacters): ?>
                                                <div class="info-section-content">
                                                    <?php if ($elText): ?>
                                                        <p class="info-section-text"><?php echo $elText; ?></p>
                                                    <?php endif; ?>
                                                    <?php if ($showElCharacters && $elCharacters): ?>
                                                        <div class="info-section-characters">
                                                            <div class="item-characters">
                                                                <?php foreach ($elCharacters as $character):
                                                                    ?>
                                                                    <div class="item-character">
                                                                        <img src="<?php echo $character['image']; ?>"
                                                                             alt="">
                                                                        <div class="sep"
                                                                             style="background: #303133;"></div>
                                                                        <p><?php echo $character['text']; ?></p>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if($attributesList && $info && is_array($attributesList) && array_key_exists('list_title', $attributesList) && $attributesList['list_title']): ?>
                                <div class="pr-page-sep sec-sep"></div>
                            <?php endif; ?>

                            <?php if ($attributesList): ?>

                            <?php $listTitle = $attributesList['list_title'];
                            $listEls = $attributesList['list_elements']; ?>
                                <div class="attributes-list-product-page">
                                    <div class="pr-page-info-section">
                                        <?php if ($listTitle): ?>
                                            <p class="info-section-head"><?php echo $listTitle; ?>:</p>
                                        <?php endif; ?>

                                        <?php if ($listEls): ?>
                                            <div class="info-section-content">
                                                <div class="info-section-content-list">
                                                    <?php foreach ($listEls as $el): ?>
                                                        <p><span><?php echo $el['title']; ?></span> -
                                                            <span><?php echo $el['text']; ?></span></p>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                </div>

            </div>
        </div>


    </div>

    <?php

    $relatedProductsTitle = get_option('product_page_sliders_related_products_'.$languageSlug);
    $relatedCategoriesTitle = get_option('product_page_sliders_related_categories_'.$languageSlug);
    $alreadyViewedTitle = get_option('product_page_sliders_already_viewed_'.$languageSlug);
    $interestingOffers = get_option('product_page_sliders_interesting_offers_'.$languageSlug);

    ?>

    <?php $sliderProductItems = getProductGroup($categoryID, array($id), false, 9, $imageStyle = 'colored', true); ?>

    <?php if(is_array($sliderProductItems) && count($sliderProductItems)): ?>
    <!-- full-width-products-slider products category slider without image -->
    <div class="full-width-products-slider-container border-bottom-title full-width-products-slider-with-only-title" style="color: ">

        <div class="container example-container"></div>

        <div class="slider-with-only-title-container slider-full-container">
            <div class="info">
                <h3 style="color: ">
                    <?=$relatedProductsTitle?>
                    <span class="info-bottom-el"></span>
                </h3>
            </div>
        </div>

        <div class="sl-container slider-full-container">
            <div class="full-width-products-slider">

                <div class="full-width-products-slider-self">
                    <div class="left-arr products-slider-arr">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6" style="background: rgb(0, 159, 227);">
                            <path fill="#ffffff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#ffffff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="right-arr products-slider-arr not-selected" style="background: rgb(0, 159, 227);">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                            <path fill="#ffffff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#ffffff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="products-slider-container big">
                        <div class="products-slider products-slider-wide">

                            <?php foreach ($sliderProductItems as $sliderProductItem): ?>
                                <div class="products-slider-item <?php if($sliderProductItem['colors']): echo 'has-colors'; endif; ?>">
                                    <div class="slider-item-img <?php echo $sliderProductItem['currentImageStyle']; ?>" style="background-image: url('<?php echo $sliderProductItem['image'] ?>')">
                                        <div data-id="<?php echo $sliderProductItem['id'] ?>"
                                             class="add-favorite-button add-favorite <?php if('light' != $sliderProductItem['favorite_style'] && $sliderProductItem['favorite_style']): echo $sliderProductItem['favorite_style']; else: echo 'light'; endif; ?> <?php if (getFavoriteStatus($sliderProductItem['id'])): echo 'active'; endif; ?>">
                                            <svg xml:space="preserve" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z" stroke-width="2"/>
                                            </svg>
                                        </div>
                                        <a class="item-link" href="<?php echo $sliderProductItem['link']; ?>"></a>
                                        <?php echo $sliderProductItem['label']; ?>
                                    </div>
                                    <div class="slider-item-name">
                                        <a href="<?php echo $sliderProductItem['link']; ?>"><?php echo $sliderProductItem['name']; ?></a>
                                    </div>
                                    <?php if($sliderProductItem['colors']): ?>
                                        <?php echo $sliderProductItem['colors']; ?>
                                    <?php endif; ?>
                                    <?php if ($sliderProductItem['description']): ?>
                                        <div class="slider-item-description">
                                            <p class="to-crop" data-description="<?= esc_attr($sliderProductItem['description']); ?>"><?= $sliderProductItem['description']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                    <div class="slider-item-price">
                                        <?php if($sliderProductItem['sale']): ?>
                                            <p class="priced" style="color: #F13C54;"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                            <p class="std-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['regular_price'], 2, '.', ' '); ?></p>
                                        <?php else: ?>
                                            <p><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end full-width-products-slider products category slider without image -->
    <?php endif; ?>


    <?php $recentlySliderItems = getProductGroup($categoryID, array($id), true, 9, $imageStyle = 'white', true, true); ?>
    <?php if(is_array($recentlySliderItems) && count($recentlySliderItems)): ?>
    <!-- full-width-products-slider products category slider without image -->
    <div class="full-width-products-slider-container border-bottom-title full-width-products-slider-with-only-title" style="color: ">

        <div class="container example-container"></div>

        <div class="slider-with-only-title-container slider-full-container">
            <div class="info">
                <h3>
                    <?=$alreadyViewedTitle?>
                    <span class="info-bottom-el"></span>
                </h3>
            </div>
        </div>

        <div class="sl-container slider-full-container">
            <div class="full-width-products-slider">

                <div class="full-width-products-slider-self">
                    <div class="left-arr products-slider-arr" style="background: #3BCC81">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                            <path fill="#fff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#fff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="right-arr products-slider-arr not-selected" style="background: #3BCC81">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                            <path fill="#fff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#fff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="products-slider-container">
                        <div class="products-slider products-slider-wide">

                            <?php foreach ($recentlySliderItems as $sliderProductItem): ?>
                                <div class="products-slider-item <?php if($sliderProductItem['colors']): echo 'has-colors'; endif; ?>">
                                    <div class="slider-item-img white_with_border <?php echo $sliderProductItem['currentImageStyle']; ?>"
                                         style="background-image: url('<?php echo $sliderProductItem['image'] ?>')">
                                        <div data-id="<?php echo $sliderProductItem['id'] ?>" class="add-favorite-button add-favorite <?php if('dark' != $sliderProductItem['favorite_style'] && $sliderProductItem['favorite_style']): echo $sliderProductItem['favorite_style']; else: echo 'dark'; endif; ?> <?php if (getFavoriteStatus($sliderProductItem['id'])): echo 'active'; endif; ?>">
                                            <svg xml:space="preserve" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z" stroke-width="2"/>
                                            </svg>
                                        </div>
                                        <a class="item-link" href="<?php echo $sliderProductItem['link']; ?>"></a>
                                        <?php echo $sliderProductItem['label']; ?>
                                    </div>
                                    <div class="slider-item-name">
                                        <a href="<?php echo $sliderProductItem['link']; ?>"><?php echo $sliderProductItem['name']; ?></a>
                                    </div>
                                    <?php if($sliderProductItem['colors']): ?>
                                        <?php echo $sliderProductItem['colors']; ?>
                                    <?php endif; ?>
                                    <?php if ($sliderProductItem['description']): ?>
                                        <div class="slider-item-description">
                                            <p class="to-crop" data-description="<?= esc_attr($sliderProductItem['description']); ?>"><?= $sliderProductItem['description']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                    <div class="slider-item-price">
                                        <?php if ($sliderProductItem['price'] != $sliderProductItem['regular_price']): ?>
                                            <p class="priced"
                                               style="color: #F13C54;"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                            <p class="std-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['regular_price'], 2, '.', ' '); ?></p>
                                        <?php else: ?>
                                            <p><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end full-width-products-slider products category slider without image -->
    <?php endif; ?>


    <?php

    $exclude = getUncategorizedTerms();
    $currentParent = getMainParentCat($categoryID);
    $exclude[] = $currentParent;
    $rootCats = get_terms([
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'parent' => 0,
        'exclude' => $exclude,
        'fields' => 'ids'
    ]);

    $rootCats[] = $currentParent;

    $interestingOffersIDs = array();

    for($i = 0; $i < 2; $i++){
        foreach ($rootCats as $rootCat){
            $query = array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'exclude' => $interestingOffersIDs,
                'orderby' => 'rand',
                'fields' => 'ids',
                'numberposts' => 3,
                'meta_query' => array(
                    array(
                        'key'     => '_price',
                        'value'   => '',
                        'compare' => '!=',
                    )
                ),
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'term_id',
                        'terms' => $rootCat,
                    )
                )
            );
            $productIDs = get_posts($query);
            if(is_array($productIDs) && count($productIDs)){
                foreach ($productIDs as $productID){
                    $interestingOffersIDs[] = $productID;
                }
            }
        }
    }

    if(count($interestingOffersIDs) < 9){
        $addedCount = 9 - count($interestingOffersIDs);
        $query = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'exclude' => $interestingOffersIDs,
            'orderby' => 'rand',
            'fields' => 'ids',
            'numberposts' => $addedCount,
            'meta_query' => array(
                array(
                    'key'     => '_price',
                    'value'   => '',
                    'compare' => '!=',
                )
            )
        );
        $productIDs = get_posts($query);
        if(is_array($productIDs) && count($productIDs)){
            foreach ($productIDs as $productID){
                $interestingOffersIDs[] = $productID;
            }
        }
    }
    ?>
    <?php $interestingOffersItems = productsInfoFromArray($interestingOffersIDs, $imageStyle = 'white', true); ?>
    <?php if(is_array($interestingOffersItems) && count($interestingOffersItems)): ?>
    <!-- full-width-products-slider products category slider without image -->
    <div class="full-width-products-slider-container border-bottom-title full-width-products-slider-with-only-title" style="color: ">

        <div class="container example-container"></div>

        <div class="slider-with-only-title-container slider-full-container">
            <div class="info">
                <h3>
                    <?=$interestingOffers?>
                    <span class="info-bottom-el"></span>
                </h3>
            </div>
        </div>

        <div class="sl-container slider-full-container">
            <div class="full-width-products-slider">

                <div class="full-width-products-slider-self">
                    <div class="left-arr products-slider-arr" style="background: #3BCC81">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                            <path fill="#fff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#fff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="right-arr products-slider-arr not-selected" style="background: #3BCC81">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                            <path fill="#fff" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#fff" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="products-slider-container">
                        <div class="products-slider products-slider-wide">

                            <?php foreach ($interestingOffersItems as $sliderProductItem): ?>
                                <div class="products-slider-item <?php if($sliderProductItem['colors']): echo 'has-colors'; endif; ?>">
                                    <div class="slider-item-img white_with_border <?php echo $sliderProductItem['currentImageStyle']; ?>"
                                         style="background-image: url('<?php echo $sliderProductItem['image'] ?>')">
                                        <div data-id="<?php echo $sliderProductItem['id'] ?>" class="add-favorite-button add-favorite <?php if('dark' != $sliderProductItem['favorite_style'] && $sliderProductItem['favorite_style']): echo $sliderProductItem['favorite_style']; else: echo 'dark'; endif; ?> <?php if (getFavoriteStatus($sliderProductItem['id'])): echo 'active'; endif; ?>">
                                            <svg xml:space="preserve" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.24264 12.2426L12 19L18.7574 12.2426C19.553 11.447 20 10.3679 20 9.24264C20 6.8995 18.1005 5 15.7574 5C14.6321 5 13.553 5.44699 12.7574 6.24264L12 7L11.2426 6.24264C10.447 5.44699 9.36786 5 8.24264 5C5.8995 5 4 6.8995 4 9.24264C4 10.3679 4.44699 11.447 5.24264 12.2426Z" stroke-width="2"/>
                                            </svg>
                                        </div>
                                        <a class="item-link" href="<?php echo $sliderProductItem['link']; ?>"></a>
                                        <?php echo $sliderProductItem['label']; ?>
                                    </div>
                                    <div class="slider-item-name">
                                        <a href="<?php echo $sliderProductItem['link']; ?>"><?php echo $sliderProductItem['name']; ?></a>
                                    </div>
                                    <?php if($sliderProductItem['colors']): ?>
                                        <?php echo $sliderProductItem['colors']; ?>
                                    <?php endif; ?>
                                    <?php if ($sliderProductItem['description']): ?>
                                        <div class="slider-item-description">
                                            <p class="to-crop" data-description="<?= esc_attr($sliderProductItem['description']); ?>"><?= $sliderProductItem['description']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                    <div class="slider-item-price">
                                        <?php if ($sliderProductItem['price'] != $sliderProductItem['regular_price']): ?>
                                            <p class="priced"
                                               style="color: #F13C54;"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                            <p class="std-price"><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['regular_price'], 2, '.', ' '); ?></p>
                                        <?php else: ?>
                                            <p><?php echo get_woocommerce_currency_symbol(); ?> <?php echo number_format($sliderProductItem['price'], 2, '.', ' '); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end full-width-products-slider products category slider without image -->
    <?php endif; ?>


    <?php
    $primaryRelatedCategories = array();
    $term = get_term($categoryID, 'product_cat');
    $relatedCategories = get_field('related_categories', $term);
    if(is_array($relatedCategories) && count($relatedCategories)){
        $primaryRelatedCategories = $relatedCategories;
    }
    $slider_style = 'colored';
    ?>


    <?php $sliderTermItems = getCategoryGroup($categoryID, $slider_style, $primaryRelatedCategories); ?>
    <?php if(is_array($sliderTermItems) && count($sliderTermItems)): ?>
    <!-- full-width-products-slider products category slider with image -->
    <div class="full-width-products-slider-container border-bottom-title full-width-products-slider-with-only-title" style="color: ">

        <div class="container example-container"></div>

        <div class="slider-with-only-title-container slider-full-container single-page-categories">
            <div class="info">
                <h3>
                    <?=$relatedCategoriesTitle?>
                    <span class="info-bottom-el"></span>
                </h3>
            </div>
        </div>

        <div class="sl-container slider-full-container single-page-categories">
            <div class="full-width-products-slider">

                <div class="full-width-products-slider-self">
                    <div class="left-arr products-slider-arr" style="background: #fff">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                            <path fill="#303133" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#303133" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="right-arr products-slider-arr not-selected" style="background: #fff">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.99 8.6">
                            <path fill="#303133" d="M15.08,3.3a1,1,0,1,1,0,2Zm-14,2a1,1,0,0,1,0-2Zm14,0h-14v-2h14Z"/>
                            <path fill="#303133" d="M19.79,4.1,14.34.2a.8.8,0,0,0-1.26.65v6.9a.8.8,0,0,0,1.26.65l5.45-3.9A.24.24,0,0,0,19.79,4.1Z"/>
                        </svg>
                    </div>
                    <div class="products-slider-container single-page-categories">
                        <div class="products-slider products-slider-wide single-page-categories">
                            <?php foreach ($sliderTermItems as $sliderTermItem): ?>
                                <div class="products-slider-item">
                                    <?php
                                    $slide_style = $slider_style;
                                    if ($slider_style != $sliderTermItem['image_style']):
                                        $slide_style = $sliderTermItem['image_style'];
                                    endif; ?>
                                    <div class="slider-item-img <?= $slide_style ?>" style="background-image: url('<?php echo $sliderTermItem['image'] ?>')">
                                        <a class="item-link" href="<?php echo $sliderTermItem['link']; ?>"></a>
                                    </div>
                                    <div class="slider-item-name">
                                        <a style="font-weight: 700; text-transform: uppercase;" href="<?= $sliderTermItem['link'] ?>"><?= $sliderTermItem['name'] ?></a>
                                    </div>
                                    <?php if ($sliderTermItem['short_description']): ?>
                                        <div class="slider-item-description">
                                            <p class="no-crop"><?= $sliderTermItem['short_description'] ?></p>
                                        </div>
                                    <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end full-width-products-slider products category slider without image -->
    <?php endif; ?>


    <!-- bottom-categories-menu -->
    <div class="container bottom-categories-menu-container">

        <nav class="bottom-categories-menu-self">

            <div class="toggle-main-menu">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'header_main_menu',
                ));
                ?>
            </div>

            <div class="toggle-categories-menu">
                <div class="toggle-categories-menu-self">

                    <?php
                    if(file_exists($_SERVER['DOCUMENT_ROOT'].'/'.'wp-content/themes/avior_swiss/template-parts/bottom-categories-menu.php')){
                        include $_SERVER['DOCUMENT_ROOT'].'/'.'wp-content/themes/avior_swiss/template-parts/bottom-categories-menu.php';
                    }
                    ?>

                </div>
            </div>

        </nav>

    </div>
    <!-- end bottom-categories-menu -->
</div>


