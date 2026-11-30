@extends('layouts.holding')

@php
  $film = get_theme_file_uri('resources/video/ebd-hero.mp4');
  $poster = get_theme_file_uri('resources/video/ebd-hero-poster.jpg');
  $about = \App\DemoCatalog::url('about');
  $contact = \App\DemoCatalog::url('contact');
  $chapters = [
      ['n' => '01', 'title' => 'Our Legacy', 'text' => 'Founded in 2017 as an ethical fashion directory, with core values that will continue to shape our work.', 'href' => $about.'#legacy'],
      ['n' => '02', 'title' => 'Our Past', 'text' => 'Nearly a decade of building, learning, and refining – now seeing sustainability through a more discerning lens.', 'href' => $about.'#past'],
      ['n' => '03', 'title' => 'Our Future', 'text' => 'A new luxury editorial magazine, backed by a directory of brands – where aesthetics, ethics and sustainability are the standard.', 'href' => $about.'#future'],
  ];
@endphp

@section('content')
  <div class="ebd-holding cover">
    <div class="cover-hero">
      <header class="masthead ebd-frame cover">
        <a class="brand" href="{{ home_url('/') }}" aria-label="Ethical Brand Directory">
          <x-ebd-logo variant="light" />
        </a>
        <nav aria-label="Primary">
          <a href="{{ $about }}#legacy">Legacy</a>
          <a href="{{ $about }}#past">Past</a>
          <a href="{{ $about }}#future">Future</a>
          <a href="{{ $contact }}">Contact</a>
        </nav>
      </header>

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

  <div class="ebd-holding paper">
    <div class="paper-band">
      <section class="invite ebd-frame" aria-labelledby="invite-title">
        <p class="eyebrow">What’s Coming</p>
        <h2 id="invite-title">Editorials, Interviews &amp; Storytelling</h2>
        <hr class="gold-rule">
        <p class="copy close">Join us as we redefine luxury and help set a new standard.</p>

        <form class="waitlist" id="ebd-waitlist" method="post" action="{{ home_url('/') }}">
          <label class="sr" for="ebd-waitlist-name">Name</label>
          <input id="ebd-waitlist-name" type="text" name="name" placeholder="Your name" autocomplete="name" required>
          <label class="sr" for="ebd-waitlist-email">Email</label>
          <input id="ebd-waitlist-email" type="email" name="email" placeholder="Your email" autocomplete="email" required>
          <button type="submit">Join the waitlist</button>
          <p class="status" role="status" hidden></p>
        </form>

        <p class="copy involve-copy">
          If you would like to get involved with sponsorship, partnership or an advertorial in the new magazine, get in touch.
        </p>
        <a class="involve" href="mailto:info@robertastylelee.co.uk?subject=EBD%20magazine%20%E2%80%94%20sponsorship%2C%20partnership%20or%20advertorial">Sponsorship · Partnership · Advertorial</a>
      </section>

      <footer class="site-footer ebd-frame paper">
        <p class="founder">
          Founded by <a href="https://robertastylelee.co.uk">Roberta Lee</a>
        </p>
        <nav aria-label="Footer">
          <a href="{{ home_url('/legal/privacy-policy/') }}">Privacy</a>
          <a href="{{ home_url('/legal/terms-of-use/') }}">Terms</a>
          <a href="{{ home_url('/legal/legal-notice/') }}">Legal</a>
        </nav>
      </footer>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.getElementById('ebd-waitlist')?.addEventListener('submit', (event) => {
      event.preventDefault();
      const status = event.currentTarget.querySelector('.status');
      if (!status) return;
      status.hidden = false;
      status.textContent = 'This preview keeps your details on the page. The waitlist is not connected yet.';
    });
  </script>
@endpush
