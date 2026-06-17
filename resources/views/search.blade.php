@extends('layouts.app')

@section('content')
    @if (get_query_var('post_type') === 'vacature')
        {{-- Zoekresultaten voor vacatures --}}
        <section class="py-12 md:py-32 px-6 bg-blue-800 text-white">
            <div class="container mx-auto max-w-4xl text-center">
                <h1 class="md:mb-10">
                    Zoekresultaten voor: "{{ get_search_query() }}"
                </h1>
            </div>
        </section>
        <section class="py-12 md:py-32 px-6 bg-white">
            <div class="container mx-auto max-w-4xl">

                @if (have_posts())
                    <div class="grid md:grid-cols-2 gap-12">
                        @while (have_posts())
                            @php(the_post())
                            @include('partials.content-vacature-card')
                        @endwhile
                    </div>
                @else
                    <p class="font-bold">
                        Geen vacatures gevonden. Probeer anders.
                    </p>
                @endif
            </div>
        </section>
    @else
        {{-- Standaard zoekresultaten --}}
        <h1 class="md:mb-10">@include('partials.page-header')</h1>

        @if (!have_posts())
            <x-alert type="warning">
                {!! __('Sorry, no results were found.', 'sage') !!}
            </x-alert>

            {!! get_search_form(false) !!}
        @endif

        @while (have_posts())
            @php(the_post())
            @include('partials.content-search')
        @endwhile

        {!! get_the_posts_navigation() !!}
    @endif
@endsection
