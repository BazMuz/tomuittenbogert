<?php

function tomuittenbogert_asset_entry(string $entry): array
{
    static $manifest;
    if ($manifest === null) {
        $path = get_theme_file_path('public/build/manifest.json');
        $manifest = is_readable($path) ? json_decode(file_get_contents($path), true) : [];
    }

    return $manifest[$entry] ?? [];
}

add_action('wp_enqueue_scripts', static function () {
    $hot_file = get_theme_file_path('public/hot');
    if (wp_get_environment_type() === 'development' && is_readable($hot_file)) {
        $origin = strtok(trim(file_get_contents($hot_file)), "\n");
        if ($origin === 'http://tomuittenbogert.ddev.site:5181') {
            wp_enqueue_script_module('tomuittenbogert-vite-client', $origin . '/@vite/client', [], null);
            wp_enqueue_script_module('tomuittenbogert-app', $origin . '/resources/scripts/app.js', [], null);
            return;
        }
    }

    $entry = tomuittenbogert_asset_entry('resources/scripts/app.js');
    foreach ($entry['css'] ?? [] as $index => $file) {
        wp_enqueue_style('tomuittenbogert-app-' . $index, get_theme_file_uri('public/build/' . $file), [], null);
    }

    if (!empty($entry['file'])) {
        wp_enqueue_script_module('tomuittenbogert-app', get_theme_file_uri('public/build/' . $entry['file']), [], null);
    }
});

add_action('enqueue_block_editor_assets', static function () {
    $entry = tomuittenbogert_asset_entry('resources/styles/editor.css');
    if (!empty($entry['file'])) {
        wp_enqueue_style('custom-editor-style', get_theme_file_uri('public/build/' . $entry['file']), [], null);
    }
}, 100);
