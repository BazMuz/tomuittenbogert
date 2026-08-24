@php
    $title = $title ?? get_sub_field('title');
    $subtitle = $subtitle ?? get_sub_field('subtitle');
    $hidden = $hidden ?? get_sub_field('hidden_title');
    $sr_only = $hidden ? 'hidden' : '';
@endphp

@if ($title || $subtitle)
    <div class="c-grid_titles flex flex-col {{ $layoutType === 'layout-small' ? 'text-center' : '' }}">
        @if ($title)
            <h2 class="uppercase font-thin text-3xl lg:text-5xl sm:mb-10 {{ $sr_only }}">
                {{ html_entity_decode($title) }}
            </h2>
        @endif

        @if ($subtitle)
            <h3 class="text-2xl mb-2 uppercase text-brand-primary font-light order-first {{ $sr_only }}">
                {{ html_entity_decode($subtitle) }}
            </h3>
        @endif
    </div>
@endif
