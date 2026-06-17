<?php
/*
|--------------------------------------------------------------------------
| Varnish Cache headers (veilig voor WP + Googlebot)
|--------------------------------------------------------------------------
*/

add_action('send_headers', function () {
  // Geen caching voor ingelogde gebruikers of admin
  if (is_user_logged_in() || is_admin()) {
    header_remove('Cache-Control');
    header('Cache-Control: private, no-store, max-age=0, must-revalidate');
    return;
  }

  $uri = $_SERVER['REQUEST_URI'] ?? '';

  // Assets (CSS, JS, fonts, images)
  if (
    preg_match('#/public/build/.*\.(css|js)$#i', $uri) ||
    preg_match('#\.(woff2?|ttf|eot|svg|jpg|jpeg|png|webp|gif|avif)$#i', $uri)
  ) {
    header_remove('Cache-Control');
    header('Cache-Control: public, max-age=31536000, immutable');
  } 
  // HTML-pagina’s
  else {
    header_remove('Cache-Control');
    header('Cache-Control: public, max-age=0, s-maxage=300, stale-while-revalidate=30, must-revalidate');
  }

  // Laat Varnish z’n eigen X-Cache en Age headers beheren
  header_remove('WWW-Authenticate');
});
