<?php
global $product, $wish_list, $color_filter,$colors;

if (!$colors) {
    $tags = get_terms( 'pa_color', array( 'hide_empty' => true,) );
    foreach ( $tags as $tag ) {
        $colors[$tag->slug] = $tag->description;
    }
}
if ($product->is_on_sale()) {
    $price = "<span class='sale price regular'>".wc_price($product->get_sale_price())."</span>";
} else {
    $price = "<span class='price regular'>".wc_price($product->get_price())."</span>";
}

if($product->is_type('variable')){
    $sale_price     =  $product->get_variation_sale_price( 'min', true );
    if ($sale_price && $product->is_on_sale()) {
        $price = "<span class='sale price regular'>".wc_price($sale_price)."</span>";
    } else {
        $regular_price  =  $product->get_variation_regular_price( 'min', true );
        $price = "<span class='price regular'>".wc_price($regular_price)."</span>";
    }
}
?>
<div class="product-cart-item regular">
    <a href="<?php the_permalink() ?>">
        <div class="thumbnail" onclick="location.href = '<?php the_permalink() ?>';" >
            <?php
            if ($product->is_type( 'variable' )):
                $available_variations = $product->get_available_variations(); //dd($available_variations);
                global $colors;
                $product_colors = '';
                foreach ($available_variations as $variation) {
                    if (!empty($color_filter)) {
                        if ($color_filter->slug == $variation['attributes']['attribute_pa_color']) {
                            $thumb = "<img src='{$variation['image']['src']}'>";
                        }
                    } else {
                        $thumb = get_the_post_thumbnail();
                    }
                    $c = $variation['attributes']['attribute_pa_color'];
                    $wh = '';
                    if ($colors[$c] == '#fff') $wh = 'border';
                    $product_colors .=  '<span class="color-option '.$wh.'" style="background:'.$colors[$c].'"></span>';
                }
                if ($thumb) {
                    echo $thumb;
                }
                echo '<div class="colors-list">';
                echo $product_colors;
                echo '</div>';
            else:
                the_post_thumbnail();
            endif;
            ?>
        </div>
    </a>

    <div class="uz-cart-item">
        <h3 class="product-title">
            <a href="<?php the_permalink() ?>"><?php the_title() ?></a>
        </h3>
