@php
  $aboutUrl = home_url('/about/');
  $contactUrl = \App\DemoCatalog::url('contact');
  $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
  if (! isset($current)) {
      $current = match (true) {
          $path === 'journal' || str_starts_with($path, 'journal/') => 'journal',
          $path === 'shop-your-values' => 'values',
          default => '',
      };
  }
  $links = [
      ['label' => 'Legacy', 'url' => $aboutUrl.'#legacy', 'key' => 'legacy'],
      ['label' => 'Past', 'url' => $aboutUrl.'#past', 'key' => 'past'],
      ['label' => 'Future', 'url' => $aboutUrl.'#future', 'key' => 'future'],
      ['label' => 'Journal', 'url' => home_url('/journal/'), 'key' => 'journal'],
      ['label' => 'Values', 'url' => home_url('/shop-your-values/'), 'key' => 'values'],
      ['label' => 'Contact', 'url' => $contactUrl, 'key' => 'contact'],
  ];
@endphp

<header class="ebd-site-bar">
  <div class="ebd-site-bar__inner">
    <a class="ebd-wordmark" href="{{ home_url('/') }}" aria-label="Ethical Brand Directory">EBD</a>
    <nav aria-label="Primary">
      @foreach ($links as $link)
        <a href="{{ $link['url'] }}" @if (($current ?? '') === $link['key']) class="is-current" aria-current="page" @endif>{{ $link['label'] }}</a>
      @endforeach
    </nav>
  </div>
</header>
