@php
  $cardUrl = get_permalink();
  $cardTitle = get_the_title();
  $cardExcerpt = trim(wp_strip_all_tags(get_the_excerpt()));
  $cardCategories = get_the_category();
  $cardCategory = $cardCategories[0] ?? null;
@endphp

<article class="post-related__card">
  <a class="post-related__media" href="{{ $cardUrl }}" tabindex="-1" aria-hidden="true">
    @if (has_post_thumbnail())
      {!! get_the_post_thumbnail(null, 'large', [
        'class' => 'post-related__image',
        'alt' => '',
      ]) !!}
    @else
      <span class="post-related__fallback"></span>
    @endif
  </a>

  @if ($cardCategory)
    <p class="post-related__kicker">
      <a href="{{ get_category_link($cardCategory) }}">{{ $cardCategory->name }}</a>
    </p>
  @endif

  <h3 class="post-related__name">
    <a href="{{ $cardUrl }}">{!! $cardTitle !!}</a>
  </h3>

  @if ($cardExcerpt !== '')
    <p class="post-related__excerpt">{{ wp_trim_words($cardExcerpt, 22) }}</p>
  @else
    <time class="post-related__date" datetime="{{ get_the_date(DATE_W3C) }}">
      {{ get_the_date() }}
    </time>
  @endif

  <a class="post-related__more" href="{{ $cardUrl }}">
    {{ __('Read', 'sage') }}
    <span class="sr-only">{{ $cardTitle }}</span>
  </a>
</article>
