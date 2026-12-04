<?php

/*
|--------------------------------------------------------------------------
| Load theme translations correctly
|--------------------------------------------------------------------------
*/
add_action('after_setup_theme', function () {
    load_theme_textdomain('sage', get_template_directory() . '/languages');
});

/*
|--------------------------------------------------------------------------
| Afzender ipv Wordpress
|--------------------------------------------------------------------------
*/

add_filter('wp_mail_from_name', function () {
    return get_bloginfo('name');
});

/*
|--------------------------------------------------------------------------
| Load ACF JSON files from theme
|--------------------------------------------------------------------------
*/

add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = get_stylesheet_directory() . '/app/ACF';
    return $paths;
});

/*
|--------------------------------------------------------------------------
| Load theme files
|--------------------------------------------------------------------------
|
| Here we load all modular files from the /app folder.
|
*/

$theme_files = [
    'app/setup',
    'app/assets',
    'app/filters',

    // ACF
    'app/Blocks/flexible-layouts',
    'app/Blocks/toolbar',
    //'app/Blocks/highlight-metabox',
    'app/Blocks/block-frontpage',
    'app/Blocks/agenda',
    'app/Blocks/referenties',

    // Admin
    'app/Admin/contact-settings',
    'app/Admin/menus',
    'app/Admin/editor',
    'app/Admin/login',
    'app/Admin/basic-auth',

    // Post Types
    'app/PostTypes/nieuws',
    'app/PostTypes/team',
    'app/PostTypes/agenda',
    'app/PostTypes/referenties',

    // Schema
    'app/Schema/breadcrumb',
    'app/Schema/faq',
    // 'app/Schema/newsarticle',
    'app/Schema/organizationplace',
    // 'app/Schema/service',

    // Media
    'app/Media/images',
    'app/Media/uploads',
    'app/Media/svg',
    'app/Media/webp-srcset',

    // Performance
    // 'app/Performance/varnish',
    'app/Performance/cleanup',
];

require_once __DIR__ . '/app/WpBootstrapNavwalker.php';
foreach ($theme_files as $file) {
    require_once __DIR__ . '/' . $file . '.php';
}

function tomuittenbogert_buttons(): array
{
    $buttons = get_row_layout() ? get_sub_field('button') : get_field('button');

    return array_filter(is_array($buttons) ? $buttons : [], static fn ($button) => !empty($button['button_link']));
}
