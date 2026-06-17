<?php
/*
|--------------------------------------------------------------------------
| SVG ondersteuning
|--------------------------------------------------------------------------
*/

// Sta SVG-upload toe
function allow_svg_upload($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload');

// SVG beveiligen in WordPress backend
function sanitize_svg($file) {
    if ($file['type'] === 'image/svg+xml') {
        $file['type'] = 'image/svg+xml';
    }
    return $file;
}
add_filter('wp_check_filetype_and_ext', 'sanitize_svg', 10, 4);
