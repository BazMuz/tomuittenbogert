<?php

function register_reference_cpt() {
    register_post_type('reference', [
        'labels' => [
            'name'          => __('Referenties'),
            'singular_name' => __('Referentie'),
            'add_new'       => __('Nieuwe referentie'),
            'add_new_item'  => __('Voeg nieuwe referentie toe'),
            'edit_item'     => __('Bewerk referentie'),
        ],
        'public'       => true,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => ['title', 'editor', 'thumbnail', 'page-attributes'],
        'show_in_rest' => true,
        'has_archive'  => false,
    ]);
}
add_action('init', 'register_reference_cpt');