<?php

add_action('acf/include_fields', function () {
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_agenda_fields',
        'title' => 'Agenda gegevens',
        'fields' => [
            [
                'key' => 'field_agenda_when',
                'label' => 'Wanneer',
                'name' => 'when',
                'type' => 'text',
            ],
            [
                'key' => 'field_agenda_time',
                'label' => 'Tijd',
                'name' => 'time',
                'type' => 'text',
            ],
            [
                'key' => 'field_agenda_location',
                'label' => 'Locatie',
                'name' => 'location',
                'type' => 'textarea',
                'new_lines' => 'br',
            ],
            [
                'key' => 'field_agenda_price',
                'label' => 'Tarief',
                'name' => 'price',
                'type' => 'text',
            ],
                        [
                'key' => 'field_agenda_extra',
                'label' => 'Extra',
                'name' => 'extra',
                'type' => 'text',
            ],
            [
                'key' => 'field_agenda_instructors',
                'label' => 'Instructeur(s)',
                'name' => 'instructors',
                'type' => 'relationship',
                'post_type' => ['team'],
                'return_format' => 'object',
                'multiple' => 1,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'agenda',
                ],
            ],
        ],
        'position' => 'acf_after_title',
    ]);
});