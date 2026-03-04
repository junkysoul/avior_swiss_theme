<?php
global $wish_list;
?>
<a href="/" class="add_to_cart archive-add-to-cart <?=$wish_list??''?>" product-id="<?php the_ID()?>">
    <svg xmlns="http://www.w3.org/2000/svg" width="51" height="51" viewBox="0 0 53 53">
        <g>
            <g>
                <path class="cart_icon_bg" fill="#24272a" d="M26 52c14.36 0 26-11.64 26-26S40.36 0 26 0 0 11.64 0 26s11.64 26 26 26z"/>
            </g>
            <g>
                <g>
                    <g>
                        <path class="cart_icon" fill="#fff" d="M19.87 34.74h1.657v2.256H19.87z"/>
                    </g>
                    <g>
                        <path class="cart_icon" fill="#fff" d="M29.81 34.74h1.657v2.256H29.81z"/>
                    </g>
                    <g>
                        <path class="cart_icon" fill="#fff"
                              d="M21.862 31.051c-.046 0-.124-.07-.13-.118l-1.731-14.067C19.872 15.82 18.975 15 17.956 15H16v2h1.956c.044 0 .121.07.127.118l1.732 14.068c.129 1.046 1.028 1.865 2.047 1.865h9.602v-2z"/>
                    </g>
                    <g>
                        <path class="cart_icon" fill="#fff"
                              d="M32.858 18.95H18.76v2.018h14.098c.436 0 .617.244.506.682l-1.072 4.239c-.16.634-.86 1.197-1.488 1.197h-7.067v2.018h7.067c1.505 0 2.973-1.18 3.357-2.7l1.072-4.239c.435-1.717-.67-3.215-2.375-3.215z"/>
                    </g>
                </g>
            </g>
        </g>
    </svg>
</a>