{{--
  Template Name: Shop Your Values
  The directory’s values, set in the paper holding-page system.
--}}

@extends('layouts.holding')

@php
  $aboutUrl = home_url('/about/');
  $contact = \App\DemoCatalog::url('contact');
  $values = [
      ['file' => 'bespoke.png', 'name' => 'Bespoke'],
      ['file' => 'community.png', 'name' => 'Community'],
      ['file' => 'donates-to-charity.png', 'name' => 'Donates to Charity'],
      ['file' => 'eco-friendly.png', 'name' => 'Eco-Friendly'],
      ['file' => 'fair-trade.png', 'name' => 'Fair Trade'],
      ['file' => 'handmade.png', 'name' => 'Handmade'],
      ['file' => 'loved-by-rsl.png', 'name' => 'Loved by RSL'],
      ['file' => 'natural-materials.png', 'name' => 'Natural Materials'],
      ['file' => 'not-tested-on-animals.png', 'name' => 'Not Tested on Animals'],
      ['file' => 'organic-materials.png', 'name' => 'Organic Materials'],
      ['file' => 'pre-loved.png', 'name' => 'Pre-Loved'],
      ['file' => 'recycle.png', 'name' => 'Recycle'],
      ['file' => 'supporting-women.png', 'name' => 'Supporting Women'],
      ['file' => 'transparency.png', 'name' => 'Transparency'],
      ['file' => 'vegan.png', 'name' => 'Vegan'],
  ];
@endphp

@section('content')
  <div class="ebd-holding paper ebd-about ebd-syv">
    <header class="masthead ebd-frame">
      <a class="brand" href="{{ home_url('/') }}" aria-label="Ethical Brand Directory">
        <x-ebd-logo variant="dark" />
      </a>
      <nav aria-label="Primary">
        <a href="{{ $aboutUrl }}#legacy">Legacy</a>
        <a href="{{ $aboutUrl }}#past">Past</a>
        <a href="{{ $aboutUrl }}#future">Future</a>
        <a href="{{ $contact }}">Contact</a>
      </nav>
    </header>

    <main id="main">
      <section class="syv-hero ebd-frame">
        <p class="eyebrow">The directory</p>
        <h1>Shop your<br><em>values.</em></h1>
        <hr class="gold-rule">
        <p class="syv-lede">
          We believe that as a business, it is important for us to define our values – and as a consumer that you are able to shop by them. These values set a standard for how we want to run our business and what impact we want to have on the world. We do the hard work for you, scouting for brands that we believe act with integrity, honesty and create products or provide services that can help you make a positive impact.
        </p>
      </section>

      <section class="about-chapter ebd-frame is-centered" aria-labelledby="syv-standard-title">
        <h2 id="syv-standard-title">A standard you can shop by</h2>
        <div class="about-chapter__body">
          <p>Our Founder <a href="https://robertastylelee.co.uk/">Roberta Lee</a> wanted to make it easy for style conscious consumers like you to find brands that are aligned with your values, without feeling the need to sacrifice on luxury items in order to do good. Our simple values icons help you see which brands are aligned with the things you care about the most.</p>
          <p>Our brands must meet basic ethical business conduct criteria that expects ‘fair pay and dignified working conditions for all people involved in their business’, evidence of sustainable business practices, and be aligned with at least three of the EBD values below, as well as working towards at least one of the Sustainable Development Goals.</p>
          <p>Discover a range of beautiful but responsible brands, that prioritise people and the planet on our <a href="{{ home_url('/brand') }}">directory</a>.</p>
        </div>
      </section>

      <section class="syv-marks ebd-frame" aria-labelledby="syv-values-title">
        <p class="eyebrow">The marks</p>
        <h2 id="syv-values-title">Ethical Brand values</h2>
        <ul class="syv-grid">
          @foreach ($values as $value)
            <li>
              <img src="{{ get_theme_file_uri('resources/images/values/' . $value['file']) }}" alt="">
              <h3>{{ $value['name'] }}</h3>
            </li>
          @endforeach
        </ul>
      </section>

      <section class="syv-ethics ebd-frame" aria-labelledby="syv-ethics-title">
        <p class="eyebrow">The foundation</p>
        <h2 id="syv-ethics-title">Ethics &amp; sustainability</h2>
        <div class="about-chapter__body">
          <p>Unlike most businesses our Founder Roberta Lee sat down and created her values first and built everything else on top of them. They are the foundation. They are our guiding principles in all that we do, at work, at home and everything in-between.</p>
        </div>
        <blockquote class="syv-quote">
          <p>I believe it is possible to live life and do business ethically and sustainably without causing harm to other people, and minimising our negative impact on the planet.</p>
          <footer>Roberta Lee</footer>
        </blockquote>
        <div class="about-chapter__body">
          <p>You can read more about <a href="{{ home_url('/ethics/') }}">Ethics</a> and <a href="{{ home_url('/sustainability/') }}">Sustainability</a> at EBD, and visit <a href="https://robertastylelee.co.uk/ethics-and-sustainability/">Roberta Style Lee</a> to see how it began.</p>
        </div>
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
