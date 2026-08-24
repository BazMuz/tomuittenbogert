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

            $agendaItems = get_posts([
                'post_type' => 'agenda',
                'posts_per_page' => 3,
                'post_status' => 'publish',
            ]);

            $teamMembers = get_posts([
                'post_type' => 'team',
                'posts_per_page' => 3,
                'post_status' => 'publish',
                'orderby' => 'menu_order',
                'order' => 'ASC',
            ]);

            $references = get_posts([
                'post_type' => 'reference',
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'orderby' => 'menu_order',
                'order' => 'ASC',
            ]);
        @endphp

        <section class="c-masthead relative bg-brand-primary pt-6 md:pt-0 w-full">
            <div class="container mx-auto max-w-7xl px-6 relative z-10 h-full">
                <div class="w-full md:w-2/3 flex flex-col justify-center h-full text-white pr-6 relative">
                    @include('components.logo')
                    @if ($title)
                        <h1 class="text-5xl md:text-6xl tracking-tighter uppercase mb-6 font-extralight">
                            {{ html_entity_decode($title) }}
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
                    'bg-brand-primary aspect-square h-full relative left-0 w-full md:absolute top-0 md:left-[40%] md:w-2/3',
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

    @if ($agendaItems)
        <section class="c-agenda bg-white py-16 md:py-24">
            <div class="container mx-auto max-w-7xl px-6">
                <h2 class="font-thin">Agenda</h2>

                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($agendaItems as $post)
                        @include('partials.card', [
                            'postId' => $post->ID,
                        ])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($teamMembers)
        <section class="c-team bg-gray-50 py-16 md:py-24">
            <div class="container mx-auto max-w-5xl px-6 ">
                <h2 class="font-thin">Onze instructeurs</h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($teamMembers as $member)
                        @php
                            $teamLink = get_field('team_link', $member->ID);
                        @endphp
                        <article class="c-team-card flex flex-col items-center text-center">
                            @if ($teamLink && !empty($teamLink['url']))
                                <a class="justify-items-center" href="{{ esc_url($teamLink['url']) }}"
                                    target="{{ esc_attr($teamLink['target'] ?: '_self') }}">
                            @endif

                            @if (has_post_thumbnail($member->ID))
                                {!! get_the_post_thumbnail($member->ID, 'medium') !!}
                            @endif

                            <h3 class="text-xl font-bold text-brand-primary mb-1 mt-2">{{ get_the_title($member->ID) }}</h3>

                            @if ($function = get_field('function', $member->ID))
                                <p>{{ $function }}</p>
                            @endif

                            @if ($teamLink && !empty($teamLink['url']))
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
        </section>
    @endif

    @if ($references)
        <section class="c-feedback bg-white py-16 md:py-24">
            <div class="container mx-auto max-w-5xl px-6">
                <h2 class="font-thin">Reviews</h2>
                <div class="c-feedback-slider">
                    @foreach ($references as $reference)
                        <article class="c-feedback-slide">
                            <blockquote>
                                <div class="c-content">
                                    {!! apply_filters('the_content', $reference->post_content) !!}
                                </div>

                                <footer>
                                    @if (has_post_thumbnail($reference->ID))
                                        {!! get_the_post_thumbnail($reference->ID, 'thumbnail') !!}
                                    @endif

                                    <cite>
                                        {!! get_the_title($reference->ID) !!}

                                        @if ($function = get_field('function', $reference->ID))
                                            <span>{!! $function !!}</span>
                                        @endif
                                    </cite>
                                </footer>
                            </blockquote>
                        </article>
                    @endforeach
                </div>
                <div class="mt-6 mb-6 md:mb-0 md:mt-10">
                    <a href="https://tomuittenbogert.nl/review/" target="" rel="" title="Schrijf een review"
                        class="c-button primary">
                        Schrijf een review
                    </a>
                </div>
            </div>
        </section>
    @endif
@endsection
