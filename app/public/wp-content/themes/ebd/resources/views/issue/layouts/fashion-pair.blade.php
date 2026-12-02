@php($data = $spread['data'])
@php($portrait = $data['portrait'] ?? [])
@php($group = $data['group'] ?? [])
<section class="issue-layout mag mag-pair">
  <h1 id="issue-spread-title" class="mag-pair__title">{{ $data['heading'] ?? '' }}</h1>
  <figure class="mag-pair__plate">
    @if (! empty($portrait['file']))
      <picture>
        <source type="image/avif" srcset="{{ \App\Issue::imageAvif($portrait['file']) }}">
        <img src="{{ \App\Issue::image($portrait['file']) }}" alt="{{ $portrait['alt'] ?? '' }}" @if (! empty($portrait['position'])) style="object-position: {{ $portrait['position'] }}" @endif>
      </picture>
    @endif
    <figcaption class="mag-pair__line">{{ $data['line'] ?? '' }}</figcaption>
  </figure>
  <div class="mag-pair__page">
    <figure class="mag-pair__group">
      @if (! empty($group['file']))
        <picture>
          <source type="image/avif" srcset="{{ \App\Issue::imageAvif($group['file']) }}">
          <img src="{{ \App\Issue::image($group['file']) }}" alt="{{ $group['alt'] ?? '' }}" @if (! empty($group['position'])) style="object-position: {{ $group['position'] }}" @endif>
        </picture>
      @endif
    </figure>
    <div class="mag-pair__cols">
      @foreach ($data['columns'] ?? [] as $column)
        <div class="mag-pair__col">
          @foreach ($column as $paragraph)
            <p data-placeholder="true">{{ $paragraph }}</p>
          @endforeach
        </div>
      @endforeach
    </div>
  </div>
</section>
