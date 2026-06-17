<?php
/*
|--------------------------------------------------------------------------
| Dynamic Service Schema (LD+JSON)
| - Alleen actief bij template: services.blade.php
| - Met metabox “Service Meta” in rechterzijbalk
| - Zonder ACF of extra plugins
|--------------------------------------------------------------------------
*/

// Register metavelden
add_action('init', function () {
    $fields = [
        'service_summary',
        'service_audience',
        'service_price',
        'service_duration',
        'service_location',
    ];
    foreach ($fields as $field) {
        register_post_meta('page', $field, [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
            'auth_callback' => fn() => current_user_can('edit_pages'),
        ]);
    }
});

// Metabox tonen
add_action('add_meta_boxes', function () {
    global $post;

    // Controleer eerst of er een post bestaat en of het template klopt
    if (!$post) return;
    $template = basename(get_page_template($post->ID));
    if ($template !== 'services.blade.php') {
        return;
    }

    add_meta_box(
        'service_meta_box',
        __('Service Meta', 'sage'),
        function ($post) {
            $summary  = get_post_meta($post->ID, 'service_summary', true);
            $audience = get_post_meta($post->ID, 'service_audience', true);
            $price    = get_post_meta($post->ID, 'service_price', true);
            $duration = get_post_meta($post->ID, 'service_duration', true);
            $location = get_post_meta($post->ID, 'service_location', true);
            ?>
            <label><strong>Samenvatting (max 160 tekens)</strong></label><br>
            <textarea name="service_summary" style="width:100%;height:60px;"><?= esc_textarea($summary) ?></textarea><br><br>

            <label><strong>Doelgroep</strong></label><br>
            <input type="text" name="service_audience" style="width:100%;" value="<?= esc_attr($audience) ?>"><br><br>

            <label><strong>Prijs (optioneel)</strong></label><br>
            <input type="text" name="service_price" style="width:100%;" value="<?= esc_attr($price) ?>" placeholder="bijv. 500 of 75/u"><br><br>

            <label><strong>Duur (ISO 8601)</strong></label><br>
            <input type="text" name="service_duration" style="width:100%;" value="<?= esc_attr($duration) ?>" placeholder="bijv. P1M of PT2H"><br><br>

            <label><strong>Locatie / Regio</strong></label><br>
            <input type="text" name="service_location" style="width:100%;" value="<?= esc_attr($location) ?>" placeholder="bijv. Zuid-Holland, Utrecht, Noord-Brabant">
            <?php
        },
        'page',
        'side',
        'default'
    );
});


// Waardes opslaan
add_action('save_post_page', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_page', $post_id)) return;

    foreach (['service_summary','service_audience','service_price','service_duration','service_location'] as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
});

// JSON-LD genereren
add_action('wp_head', function () {
    if (is_admin() || !is_singular('page')) return;

    $template = basename(get_page_template());
    if ($template !== 'services.blade.php') return;

    $id    = get_the_ID();
    $title = get_the_title($id);

    // Samenvatting (max 160 tekens, fallback op titel)
    $summary = trim(get_post_meta($id, 'service_summary', true));
    if (empty($summary)) {
        $summary = $title;
    } elseif (strlen($summary) > 160) {
        $summary = mb_substr($summary, 0, 160);
    }

    // Andere metavelden
    $audience = get_post_meta($id, 'service_audience', true)
        ?: 'Organisaties en financieel managers die tijdelijke of vaste financiële expertise zoeken';
    $price    = get_post_meta($id, 'service_price', true);
    $duration = get_post_meta($id, 'service_duration', true);
    $location = get_post_meta($id, 'service_location', true)
        ?: 'Netherlands';

    // areaServed correct opbouwen
    $locations = array_map('trim', explode(',', $location));
    $areaServed = [];
    foreach ($locations as $loc) {
        if (strtolower($loc) === 'netherlands') {
            $areaServed[] = ['@type' => 'Country', 'name' => 'Netherlands'];
        } else {
            $areaServed[] = ['@type' => 'AdministrativeArea', 'name' => $loc];
        }
    }

    // 🔧 Basisdata
    $data = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        '@id'         => trailingslashit(get_permalink($id)) . '#service',
        'name'        => $title,
        'serviceType' => $title,
        'description' => $summary,
        'inLanguage'  => 'nl-NL',
        'provider'    => ['@id' => home_url('/#organization')],
        'publisher'   => ['@id' => home_url('/#organization')],
        'areaServed'  => $areaServed,
        'audience'    => [
            '@type'        => 'Audience',
            'audienceType' => $audience,
        ],
        'offers' => [
            '@type'         => 'Offer',
            'priceCurrency' => 'EUR',
            'availability'  => 'https://schema.org/InStock',
        ],
        'url' => get_permalink($id),
    ];

    // Condities voor prijs & duur
    if (!empty($price)) {
        $data['offers']['price'] = (string) $price;
    }

    if (!empty($duration)) {
        $data['timeRequired'] = $duration; // correcte property
    }

    echo '<script type="application/ld+json">'
        . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        . "</script>\n";
}, 5);
