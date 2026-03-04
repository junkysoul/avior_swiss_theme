<?php

$variationID = $args['variationID'];

$variation = wc_get_product($variationID);
$product = wc_get_product($variation->get_parent_id());
$id = $product->get_id();

setup_postdata($id);
global $product;


$sliderStyle = get_post_meta($variationID, 'slider_style', true);
$sliderStyleClass = '';
$sliderFavoriteClass = 'light';
if($sliderStyle == 'contain'){
    $sliderStyleClass = 'light';
    $sliderFavoriteClass = 'dark';
} else if($sliderStyle == 'contain_with_border'){
    $sliderStyleClass = 'light border';
    $sliderFavoriteClass = 'dark';
}


$sliderImages = get_post_meta($variationID, 'rtwpvg_images', true);
$imageStyles = get_post_meta($variationID, 'image_styles', true);

$notEmptySliderImages = array();
$images = array();

if($sliderImages){
    foreach ($sliderImages as $imageID) {
        $url = wp_get_attachment_image_url( $imageID, 'full' );

        if(array_key_exists($imageID, $imageStyles) && $imageStyles[$imageID] != 'inherit'){
            $size = $imageStyles[$imageID];
        } else {
            $size = $sliderStyle;
        }

        $images[] = array('image' => $url, 'image_styles' => $size);
    }
}

if(count($images) == 6){
    $additionalImages = $images;
    foreach ($additionalImages as $additionalImage){
        $images[] = $additionalImage;
    }
}

$sliderImages = $images;

$productLabel = get_field('show_label', $id);
$labelEl = '';

if($productLabel == 'sale'){

    global $woocommerce;
    $product_variation = new WC_Product_Variation($variationID);
    $regular_price = $product_variation->regular_price;
    $price = $product_variation->price;

    if ($regular_price && $price && $regular_price != $price):
        $sale = ceil((($regular_price - $price) / $regular_price) * 100);
        $labelEl = '<div class="product-label label-sale">SALE ' . $sale . '%</div>';
    endif;

} else if($productLabel == 'new'){
    $labelEl = '<div class="product-label label-new">new</div>';
} else if($productLabel == 'bio'){
    $labelEl = '<div class="product-label label-bio">bio 100%</div>';
}

?>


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

<?php wp_reset_postdata(); ?>



