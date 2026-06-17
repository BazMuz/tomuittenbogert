@php
    $c_cols = get_sub_field('c_cols') ?? 0;
@endphp
<div class="grid w-full content-center items-center gap-8 md:gap-10 {{ 'grid-cols-2 lg:grid-cols-' . $c_cols }}">
    @if ($gallery = get_sub_field('logos'))
        @foreach ($gallery as $image)
            @php
                $image_srcset = get_srcset($image);
            @endphp
            <div class="c-clients">
                <picture>
                    @if ($image_srcset['webp'] !== $image_srcset['default'])
                        <source srcset="{{ $image_srcset['webp'] }}" type="image/webp"
                            sizes="(max-width: 600px) 50vw, 300px">
                    @endif
                    <source srcset="{{ $image_srcset['default'] }}" sizes="(max-width: 600px) 50vw, 300px">
                    <img src="{{ $image_srcset['default'] }}" alt="" title=""
                        class="justify-self-center w-[120px] h-auto lg:w-auto lg:h-[150px] object-contain"
                        loading="lazy">
                </picture>
            </div>
        @endforeach
    @else
        <p>Geen afbeeldingen gevonden.</p>
    @endif

</div>
