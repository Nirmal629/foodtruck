@extends('frontend.layouts.app')
@section('title', @$title ?: 'News & Blogs')

@push('styles')
  <link
    href="{{ asset('public/frontend/assets/dart-scss/blog-page.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/blog-page.css')) }}"
    rel="stylesheet">
@endpush

@section('content')
  @php
    $settings = json_decode($page->settings ?? '{}', true) ?: [];
    $configuredImage = $settings['image'] ?? null;
    $configuredRelativePath = $configuredImage
      ? config('defaults.banner_image_path') . $configuredImage
      : null;
    $bannerRelativeFs = $configuredRelativePath
      ? preg_replace('/^public\//', '', $configuredRelativePath)
      : null;
    $heroImageUrl = ($bannerRelativeFs && file_exists(public_path($bannerRelativeFs)))
      ? asset($configuredRelativePath)
      : asset('public/uploads/banners/1796281269_6b1113b54f4f9.png');

    $rawTitle = trim((string) ($page->title ?? ''));
    $showCustomTitle = $rawTitle !== '' && strcasecmp($rawTitle, 'Blogs') !== 0;
    $rawContentText = trim(strip_tags((string) ($settings['content'] ?? '')));
    $heroDesc = ($rawContentText !== '' && strcasecmp($rawContentText, 'test') !== 0)
      ? $rawContentText
      : 'Behind-the-scenes stories, chef recipes, seasonal street specials, and live updates straight from our rolling kitchen.';

    $hasActiveFilter = request('search') || request('from_date') || request('to_date');
  @endphp

  <main class="blog-theme-page">
    {{-- Full-Width Full-Image Theme Hero Section --}}
    <section class="blog-hero-section" aria-label="Blog Showcase Hero">
      <div class="blog-hero-shell">
        <img
          class="blog-hero-bg-img"
          src="{{ $heroImageUrl }}"
          alt="{{ $rawTitle ?: 'Food Truck News & Blogs' }}"
          decoding="async"
          fetchpriority="high"
        >
        <div class="blog-hero-overlay" aria-hidden="true"></div>

        <div class="container-xxl blog-hero-inner">
          <div class="blog-hero-content">
            <span class="blog-hero-eyebrow">
              <span class="material-symbols-outlined">newspaper</span>
              Kitchen Journal &amp; Stories
            </span>

            <h1 class="blog-hero-title">
              @if ($showCustomTitle)
                {{ $rawTitle }}
              @else
                Food Truck <span class="blog-hero-accent">News &amp; Blogs</span>
              @endif
            </h1>

            <p class="blog-hero-desc">{{ $heroDesc }}</p>

            <div class="blog-hero-highlights">
              <span class="blog-hero-chip">
                <span class="material-symbols-outlined">local_fire_department</span>
                Street Stories
              </span>
              <span class="blog-hero-chip">
                <span class="material-symbols-outlined">restaurant</span>
                Chef Specials
              </span>
              <span class="blog-hero-chip">
                <span class="material-symbols-outlined">campaign</span>
                Truck Updates
              </span>
            </div>

            <a href="#blog-toolbar-section" class="blog-hero-cta">
              Browse Articles
              <span class="material-symbols-outlined">arrow_downward</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <div class="container-xxl" id="blog-toolbar-section">
      {{-- Fast Lightweight Filter Toolbar (Zero heavy daterangepicker / moment.js overhead) --}}
      <div class="blog-toolbar-card">
        <form id="blog-filter-form" action="{{ route('blogs') }}" method="GET">
          <div class="blog-filter-grid">
            <div class="blog-search-col">
              <label for="blog_search_input" class="blog-filter-label">Search Articles</label>
              <div class="blog-search-box">
                <input
                  type="text"
                  id="blog_search_input"
                  name="search"
                  class="blog-filter-input"
                  placeholder="Search by article title..."
                  value="{{ request('search') }}"
                >
                <div class="blog-search-submit" type="submit" aria-label="Search blogs" title="Search">
                  <span class="material-symbols-outlined">search</span>
                </div>
              </div>
            </div>

            <div>
              <label for="from_date" class="blog-filter-label">From Date</label>
              <input
                type="date"
                name="from_date"
                id="from_date"
                class="blog-filter-input js-blog-date-input"
                value="{{ request('from_date') }}"
              >
            </div>

            <div>
              <label for="to_date" class="blog-filter-label">To Date</label>
              <input
                type="date"
                name="to_date"
                id="to_date"
                class="blog-filter-input js-blog-date-input"
                value="{{ request('to_date') }}"
              >
            </div>

            <div class="blog-filter-actions">
              <button
                type="button"
                id="reset-btn"
                class="blog-btn-reset {{ $hasActiveFilter ? '' : 'd-none' }}"
                onclick="resetFilters()"
              >
                <span class="material-symbols-outlined">close</span>
                Reset
              </button>
            </div>
          </div>
        </form>
      </div>

      <div id="blog-list-container">
        @include('frontend.pages.blog.blog-list')
      </div>
    </div>
  </main>
