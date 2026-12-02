@php($data = $spread['data'])
<section class="issue-layout mag mag-colour">
  <div class="mag-colour__edit">
    <h1 id="issue-spread-title" class="mag-colour__name">{{ $data['heading'] ?? 'Colour Edit' }}</h1>
    <div class="mag-colour__board">
      @foreach ($data['items'] ?? [] as $item)
        <figure class="mag-colour__item mag-colour__item--{{ $item['slot'] ?? 'piece' }}">
          <span class="mag-colour__num">{{ $item['n'] ?? '' }}</span>
          @if (! empty($item['file']))
            <picture>
              <source type="image/avif" srcset="{{ \App\Issue::imageAvif($item['file']) }}">
              <img src="{{ \App\Issue::image($item['file']) }}" alt="{{ $item['alt'] ?? '' }}">
            </picture>
          @endif
        </figure>
      @endforeach
      <p class="mag-colour__credits" data-placeholder="true">{{ $data['credits'] ?? '' }}</p>
    </div>
  </div>
  <figure class="mag-colour__plate">
    @if (! empty($data['plate']))
      <picture>
        <source type="image/avif" srcset="{{ \App\Issue::imageAvif($data['plate']) }}">
        <img src="{{ \App\Issue::image($data['plate']) }}" alt="{{ $data['plate_alt'] ?? '' }}">
      </picture>
    @endif
  </figure>
</section>
