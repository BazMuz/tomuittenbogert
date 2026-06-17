<?php
/*
|--------------------------------------------------------------------------
| ACF flexible layouts (layout title aanpassen)
|--------------------------------------------------------------------------
*/

add_filter('acf/fields/flexible_content/layout_title', function ($title, $field, $layout, $i) {
    $unique_title = get_sub_field('title');

    if ($layout['name'] === 'card') {
        $card_title = get_sub_field('c_title');
        $title = 'Card - ' . ($card_title ?: 'Geen titel');
    } elseif ($layout['name'] === 'feedback') {
        $feedback_name = get_sub_field('feedback_name');
        $title = 'Referentie - ' . ($feedback_name ?: 'Geen naam');
    } elseif ($unique_title) {
        $title = $unique_title;
    }

    return $title;
}, 10, 4);
