@php
  $requestedCategoryId = request()->query('category_id');

  // Fetch active dishes uploaded from Admin -> Products (cached filter categories + eager-loaded dishes)
  $latestProductsQuery = \App\Models\ProductVariant::where('status', 1)
      ->whereHas('product', static function ($q) use ($requestedCategoryId) {
          $q->where('status', 1)->whereNull('deleted_at');
          if ($requestedCategoryId) {
              $q->where('category_id', $requestedCategoryId);
          }
      })
      ->with([
          'product',
          'images' => static function ($q) {
              $q->orderByDesc('is_default')->orderBy('id')->with('gallery');
          },
          'inventory',
      ])
      ->orderByDesc('id');

  $latestProducts = $latestProductsQuery->paginate(12)->appends(request()->query());

  $filterCategories = \Illuminate\Support\Facades\Cache::remember(
      'frontend_menu_filter_categories',
      now()->addHours(2),
      static function () {
          return \App\Models\ProductCategory::where('status', 1)
              ->where('parent_id', 0)
              ->whereHas('products', static fn($q) => $q->where('status', 1)->whereNull('deleted_at'))
              ->with(['children' => static fn($q) => $q->where('status', 1)])
              ->get();
      }
  );
@endphp

<section class="furniture__products_scroller_wrap flow-rootX3 menu-catalogue-section">
  <div class="container-xxl">
    <div class="menu-catalogue-header">
      <div>
        <h2 class="menu-catalogue-title">
          All <span class="menu-catalogue-accent">Menu Items</span>
        </h2>
        <p class="menu-catalogue-subtitle">
          Handpicked street food, sizzling specials &amp; beverages freshly prepared on wheels
        </p>
      </div>

      @if ($filterCategories->isNotEmpty() || request()->has('category_id'))
        <div class="position-relative d-inline-block">
          <button class="filter-btn-custom rounded-pill d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="modal" data-bs-target="#filterOffcanvas" aria-controls="filterOffcanvas">
            <span class="material-symbols-outlined" style="font-size: 20px;">filter_alt</span>
            <span>Filter Menu</span>
          </button>
          @if(request()->has('category_id'))
            <a href="{{ url()->current() }}" class="position-absolute top-0 start-100 translate-middle badge rounded-pill filter-clear-badge d-flex align-items-center justify-content-center p-1 text-decoration-none shadow" title="Clear Filter">
              <span class="material-symbols-outlined" style="font-size: 14px; font-weight: bold;">close</span>
            </a>
          @endif
        </div>
      @endif
    </div>

    <div class="product-grid">
      @if (isset($latestProducts) && $latestProducts->count() > 0)
        @include('frontend.includes.product-card', ['variants' => $latestProducts])
      @else
        <div class="menu-empty-state">
          <h4>No menu items found.</h4>
          <p class="text-muted mb-3">
            @if (request()->has('category_id'))
              Try clearing the active filter to browse all dishes on the truck.
            @else
              Fresh street food dishes will appear here once added in Admin.
            @endif
          </p>
          @if (request()->has('category_id'))
            <a href="{{ route('category.list') }}" class="menu-empty-reset-btn">
              <span>View Full Menu</span>
            </a>
          @endif
        </div>
      @endif
    </div>

    @if(isset($latestProducts) && $latestProducts->hasPages())
    <div class="mt-5 d-flex justify-content-center category-featured-pagination-wrap">
      {{ $latestProducts->links('pagination::bootstrap-5') }}
    </div>
    @endif
  </div>
</section>

<!-- Centered Filter Modal -->
<div class="modal genericmodal fade menu-filter-modal" id="filterOffcanvas" tabindex="-1" aria-labelledby="filterOffcanvasLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-bottom">
        <div class="d-flex align-items-center gap-2">
          <span class="menu-filter-modal-icon">
            <span class="material-symbols-outlined">filter_alt</span>
          </span>
          <div>
            <h5 class="modal-title fw-bold mb-0" id="filterOffcanvasLabel">Filter Menu Items</h5>
            <small class="text-muted">Select a category to narrow down dishes</small>
          </div>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body modern_modal_body p-0">
        <div class="accordion accordion-flush" id="categoryAccordion">
          @foreach($filterCategories as $parent)
          @php
            $isParentActive = $requestedCategoryId && $parent->children->pluck('id')->contains($requestedCategoryId);
          @endphp
          <div class="accordion-item border-bottom">
            <h2 class="accordion-header" id="heading-{{ $parent->id }}">
              <button class="accordion-button {{ $isParentActive ? '' : 'collapsed' }} px-4 py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $parent->id }}" aria-expanded="{{ $isParentActive ? 'true' : 'false' }}" aria-controls="collapse-{{ $parent->id }}">
                <div class="form-check m-0 pointer-event-none">
                  <input class="form-check-input shadow-none pointer-event-none" type="checkbox" id="check-{{ $parent->id }}" {{ $isParentActive ? 'checked' : '' }} style="pointer-events: none;">
                  <label class="form-check-label fw-bold pointer-event-none" for="check-{{ $parent->id }}" style="pointer-events: none;">
                    {{ $parent->title }}
                  </label>
                </div>
              </button>
            </h2>
            <div id="collapse-{{ $parent->id }}" class="accordion-collapse collapse {{ $isParentActive ? 'show' : '' }}" aria-labelledby="heading-{{ $parent->id }}" data-bs-parent="#categoryAccordion">
              <div class="accordion-body px-4 py-2 bg-light">
                @if($parent->children->count() > 0)
                  <ul class="list-unstyled mb-0 ms-4 menu-filter-sublist ps-3 py-1">
                    @foreach($parent->children as $child)
                    <li class="mb-1">
                      <a href="{{ request()->fullUrlWithQuery(['category_id' => $child->id]) }}" class="text-decoration-none d-block p-2 rounded custom-hover-link {{ $requestedCategoryId == $child->id ? 'active' : '' }}">
                        {{ $child->title }}
                      </a>
                    </li>
                    @endforeach
                  </ul>
                @else
                  <p class="text-muted small mb-0 ms-2">No subcategories available.</p>
                @endif
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      @if($requestedCategoryId)
        <div class="modal-footer border-top justify-content-between">
          <span class="text-muted small">Active category filter applied</span>
          <a href="{{ url()->current() }}" class="btn btn-sm rounded-pill menu-filter-clear-btn">Clear Filter</a>
        </div>
      @endif
    </div>
  </div>
</div>

@push('styles')
  <link
    href="{{ asset('public/frontend/assets/dart-scss/menu-catalogue.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/menu-catalogue.css')) }}"
    rel="stylesheet">
@endpush
