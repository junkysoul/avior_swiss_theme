<?php
/**
 * The main template file
 *
 */


if (is_product_category()) {
    $categoryID = get_queried_object()->term_id;
    $queryParams = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'numberposts' => -1,
        'post_per_page' => -1,
        'fields' => 'ids',
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $categoryID,
            )
        )
    );

    $ids = get_posts($queryParams);
    if ((is_array($ids) && count($ids)) == 0 || !$ids) {
        wp_redirect('/404');
    }
}


get_header();
?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">

            <?php if (is_product()): ?>

                <?php get_template_part('woocommerce/avior-single-product'); ?>

            <?php elseif (is_product_category()): ?>

                <?php

                $category = get_queried_object();
                $taxonomy = $category->taxonomy;
                $term_id = $category->term_id;

                $gridCategoryPageTerm = $term_id;

                $term = get_term($term_id, 'product_cat');

                $pageForShowID = '';
                $pageObjectsArray = get_field('page_for_show', $term);

                $templateType = get_field('template_type', $term);

                if (is_array($pageObjectsArray) && count($pageObjectsArray)) {
                    $pageForShowID = $pageObjectsArray[0];
                }

                if($templateType == 'grid'){

                    get_template_part('template-parts/default-category-template');

                } else if ($pageForShowID):

                    $args = array(
                        'post_type' => 'category_page',
                        'post_status' => 'publish,private,future,pending',
                        'posts_per_page' => 1,
                        'include' => $pageForShowID
                    );

                    global $post;

                    $post = get_post($pageForShowID);

                    setup_postdata($pageForShowID);

                    $content_markup = '';
                    $blocks = parse_blocks(get_the_content());
                    foreach ($blocks as $block) {
                        $content_markup .= render_block($block);
                    }

                    echo $content_markup;

                    wp_reset_postdata(); ?>

                <?php else: ?>

                    <?php echo '<div class="container" style="margin-top: 60px; margin-bottom: 60px;">Page for show is not defined</div>'; ?>

                <?php endif; ?>

            <?php else: ?>

                <?php $object = get_queried_object(); ?>

                <?php

                the_content();

                ?>

            <?php endif; ?>

        </main>
    </div>

<?php
get_footer();
