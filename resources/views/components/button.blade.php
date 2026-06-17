@php
    // Kijken of we in een repeater/flex context zitten
    $in_flexible_layout = function_exists('get_row_layout') && get_row_layout();
    // Haal juiste knoppen op
    $buttons = $in_flexible_layout ? get_sub_field('button') : get_field('button');
@endphp

@if (!empty($buttons) && is_array($buttons))
    @foreach ($buttons as $button)
        @php
            $buttonLink = $button['button_link'] ?? null;
            $buttonTheme = $button['button_theme'] ?? '';
            $target = $buttonLink['target'] ?? '_self';
            $rel = $target === '_blank' ? 'noopener noreferrer' : '';
        @endphp

        @if ($buttonLink)
            <a href="{{ esc_url($buttonLink['url'] ?? '#') }}" target="{{ esc_attr($target) }}" rel="{{ esc_attr($rel) }}"
                title="{{ esc_attr($buttonLink['title'] ?? '') }}" class="c-button {{ $buttonTheme }}">
                {{ $buttonLink['title'] ?? 'Lees meer' }}
            </a>
        @endif
    @endforeach
@endif
