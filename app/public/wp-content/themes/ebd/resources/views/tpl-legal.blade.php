{{--
  Template Name: Legal
--}}
@extends('layouts.app-wide')

@section('content')
  <header class="post-hero journal-hero is-fallback">
    <div class="post-hero__inner px-clamp">
      <p class="legal-kicker">Legal</p>
      <h1>{!! get_the_title() !!}</h1>
    </div>
  </header>

  <article class="legal-doc py-clamp-xl">
    <div class="container px-clamp">
      <div class="legal-doc__body e-content">
        @php(the_content())
      </div>
    </div>
  </article>
@endsection
