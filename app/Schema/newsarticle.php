<?php
/*
|--------------------------------------------------------------------------
| NewsArticle / BlogPosting LD+JSON
|--------------------------------------------------------------------------
*/

function theme_print_news_ld_json() {
    if (!is_singular('post')) return;

    $post_id    = get_the_ID();
    $title      = get_the_title($post_id);
    $permalink  = get_permalink($post_id);
    $content    = get_post_field('post_content', $post_id);
    $desc_raw   = get_the_excerpt($post_id) ?: wp_strip_all_tags($content);
    $desc       = wp_strip_all_tags($desc_raw);
    $datePub    = get_the_date('c', $post_id);
    $dateMod    = get_the_modified_date('c', $post_id);
    $org_name   = get_bloginfo('name');
    $author     = get_the_author_meta('display_name', get_post_field('post_author', $post_id));
    $tags       = wp_get_post_tags($post_id, ['fields' => 'names']);
    $categories = get_the_category($post_id);

    // Image incl. width/height indien beschikbaar
    $thumb_id  = get_post_thumbnail_id($post_id);
    $image     = null;
    if ($thumb_id) {
        $src = wp_get_attachment_image_src($thumb_id, 'large');
        if ($src) {
            $image = [
                '@type'  => 'ImageObject',
                'url'    => $src[0],
                'width'  => isset($src[1]) ? (int)$src[1] : null,
                'height' => isset($src[2]) ? (int)$src[2] : null,
            ];
        }
    }

    // Publisher logo fallback
    $site_icon = get_site_icon_url();
    if (!$site_icon) {
        $site_icon = get_theme_file_uri('/favicon.png'); // pas aan indien nodig
    }

    // Word count & body (plain text, ingekort voor schema)
    $plain      = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($content)));
    $wordCount  = $plain ? str_word_count($plain) : null;
    $articleBody = $plain ? mb_substr($plain, 0, 5000) : null; // ruim, maar veilig

    $data = [
        '@context'          => 'https://schema.org',
        '@type'             => 'NewsArticle', // of 'BlogPosting'
        'mainEntityOfPage'  => [
            '@type' => 'WebPage',
            '@id'   => $permalink,
        ],
        'headline'          => $title,
        'description'       => $desc,
        'datePublished'     => $datePub,
        'dateModified'      => $dateMod,
        'inLanguage'        => get_bloginfo('language') ?: 'nl-NL',
        'isAccessibleForFree'=> true,
        'author'            => [
            '@type' => 'Person',
            'name'  => $author,
        ],
        'publisher'         => [
            '@type' => 'Organization',
            'name'  => $org_name,
            'logo'  => [
                '@type' => 'ImageObject',
                'url'   => $site_icon,
            ],
        ],
        'url'               => $permalink,
        'image'             => $image,
        'keywords'          => !empty($tags) ? implode(', ', $tags) : null,
        'articleSection'    => !empty($categories) ? array_map(fn($c) => $c->name, $categories) : null,
        'wordCount'         => $wordCount,
        'articleBody'       => $articleBody,
    ];

    // Nulls weg
    $data = array_filter($data, fn($v) => $v !== null);
    if (isset($data['image']) && is_array($data['image'])) {
        $data['image'] = array_filter($data['image'], fn($v) => $v !== null);
    }

    echo '<script type="application/ld+json">' .
        wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
        "</script>\n";
}
add_action('wp_head', 'theme_print_news_ld_json', 6);
