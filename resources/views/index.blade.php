@extends('layouts.app')

@section('content')
    @include('partials.hero-section')

    <section class="bg-white px-6 py-12 text-black md:py-32">
        <div class="container mx-auto max-w-7xl">
            @if (have_posts())
                <div class="grid gap-6 md:grid-cols-3">
                    @while (have_posts())
                        @php(the_post())

                        @include('partials.card', [
                            'postId' => get_the_ID(),
                        ])
                    @endwhile
                </div>

                <div class="mt-10">
                    {!! get_the_posts_navigation() !!}
                </div>
            @else
                <p class="text-center">Geen resultaten zijn gevonden.</p>
            @endif
        </div>
    </section>
@endsection
