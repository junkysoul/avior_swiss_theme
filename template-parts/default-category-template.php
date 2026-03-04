<?php
/* Default category template */
get_header();
?>

<?php

$search = '';
if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$orderby = '';
$order = '';

if(isset($_GET['orderby'])){
    $orderby = $_GET['orderby'];
}
if(isset($_GET['order'])){
    $order = $_GET['order'];
}

if(!$orderby){
    $orderby = 'total_sales';
}
if(!$order){
    $order = 'desc';
}

if($orderby == 'price'){
    $orderby = '_price';
}

$languageSlug = pll_current_language();

?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">

            <?php

            global $gridCategoryPageTerm;

            $products = queryPosts('', false, false, $orderby, $order, $gridCategoryPageTerm);
            $evenGrid = false;
            if(count($products)%2 != 0){
                $evenGrid = true;
            }
            ?>

            <div class="search-head">
                <div class="container">
                    <div class="search-sort cat-page" data-orderby="<?=$orderby?>" data-order="<?=$order?>" data-s="" data-category="<?=$gridCategoryPageTerm?>">
                        <div class="search-s-buttons">

                            <span class="s-count-sort-title"><?php echo get_option('general_general_terms_sort_by_' . $languageSlug); ?></span>
                            <div class="search-s-cont select-holder">
                                <select class="js-select-sort" name="search_sort">
                                    <option <?php if($orderby == '_price' && $order == 'desc'): echo 'selected'; endif; ?> value="high_price"><?php echo get_option('general_general_terms_high_price_' . $languageSlug); ?></option>
                                    <option <?php if($orderby == '_price' && $order == 'asc'): echo 'selected'; endif; ?> value="low_price"><?php echo get_option('general_general_terms_low_price_' . $languageSlug); ?></option>
                                    <option <?php if($orderby == 'date'): echo 'selected'; endif; ?> value="new"><?php echo get_option('general_general_terms_new_' . $languageSlug); ?></option>
                                    <option <?php if($orderby == 'total_sales'): echo 'selected'; endif; ?> value="bestseller"><?php echo get_option('general_general_terms_bestseller_' . $languageSlug); ?></option>
                                </select>
                                <input type="text" class="js-fake-input-sort">
                            </div>

                        </div>
                        <?php if(count($products) > 0): ?>
                            <?php
                            if(count($products) == 1){
                                $numeral = get_option('general_numerals_result_' . $languageSlug);
                            } else {
                                $numeral = get_option('general_numerals_results_' . $languageSlug);
                            }
                            ?>
                            <div class="search-s-count">
                                <span class="s-count-number"><?php echo count($products); ?></span><span class="s-count-word"><?php echo $numeral; ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="search-sep"></div>
                </div>
            </div>

            <div class="results-container">
                <?php get_template_part( 'template-parts/search-cat-grid', null, array( 'gridProducts' => $products )); ?>
            </div>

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

        </main>
    </div>

<?php
get_footer();