@endsection

@push('scripts')
<script>
  (function () {
    const form = document.getElementById('blog-filter-form');
    const container = document.getElementById('blog-list-container');
    const resetBtn = document.getElementById('reset-btn');
    const fromInput = document.getElementById('from_date');
    const toInput = document.getElementById('to_date');
    const searchInput = document.getElementById('blog_search_input');

    if (!form || !container) {
      return;
    }

    let activeController = null;

    function toggleResetVisibility() {
      if (!resetBtn) {
        return;
      }
      const hasFilter = Boolean(
        (searchInput && searchInput.value.trim()) ||
        (fromInput && fromInput.value) ||
        (toInput && toInput.value)
      );
      resetBtn.classList.toggle('d-none', !hasFilter);
    }

    function loadBlogs(targetUrl = null, pushState = true) {
      if (activeController) {
        activeController.abort();
      }
      activeController = new AbortController();

      const params = new URLSearchParams(new FormData(form));
      for (const [k, v] of [...params.entries()]) {
        if (!v || !v.trim()) {
          params.delete(k);
        }
      }

      let requestUrl;
      if (targetUrl) {
        requestUrl = new URL(targetUrl, window.location.origin);
      } else {
        requestUrl = new URL(form.getAttribute('action') || window.location.pathname, window.location.origin);
        requestUrl.search = params.toString();
      }

      container.classList.add('is-loading');

      fetch(requestUrl.toString(), {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        signal: activeController.signal
      })
        .then(function (response) {
          if (!response.ok) {
            throw new Error('Request failed');
          }
          return response.json();
        })
        .then(function (data) {
          if (typeof data.html === 'string') {
            container.innerHTML = data.html;
          }
          if (pushState && window.history && window.history.replaceState) {
            window.history.replaceState({}, '', requestUrl.toString());
          }
          toggleResetVisibility();
        })
        .catch(function (err) {
          if (err && err.name === 'AbortError') {
            return;
          }
          if (typeof iziNotify === 'function') {
            iziNotify('Oops!', 'Failed to load blogs. Please try again.', 'error');
          }
        })
        .finally(function () {
          container.classList.remove('is-loading');
        });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      loadBlogs();
    });

    [fromInput, toInput].forEach(function (input) {
      if (input) {
        input.addEventListener('change', function () {
          loadBlogs();
        });
      }
    });

    /* Single delegated listener handles both initial & AJAX-refreshed pagination links */
    container.addEventListener('click', function (e) {
      const link = e.target.closest('nav a');
      if (!link) {
        return;
      }
      const href = link.getAttribute('href');
      if (href && href !== '#') {
        e.preventDefault();
        loadBlogs(href);
        container.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });

    window.resetFilters = function () {
      if (fromInput) fromInput.value = '';
      if (toInput) toInput.value = '';
      if (searchInput) searchInput.value = '';
      loadBlogs('{{ route('blogs') }}');
    };

    window.addEventListener('popstate', function () {
      loadBlogs(window.location.href, false);
    });
  })();
</script>
@endpush
