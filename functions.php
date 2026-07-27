<?php

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme...
|
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die('Error locating autoloader. Please run <code>composer install</code>.');
}

require $composer;

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| ...
|
*/

\Roots\bootloader()->boot();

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

collect([
    'app/setup',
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
])->each(function ($file) {
    if (! locate_template($file . '.php', true, true)) {
        wp_die(sprintf('Error locating <code>%s</code> for inclusion.', $file));
    }
});
