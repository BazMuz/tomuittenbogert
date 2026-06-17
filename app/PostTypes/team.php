<?php
/*
|--------------------------------------------------------------------------
| Teamleden custom post type
|--------------------------------------------------------------------------
*/

function register_team_cpt() {
    register_post_type('team', [
        'labels' => [
            'name'          => __('Teamleden'),
            'singular_name' => __('Teamlid'),
            'add_new'       => __('Nieuw teamlid'),
            'add_new_item'  => __('Voeg nieuw teamlid toe'),
            'edit_item'     => __('Bewerk teamlid'),
        ],
        'public'       => true,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => ['title', 'thumbnail'],
        'show_in_rest' => false,
    ]);
}
add_action('init', 'register_team_cpt');

function remove_team_editor_support() {
    remove_post_type_support('team', 'editor');
}
add_action('admin_init', 'remove_team_editor_support');
