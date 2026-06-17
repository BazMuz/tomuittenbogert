{{--
  Template Name: Diensten Template
--}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())

        @include('partials.hero-section')

        @include('partials.content-section')

        @include('components.grid')
    @endwhile
@endsection
