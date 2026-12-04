<?php
if (is_home()) {
    $posts_page = get_option('page_for_posts');
    $title = $posts_page ? get_the_title($posts_page) : __('Latest Posts', 'sage');
} elseif (is_archive()) {
    $title = get_the_archive_title();
} elseif (is_search()) {
    $title = sprintf(__('Search Results for %s', 'sage'), get_search_query());
} elseif (is_404()) {
    $title = __('Not Found', 'sage');
} else {
    $title = get_the_title();
}

echo wp_kses_post(preg_replace('/^[^:]+:\s*/', '', $title));
