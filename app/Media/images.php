<?php
/*
|--------------------------------------------------------------------------
| Image sizes en ondersteuning voor featured images
|--------------------------------------------------------------------------
*/

add_action('after_setup_theme', function () {
    add_theme_support('post-thumbnails');

    add_image_size('custom-small', 300, 200, true);
    add_image_size('custom-medium', 768, 512, true);

    // HD variant zonder crop (in plaats van 1024x768 crop)
    add_image_size('custom-large', 1254, 0, false);
});
