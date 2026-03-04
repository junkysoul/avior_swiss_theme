<a href="<?=wc_get_cart_url()?>">
    <img src="<?=get_template_directory_uri()?>/assets/img/cart-sda.svg" alt="cart">
</a>
<?php if( WC()->cart->get_cart_contents_count() > 0){ ?>
    <span class="cart-items-count"><?=WC()->cart->get_cart_contents_count()?></span>
    <div class="header-cart-container cart-n-empty cneah">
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
                <?=__('Hide', 'avior')?>
            </div>
            <div class="cart-list">
                <div class="shop_table">
                        <h2 class="bold" style="text-align: left;font-size: 26px;margin-top: 50px;"><?=__('BESTELLDETAILS', 'avior')?></h2>
                        <div class="clear" style="    margin-bottom: 7px;">
                            <div class="left">
                                <h3><span class="cart-items-count-t regular"><?=WC()->cart->get_cart_contents_count()?></span> <?=__('Artikel im Warekorb', 'avior')?></h3>
                            </div>
                            <div class="right v-center regular">
                                <a class="v-center" href="<?=wc_get_cart_url()?>"><?=__('Bearbeiten', 'avior')?><img src="<?=get_template_directory_uri()?>/assets/img/checkout-cart.svg" alt="cart"></a>
                            </div>
                        </div>
                </div>

                <div class="cccc-items">
                <?php
                foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
                    $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                    $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
                    if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
                        $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                        ?>

                        <div class="cart-item">
                            <div class="thumbnail">
                                <?php
                                $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
                                if ( ! $product_permalink ) {
                                    echo $thumbnail; // PHPCS: XSS ok.
                                } else {
                                    printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
                                }
                                ?>
                            </div>
                            <div class="info">
                                <h3 class="regular">
                                    <?php
                                    echo $_product->get_name();
                                    ?>
                                </h3>
                                <div class="clear">
                                    <span class="left"><?php _e('Menge', 'avior')?>:</span>
                                    <span class="right"><?=$cart_item['quantity']?>
                                </span>
                                </div>
                                <div class="clear">
                                    <span class="left"><?php _e('Preis', 'avior')?>:</span>
                                    <span class="right">
                                    <?php
                                    echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                                    ?>
                                </span>
                                </div>
                                <div class="clear">
                                    <span class="left remove_from_cart" product-id="<?=$cart_item_key?>" style="color:red;"><?php _e('Remove', 'avior')?></span>
                                </div>

                            </div>
                        </div>

                        <?php
                    }
                }
                ?>
                </div>
            </div>
            <div class="cart-actions">
                <div class="cart-price clear" style="font-size:18px">
                    <h3 class="left regular" style="text-transform: uppercase;"><?php _e('Bestellsumme', 'avior')?></h3>
                    <h3 class="cart-count right bold"><?=WC()->cart->get_cart_total()?></h3>
                </div>
                <a class="reverse bold" href="<?=wc_get_checkout_url()?>"><?php _e('CHECKOUT', 'avior')?></a>
                <a class="bold" style="margin-top: 8px; margin-bottom: 40px;" href="<?=wc_get_cart_url()?>"><?php _e('WARNERKORB', 'avior')?></a>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="header-cart-container cart-n-empty cneah">
        <div style="position: relative;">
            <div class="hide-block v-center" style="font-size: 26px;">
                <?=__('Hide', 'avior')?>
            </div>
            <div class="cart-actions">
                <div class="cart-price clear" style="font-size:18px">
                    <h3 class="left regular" style="text-transform: uppercase;"><?php _e('Bestellsumme', 'avior')?></h3>
                    <h3 class="cart-count right bold"><?=WC()->cart->get_cart_total()?></h3>
                </div>
                <a class="reverse bold" href="<?=wc_get_checkout_url()?>"><?php _e('CHECKOUT', 'avior')?></a>
                <a class="bold" style="margin-top: 8px; margin-bottom: 40px;" href="<?=wc_get_cart_url()?>"><?php _e('WARNERKORB', 'avior')?></a>
            </div>
        </div>
    </div>
<?php } ?>