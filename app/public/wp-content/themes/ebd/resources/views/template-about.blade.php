{{--
  Template Name: About
  The live about page: legacy, past, future, and the journey.
--}}

@extends('layouts.holding')

@php
  $about = \App\AboutPage::data();
  $aboutUrl = home_url('/about/');
  $contact = \App\DemoCatalog::url('contact');
  $film = get_theme_file_uri('resources/video/ebd-hero.mp4');
  $film2026 = get_theme_file_uri('resources/video/ebd-2026.mp4');
@endphp

@section('content')
  <div class="ebd-holding paper ebd-about">
    <header class="masthead ebd-frame">
      <a class="brand" href="{{ home_url('/') }}" aria-label="Ethical Brand Directory">
        <x-ebd-logo variant="dark" />
      </a>
      <nav aria-label="Primary">
        <a href="{{ $aboutUrl }}#legacy" class="is-current">Legacy</a>
        <a href="{{ $aboutUrl }}#past">Past</a>
        <a href="{{ $aboutUrl }}#future">Future</a>
        <a href="{{ $contact }}">Contact</a>
      </nav>
    </header>

    <main id="main">
      <section class="about-hero ebd-frame">
        <div class="about-hero__intro">
          <p class="eyebrow">About</p>
          <h1>Our legacy.<br>Our past.<br><em>Our future.</em></h1>
          <hr class="gold-rule">
        </div>
        <figure class="about-hero__plate">
          <img src="{{ \App\AboutPage::image($about['hero']['file']) }}" alt="{{ $about['hero']['alt'] }}">
        </figure>
        <p class="about-hero__lede">
          Shaping the future of fashion and reframing what luxury really means. A new chapter awaits…
          <em>Where sustainability and ethical practice is the standard.</em>
        </p>
      </section>

      <section class="about-chapter ebd-frame is-centered" id="legacy" aria-labelledby="legacy-title">
        <p class="eyebrow">01 / Our Legacy</p>
        <h2 id="legacy-title">Our Legacy</h2>
        <div class="about-chapter__body">
          <p>Ethical Brand Directory was founded in 2017 by London-based <a href="https://robertastylelee.co.uk">Luxury Personal Stylist, Style &amp; Identity Expert Roberta Lee</a>. She was tired of searching for responsibly made clothing that didn’t compromise on aesthetics for ethics.</p>
          <p>The directory became a curated home for independent fashion, beauty and lifestyle brands built on craftsmanship and integrity.</p>
          <p>Over the years, EBD attracted volunteers, interns and people looking to build careers in fashion and sustainability. We set out to support independent brands doing good, and became a platform committed to giving female founders, young women starting their careers and young people an opportunity to break into fashion and sustainability.</p>
        </div>
      </section>

      <section class="about-chapter ebd-frame is-centered" id="past" aria-labelledby="past-title">
        <p class="eyebrow">02 / Our Past</p>
        <h2 id="past-title">Our Past</h2>
        <div class="about-chapter__body">
          <p>What started as a simple spreadsheet for <a href="https://robertastylelee.co.uk/">Roberta Lee</a>’s clients became a public fashion directory, which blossomed into a London-based community, then events, then an academy, then internships, a boutique, more events, runways and fashion campaigns…</p>
          <p>We tried a bigger commercial model – we went down the investor route. It didn’t work out for us.</p>
          <p>We came back to our original purpose: to be a trusted resource for discerning fashion lovers who appreciate beautiful things, made responsibly.</p>
          <p>Nearly a decade of building, learning, and refining – we are back to storytelling, viewing sustainability through a more discerning lens.</p>
          <p>These are just some of the highlights over the past nine years – there are many more we cannot fit on this page. Ethical Brand Directory will not be forgotten but it’s time for us to evolve – we hope the holding pages show our appreciation for the journey.</p>
          <p>We remain grateful to everyone who helped make every experience possible.</p>
        </div>

        <section class="about-people" aria-label="Our team over the years" x-data="aboutTrack">
          <div class="about-people__head">
            <p class="eyebrow">Our team over the years</p>
            <div class="about-people__nav">
              <button type="button" @click="scroll(-1)">Prev</button>
              <span aria-hidden="true">·</span>
              <button type="button" @click="scroll(1)">Next</button>
            </div>
          </div>
          <ul class="about-people__track" x-ref="track" tabindex="0">
            @foreach ($about['people'] as $person)
              <li>
                <figure>
                  <img src="{{ \App\AboutPage::image($person['file']) }}" alt="{{ $person['alt'] }}">
                  <figcaption>
                    <strong>{{ $person['name'] }}</strong>
                    <span>{{ $person['role'] }}</span>
                  </figcaption>
                </figure>
              </li>
            @endforeach
          </ul>
          <div class="about-people__thanks">
            <p>A thank you to everyone who contributed no matter how big or small over the years – we couldn’t have done it all without you.</p>
            <p class="about-people__names">{{ $about['thanks'] }}</p>
          </div>
        </section>
      </section>

      <section class="about-path" id="timeline" aria-labelledby="path-title">
        <header class="about-path__head ebd-frame">
          <p class="eyebrow">2016 — 2026</p>
          <h2 id="path-title">The EBD journey</h2>
          <hr class="gold-rule">
          <nav class="about-path__years" aria-label="Years">
            @foreach ($about['eras'] as $era)
              <a href="#{{ $era['id'] }}">{{ $era['year'] }}</a>
            @endforeach
          </nav>
        </header>

        <div class="about-path__spine ebd-frame">
          <div class="about-path__line" aria-hidden="true"></div>
          @foreach ($about['eras'] as $era)
            @continue($era['now'])
            <article class="about-era" id="{{ $era['id'] }}">
              <div class="about-era__spread {{ empty($era['images']) ? 'is-copy' : '' }}">
                <div class="about-era__copy">
                  <p class="about-era__year">{{ $era['year'] }}</p>
                  <h3>{{ $era['hed'] }}</h3>
                  <p class="about-era__dek">{{ $era['dek'] }}</p>
                  <ol class="about-stories">
                    @foreach ($era['stories'] as $story)
                      <li>
                        <span>{{ $story['n'] }}</span>
                        <div>
                          @if (! empty($story['titleHref']))
                            <strong><a href="{{ $story['titleHref'] }}">{{ $story['title'] }}</a></strong>
                          @else
                            <strong>{{ $story['title'] }}</strong>
                          @endif
                          <p>{!! $story['html'] !!}</p>
                        </div>
                      </li>
                    @endforeach
                  </ol>
                </div>
                @if (! empty($era['images']))
                  <div class="about-era__visual" x-data="aboutTrack">
                    @if (count($era['images']) > 1)
                      <div class="about-strip__nav">
                        <button type="button" @click="scroll(-1)">Prev</button>
                        <span aria-hidden="true">·</span>
                        <button type="button" @click="scroll(1)">Next</button>
                      </div>
                    @endif
                    <ul class="about-strip" x-ref="track" tabindex="0">
                      @foreach ($era['images'] as $image)
                        <li>
                          <img src="{{ \App\AboutPage::image($image['file']) }}" alt="{{ $image['alt'] }}">
                          @if (! empty($image['caption']))
                            <p>{{ $image['caption'] }}</p>
                          @endif
                        </li>
                      @endforeach
                    </ul>
                  </div>
                @endif
              </div>
            </article>
          @endforeach
        </div>

        @foreach ($about['eras'] as $era)
          @continue(! $era['now'])
          <article class="about-now" id="{{ $era['id'] }}">
            <div class="about-now__spread ebd-frame">
              <div class="about-era__copy">
                <p class="about-era__year">{{ $era['year'] }}</p>
                <h3>{{ $era['hed'] }}</h3>
                <p class="about-era__dek">{{ $era['dek'] }}</p>
                <ol class="about-stories">
                  @foreach ($era['stories'] as $story)
                    <li>
                      <span>{{ $story['n'] }}</span>
                      <div>
                        <strong>{{ $story['title'] }}</strong>
                        <p>{!! $story['html'] !!}</p>
                      </div>
                    </li>
                  @endforeach
                </ol>
              </div>
              <div class="about-now__film" aria-hidden="true">
                <video src="{{ $film2026 }}" autoplay muted loop playsinline></video>
              </div>
            </div>
          </article>
        @endforeach
      </section>

      <section class="about-future" id="future" aria-labelledby="future-title">
        <div class="about-future__reel" aria-hidden="true">
          <video src="{{ $film }}" autoplay muted loop playsinline></video>
        </div>
        <div class="about-future__veil" aria-hidden="true"></div>
        <div class="ebd-frame about-future__copy">
          <p class="eyebrow">03 / Our Future</p>
          <h2 id="future-title">Our Future</h2>
          <p>The new magazine is backed by the directory. Features are coming. Join the waitlist to hear more.</p>
          <p>Partnerships with other organisations committed to breaking down barriers – helping young people contribute to real industry experience and involvement in projects that make a difference.</p>
          <p>If you would like to get involved – sponsorship, partnership or an advertorial in the new magazine – get in touch.</p>
        </div>
      </section>

      <section class="about-criteria ebd-frame" aria-labelledby="criteria-title">
        <p class="eyebrow">The standard</p>
        <h2 id="criteria-title">What we look for</h2>
        <p>Luxury should mean something again. We look for craftsmanship – the time and skill it takes to make something well. Fair wages, so a meaningful share of what you pay reaches the people who made it. Quality materials, chosen for how they endure, and how they are sourced. And pieces built to be worn for years, not one season.</p>
        <p>We remain inclusive. We list vegan and non-vegan brands, and brands that use traditional and innovative processes and materials of every kind. For us craftsmanship is key and a brand’s progress matters more than a perfect tick list of credentials.</p>
      </section>

      <section class="invite ebd-frame" aria-labelledby="invite-title">
        <p class="eyebrow">What’s Coming</p>
        <h2 id="invite-title">Editorials, Interviews &amp; Storytelling</h2>
        <hr class="gold-rule">
        <p class="copy close">Join us as we redefine luxury and help set a new standard.</p>
        <p class="copy involve-copy">If you would like to get involved with sponsorship, partnership or an advertorial in the new magazine, get in touch.</p>
        <a class="involve" href="mailto:info@robertastylelee.co.uk?subject=EBD%20magazine%20%E2%80%94%20sponsorship%2C%20partnership%20or%20advertorial">Sponsorship · Partnership · Advertorial</a>
      </section>

      <footer class="site-footer ebd-frame">
        <p class="founder">Founded by <a href="https://robertastylelee.co.uk">Roberta Lee</a></p>
        <nav aria-label="Footer">
          <a href="{{ home_url('/legal/privacy-policy/') }}">Privacy</a>
          <a href="{{ home_url('/legal/terms-of-use/') }}">Terms</a>
          <a href="{{ home_url('/legal/legal-notice/') }}">Legal</a>
        </nav>
      </footer>
    </main>
  </div>
@endsection
