@php($data = $spread['data'])
@php($shirt = $data['shirt'] ?? [])
<section class="issue-layout mag mag-party">
  <h1 id="issue-spread-title" class="mag-party__title">{{ $data['heading'] ?? '' }}</h1>
  <div class="mag-party__edit">
    <p class="mag-party__name">{{ $data['kicker'] ?? '' }}</p>
    <div class="mag-party__board">
      @foreach ($data['items'] ?? [] as $item)
        <figure class="mag-party__item mag-party__item--{{ $item['slot'] ?? 'piece' }}">
          <span class="mag-party__num">{{ $item['n'] ?? '' }}</span>
          @if (! empty($item['file']))
            <picture>
              <source type="image/avif" srcset="{{ \App\Issue::imageAvif($item['file']) }}">
              <img src="{{ \App\Issue::image($item['file']) }}" alt="{{ $item['alt'] ?? '' }}">
            </picture>
          @endif
        </figure>
      @endforeach
      <p class="mag-party__credits" data-placeholder="true">{{ $data['credits'] ?? '' }}</p>
    </div>
  </div>
  <div class="mag-party__men">
    <figure class="mag-party__shirt">
      <span class="mag-party__num">{{ $shirt['n'] ?? '' }}</span>
      @if (! empty($shirt['file']))
        <picture>
          <source type="image/avif" srcset="{{ \App\Issue::imageAvif($shirt['file']) }}">
          <img src="{{ \App\Issue::image($shirt['file']) }}" alt="{{ $shirt['alt'] ?? '' }}">
        </picture>
      @endif
    </figure>
    <h2 class="mag-party__men-title">{{ $data['men'] ?? '' }}</h2>
  </div>
</section>
