{{-- resources/views/partials/picture.blade.php --}}
@php
    $img = $image ?? null;
    $imgID = is_array($img) ? $img['ID'] ?? null : $image_id ?? null;
    $sizeName = $size ?? 'large';
    $sizesAttr = $sizes ?? '100vw';
    $figClass = $figure_class ?? '';
    $is_hero = $is_hero ?? ($size ?? '') === 'full';
    $imgClass = trim(($is_hero ? '' : 'lazy ') . ($img_class ?? ($class ?? '')));

    if (!$img && $imgID) {
        $img = ['ID' => $imgID];
    }

    $data = get_srcset($img ?? [], $sizeName);

    $sectionTitle = $sectionTitle ?? get_sub_field('title');

    $alt = $img['alt'] ?? ($imgID ? get_post_meta($imgID, '_wp_attachment_image_alt', true) : '');
    $alt = trim($alt);
    if ($alt === '' && $sectionTitle !== '') {
        $alt = $sectionTitle;
    }

    $title = $img['title'] ?? ($imgID ? get_the_title($imgID) : '');

    $loading = $is_hero ? 'eager' : 'lazy';
    $priority = $is_hero ? 'high' : 'auto';

    $sources = [
        'avif' => 'image/avif',
        'webp' => 'image/webp',
        'jpg' => 'image/jpeg,image/jpg,image/png',
    ];

    $bestSrc = !empty($data['avif']) ? $data['avif'] : (!empty($data['webp']) ? $data['webp'] : $data['src'] ?? '');
@endphp

@if (!empty($data['webp']) || !empty($data['srcset']) || !empty($data['avif']))
    <figure class="{{ $figClass }}">
        <picture>
            @foreach ($sources as $key => $type)
                @php $srcsetKey = $key === 'jpg' ? 'srcset' : "srcset_{$key}"; @endphp

                @if (!empty($data[$srcsetKey]))
                    <source {!! $is_hero ? 'srcset="' . $data[$srcsetKey] . '"' : 'data-srcset="' . $data[$srcsetKey] . '"' !!} type="{{ $type }}" sizes="{{ $sizesAttr }}">
                @endif
            @endforeach
            <img {!! $is_hero ? 'src="' . $bestSrc . '"' : 'data-src="' . $bestSrc . '"' !!} alt="{{ $alt }}"
                @if ($title || $alt) title="{{ $title ?: $alt }}" @endif sizes="{{ $sizesAttr }}"
                class="{{ $imgClass }}" loading="{{ $loading }}" fetchpriority="{{ $priority }}"
                decoding="async">
        </picture>
    </figure>
@endif
