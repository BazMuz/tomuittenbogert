<?php

/**
 * Theme setup.
 */

namespace App;

use function Roots\bundle;

/**
 * Register the theme assets.
 */
add_action('wp_enqueue_scripts', function () {
    // bundle('app')->enqueue();
        wp_enqueue_style('wp-block-library');
    wp_enqueue_style('wp-block-library-theme');
}, 100);

/**
 * Register the theme assets with the block editor.
 */
add_action('enqueue_block_editor_assets', function () {
    // Editor assets inladen
    if (function_exists('bundle') && bundle()->has('editor')) {
        bundle('editor')->enqueue();
    }

    // Fallback: expliciet de CSS laden uit manifest
    $manifest_path = get_theme_file_path('public/build/manifest.json');
    if (!file_exists($manifest_path)) {
        return;
    }

    $manifest = json_decode(file_get_contents($manifest_path), true);
    $editorCss = $manifest['resources/styles/editor.css']['file'] ?? null;

    if ($editorCss) {
        wp_enqueue_style(
            'custom-editor-style',
            get_theme_file_uri('public/build/' . $editorCss),
            [],
            null
        );
    }
}, 100);

/**
 * Theme setup.
 */
add_action('after_setup_theme', function () {
    remove_theme_support('block-templates');
        add_theme_support('appearance-tools');
    // add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'sage'),
    ]);
    remove_theme_support('core-block-patterns');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Sidebars.
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});

/**
 * Front-end scripts.
 */
add_action('wp_enqueue_scripts', function () {
    if (!is_admin()) {
        // Gutenberg CSS alleen op frontend uitschakelen
        // wp_dequeue_style('wp-block-library');
        // wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('wc-blocks-style');
    }

    // ReCAPTCHA async + defer
    add_filter('script_loader_tag', function ($tag, $handle) {
        if ($handle === 'google-recaptcha' || strpos($tag, 'recaptcha/api.js') !== false) {
            return str_replace(' src', ' async defer src', $tag);
        }
        return $tag;
    }, 10, 2);
}, 100);


/**
 * Forceer Gutenberg aan voor alle post types.
 */
add_filter('use_block_editor_for_post_type', '__return_true', 10, 2);

/**
 * Polyfill alleen uitschakelen op de frontend, niet in admin
 */
add_action('wp_default_scripts', function ($scripts) {
    if (!is_admin() && isset($scripts->registered['wp-polyfill'])) {
        unset($scripts->registered['wp-polyfill']);
    }
});