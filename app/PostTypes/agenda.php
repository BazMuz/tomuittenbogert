<?php

/*
|--------------------------------------------------------------------------
| Agenda custom post type
|--------------------------------------------------------------------------
*/

function register_agenda_cpt() {
    register_post_type('agenda', [
        'labels' => [
            'name'          => __('Agenda'),
            'singular_name' => __('Agenda item'),
            'add_new'       => __('Nieuw agenda item'),
            'add_new_item'  => __('Voeg nieuw agenda item toe'),
            'edit_item'     => __('Bewerk agenda item'),
        ],
        'public'       => true,
        'show_ui'      => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-calendar-alt',
        'rewrite'      => [
            'slug' => 'agenda',
        ],
        'supports'     => ['title', 'editor', 'thumbnail'],
          'taxonomies'   => ['category'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'register_agenda_cpt');