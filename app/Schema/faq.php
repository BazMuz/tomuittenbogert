<?php
/*
|--------------------------------------------------------------------------
| FAQ Schema (LD+JSON)
|--------------------------------------------------------------------------
*/

add_action('wp_head', function () {
    if (!is_page()) {
        return;
    }

    if (!function_exists('have_rows')) {
        return;
    }

    $post_id = get_queried_object_id();
    if (!$post_id) {
        return;
    }

    $faqs = [];

    if (have_rows('page_content', $post_id)) {
        while (have_rows('page_content', $post_id)) {
            the_row();

            if (have_rows('columns')) {
                while (have_rows('columns')) {
                    the_row();

                    if (get_row_layout() === 'faq') {
                        $faq_items = get_sub_field('faq_items');
                        if ($faq_items && is_array($faq_items)) {
                            foreach ($faq_items as $item) {
                                $question = trim(wp_strip_all_tags($item['faq_q'] ?? ''));
                                $answer   = trim(wp_strip_all_tags($item['faq_a'] ?? ''));
                                if ($question && $answer) {
                                    $faqs[] = [
                                        '@type'          => 'Question',
                                        'name'           => $question,
                                        'acceptedAnswer' => [
                                            '@type' => 'Answer',
                                            'text'  => $answer,
                                        ],
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    if (empty($faqs)) {
        return;
    }

    $schema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $faqs,
        'mainEntityOfPage' => [
            '@id' => get_permalink($post_id),
        ],
    ];

    echo '<script type="application/ld+json">'
        . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        . "</script>\n";
}, 5);
