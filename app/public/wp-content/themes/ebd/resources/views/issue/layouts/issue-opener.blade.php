@php($data = $spread['data'])
@php($cover = $data['cover'] ?? [])
@php($film = $data['film'] ?? [])
<section class="issue-layout opener">
  <p class="opener__bar">{{ $data['mark'] ?? 'EBD' }}</p>
  <div class="opener__stage">
    <article class="opener-cover">
      @if (! empty($cover['file']))
        <img src="{{ \App\Issue::image($cover['file']) }}" alt="{{ $cover['alt'] ?? '' }}">
      @endif
      <div class="opener-cover__type">
        <p class="opener-cover__issue">{{ $cover['issue'] ?? '' }}</p>
        <p class="opener-cover__chapter">{{ $cover['chapter'] ?? '' }}</p>
        <p class="opener-cover__mark">{{ $cover['mark'] ?? 'EBD' }}</p>
        <p class="opener-cover__magazine">{{ $cover['magazine'] ?? 'Magazine' }}</p>
        <p class="opener-cover__picks">{{ $cover['picks'] ?? '' }}</p>
        <h1 id="issue-spread-title">{{ $cover['headline'] ?? '' }}</h1>
        <p class="opener-cover__line">{{ $cover['line'] ?? '' }}</p>
      </div>
    </article>
    <figure class="opener-film">
      @if (! empty($film['file']))
        <img src="{{ \App\Issue::image($film['file']) }}" alt="{{ $film['alt'] ?? '' }}">
      @endif
      <button type="button" class="opener-play" aria-label="{{ $film['play'] ?? 'Play. The film is still to come.' }}">
        <span aria-hidden="true"></span>
      </button>
    </figure>
  </div>
  <div class="opener__pillars">
    @foreach ($data['pillars'] ?? [] as $pillar)
      <section>
        <p class="opener__num">{{ $pillar['n'] ?? '' }}</p>
        <h2>{{ $pillar['title'] ?? '' }}</h2>
        <p>{{ $pillar['text'] ?? '' }}</p>
      </section>
    @endforeach
  </div>
</section>
