@php($data = $spread['data'])
@php($ad = $data['ad'] ?? [])
<section class="issue-layout mag mag-gap">
  <div class="mag-gap__essay">
    <h1 id="issue-spread-title">{!! $data['heading'] ?? '' !!}</h1>
    <div class="mag-gap__cols">
      @foreach ($data['columns'] ?? [] as $column)
        <div class="mag-gap__col">
          @foreach ($column as $paragraph)
            <p @if (! empty($paragraph['placeholder'])) data-placeholder="true" @endif>{{ $paragraph['text'] ?? '' }}</p>
          @endforeach
        </div>
      @endforeach
    </div>
  </div>
  <figure class="mag-gap__ad">
    @if (! empty($ad['file']))
      <picture>
        <source type="image/avif" srcset="{{ \App\Issue::imageAvif($ad['file']) }}">
        <img src="{{ \App\Issue::image($ad['file']) }}" alt="{{ $ad['alt'] ?? '' }}">
      </picture>
    @endif
    <span class="mag-gap__mark" aria-hidden="true">1</span>
    <figcaption data-placeholder="true">
      <p class="mag-gap__brand">{{ $ad['brand'] ?? '' }}</p>
      <p class="mag-gap__where">{{ $ad['where'] ?? '' }}</p>
    </figcaption>
    @if (! empty($ad['qr']))
      <img class="mag-gap__qr" src="{{ \App\Issue::image($ad['qr']) }}" alt="{{ $ad['qr_alt'] ?? '' }}">
    @endif
  </figure>
</section>
