<?php

function ___sanitize_term_translation_name ($value) {
    return sanitize_text_field ($value);
}
function ___get_term_translation_name($term_id, $lang = false) {
    $value = get_term_meta( $term_id, '_term_translation_name_'.$lang, true );
    $value = ___sanitize_term_translation_name( $value );
    return $value;
}
$languages = getLanguages();


function ___save_term_translation_name($term_id) // посмотреть подобный хук, не работает создание
{
    if ( ! isset( $_POST['term_translation_name_nonce'] ) || ! wp_verify_nonce( $_POST['term_translation_name_nonce'], basename( __FILE__ ) ) )
        return;

    global $languages;
    if ($languages):
        foreach ($languages as $slug => $language):
            $new_value = isset($_POST['_term_translation_name_' . $slug]) ? ___sanitize_term_translation_name($_POST['_term_translation_name_' . $slug]) : '';
            update_term_meta($term_id, '_term_translation_name_' . $slug, $new_value);
            ?>
        <?php
        endforeach;
    endif;
    $color = isset($_POST['color_code']) ? ___sanitize_term_translation_name($_POST['color_code']) : '';
    update_term_meta($term_id, 'color_code', $color);
    $border_color_code = isset($_POST['border_color_code']) ? ___sanitize_term_translation_name($_POST['border_color_code']) : '';
    update_term_meta($term_id, 'border_color_code', $border_color_code);
}

if(function_exists('wc_get_attribute_taxonomies')){
    $attribute_taxonomies = wc_get_attribute_taxonomies();
    foreach ($attribute_taxonomies as $taxonomy){

        $name = $taxonomy->attribute_name;
        add_action('init', function(){
            global $languages;
            foreach ($languages as $slug => $language):
                register_meta( 'term', '_term_translation_name_'.$slug, array(
                    'type'              => 'string',
                    'description'       => '',
                    'single'            => true,
                    'sanitize_callback' => null,
                    'auth_callback'     => null,
                    'show_in_rest'      => false,
                ));
            endforeach;
        });

        add_action('pa_' . $name . '_edit_form_fields', function ($term) {
            wp_nonce_field(basename(__FILE__), 'term_translation_name_nonce');
            global $languages;
            if ($languages): ?>
                <?php foreach ($languages as $slug => $language):
                    $value = ___get_term_translation_name($term->term_id, $slug);
                    if (!$value) $value = ""; ?>

                    <tr class="form-field term-meta-text-wrap">
                        <th scope="row"><label for="_term_translation_name_<?php echo $slug; ?>"><?php _e($language . ' Name'); ?></label>
                        </th>
                        <td>
                            <input type="text" name="_term_translation_name_<?php echo $slug; ?>"
                                   id="_term_translation_name_<?php echo $slug; ?>" value="<?php echo esc_attr($value); ?>"
                                   class="term-meta-text-field"/>
                        </td>
                    </tr>

                <?php endforeach; ?>
            <?php endif; ?>


            <?php if($term->taxonomy == 'pa_color'): ?>

                <tr class="attribute-color-picker">
                    <th scope="row"><label for="_term_color">Color code</label>
                    </th>
                    <td>
                        <?php
                        $color = get_term_meta( $term->term_id, 'color_code', true );
                        if(!$color){
                            $color = '#303133';
                        }
                        ?>
                        <input type="text" name="color_code" value="<?php echo $color; ?>" class="av-color-field" data-default-color="#303133" />
                    </td>
                </tr>

                <tr class="attribute-color-picker">
                    <th scope="row"><label for="_term_color">Element border color code</label>
                    </th>
                    <td>
                        <?php
                        $border_color = get_term_meta( $term->term_id, 'border_color_code', true );
                        if(!$border_color){
                            $border_color = '#303133';
                        }
                        ?>
                        <input type="text" name="border_color_code" value="<?php echo $border_color; ?>" class="av-color-field" data-default-color="#303133" />
                    </td>
                </tr>

            <?php endif; ?>

        <?php });

        add_action( 'edit_pa_'.$name,   '___save_term_translation_name');
    }
}


function createOrUpdateAviorTranslations($id, $data){
    $name = '';
    if($data && array_key_exists('attribute_name', $data)){
        $name = $data['attribute_name'];
    }
    global $languages;
    global $wpdb;
    $attr_id = $id;
    if($name){
        foreach ($languages as $slug => $language){
            if(isset($_POST['attr_name_'.$slug])){
                $metaKey = 'attr_name_'.$slug.'_'.$name;
                $metaKey = sanitize_text_field($metaKey);
                $metaValue = $_POST['attr_name_'.$slug];
                $metaValue = sanitize_text_field($metaValue);

                if($wpdb->get_results( "SELECT * FROM wp_avior_translations where translation_key = '{$metaKey}'" )){
                    $translationQuery = "UPDATE `wp_avior_translations` SET `translation_value` = '{$metaValue}' WHERE `translation_key` = '{$metaKey}';";
                    $wpdb->query( $translationQuery );
                } else {
                    $translationQuery = "INSERT INTO `wp_avior_translations` (`ID`, `translation_key`, `translation_value`) VALUES (NULL, '{$metaKey}', '{$metaValue}');";
                    $wpdb->query( $translationQuery );
                }
            }
        }
    }

}

add_action('woocommerce_attribute_added', 'createOrUpdateAviorTranslations', 10, 3);
add_action('woocommerce_attribute_updated', 'createOrUpdateAviorTranslations', 10, 3);

function createAviorTranslationsTable( $table_name ){
    global $wpdb;
    $query = $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table_name ) );
    if ( $wpdb->get_var( $query ) === $table_name ) {
        return true;
    } else {
        $create_query = "CREATE TABLE `wp_avior_translations` (
        `ID` int NOT NULL AUTO_INCREMENT,
        `translation_key` varchar(100) NOT NULL,
        `translation_value` varchar(500) DEFAULT NULL,
        PRIMARY KEY (`ID`)
        );";
        $wpdb->query( $create_query );

        $indexQuery = "ALTER TABLE `wp_avior_translations` ADD INDEX(`translation_key`);";
        $wpdb->query( $indexQuery );
        if($wpdb->get_var( $query ) === $table_name){
            return true;
        } else {
            return false;
        }
    }
}
createAviorTranslationsTable('wp_avior_translations');