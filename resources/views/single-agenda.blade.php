@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())

        <section class="c-agenda bg-white py-12 md:py-32">
            <div class="container mx-auto  w-full px-6">
                <h1 class="text-center text-5xl font-bold mb-6 text-brand-primary">{{ get_the_title() }}</h1>
                <div class="md:flex items-start gap-20">
                    <aside class="c-agenda_sidebar md:sticky top-32 md:w-[280px] shrink-0 self-start">
                        @if ($when = get_field('when'))
                            <h2>Wanneer:</h2>
                            <p>{{ $when }}</p>
                        @endif

                        @if ($time = get_field('time'))
                            <h2>Tijd:</h2>
                            <p>{{ $time }}</p>
                        @endif

                        @if ($location = get_field('location'))
                            <h2>Locatie:</h2>
                            <p>{!! $location !!}</p>
                        @endif

                        @if ($price = get_field('price'))
                            <h2>Tarief:</h2>
                            <p>{{ $price }}</p>
                        @endif

                        @if ($extra = get_field('extra'))
                            <p>{{ $extra }}</p>
                        @endif
                        @if ($instructors = get_field('instructors'))
                            <h2>Instructeur(s):</h2>

                            <ul class="c-agenda_instructors">
                                @foreach ($instructors as $instructor)
                                    <li class="flex items-center gap-2">
                                        @if (has_post_thumbnail($instructor->ID))
                                            {!! get_the_post_thumbnail($instructor->ID, 'thumbnail') !!}
                                        @endif

                                        <span>{{ get_the_title($instructor->ID) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a class="c-agenda_back" href="{{ get_post_type_archive_link('agenda') }}">
                            ← Terug naar agenda
                        </a>
                    </aside>
                    <article class="c-agenda_article flex-1">
                        @if (has_post_thumbnail())
                            @include('partials.picture', [
                                'image_id' => get_post_thumbnail_id(),
                                'size' => 'full',
                                'sizes' => '100vw',
                                'figure_class' => 'mb-12',
                                'img_class' => 'w-full h-auto object-cover',
                            ])
                        @endif

                        <div class="c-content">
                            {!! apply_filters('the_content', get_the_content()) !!}
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="c-form bg-gray-100 py-12 md:py-32">
            <div class="container mx-auto px-6 max-w-3xl">
                <h2 class="font-thin mb-6">Wil je meedoen?</h2>
                {!! do_shortcode('[contact-form-7 id="a5da237" title="Aanmeldformulier"]') !!}
            </div>
        </section>
    @endwhile
@endsection
