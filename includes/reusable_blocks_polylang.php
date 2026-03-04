<?php

function pll_translate_reusable_block($content) {
    global $polylang;

    if ( is_singular() && in_the_loop() && is_main_query() && !empty($polylang) && function_exists('pll_current_language')) {
        $lang = pll_current_language();
        $blocks = parse_blocks( $content );
        $updated = false;

        foreach ( $blocks as $index => $block ) {
            if($block['blockName'] === 'core/block') {
                $id = $block['attrs']['ref'];
                $translations = $polylang->model->post->get_translations($id);
                $translated_id = $translations[$lang] ?? null;

                if(!empty($translated_id) && $id !== $translated_id) {
                    $updated = true;
                    $blocks[$index]['attrs']['ref'] = $translated_id;
                }
            }
        }

        if($updated) {
            $content = serialize_blocks($blocks);
        }
    }

    return $content;
}

add_filter('the_content', 'pll_translate_reusable_block', -10);
