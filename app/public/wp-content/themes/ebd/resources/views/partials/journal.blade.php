@php
  $postsPageId = (int) get_option('page_for_posts');
  $journalUrl = $postsPageId ? get_permalink($postsPageId) : home_url('/');
  $categories = get_categories([
      'hide_empty' => true,
  ]);
  $heading = is_category() ? single_cat_title('', false) : __('Journal', 'sage');
@endphp

<header class="post-hero journal-hero is-fallback">
  <div class="post-hero__inner px-clamp">
    <h1>{{ $heading }}</h1>
  </div>
</header>

<section class="journal py-clamp-xl">
  <div class="container px-clamp">
    @if ($categories)
      <nav class="journal-filter" aria-label="{{ __('Categories', 'sage') }}">
        <a class="journal-filter__link" href="{{ $journalUrl }}" @if (is_home()) aria-current="page" @endif>
          {{ __('All', 'sage') }}
        </a>
        @foreach ($categories as $category)
          <a
            class="journal-filter__link"
            href="{{ get_category_link($category) }}"
            @if (is_category($category->term_id)) aria-current="page" @endif
          >
            {{ $category->name }}
          </a>
        @endforeach
      </nav>
    @endif

    @if (! have_posts())
      <p class="journal__empty">{{ __('No posts have been published yet.', 'sage') }}</p>
    @else
      <div class="post-related__grid">
        @while (have_posts())
          @php(the_post())
          @include('partials.post-card')
        @endwhile
      </div>

      @include('partials.pagination')
    @endif
  </div>
</section>
