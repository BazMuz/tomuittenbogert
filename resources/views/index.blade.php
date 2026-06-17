@extends('layouts.app')

@section('content')
    @include('partials.hero-section')

    @php
        $page_id = get_option('page_for_posts');
        $subtitle = get_post_meta($page_id, '_subtitle', true);
    @endphp
    <section class="bg-white text-black py-12 md:py-32 px-6">
        <div class="container mx-auto max-w-6xl">
            <div class="c-article mt-8 grid  {{ have_posts() ? 'sm:grid-cols-2' : '' }} gap-6">
                @if (!have_posts())
                    {{-- <x-alert type="warning">
                        {!! __('Sorry, geen resultaten zijn gevonden.', 'sage') !!}
                    </x-alert> --}}
                    <p class="text-center">Geen resultaten zijn gevonden.</p>
                @endif

                @while (have_posts())
                    @php(the_post())
                    @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
                @endwhile

                {!! get_the_posts_navigation() !!}
            </div>
        </div>
    </section>
@endsection
