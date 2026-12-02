@extends('layouts.holding')

@php
  $film = get_theme_file_uri('resources/video/ebd-hero.mp4');
  $poster = get_theme_file_uri('resources/video/ebd-hero-poster.jpg');
  $about = home_url('/about/');
  $chapters = [
      ['n' => '01', 'title' => 'Our Legacy', 'text' => 'Founded in 2017 as an ethical fashion directory, with core values that will continue to shape our work.', 'href' => $about.'#legacy'],
      ['n' => '02', 'title' => 'Our Past', 'text' => 'Nearly a decade of building, learning, and refining – now seeing sustainability through a more discerning lens.', 'href' => $about.'#past'],
      ['n' => '03', 'title' => 'Our Future', 'text' => 'A new luxury editorial magazine, backed by a directory of brands – where aesthetics, ethics and sustainability are the standard.', 'href' => $about.'#future'],
  ];
@endphp

@section('content')
  <div class="ebd-holding cover">
    <div class="cover-hero">
      <a class="hero-mark ebd-frame" href="{{ home_url('/') }}">
        <x-ebd-logo variant="light" />
      </a>

      <main class="stage" id="main">
        <div class="reel" aria-hidden="true">
          <div class="clip">
            <video
              src="{{ $film }}"
              poster="{{ $poster }}"
              autoplay
              muted
              loop
              playsinline
              preload="auto"
              disablepictureinpicture
              tabindex="-1"
            ></video>
          </div>
        </div>
        <div class="veil" aria-hidden="true"></div>
        <section class="cover-page ebd-frame">
          <p class="vol">Est. 2017 · London</p>
          <h1 aria-label="Redefining Luxury">
            <span class="line-one" aria-hidden="true">
              @foreach (str_split('Redefining') as $letter)
                <span>{{ $letter }}</span>
              @endforeach
            </span>
            <span class="line-two" aria-hidden="true">Luxury</span>
          </h1>
          <hr class="gold-rule">
          <p class="deck">
            Shaping the future of fashion and reframing what luxury really means. A new chapter awaits…
            <em>Where sustainability and ethical practice is the standard.</em>
          </p>
        </section>
      </main>
    </div>

    <nav class="contents ebd-frame" aria-label="Chapters">
      @foreach ($chapters as $chapter)
        <a href="{{ $chapter['href'] }}">
          <span>{{ $chapter['n'] }}</span>
          <strong>{{ $chapter['title'] }}</strong>
          <em>{{ $chapter['text'] }}</em>
        </a>
      @endforeach
    </nav>
  </div>
@endsection
