<div class="header-cart-container cart-n-empty active wishlist-n-empty">
    <div style="position: relative;">
        <div class="pre-loader local-loader" style="display:none;">
            <div class="dank-ass-loader">
                <div class="row">
                    <div class="arrow up outer outer-18"></div>
                    <div class="arrow down outer outer-17"></div>
                    <div class="arrow up outer outer-16"></div>
                    <div class="arrow down outer outer-15"></div>
                    <div class="arrow up outer outer-14"></div>
                </div>
                <div class="row">
                    <div class="arrow up outer outer-1"></div>
                    <div class="arrow down outer outer-2"></div>
                    <div class="arrow up inner inner-6"></div>
                    <div class="arrow down inner inner-5"></div>
                    <div class="arrow up inner inner-4"></div>
                    <div class="arrow down outer outer-13"></div>
                    <div class="arrow up outer outer-12"></div>
                </div>
                <div class="row">
                    <div class="arrow down outer outer-3"></div>
                    <div class="arrow up outer outer-4"></div>
                    <div class="arrow down inner inner-1"></div>
                    <div class="arrow up inner inner-2"></div>
                    <div class="arrow down inner inner-3"></div>
                    <div class="arrow up outer outer-11"></div>
                    <div class="arrow down outer outer-10"></div>
                </div>
                <div class="row">
                    <div class="arrow down outer outer-5"></div>
                    <div class="arrow up outer outer-6"></div>
                    <div class="arrow down outer outer-7"></div>
                    <div class="arrow up outer outer-8"></div>
                    <div class="arrow down outer outer-9"></div>
                </div>
            </div>
        </div>
        <div class="hide-block v-center" style="font-size: 26px;">
            <?=__('Hide','avior')?>
        </div>

        <div class="cart-list">
            <div class="pre-loader local-loader add_to_cart_loader" style="opacity: 0">
                <div class="messages">
                    <div class="success" id="#success" style="display: block;">
                        <span class="product_name"></span> <?=__('successfully added','avior')?>
                    </div>
                </div>
            </div>
            <div class="shop_table">
                <h2 class="bold" style="text-align: left;font-size: 26px;margin-top: 2px;"><?=__('Wish list','avior')?></h2>
                <div class="clear" style="    margin-bottom: 7px;">
                    <div class="left">
                        <h3>
                            <span class="cart-items-count-t regular">
                                <?php
                                if ( !is_user_logged_in() ) {
                                    if (isset($_COOKIE['wishlist'])) {
                                        $arr = explode(",", $_COOKIE['wishlist']);
                                        $arr = array_unique($arr);
                                        echo count($arr);
                                    }
                                } else {
                                    global $wpdb;
                                    $user_id = get_current_user_id();
                                    $table_name = $wpdb->prefix . 'avior_wish_list';
                                    $ids = $wpdb->get_results("SELECT product_id FROM $table_name WHERE user_id = $user_id", ARRAY_N);
                                    if (!empty($ids)) {
                                        $args = array(
                                            'post_status' => 'publish',
                                            'post_type' => 'product',
                                            'post__in' => array_column($ids, 0),
                                            'posts_per_page' => -1,
                                        );
                                        $postslist = new WP_Query($args);
                                        echo $postslist->post_count;
                                    }
                                }
                                ?>
                            </span>
                            <?=__('Artikel im WUNSCHLISTE','avior')?></h3>
                    </div>
                    <div class="right v-center regular">
                        <a class="v-center" href="<?=wc_get_cart_url()?>"><?=__('Bearbeiten','avior')?><img src="<?=get_template_directory_uri()?>/assets/img/checkout-cart.svg" alt="cart"></a>

                    </div>
                </div>
            </div>
            <div class="line" style="background-color: #979797;"></div>
            <div class="cccc-items">
                <?php
                global $wish_list;
                $wish_list = 'added';
                if ( !is_user_logged_in() ) {
                    if( isset($_COOKIE['wishlist']) ){
                        global $wpdb;
                        $arr = explode(",", $_COOKIE['wishlist']);
                        $arr = array_unique($arr);
                        $args = array(
                            'post_status' => 'publish',
                            'post_type' => 'product',
                            'post__in' => $arr,
                            'posts_per_page' => -1,
                        );
                        $postslist = new WP_Query($args);

                        echo '<div class="grid grid-2">';
                        if ($postslist->have_posts()) :
                            global $colors;
                            $tags = get_terms('pa_color', array('hide_empty' => true,));
                            foreach ($tags as $tag) {
                                $colors[$tag->slug] = $tag->description;
                            }
                            while ($postslist->have_posts()) :
                                $postslist->the_post();
                                get_template_part('template-parts/single-product');
                            endwhile;
                        endif;
                        echo '</div>';
                    }
                } else {
                    global $wpdb;
                    $user_id = get_current_user_id();
                    $table_name = $wpdb->prefix . 'avior_wish_list';
                    $ids = $wpdb->get_results("SELECT product_id FROM $table_name WHERE user_id = $user_id", ARRAY_N);
                    if (empty($ids)) { ?>
                        <?php // _e( 'No order has been made yet.', 'woocommerce' );
                        ?>
                        <div class="cart-actions">
                            <a class="reverse"
                               href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>"><?php _e('Go shop') ?></a>
                        </div>
                        <?php
                    } else {

                        $args = array(
                            'post_status' => 'publish',
                            'post_type' => 'product',
                            'post__in' => array_column($ids, 0),
                            'posts_per_page' => -1,
                        );
                        $postslist = new WP_Query($args);

                        ?>
                        <?php
                        echo '<div class="grid grid-2">';
                        if ($postslist->have_posts()) :
                            global $colors;
                            $tags = get_terms('pa_color', array('hide_empty' => true,));
                            foreach ($tags as $tag) {
                                $colors[$tag->slug] = $tag->description;
                            }
                            while ($postslist->have_posts()) :
                                $postslist->the_post();
                                get_template_part('template-parts/single-product');
                            endwhile;
                        endif;
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
        <?php
        if (!empty($ids) || !empty($_COOKIE['wishlist'])):?>
        <div class="cart-actions">
            <a class="reverse" href="<?=wc_get_account_endpoint_url( 'wish-list' )?>"><?php _e('Wish list', 'avior')?></a>
            <a class="bold" style="margin-top: 8px; margin-bottom: 40px;" href="<?=wc_get_checkout_url()?>"><?php _e('WARNERKORB', 'avior')?></a>
        </div>
        <?php endif; ?>
    </div>
</div>