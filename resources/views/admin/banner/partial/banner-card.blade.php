@php
  $slotItems = isset($customBanners[$key]) ? $customBanners[$key] : collect();
  $slotCount = count($slotItems);
  $uploadedImages = [];
  foreach ($slotItems as $banner) {
      $settings = json_decode($banner['settings'], true);
      if (!empty($settings['image'])) {
          $uploadedImages[] = $settings['image'];
      }
  }
  $hasImage = count($uploadedImages) > 0;
  $recommendedSize = $value['default_image_size'] ?? null;

  $staticImages = [
      'Ticker' => 'ticker.png',
      'Sale Block Full Width' => 'sale_block.png',
      'Subscribe Banner' => 'subscribe.png',
      'Hero Slider' => 'banner.png',
      'Hover Card' => 'hover_card.png',
      'Block Wrap' => 'block-wrap.png',
      'Brand Carousel' => 'brand.png',
      'Four Hover Cards' => '4-hover-card.png',
      'Keep Flowing Banner' => 'keep-flowing.png',
      'Shop Page Banner' => 'shop_page_banner.png',
      'Category page banner' => 'category_page_banner.png',
      'Category Sale Block' => 'category_sale_block.png',
      'Hot Deals Category Banner' => 'category_deals.png',
      'Login Page Banner' => 'login_banner.png',
      'Category Page Headline Banner' => 'category_page_headline.png',
      'App Splash Logo Banner' => 'app_intro.png',
      'App Journey Screen Banner' => 'app_splash.png',
      'App Category Page Checkout Collections' => 'category_page_app_collections.png',
      'App Home Landing Inner Banner' => 'app_home_landing_inner.png',
      'Home Page Top Category Banner' => 'home_page_top_category_banner.png',
      'Blog Page Banner' => 'blog_page_banner.png',
      'Book Collection Banner' => 'book_collection_banner.png',
      'Mega Menu Banner' => 'mega_menu_banner.png',
      'Shop Details Page Banner' => 'shop_details.png',
      'Home Page Trending Products Banner' => 'home_page_top_category_banner.png',
  ];
  $fallback = $staticImages[$value['display_name']] ?? null;
@endphp

<div class="card h-100 banner-slot-card">
  <div class="card-body d-flex flex-column justify-content-between">
    <div class="banner-slot-head">
      <div class="banner-slot-title-wrap">
        <h5 class="banner-slot-title" title="{{ $value['display_name'] }}">{{ $value['display_name'] }}</h5>
        <span class="banner-slot-meta">
          @if ($recommendedSize)
            {{ $recommendedSize }}
          @else
            Text &amp; Link Slot
          @endif
        </span>
      </div>
      <div class="banner-slot-actions">
        <span class="banner-slot-count {{ $slotCount > 0 ? 'is-populated' : '' }}"
          title="{{ $slotCount }} configured {{ $slotCount === 1 ? 'item' : 'items' }}">
          {{ $slotCount }}
        </span>
        <a href="{{ route('admin.banners.edit-banner', ['key' => $key]) }}"
          class="btn btn-sm btn-primary banner-slot-edit-btn">
          <i class="ri-pencil-line"></i>
          <span>Edit</span>
        </a>
      </div>
    </div>

    <div class="banner-slot-preview">
      @if ($hasImage)
        @php
          $visibleImages = array_slice($uploadedImages, 0, 3);
          $extraImagesCount = count($uploadedImages) - count($visibleImages);
        @endphp
        <div class="banner-slot-thumbs {{ count($visibleImages) === 1 ? 'is-single' : '' }}">
          @foreach ($visibleImages as $image)
            <div class="banner-slot-thumb-item">
              <img src="{{ asset("public/uploads/banners/$image") }}" alt="{{ $value['display_name'] }}"
                class="banner-slot-thumb-img">
            </div>
          @endforeach
          @if ($extraImagesCount > 0)
            <span class="banner-slot-more-pill">+{{ $extraImagesCount }}</span>
          @endif
        </div>
      @elseif ($fallback)
        <span class="banner-slot-default-pill">Default</span>
        <img src="{{ asset("public/backend/assetss/images/static_images/$fallback") }}"
          alt="{{ $value['display_name'] }}" class="banner-slot-fallback-img">
      @else
        <div class="banner-slot-text-placeholder">
          <i class="ri-layout-top-2-line"></i>
          <span>{{ $slotCount > 0 ? 'Configured Content' : 'No Media Preview' }}</span>
        </div>
      @endif
    </div>
  </div>
</div>
