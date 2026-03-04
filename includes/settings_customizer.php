<?php

function avior_options_register($wp_customize)
{
    $wp_customize->add_section(
        'avior_settings',
        array(
            'title' => 'Avior settings',
            'capability' => 'edit_theme_options',
            'description' => ""
        )
    );

    $wp_customize->add_setting(
        'region_code',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'region_code',
        array(
            'type' => 'text',
            'label' => "Region code",
            'section' => 'avior_settings',
            'settings' => 'region_code'
        )
    );

    $wp_customize->add_setting(
        'zoe_orders_admin',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'zoe_orders_admin',
        array(
            'type' => 'text',
            'label' => "Zoe orders (admin email)",
            'section' => 'avior_settings',
            'settings' => 'zoe_orders_admin'
        )
    );

    $wp_customize->add_setting(
        'zoe_orders_admin',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'zoe_orders_admin',
        array(
            'type' => 'text',
            'label' => "Zoe orders (admin email)",
            'section' => 'avior_settings',
            'settings' => 'zoe_orders_admin'
        )
    );

    $wp_customize->add_setting(
        'proven_expert_rating',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'proven_expert_rating',
        array(
            'type' => 'text',
            'label' => "Proven expert rating",
            'section' => 'avior_settings',
            'settings' => 'proven_expert_rating'
        )
    );

    $wp_customize->add_setting(
        'proven_expert_reviews_count',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'proven_expert_reviews_count',
        array(
            'type' => 'number',
            'label' => "Proven expert reviews count",
            'section' => 'avior_settings',
            'settings' => 'proven_expert_reviews_count'
        )
    );

    $wp_customize->add_setting(
        'estimated_delivery_time',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'estimated_delivery_time',
        array(
            'type' => 'number',
            'label' => "Estimated delivery time (days)",
            'section' => 'avior_settings',
            'settings' => 'estimated_delivery_time'
        )
    );
    $wp_customize->add_setting(
        'estimated_delivery_gap',
        array(
            'default' => '',
            'type' => 'option'
        )
    );
    $wp_customize->add_control(
        'estimated_delivery_gap',
        array(
            'type' => 'number',
            'label' => "Estimated delivery gap (days)",
            'section' => 'avior_settings',
            'settings' => 'estimated_delivery_gap'
        )
    );

}
add_action('customize_register', 'avior_options_register');
