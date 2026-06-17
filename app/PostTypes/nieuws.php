<?php
/*
|--------------------------------------------------------------------------
| Nieuws post type (aanpassing van standaard "post")
|--------------------------------------------------------------------------
*/

add_filter('post_link', function ($permalink, $post) {
  if ($post->post_type === 'post') {
    $permalink = home_url('/nieuws/' . $post->post_name . '/');
  }
  return $permalink;
}, 10, 2);

add_action('init', function () {
  add_rewrite_rule(
    '^nieuws/([^/]+)/?$',
    'index.php?name=$matches[1]&post_type=post',
    'top'
  );
});
