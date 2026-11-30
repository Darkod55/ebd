@php
  $parsed = \App\helpers()->getContentWithToc();
  $content = $parsed['content'];
  $toc = $parsed['toc'];
  $relatedPosts = \App\helpers()->getRelatedPosts((int) get_the_ID());
  $hasThumb = has_post_thumbnail();
@endphp

<article class="{{ implode(' ', get_post_class('mpx-single-post-article h-entry')) }}" x-data="postToc">
  <header class="post-hero {{ $hasThumb ? 'has-image' : 'is-fallback' }}">
    @if ($hasThumb)
      {!! get_the_post_thumbnail(null, 'full', [
        'class' => 'post-hero__media',
        'alt' => '',
        'aria-hidden' => 'true',
        'decoding' => 'async',
      ]) !!}
      <div class="post-hero__scrim" aria-hidden="true"></div>
    @endif

    <div class="post-hero__inner px-clamp">
      <h1 class="p-name">{!! get_the_title() !!}</h1>
    </div>
  </header>

  <section class="post-body py-clamp-xl">
    <div class="container px-clamp">
      <div class="mpx-single-post{{ empty($toc) ? ' is-full' : '' }}">
        @if (! empty($toc))
          <aside class="mpx-single-post__aside" aria-label="{{ __('Table of contents', 'sage') }}">
            <nav class="mpx-toc" :class="{ 'is-open': open }">
              <button
                type="button"
                class="mpx-toc__toggle"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="mpx-toc-panel"
              >
                {{ __('Contents', 'sage') }}
              </button>

              <p class="mpx-toc__label" id="mpx-toc-label">{{ __('Contents', 'sage') }}</p>

              <div id="mpx-toc-panel" class="mpx-toc__panel">
                <ol class="mpx-toc__list" aria-labelledby="mpx-toc-label">
                  @foreach ($toc as $item)
                    <li class="mpx-toc__item mpx-toc__item--h2">
                      <a
                        href="#{{ $item['id'] }}"
                        class="mpx-toc__link"
                        data-toc="{{ $item['id'] }}"
                        :class="{ 'is-active': active === $el.dataset.toc }"
                        :aria-current="active === $el.dataset.toc ? 'location' : false"
                        @click="go($event)"
                      >
                        {{ $item['title'] }}
                      </a>

                      @if (! empty($item['children']))
                        <ol class="mpx-toc__sub">
                          @foreach ($item['children'] as $child)
                            <li class="mpx-toc__item mpx-toc__item--h3">
                              <a
                                href="#{{ $child['id'] }}"
                                class="mpx-toc__link"
                                data-toc="{{ $child['id'] }}"
                                :class="{ 'is-active': active === $el.dataset.toc }"
                                :aria-current="active === $el.dataset.toc ? 'location' : false"
                                @click="go($event)"
                              >
                                {{ $child['title'] }}
                              </a>
                            </li>
                          @endforeach
                        </ol>
                      @endif
                    </li>
                  @endforeach
                </ol>
              </div>
            </nav>
          </aside>
        @endif

        <div class="mpx-single-post__main e-content mpx-single-post__content">
          {!! $content !!}
        </div>
      </div>
    </div>
  </section>
</article>

@if (! empty($relatedPosts))
  <section class="post-related py-clamp-xl" aria-labelledby="post-related-title">
    <div class="container px-clamp">
      <h2 id="post-related-title" class="post-related__title">{{ __('Related posts', 'sage') }}</h2>
      <div class="post-related__grid">
        @foreach ($relatedPosts as $relatedPost)
          @php
            $relatedId = (int) $relatedPost->ID;
            $relatedUrl = get_permalink($relatedPost);
            $relatedTitle = get_the_title($relatedPost);
            $relatedExcerpt = trim(wp_strip_all_tags(get_the_excerpt($relatedPost)));
          @endphp
          <article class="post-related__card">
            <a class="post-related__media" href="{{ $relatedUrl }}" tabindex="-1" aria-hidden="true">
              @if (has_post_thumbnail($relatedId))
                {!! get_the_post_thumbnail($relatedId, 'large', [
                  'class' => 'post-related__image',
                  'alt' => '',
                ]) !!}
              @else
                <span class="post-related__fallback"></span>
              @endif
            </a>
            <h3 class="post-related__name">
              <a href="{{ $relatedUrl }}">{!! $relatedTitle !!}</a>
            </h3>
            @if ($relatedExcerpt !== '')
              <p class="post-related__excerpt">{{ wp_trim_words($relatedExcerpt, 22) }}</p>
            @else
              <time class="post-related__date" datetime="{{ get_the_date(DATE_W3C, $relatedPost) }}">
                {{ get_the_date('', $relatedPost) }}
              </time>
            @endif
            <a class="post-related__more" href="{{ $relatedUrl }}">
              {{ __('Read', 'sage') }}
              <span class="sr-only">{{ $relatedTitle }}</span>
            </a>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endif