<div>
    <h4 class="light product-category">
        <?php avior_get_category()?>
    </h4>
    <div class="line dark"></div>
    <h5>
        <?=$price?>
    </h5>
    <div class="products-actions">
        <a href="/" class="add_to_cart archive-add-to-cart active" product-id="<?php the_ID()?>">
            <svg class="on_normal" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px" height="50px" viewBox="0 0 50 50" version="1.1">
                <g id="icon_buy_a" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g id="Group">
                        <circle id="Oval" fill-opacity="0.15" fill="#24272A" cx="25" cy="25" r="25"/>
                        <g id="Group-3" transform="translate(15.384615, 14.423077)">
                            <g id="shopping-cart-(8)"/>
                        </g>
                        <rect id="Rectangle" fill="#323E48" fill-rule="nonzero" x="19.1018055" y="33.4072978" width="1.59308147" height="2.16962525"/>
                        <rect id="Rectangle" fill="#323E48" fill-rule="nonzero" x="28.6602943" y="33.4072978" width="1.59308147" height="2.16962525"/>
                        <path d="M21.0207813,29.856887 C20.9766106,29.856887 20.9022087,29.789095 20.8965458,29.7431641 L19.2314753,16.2169502 C19.1077624,15.2118349 18.244996,14.4230769 17.2651379,14.4230769 L15.3846154,14.4230769 L15.3846154,16.3462688 L17.2651379,16.3462688 C17.3080453,16.3462688 17.3821424,16.4140157 17.3878053,16.4599917 L19.0528758,29.9862056 C19.1767628,30.9927633 20.0411411,31.7800789 21.0208249,31.7800789 L30.2533758,31.7800789 L30.2533758,29.856887 L21.0207813,29.856887 Z" id="Path" fill="#323E48" fill-rule="nonzero"/>
                        <path d="M31.5954006,18.2199211 L18.0397512,18.2199211 L18.0397512,20.1601151 L31.5954006,20.1601151 C32.0150651,20.1601151 32.1886729,20.3953467 32.0822428,20.8161988 L31.051357,24.8916658 C30.8970052,25.5018672 30.2237905,26.0430407 29.6201061,26.0430407 L22.8248771,26.0430407 L22.8248771,27.9832347 L29.6201061,27.9832347 C31.0675633,27.9832347 32.4787742,26.8488212 32.8485565,25.3869571 L33.8794423,21.3114901 C34.29719,19.6600037 33.2344144,18.2199211 31.5954006,18.2199211 Z" id="Path" fill="#323E48" fill-rule="nonzero"/>
                    </g>
                </g>
            </svg>
            <svg class="on_active" style="display: none;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px" height="50px" viewBox="0 0 50 50" version="1.1">
                <g id="icon_buy_b" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g id="Group-4" fill="#FEAA61">
                        <circle id="Oval-Copy-4" cx="25" cy="25" r="25"/>
                    </g>
                    <g id="Group-3-Copy" transform="translate(15.000000, 14.000000)" fill="#FFFFFF" fill-rule="nonzero">
                        <g id="shopping-cart-(8)">
                            <rect id="Rectangle" x="3.86587771" y="19.7435897" width="1.65680473" height="2.25641026"/>
                            <rect id="Rectangle" x="13.8067061" y="19.7435897" width="1.65680473" height="2.25641026"/>
                            <path d="M5.8616126,16.0511625 C5.81567506,16.0511625 5.73829702,15.9806588 5.7324076,15.9328907 L4.00073431,1.86562822 C3.87207294,0.820308264 2.9747958,0 1.9557434,0 L0,0 L0,2.00011959 L1.9557434,2.00011959 C2.00036715,2.00011959 2.07742806,2.07057638 2.08331749,2.11839136 L3.81499078,16.1856538 C3.94383336,17.2324739 4.84278672,18.0512821 5.86165791,18.0512821 L15.4635108,18.0512821 L15.4635108,16.0511625 L5.8616126,16.0511625 Z" id="Path"/>
                            <path d="M16.8592166,3.94871795 L2.76134122,3.94871795 L2.76134122,5.96651975 L16.8592166,5.96651975 C17.2956677,5.96651975 17.4762198,6.21116054 17.3655325,6.64884671 L16.2934113,10.8873324 C16.1328854,11.5219419 15.4327421,12.0847623 14.8049103,12.0847623 L7.73787215,12.0847623 L7.73787215,14.1025641 L14.8049103,14.1025641 C16.3102659,14.1025641 17.7779252,12.9227741 18.1624988,11.4024353 L19.23462,7.16394965 C19.6690776,5.44640387 18.563791,3.94871795 16.8592166,3.94871795 Z" id="Path"/>
                        </g>
                    </g>
                </g>
            </svg>
        </a>
        <a href="/" class="add_to_wish_list add_to_wishlist <?php if (!is_user_logged_in()) echo 'open_auth_popup';?> <?=$wish_list?>" product-id="<?php the_ID()?>">
            <svg class="on_normal" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px" height="50px" viewBox="0 0 50 50" version="1.1">
                <g id="icon_wishlist_a" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g id="Group-4" fill="#24272A" fill-opacity="0.15">
                        <circle id="Oval-Copy-4" cx="25" cy="25" r="25"/>
                    </g>
                    <g id="Asset-1" transform="translate(13.000000, 16.000000)" fill="#323E48" fill-rule="nonzero">
                        <path d="M11.67,21.26 L10.75,20.7 C7.74227704,18.9412028 5.07904712,16.6506895 2.89,13.94 C1.72540843,12.4697435 0.846889371,10.7941125 0.3,9 C0.0253897977,8.02522411 -0.0594802594,7.00678343 0.05,6 C0.174498805,4.88790981 0.584432632,3.82690461 1.24,2.92 C1.89396128,2.02046608 2.75036143,1.28738756 3.74,0.78 C5.96536123,-0.345536077 8.61536349,-0.235750269 10.74,1.07 C11.0924119,1.28606059 11.4268288,1.53018493 11.74,1.8 C12.0485971,1.5244738 12.3835423,1.27996377 12.74,1.07 C14.2613877,0.126690903 16.0822791,-0.208924369 17.84,0.13 C19.0081544,0.369098504 20.095871,0.902630351 21,1.68 C21.9081234,2.45980377 22.5974263,3.4627394 23,4.59 C23.3031231,5.43197211 23.4323936,6.32666046 23.38,7.22 C23.2204192,9.02771205 22.6120207,10.7669754 21.61,12.28 C19.76,15.35 16.82,18.11 12.61,20.7 L11.67,21.26 Z M7,2 C6.19700263,2.00509302 5.40618509,2.19680636 4.69,2.56 C3.97022865,2.91340029 3.34600911,3.4347265 2.87,4.08 C2.40532037,4.71294408 2.10625316,5.45201823 2,6.23 C1.92639491,6.98921959 1.99420785,7.75550583 2.2,8.49 C2.67862116,10.0284044 3.44184392,11.4632632 4.45,12.72 C6.45368275,15.2001254 8.88958733,17.2972394 11.64,18.91 C15.49,16.52 18.18,14.01 19.84,11.25 C20.6638648,10.0151862 21.1720642,8.5970353 21.32,7.12 C21.3574565,6.49216974 21.2690586,5.8631849 21.06,5.27 L21.06,5.27 C20.7789207,4.46866321 20.292777,3.75496299 19.65,3.2 C18.9951775,2.63868547 18.2062924,2.25630009 17.36,2.09 C16.0991388,1.84842555 14.7935183,2.08743257 13.7,2.76 C13.2232032,3.06023523 12.8005839,3.43890217 12.45,3.88 L11.67,4.88 L10.89,3.88 C10.5398466,3.44126756 10.1170533,3.06582716 9.64,2.77 C8.84795805,2.27453916 7.93420952,2.00802917 7,2 Z" id="Shape"/>
                    </g>
                </g>
            </svg>
            <svg class="on_active" style="display:none;"  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px" height="50px" viewBox="0 0 50 50" version="1.1">
                <g id="icon_wishlist_b" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g id="Group-4">
                        <circle id="Oval-Copy-4" fill="#E11A2F" cx="25" cy="25" r="25"/>
                        <g id="Group-5-Copy-4" transform="translate(14.000000, 17.000000)" fill="#FFFFFF" fill-rule="nonzero">
                            <g id="e-commerce-like-heart-copy">
                                <path d="M21.3978109,3.93244614 C21.0570105,2.97788891 20.4584401,2.11678604 19.6667931,1.44222798 C18.8744047,0.767049181 17.9213408,0.306734052 16.9106482,0.111092096 C16.5298588,0.037373179 16.1383198,0 15.7469334,0 C14.6050229,0 13.4944233,0.316987061 12.5352542,0.916713138 C11.9578339,1.27775175 11.4506016,1.73057512 11.0327667,2.25418491 C10.6150408,1.73158115 10.1081573,1.27961398 9.5313476,0.919281741 C8.57263639,0.32043327 7.4627999,0.00389571511 6.32176152,0.00389571511 C6.32169611,0.00389571511 6.32178333,0.00389571511 6.32173972,0.00389571511 C5.37098706,0.00389571511 4.41676752,0.234427868 3.56249868,0.670512505 C2.70886217,1.10627607 1.96852055,1.740293 1.42158267,2.5040244 C0.861169748,3.28652801 0.51980236,4.16274284 0.406943545,5.10830995 C0.308126669,5.93640627 0.384441555,6.82535709 0.6338168,7.750461 C1.12781396,9.58305248 2.22123185,11.2546139 3.05151601,12.3341765 C4.85679916,14.6814305 7.33901715,16.8120228 10.6400067,18.847748 L11.0343366,19.0909091 L11.4286883,18.847748 C15.4890327,16.343745 18.323106,13.7000528 20.0927828,10.7655733 C21.1105617,9.07791522 21.6407539,7.57442605 21.7137764,6.16920736 C21.7544413,5.3860616 21.6481238,4.63350362 21.3978109,3.93244614 Z" id="Shape"/>
                            </g>
                        </g>
                    </g>
                </g>
            </svg>
        </a>
    </div>
</div>
    </div>
</div>
