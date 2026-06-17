@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())

        <section class="c-agenda py-12 md:py-32">
            <div class="container mx-auto px-6 grid gap-12 md:grid-cols-[1fr_360px]">

                <article>
                    @if (has_post_thumbnail())
                        @include('partials.picture', [
                            'image_id' => get_post_thumbnail_id(),
                            'size' => 'full',
                            'sizes' => '100vw',
                            'figure_class' => 'mb-12',
                            'img_class' => 'w-full h-auto object-cover',
                        ])
                    @endif

                    <h1>{{ get_the_title() }}</h1>

                    <div class="c-content">
                        {!! apply_filters('the_content', get_the_content()) !!}
                    </div>
                </article>

                <aside class="c-agenda_meta">
                    @if ($when = get_field('when'))
                        <div class="c-agenda_meta-item">
                            <h2>Wanneer:</h2>
                            <time>{{ $when }}</time>
                        </div>
                    @endif

                    @if ($time = get_field('time'))
                        <div class="c-agenda_meta-item">
                            <h2>Tijd:</h2>
                            <p>{{ $time }}</p>
                        </div>
                    @endif

                    @if ($location = get_field('location'))
                        <div class="c-agenda_meta-item">
                            <h2>Locatie:</h2>
                            <address>{!! $location !!}</address>
                        </div>
                    @endif

                    @if ($price = get_field('price'))
                        <div class="c-agenda_meta-item">
                            <h2>Tarief:</h2>
                            <p>{{ $price }}</p>
                        </div>
                    @endif

                    @if ($instructors = get_field('instructors'))
                        <div class="c-agenda_meta-item">
                            <h2>Instructeur(s):</h2>

                            <ul>
                                @foreach ($instructors as $instructor)
                                    <li>
                                        @if (has_post_thumbnail($instructor->ID))
                                            {!! get_the_post_thumbnail($instructor->ID, 'thumbnail') !!}
                                        @endif

                                        <span>{{ get_the_title($instructor->ID) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <a href="{{ get_post_type_archive_link('agenda') }}">
                        ← Terug naar agenda
                    </a>
                </aside>

            </div>
        </section>
    @endwhile
@endsection
