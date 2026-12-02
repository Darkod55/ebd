@php($data = $spread['data'])
@php($group = $data['group'] ?? [])
@php($portrait = $data['portrait'] ?? [])
<section class="issue-layout mag mag-essay">
  <h1 id="issue-spread-title" class="mag-essay__title">{{ $data['heading'] ?? '' }}</h1>
  <figure class="mag-essay__bleed">
    @if (! empty($group['file']))
      <picture>
        <source type="image/avif" srcset="{{ \App\Issue::imageAvif($group['file']) }}">
        <img src="{{ \App\Issue::image($group['file']) }}" alt="{{ $group['alt'] ?? '' }}" @if (! empty($group['position'])) style="object-position: {{ $group['position'] }}" @endif>
      </picture>
    @endif
    <figcaption data-placeholder="true">{{ $data['caption'] ?? '' }}</figcaption>
  </figure>
  <div class="mag-essay__leaf">
    <div class="mag-essay__text">
      @foreach ($data['paragraphs'] ?? [] as $paragraph)
        <p>
          {{ $paragraph }}@if ($loop->last && ! empty($data['continuation']))<span data-placeholder="true">{{ $data['continuation'] }}</span>@endif
        </p>
      @endforeach
      @foreach ($data['tall'] ?? [] as $paragraph)
        <p class="mag-tall" data-placeholder="true">{{ $paragraph }}</p>
      @endforeach
    </div>
    <div class="mag-essay__side">
      <figure class="mag-essay__portrait">
        @if (! empty($portrait['file']))
          <picture>
            <source type="image/avif" srcset="{{ \App\Issue::imageAvif($portrait['file']) }}">
            <img src="{{ \App\Issue::image($portrait['file']) }}" alt="{{ $portrait['alt'] ?? '' }}" @if (! empty($portrait['position'])) style="object-position: {{ $portrait['position'] }}" @endif>
          </picture>
        @endif
      </figure>
      <blockquote class="mag-essay__quote" data-placeholder="true">{{ $data['quote'] ?? '' }}</blockquote>
    </div>
  </div>
</section>
