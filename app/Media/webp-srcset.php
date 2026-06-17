<?php
/*
|--------------------------------------------------------------------------
| webp & srcset helpers
|--------------------------------------------------------------------------
*/

function get_srcset($image, $size = 'large') {
  if (empty($image) || empty($image['ID'])) {
    return ['default'=>'', 'webp'=>'', 'srcset'=>'', 'srcset_webp'=>''];
  }

  $image_url = wp_get_attachment_image_url($image['ID'], $size) ?: '';
  if (!$image_url) return ['default'=>'', 'webp'=>'', 'srcset'=>'', 'srcset_webp'=>''];

  $uploads    = wp_get_upload_dir();
  $relative   = ltrim(str_replace($uploads['baseurl'], '', $image_url), '/');
  $image_path = trailingslashit($uploads['basedir']) . $relative;

  $image_webp  = preg_replace('/\.(jpe?g|png)$/i', '.webp', $image_url);
  $webp_path   = preg_replace('/\.(jpe?g|png)$/i', '.webp', $image_path);
  $webp_exists = file_exists($webp_path);

  $srcset       = wp_get_attachment_image_srcset($image['ID'], $size) ?: '';
  $srcset_webp  = ($webp_exists && $srcset)
    ? preg_replace('/\.(jpe?g|png)/i', '.webp', $srcset)
    : '';

  return [
    'default'     => $image_url,
    'webp'        => $webp_exists ? $image_webp : $image_url,
    'srcset'      => $srcset,
    'srcset_webp' => $srcset_webp,
  ];
}
