<?php

$languageSlug = pll_current_language();

$parentCats  = get_terms( array(
    'taxonomy' => 'product_cat',
    'numbers' => -1,
    'parent' => 0,
    'hide_empty' => true,
    'lang' => array($languageSlug),
    'exclude' => getUncategorizedTerms(),
    'fields' => 'ids',
));

$parentCats = array_slice($parentCats, 0, 3);
$menuData = array();


foreach ($parentCats as $parentCat){

    $menuData[$parentCat]['name'] = get_term($parentCat, 'product_cat')->name;
    $menuData[$parentCat]['link'] = get_term_link($parentCat);

    $term = get_term($parentCat, 'product_cat');
    $additionalPages = get_field('site_pages_to_appear', $parentCat);

    if(is_array($additionalPages) && count($additionalPages)){

        foreach ($additionalPages as $page){

            if(is_array($page) && array_key_exists('page', $page)){
                $page = $page['page'];
                if(is_array($page) && count($page)){
                    $pageID = $page['page'][0];
                    $image = getByKey($page, 'menu_item_image');
                    $pageLink = get_the_permalink($pageID);

                    if(array_key_exists('menu_item_name', $page)){
                        $menuItemName = $page['menu_item_name'];
                    } else {
                        $menuItemName = get_the_title($pageID);
                    }
                    $menuData[$parentCat]['subcategories'][$parentCat] = array(
                        'name' => $menuItemName,
                        'image' => $image,
                        'link' => $pageLink
                    );
                }
            }

        }
    }

    $args = array(
        'taxonomy' => 'product_cat',
        'numbers' => -1,
        'parent' => intval($parentCat),
        'hide_empty' => false,
        'lang' => array($languageSlug),
    );

    $subcategories = get_terms($args);

    if($subcategories && ($parentCat != 63 && $parentCat != 312 && $parentCat != 314 && $parentCat != 403)){

        foreach ($subcategories as $subcategory){

            $name = $subcategory->name;
            $link = get_term_link($subcategory->term_id);
            $image = '';
            $imageID = get_term_meta( $subcategory->term_id, 'thumbnail_id', true );
            if($imageID){
                $image = wp_get_attachment_image_src( $imageID, 'full');
                $image = $image[0];
            }

            $menuData[$parentCat]['subcategories'][$subcategory->term_id] = array(
                'name' => $name,
                'link' => $link,
                'image' => $image
            );

            $args = array(
                'taxonomy' => 'product_cat',
                'numbers' => -1,
                'parent' => $subcategory->term_id,
                'hide_empty' => false,
                'lang' => array($languageSlug),
            );

            $subsubcategories = get_terms($args);

            foreach ($subsubcategories as $subsubcategory){
                $name = $subsubcategory->name;
                $link = get_term_link($subsubcategory->term_id);
                $image = '';

                $imageID = get_term_meta( $subsubcategory->term_id, 'thumbnail_id', true );
                if($imageID){
                    $image = wp_get_attachment_image_src( $imageID, 'full');
                    $image = $image[0];
                }

                $shortDescription = get_field('short_description', $subsubcategory);

                $menuData[$parentCat]['subcategories'][$subcategory->term_id]['subcategories'][$subsubcategory->term_id] = array(
                    'name' => $name,
                    'link' => $link,
                    'image' => $image,
                    'short_description' => $shortDescription
                );
            }
        }

    } /*else {
        $products = get_posts( array(
            'numberposts' => 10,
            'posts_per_page' => -1,
            'post_type' => 'product',
            'post_status' => 'publish',
            'fields' => 'ids',
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $parentCat
                )
            )
        ));
        if($products){
            foreach ($products as $product){
                $name = get_the_title($product);
                $image = get_field('menu_image', $product);
                $link = get_the_permalink($product);
                $menuData[$parentCat]['products'][$product]['name'] = $name;
                $menuData[$parentCat]['products'][$product]['link'] = $link;
                $menuData[$parentCat]['products'][$product]['image'] = $image;
            }
        }
    }*/
}




?>

<a class="menu-shop-title" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php echo get_option('general_general_terms_shop_'.$languageSlug); ?></a>
<?php foreach ($menuData as $item): ?>
    <div class="toggle-categories-menu-item">
        <div class="category-menu-title not-selected">

            <?php /*if($item['subcategories']): */?><!--
                <img src="<?/*= get_template_directory_uri() */?>/icons/menu-arrow.svg" alt="">
            --><?php /*endif; */?>

            <span><a href="<?php echo $item['link']; ?>"><?php echo $item['name']; ?></a></span>

            <!--<a href="<?php /*echo $item['link']; */?>"><?php /*echo get_option('general_general_terms_visit_category_'.$languageSlug); */?></a>-->
        </div>
        <div class="category-menu-body-container">
            <div class="category-menu-body">
                <div class="subcategories-or-products">
                    <?php $items = array();
                    $productsBranch = false;
                    $items = $item['subcategories'];
                    if(is_array($items) && count($items)): ?>

                    <?php foreach ($items as $subItem): ?>

                        <div class="menu-sub-item-body menu-sub-item cl1 <?=$subItem['name']?>">

                            <?php if(array_key_exists('subcategories', $subItem)): ?>
                                <div class="not-selected menu-sub-item-head-toggle menu-sub-item-head <?php if(array_key_exists('subcategories', $subItem)): echo 'active'; endif; ?> <?php if($productsBranch): echo 'product-cat-link'; endif; ?>">
                                    <div class="sub-it-el">
                                        <div class="sub-item-image">
                                            <img src="<?php echo $subItem['image'] ?>" alt="">
                                        </div>
                                        <span class="cat-menu-title"><?php echo $subItem['name'] ?></span>
                                    </div>
                                    <div class="sub-it-el">
                                        <a href="<?php echo $subItem['link'] ?>">
                                            <img src="<?= get_template_directory_uri() ?>/icons/icon_arrow.svg" alt="">
                                        </a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <a href="<?php echo $subItem['link'] ?>" class="not-selected menu-sub-item-head-toggle menu-sub-item-head <?php if(array_key_exists('subcategories', $subItem)): echo 'active'; endif; ?> <?php if($productsBranch): echo 'product-cat-link'; endif; ?>">
                                    <div class="sub-item-image">
                                        <img src="<?php echo $subItem['image'] ?>" alt="">
                                    </div>
                                    <span class="cat-menu-title"><?php echo $subItem['name'] ?></span>
                                </a>
                            <?php endif; ?>

                            <?php if (array_key_exists('subcategories', $subItem)): ?>
                                <div class="menu-sub-item-els-container">
                                    <div class="menu-sub-item-els">
                                        <?php foreach ($subItem['subcategories'] as $subSubItem): ?>
                                            <a href="<?php echo $subSubItem['link'] ?>" class="menu-sub-item-head menu-sub-sub-item-head">
                                                <div class="sub-item-image">
                                                    <img src="<?php echo $subSubItem['image'] ?>" alt="">
                                                </div>
                                                <span class="cat-menu-title">
                                                    <span class="subcat-name"><?php echo $subSubItem['name'] ?></span>
                                                    <?php if($subSubItem['short_description']): ?>
                                                    <span class="subcat-short-desc"><?php echo $subSubItem['short_description'] ?></span>
                                                    <?php endif; ?>
                                                </span>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
