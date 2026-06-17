<?php

add_action('acf/init', function () {
    if (! function_exists('acf_register_block_type')) {
        return;
    }

    acf_register_block_type([
        'name'        => 'frontpage-hero',
        'title'       => __('Hero', 'theme'),
        'description' => __('Subtitel, description en buttons', 'theme'),
        'category'    => 'layout',
        'icon'        => 'slides',
        'keywords'    => ['hero', 'frontpage', 'cta', 'buttons'],
        'mode'        => 'preview',
        'supports'    => [
            'align'  => ['full', 'wide'],
            'anchor' => true,
            'jsx'    => true,
        ],
        'render_callback' => function ($block, $content = '', $is_preview = false, $post_id = 0) {
            echo \Roots\view('partials.masthead', [
                'fields' => get_fields() ?: [],
                'post_id' => $post_id,
                'is_block' => true,
            ])->render();
        },
    ]);
});