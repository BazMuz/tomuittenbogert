{{--
  Template Name: Home Template
--}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php
            the_post();

            $blocks = parse_blocks(get_the_content());

            $heroBlock = null;
            $contentBlocks = [];

            foreach ($blocks as $block) {
                if (($block['blockName'] ?? '') === 'acf/frontpage-hero' && !$heroBlock) {
                    $heroBlock = $block;
                    continue;
                }

                $contentBlocks[] = $block;
            }

            $content = '';

            foreach ($contentBlocks as $block) {
                $content .= render_block($block);
            }
            $title = get_the_title();
        @endphp

        <section class="c-masthead relative bg-brand-primary pt-6 md:pt-0 w-full">
            <div class="container mx-auto max-w-7xl px-6 relative z-10 h-full">
                <div class="w-full md:w-2/3 flex flex-col justify-center h-full text-white pr-6">

                    @if ($title)
                        <h1 class="text-6xl tracking-tighter uppercase mb-6 font-extralight">
                            {{ $title }}
                        </h1>
                    @endif
                    @if ($heroBlock)
                        {!! render_block($heroBlock) !!}
                    @else
                        @include('partials.masthead', [
                            'fields' => [
                                'subtitle' => get_the_title(),
                                'description' => '',
                                'buttons' => [],
                            ],
                            'is_block' => false,
                        ])
                    @endif
                </div>
            </div>

            @include('partials.picture', [
                'image_id' => get_post_thumbnail_id(),
                'size' => 'full',
                'sizes' => '(max-width: 600px) 60vw, (max-width: 1024px) 50vw, 100vw',
                'figure_class' =>
                    'bg-brand-primary aspect-square h-full relative left-0 w-full md:absolute top-0 md:left-1/2 md:w-1/2',
                'img_class' => 'w-full h-full object-cover -z-1',
            ])
        </section>

        @if ($content)
            <section class="c-quote bg-white py-16 md:py-24">
                <div class="container mx-auto max-w-5xl  px-6">
                    {!! $content !!}
                </div>
            </section>
        @endif
    @endwhile

    @include('components.grid')
@endsection
