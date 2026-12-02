@php($data = $spread['data'])
@php($left = $data['left'] ?? [])
@php($right = $data['right'] ?? [])
<section class="issue-layout mag mag-fashion">
  <div class="mag-fashion__leaf">
    <header class="mag-fashion__head">
      <h1 id="issue-spread-title">{{ $data['heading'] ?? '' }}</h1>
      <p class="mag-fashion__by">By {{ $data['byline'] ?? '' }}</p>
    </header>
    <div class="mag-fashion__stage">
      <div class="mag-fashion__copy">
        <div class="mag-fashion__body">
          <p>{{ $data['opening'] ?? '' }}@if (! empty($data['continuation']))<span data-placeholder="true">{{ $data['continuation'] }}</span>@endif</p>
          @foreach ($data['more'] ?? [] as $paragraph)
            <p data-placeholder="true">{{ $paragraph }}</p>
          @endforeach
          @foreach ($data['tall'] ?? [] as $paragraph)
            <p class="mag-tall" data-placeholder="true">{{ $paragraph }}</p>
          @endforeach
        </div>
        <blockquote class="mag-fashion__quote" data-placeholder="true">{{ $data['quote'] ?? '' }}</blockquote>
        <ul class="mag-fashion__credits">
          @foreach ($data['credits'] ?? [] as $credit)
            <li><strong>{{ $credit['role'] ?? '' }}</strong> {{ $credit['names'] ?? '' }}</li>
          @endforeach
        </ul>
      </div>
      <figure class="mag-fashion__shot">
        @if (! empty($left['file']))
          <picture>
            <source type="image/avif" srcset="{{ \App\Issue::imageAvif($left['file']) }}">
            <img src="{{ \App\Issue::image($left['file']) }}" alt="{{ $left['alt'] ?? '' }}" @if (! empty($left['position'])) style="object-position: {{ $left['position'] }}" @endif>
          </picture>
        @endif
        <figcaption>{{ $data['caption'] ?? '' }}</figcaption>
      </figure>
    </div>
  </div>
  <figure class="mag-fashion__bleed">
    @if (! empty($right['file']))
      <picture>
        <source type="image/avif" srcset="{{ \App\Issue::imageAvif($right['file']) }}">
        <img src="{{ \App\Issue::image($right['file']) }}" alt="{{ $right['alt'] ?? '' }}" @if (! empty($right['position'])) style="object-position: {{ $right['position'] }}" @endif>
      </picture>
    @endif
    <figcaption>{{ $data['caption'] ?? '' }}</figcaption>
  </figure>
</section>
