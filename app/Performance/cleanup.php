<?php
/*
|--------------------------------------------------------------------------
| Cleanup & optimalisatie van content output
|--------------------------------------------------------------------------
*/

// Verwijdert data-start en data-end uit ACF en content
function mus_cleanup_editor_output($content) {
    if (empty($content)) {
        return $content;
    }

    return preg_replace('/\sdata-(start|end)="[^"]*"/i', '', $content);
}

add_filter('the_content', 'mus_cleanup_editor_output', 20);
add_filter('the_excerpt', 'mus_cleanup_editor_output', 20);
add_filter('acf/format_value/type=textarea', 'mus_cleanup_editor_output', 20, 1);
add_filter('acf/format_value/type=wysiwyg', 'mus_cleanup_editor_output', 20, 1);
add_filter('acf/format_value/type=text', 'mus_cleanup_editor_output', 20, 1);

/*
|--------------------------------------------------------------------------
| Excerpt lengte aanpassen
|--------------------------------------------------------------------------
*/

function custom_excerpt_length($length) {
    return 5;
}
add_filter('excerpt_length', 'custom_excerpt_length', 999);

function remove_continue_reading($more) {
    return '...';
}
add_filter('excerpt_more', 'remove_continue_reading');
