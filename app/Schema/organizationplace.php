<?php
/*
|--------------------------------------------------------------------------
| Dynamic Organization + Place schema (homepage only)
| Gebruikt data uit Contactgegevens instellingen
|--------------------------------------------------------------------------
*/

add_action('wp_head', function () {
  if (!is_front_page() || is_admin()) return;

  $site_url  = home_url('/');
  $site_name = get_bloginfo('name');
  $desc      = get_bloginfo('description');
  $logo_url  = get_site_icon_url() ?: get_template_directory_uri() . '/resources/images/logo.png';

  $street  = get_option('custom_address') ?: '';
  $postal  = get_option('custom_post') ?: '';
  $city    = get_option('custom_location') ?: '';
  $phone   = get_option('custom_phone') ?: '';
  $email   = get_option('custom_email') ?: '';
  $kvk     = get_option('custom_kvk') ?: '';
  $region  = get_option('custom_regio') ?: '';
  $country = 'NL';
  $youtube  = get_option('custom_youtube') ?: '';
  $instagram = get_option('custom_instagram') ?: '';
$facebook = get_option('custom_facebook') ?: '';

  $graph = [
    [
      '@type'  => 'Place',
      '@id'    => $site_url . '#place',
      'address' => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $street,
        'postalCode'      => $postal,
        'addressLocality' => $city,
        'addressRegion'   => $region,
        'addressCountry'  => $country,
      ],
    ],
    [
      '@type' => 'Organization',
      '@id'   => $site_url . '#organization',
      'name'  => $site_name,
      'url'   => $site_url,
      'description' => $desc,
      'inLanguage'  => 'nl-NL',
      'logo' => [
        '@type'       => 'ImageObject',
        '@id'         => $site_url . '#logo',
        'url'         => $logo_url,
        'contentUrl'  => $logo_url,
        'inLanguage'  => 'nl-NL',
      ],
      'contactPoint' => [[
        '@type' => 'ContactPoint',
        'telephone' => $phone,
        'email' => $email,
        'contactType' => 'customer support',
        'areaServed' => 'NL',
        'availableLanguage' => ['nl', 'en'],
      ]],
      'sameAs' => array_values(array_filter([$youtube, $instagram, $facebook])),
      'identifier' => [
        '@type' => 'PropertyValue',
        'propertyID' => 'KvK',
        'value' => $kvk,
      ],
      'location' => ['@id' => $site_url . '#place'],
    ],
  ];

  echo '<script type="application/ld+json">'
    . wp_json_encode([
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
      ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    . '</script>' . "\n";
}, 5);
