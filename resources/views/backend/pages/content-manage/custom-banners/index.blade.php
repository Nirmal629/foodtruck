@extends('backend.layouts.app')

@section('page-styles')
@endsection

@section('content')
  @php
    $bothCount = !empty($bothBanners) ? count($bothBanners) : 0;
    $webCount = !empty($webBanners) ? count($webBanners) : 0;
    $appCount = !empty($appBanners) ? count($appBanners) : 0;
    $totalCount = $bothCount + $webCount + $appCount;
  @endphp

  <x-breadcrumb :pageTitle="$cardHeader" :skipLevels=[] />

  <div class="custom-banners-page">
    <div class="card custom-banners-toolbar-card">
      <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills banners-filter-tabs mb-0" role="tablist">
          <li class="nav-item" role="presentation">
            <button type="button" class="nav-link active js-banner-tab-btn" data-filter-group="all">
              <span>All</span>
              <span class="banners-tab-count">{{ $totalCount }}</span>
            </button>
          </li>
          @if ($bothCount > 0)
            <li class="nav-item" role="presentation">
              <button type="button" class="nav-link js-banner-tab-btn" data-filter-group="both">
                <span>Web &amp; App</span>
                <span class="banners-tab-count">{{ $bothCount }}</span>
              </button>
            </li>
          @endif
          @if ($webCount > 0)
            <li class="nav-item" role="presentation">
              <button type="button" class="nav-link js-banner-tab-btn" data-filter-group="web">
                <span>Web</span>
                <span class="banners-tab-count">{{ $webCount }}</span>
              </button>
            </li>
          @endif
          @if ($appCount > 0)
            <li class="nav-item" role="presentation">
              <button type="button" class="nav-link js-banner-tab-btn" data-filter-group="app">
                <span>App</span>
                <span class="banners-tab-count">{{ $appCount }}</span>
              </button>
            </li>
          @endif
        </ul>

        <div class="banners-search-wrap filter-small mb-0">
          <div class="input-group">
            <input type="text" class="form-control font-14" id="bannerSearchInput"
              placeholder="Search banners..." aria-label="Search banners...">
            <button class="btn btn-dark btn-sm" type="button" id="bannerSearchClearBtn" aria-label="Search">
              <i class="ri-search-2-line font-18"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- Both Web & App Banners Card --}}
    @if ($bothCount > 0)
      <div class="card custom-banners-section-card js-banner-section" data-banner-group="both">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="header-title mb-0">Both Web &amp; App Banners</h4>
          <span class="banners-section-badge">{{ $bothCount }} {{ $bothCount === 1 ? 'slot' : 'slots' }}</span>
        </div>
        <div class="card-body">
          <div class="row banners-card-grid">
            @foreach ($bothBanners as $key => $value)
              <div class="col-lg-4 col-md-6 js-banner-card-item"
                data-banner-search="{{ strtolower(($value['display_name'] ?? '') . ' ' . $key . ' ' . ($value['default_image_size'] ?? '')) }}">
                @include('admin.banner.partial.banner-card', ['key' => $key, 'value' => $value])
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    {{-- Web Banners Card --}}
    @if ($webCount > 0)
      <div class="card custom-banners-section-card js-banner-section" data-banner-group="web">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="header-title mb-0">Web Banners</h4>
          <span class="banners-section-badge">{{ $webCount }} {{ $webCount === 1 ? 'slot' : 'slots' }}</span>
        </div>
        <div class="card-body">
          <div class="row banners-card-grid">
            @foreach ($webBanners as $key => $value)
              <div class="col-lg-4 col-md-6 js-banner-card-item"
                data-banner-search="{{ strtolower(($value['display_name'] ?? '') . ' ' . $key . ' ' . ($value['default_image_size'] ?? '')) }}">
                @include('admin.banner.partial.banner-card', ['key' => $key, 'value' => $value])
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    {{-- App Banners Card --}}
    @if ($appCount > 0)
      <div class="card custom-banners-section-card js-banner-section" data-banner-group="app">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="header-title mb-0">App Banners</h4>
          <span class="banners-section-badge">{{ $appCount }} {{ $appCount === 1 ? 'slot' : 'slots' }}</span>
        </div>
        <div class="card-body">
          <div class="row banners-card-grid">
            @foreach ($appBanners as $key => $value)
              <div class="col-lg-4 col-md-6 js-banner-card-item"
                data-banner-search="{{ strtolower(($value['display_name'] ?? '') . ' ' . $key . ' ' . ($value['default_image_size'] ?? '')) }}">
                @include('admin.banner.partial.banner-card', ['key' => $key, 'value' => $value])
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    <div class="card custom-banners-empty-wrap d-none" id="bannersEmptyState">
      <div class="card-body py-5 text-center">
        <div class="table-empty-card">
          <div class="table-empty-icon">
            <i class="mdi mdi-image-multiple-outline"></i>
          </div>
          <h6 class="table-empty-title">No Banners Found</h6>
          <p class="table-empty-desc">No banner slots match the current platform filter or search query.</p>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('page-scripts')
  <script>
    (function() {
      let activeGroup = 'all';
      const tabButtons = document.querySelectorAll('.js-banner-tab-btn');
      const searchInput = document.getElementById('bannerSearchInput');
      const sections = document.querySelectorAll('.js-banner-section');
      const emptyState = document.getElementById('bannersEmptyState');

      function filterBanners() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let totalVisibleCards = 0;

        sections.forEach(function(section) {
          const group = section.getAttribute('data-banner-group');
          const groupMatches = activeGroup === 'all' || activeGroup === group;
          const items = section.querySelectorAll('.js-banner-card-item');
          let visibleInSection = 0;

          items.forEach(function(item) {
            const haystack = item.getAttribute('data-banner-search') || '';
            const show = groupMatches && (!query || haystack.indexOf(query) !== -1);
            item.classList.toggle('d-none', !show);
            if (show) {
              visibleInSection++;
              totalVisibleCards++;
            }
          });

          section.classList.toggle('d-none', visibleInSection === 0);
        });

        if (emptyState) {
          emptyState.classList.toggle('d-none', totalVisibleCards > 0);
        }
      }

      tabButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
          activeGroup = btn.getAttribute('data-filter-group') || 'all';
          tabButtons.forEach(function(b) {
            b.classList.toggle('active', b === btn);
          });
          filterBanners();
        });
      });

      if (searchInput) {
        searchInput.addEventListener('input', filterBanners);
      }
    })();
  </script>
@endsection
