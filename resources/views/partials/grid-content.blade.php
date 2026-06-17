<div class="c-feature">

    @if ($image_f = get_sub_field('image'))
        <div class="c-feature-box {{ get_sub_field('img_right') ? 'order-last' : 'order-last md:order-first' }}">

            @include('partials.picture', [
                'sectionTitle' => $section_title,
                'image' => get_sub_field('image'),
                'sizes' => '(max-width: 600px) 600px, (max-width: 1024px) 1024px, (max-width: 1280px) 100vw',
                'figure_class' => 'relative w-screen md:w-full h-full left-0 top-0 -mx-6 md:mx-0',
                'img_class' => 'c-feature-box_img object-cover',
            ])

        </div>
    @endif

    <div
        class="c-grid_content w-full h-full @if (get_sub_field('image')) c-feature-content {{ get_sub_field('img_right') ? 'c-feature-last md:pr-12 lg:pr-[100px]' : 'md:pl-12 lg:pl-[100px]' }} @endif">
        @if (!$show_title_above)
            @include('partials.grid-titles', [
                'title' => $section_title,
                'subtitle' => $section_subtitle,
                'hidden' => $section_hiddentitle,
                'layoutType' => $layout,
            ])
        @endif
        @if (get_sub_field('content'))
            @php
                $content = get_sub_field('content');

                if ($content) {
                    // verwijder inline styles
                    $content = preg_replace('/\sstyle=("|\')(.*?)("|\')/i', '', $content);
                    // verwijder aria-level
                    $content = preg_replace('/\saria-level=("|\')(.*?)("|\')/i', '', $content);
                    // verwijder spans maar behoud inhoud
                    $content = preg_replace('/<span[^>]*>(.*?)<\/span>/i', '$1', $content);
                    // verwijder lege p’s
                    $content = preg_replace('/<p>(\s|&nbsp;)*<\/p>/i', '', $content);
                }
            @endphp

            <div class="c-content">
                {!! $content !!}
            </div>
        @endif

        @if (View::exists('components.button'))
            @php
                $btn = trim(view('components.button', get_defined_vars())->render());
                $has_image = get_sub_field('image');
            @endphp
            @if (!empty($btn))
                <div
                    class="{{ $has_image ? 'mb-12' : 'mb-0' }} mt-0 md:mb-0 md:mt-10 {{ $layout === 'layout-small' ? 'text-center' : 'text-left' }}">
                    {!! $btn !!}
                </div>
            @endif
        @endif

    </div>
</div>
