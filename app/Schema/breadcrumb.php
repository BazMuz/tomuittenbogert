<?php
/*
|--------------------------------------------------------------------------
| Dynamic BreadcrumbList LD+JSON (stable)
|--------------------------------------------------------------------------
*/

if (!function_exists('theme_print_breadcrumbs_ld_json')) {
  function theme_print_breadcrumbs_ld_json() {
    if (is_admin() || is_feed() || wp_is_json_request()) {
      return;
    }

    global $post;

    $elements = [];
    $pos = 1;

    // Home
    $elements[] = [
      '@type'    => 'ListItem',
      'position' => $pos++,
      'name'     => get_bloginfo('name'),
      'item'     => home_url('/'),
    ];

    // Front page: only Home
    if (is_front_page()) {
      $data = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        '@id'             => trailingslashit(home_url()) . '#breadcrumb',
        'itemListElement' => $elements,
      ];
      echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
      return;
    }

    // Blog index (when "page for posts" is set)
    if (is_home()) {
      $blog_id = (int) get_option('page_for_posts');
      if ($blog_id) {
        $elements[] = [
          '@type'    => 'ListItem',
          'position' => $pos++,
          'name'     => get_the_title($blog_id),
          'item'     => get_permalink($blog_id),
        ];
      }
    }
    // Archives (taxonomy/category/tag/CPT archive)
    elseif (is_archive()) {
      $obj   = get_queried_object();
      $title = post_type_archive_title('', false) ?: single_term_title('', false);
      $link  = is_post_type_archive()
        ? get_post_type_archive_link(get_post_type())
        : ($obj && !is_wp_error($obj) ? get_term_link($obj) : null);

      if ($link && !is_wp_error($link)) {
        $elements[] = [
          '@type'    => 'ListItem',
          'position' => $pos++,
          'name'     => wp_strip_all_tags($title),
          'item'     => esc_url($link),
        ];
      }
    }
    // Singular (pages/posts/CPT)
    elseif (is_singular()) {
      $pt = $post ? get_post_type($post) : null;

      // CPT archive layer (if exists)
      if ($pt && !in_array($pt, ['post', 'page'], true)) {
        $pt_obj = get_post_type_object($pt);
        if ($pt_obj && !empty($pt_obj->has_archive)) {
          $elements[] = [
            '@type'    => 'ListItem',
            'position' => $pos++,
            'name'     => $pt_obj->labels->name,
            'item'     => get_post_type_archive_link($pt),
          ];
        }
      }

      // Parent pages
      if (is_page() && $post && $post->post_parent) {
        foreach (array_reverse(get_post_ancestors($post->ID)) as $pid) {
          $elements[] = [
            '@type'    => 'ListItem',
            'position' => $pos++,
            'name'     => get_the_title($pid),
            'item'     => get_permalink($pid),
          ];
        }
      }

      // One taxonomy term (first found) for posts/CPT
      if ($pt) {
        $taxonomies = get_object_taxonomies($pt);
        if (!empty($taxonomies)) {
          foreach ($taxonomies as $tax) {
            $terms = get_the_terms($post->ID ?? 0, $tax);
            if (!empty($terms) && !is_wp_error($terms)) {
              $term = reset($terms);
              $term_link = get_term_link($term);
              if (!is_wp_error($term_link)) {
                $elements[] = [
                  '@type'    => 'ListItem',
                  'position' => $pos++,
                  'name'     => $term->name,
                  'item'     => $term_link,
                ];
                break;
              }
            }
          }
        }
      }

      // Current item (skip if same as Home)
      if ($post) {
        $permalink = get_permalink($post);
        if (trailingslashit($permalink) !== trailingslashit(home_url('/'))) {
          $elements[] = [
            '@type'    => 'ListItem',
            'position' => $pos++,
            'name'     => get_the_title($post),
            'item'     => $permalink,
          ];
        }
      }
    }
    // Search
    elseif (is_search()) {
      $elements[] = [
        '@type'    => 'ListItem',
        'position' => $pos++,
        'name'     => sprintf(__('Zoekresultaten voor “%s”', 'sage'), get_search_query()),
        'item'     => function_exists('get_search_link') ? get_search_link() : home_url('/?s=' . urlencode(get_search_query())),
      ];
    }
    // 404
    elseif (is_404()) {
      $elements[] = [
        '@type'    => 'ListItem',
        'position' => $pos++,
        'name'     => __('Pagina niet gevonden', 'sage'),
        'item'     => home_url($_SERVER['REQUEST_URI'] ?? '/404'),
      ];
    }

    // Output JSON-LD
    $data = [
      '@context'        => 'https://schema.org',
      '@type'           => 'BreadcrumbList',
      '@id'             => trailingslashit(home_url()) . '#breadcrumb',
      'itemListElement' => $elements,
    ];

    // Voeg koppeling toe naar Organization
    $data['publisher'] = [
      '@id' => home_url('#organization'),
    ];

    echo '<script type="application/ld+json">' .
      wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
      '</script>' . "\n";
  }
}

// Hook (priority 5 so it prints before most plugins/themes)
add_action('wp_head', 'theme_print_breadcrumbs_ld_json', 5);
