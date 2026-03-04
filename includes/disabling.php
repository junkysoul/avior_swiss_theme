<?php

remove_action( 'pll_save_post', 'sync_posts', 1000 );
remove_action( 'pll_save_post', 'pll_save_post', 1000 );
