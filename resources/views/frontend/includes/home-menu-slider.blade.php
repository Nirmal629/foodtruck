@php
  $menuFallbackImg = asset('public/frontend/assets/img/default_thumb.jpg');
  $menuItems = $homeMenus ?? \App\Models\HomeMenu::getActiveForHome();
  $currencyMeta = $menuCurrency ?? ['symbol' => '₹', 'position' => 'left'];

  $inCartHomeMenuIds = [];
  if ($menuItems->isNotEmpty()) {
    $hmSkus = $menuItems->map(fn($m) => 'HM-' . $m->id)->all();
    $hmVariantMap = \App\Models\ProductVariant::query()
      ->whereIn('sku', $hmSkus)
      ->pluck('id', 'sku');

    if ($hmVariantMap->isNotEmpty()) {
      $activeVariantIds = \Illuminate\Support\Facades\Auth::check()
        ? \App\Models\Cart::query()
            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('is_saved_for_later', false)
            ->whereIn('product_variant_id', $hmVariantMap->values())
            ->pluck('product_variant_id')
            ->all()
        : collect(session('guest_cart', []))
            ->filter(fn($c) => !($c['is_saved_for_later'] ?? false))
            ->pluck('product_variant_id')
            ->all();

      foreach ($hmVariantMap as $sku => $vId) {
        if (in_array((int) $vId, array_map('intval', $activeVariantIds), true)) {
          $inCartHomeMenuIds[] = (int) str_replace('HM-', '', (string) $sku);
        }
      }
    }
  }
@endphp

@if ($menuItems->isNotEmpty())
<section class="home-menu-slider-section" aria-label="Our Special Menu">
  <div class="container-xxl">
    <div class="home-menu-stage">
      <div class="home-menu-header">
        <div class="home-menu-title-group">
          <span class="home-menu-eyebrow">
            <span class="material-symbols-outlined">restaurant_menu</span>
            Fresh From Our Truck
          </span>
          <h2 class="home-menu-heading">
            Our Special <span class="home-menu-heading-accent">Menu</span>
          </h2>
          <p class="home-menu-subtitle">Hot, crispy street-food favorites crafted fresh to order every day</p>
        </div>
      </div>

      <div class="home-menu-carousel-wrap">
        <button type="button" class="home-menu-nav-btn home-menu-prev" aria-label="Previous menu items">
          <span class="material-symbols-outlined">chevron_left</span>
        </button>

        <div class="swiper home-menu-swiper">
          <div class="swiper-wrapper">
            @foreach ($menuItems as $menuItem)
              @php
                [$line1, $line2] = $menuItem->twoLineParts();
                $isAlreadyInCart = in_array((int) $menuItem->id, $inCartHomeMenuIds, true);
              @endphp
              <div class="swiper-slide">
                <article class="home-menu-card">
                  <div class="home-menu-cart-action-wrap {{ $isAlreadyInCart ? 'd-none' : '' }}">
                    <button type="button"
                      class="home-menu-add-cart-btn js-home-menu-add-cart"
                      data-home-menu-id="{{ $menuItem->id }}"
                      data-has-plate="{{ $menuItem->hasPlateOptions() ? '1' : '0' }}"
                      data-selected-plate="{{ $menuItem->hasPlateOptions() ? ($defaultPlate ?? 'half') : '' }}"
                      title="Add to Cart"
                      aria-label="Add {{ $menuItem->name }} to Cart">
                      <span class="material-symbols-outlined home-menu-btn-icon">local_mall</span>
                    </button>
                  </div>

                  <div class="home-menu-img-ring">
                    <div class="home-menu-img-wrap">
                      <img
                        src="{{ $menuItem->image_url }}"
                        alt="{{ $menuItem->name }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ $menuFallbackImg }}';"
                      />
                    </div>
                  </div>
                  <div class="home-menu-info">
                    <h3 class="home-menu-name" title="{{ $menuItem->name }}">
                      <span>{{ $line1 }}</span>
                      <span>{{ $line2 !== '' ? $line2 : "\u{00A0}" }}</span>
                    </h3>

                    <div class="home-menu-footer">
                      <div class="home-menu-price-col">
                        @if ($menuItem->hasPlateOptions())
                          @php
                            $halfFormatted = $menuItem->formatHalfPrice($currencyMeta['symbol'], $currencyMeta['position']);
                            $fullFormatted = $menuItem->formatFullPrice($currencyMeta['symbol'], $currencyMeta['position']);
                            $defaultPlate = $halfFormatted !== null ? 'half' : 'full';
                          @endphp
                          <div class="home-menu-plate-prices" role="group" aria-label="Select plate size">
                            @if ($halfFormatted !== null)
                              <button type="button"
                                class="home-menu-price home-menu-price-plate home-menu-plate-choice {{ $defaultPlate === 'half' ? 'is-selected' : '' }}"
                                data-plate="half">
                                Half {{ $halfFormatted }}
                              </button>
                            @endif
                            @if ($fullFormatted !== null)
                              <button type="button"
                                class="home-menu-price home-menu-price-plate home-menu-plate-choice {{ $defaultPlate === 'full' ? 'is-selected' : '' }}"
                                data-plate="full">
                                Full {{ $fullFormatted }}
                              </button>
                            @endif
                          </div>
                        @else
                          <div class="home-menu-price">
                            {{ $menuItem->formatPrice($currencyMeta['symbol'], $currencyMeta['position']) }}
                          </div>
                        @endif
                      </div>
                    </div>

                  </div>
                </article>
              </div>
            @endforeach
          </div>
        </div>

        <button type="button" class="home-menu-nav-btn home-menu-next" aria-label="Next menu items">
          <span class="material-symbols-outlined">chevron_right</span>
        </button>
      </div>

      <div class="home-menu-pagination"></div>
    </div>
  </div>
</section>
@endif

@push('styles')
<style>
  .home-menu-slider-section {
    padding: 28px 0 18px;
    position: relative;
  }

  .home-menu-stage {
    position: relative;
    padding: 36px 28px 28px;
    /* border-radius: 24px;
    background: linear-gradient(155deg, rgba(255, 255, 255, 0.92) 0%, rgba(255, 246, 234, 0.88) 58%, rgba(254, 236, 224, 0.9) 100%);
    border: 1px solid rgba(236, 97, 0, 0.14);
    box-shadow:
      0 22px 48px -18px rgba(173, 74, 14, 0.16),
      0 6px 18px -6px rgba(42, 24, 16, 0.05); */
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    overflow: hidden;
  }

  .home-menu-stage::before {
    content: "";
    position: absolute;
    top: -90px;
    right: -70px;
    width: 260px;
    height: 260px;
    border-radius: 5px;
    background: radial-gradient(circle, rgba(249, 150, 3, 0.16) 0%, rgba(249, 150, 3, 0) 70%);
    pointer-events: none;
  }

  .home-menu-stage::after {
    content: "";
    position: absolute;
    bottom: -100px;
    left: -80px;
    width: 240px;
    height: 240px;
    border-radius: 5px;
    background: radial-gradient(circle, rgba(204, 40, 35, 0.1) 0%, rgba(204, 40, 35, 0) 70%);
    pointer-events: none;
  }

  .home-menu-header {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    margin-bottom: 24px;
  }

  .home-menu-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--primary, #ec6100);
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(236, 97, 0, 0.18);
    padding: 5px 15px;
    border-radius: 5px;
    margin-bottom: 10px;
    box-shadow: 0 4px 12px rgba(236, 97, 0, 0.08);
  }

  .home-menu-eyebrow .material-symbols-outlined {
    font-size: 15px;
    line-height: 1;
  }

  .home-menu-heading {
    margin: 0 0 6px;
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #23140d;
    line-height: 1.15;
  }

  .home-menu-heading-accent {
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 48%, var(--accent, #cc2823) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }

  .home-menu-subtitle {
    margin: 0 auto;
    font-size: 14px;
    font-weight: 400;
    color: #6b4e3d;
    max-width: 520px;
    line-height: 1.45;
  }

  .home-menu-carousel-wrap {
    position: relative;
    z-index: 1;
    padding: 0 44px;
  }

  .home-menu-swiper {
    padding: 12px 4px 18px;
  }

  .home-menu-swiper .swiper-slide {
    height: auto;
    display: flex;
  }

  .home-menu-card {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 14px 10px 12px;
    border-radius: 5px;
    background: linear-gradient(180deg, #ffffff 0%, #fffaf5 100%);
    border: 1px solid rgba(236, 97, 0, 0.14);
    border-top: 2px solid rgba(236, 97, 0, 0.28);
    box-shadow:
      0 8px 20px -12px rgba(42, 24, 16, 0.14),
      0 2px 6px -3px rgba(236, 97, 0, 0.08);
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.28s ease,
                border-color 0.28s ease,
                background 0.28s ease;
  }

  .home-menu-card:hover {
    transform: translateY(-5px);
    background: #ffffff;
    border-color: rgba(236, 97, 0, 0.36);
    border-top-color: var(--primary, #ec6100);
    box-shadow:
      0 18px 34px -14px rgba(236, 97, 0, 0.24),
      0 6px 14px -6px rgba(42, 24, 16, 0.08);
  }

  .home-menu-img-ring {
    padding: 3px;
    border-radius: 5px;
    background: linear-gradient(135deg, rgba(249, 150, 3, 0.45), rgba(236, 97, 0, 0.45), rgba(204, 40, 35, 0.45));
    box-shadow: 0 10px 22px -8px rgba(138, 63, 25, 0.2);
    transition: background 0.28s ease, box-shadow 0.28s ease, transform 0.28s ease;
  }

  .home-menu-card:hover .home-menu-img-ring {
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 50%, var(--accent, #cc2823) 100%);
    box-shadow: 0 14px 28px -8px rgba(236, 97, 0, 0.34);
  }

  .home-menu-img-wrap {
    width: 108px;
    height: 108px;
    aspect-ratio: 1 / 1;
    border-radius: 5px;
    padding: 3px;
    background: #ffffff;
    overflow: hidden;
    flex-shrink: 0;
  }

  .home-menu-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 5px;
    display: block;
    background: #fff8f0;
    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .home-menu-card:hover .home-menu-img-wrap img {
    transform: scale(1.08);
  }

  .home-menu-info {
    margin-top: 8px;
    width: 100%;
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
  }

  .home-menu-name {
    margin: 0 0 7px;
    font-size: 13.5px;
    font-weight: 600;
    color: #23140d;
    line-height: 1.25;
    min-height: 2.5em;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: color 0.22s ease;
  }

  .home-menu-card:hover .home-menu-name {
    color: var(--accent, #cc2823);
  }

  .home-menu-name span {
    display: block;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .home-menu-price {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13.5px;
    font-weight: 700;
    letter-spacing: 0.2px;
    color: var(--accent, #cc2823);
    background: linear-gradient(135deg, rgba(249, 150, 3, 0.14), rgba(204, 40, 35, 0.12));
    border: 1px solid rgba(236, 97, 0, 0.22);
    padding: 3px 12px;
    border-radius: 5px;
    transition: all 0.28s ease;
  }

  .home-menu-plate-prices {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 5px;
  }

  .home-menu-price-plate {
    font-size: 11.5px;
    padding: 3px 8px;
  }

  .home-menu-plate-choice {
    cursor: pointer;
    outline: none;
  }

  .home-menu-plate-choice.is-selected {
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 50%, var(--accent, #cc2823) 100%);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 4px 10px -2px rgba(236, 97, 0, 0.35);
  }

  .home-menu-footer {
    width: 100%;
    margin-top: auto;
    padding-top: 8px;
    border-top: 1px dashed rgba(236, 97, 0, 0.16);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .home-menu-price-col {
    flex: 1 1 auto;
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .home-menu-cart-action-wrap {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.28s ease, transform 0.28s ease;
  }

  .home-menu-cart-action-wrap.is-leaving {
    opacity: 0;
    transform: scale(0.75);
    pointer-events: none;
  }

  .home-menu-add-cart-btn {
    position: relative;
    overflow: visible;
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 5px;
    border: 1px solid rgba(236, 97, 0, 0.2);
    background: #ffffff;
    color: var(--primary, #ec6100);
    cursor: pointer;
    box-shadow: 0 4px 10px -2px rgba(42, 24, 16, 0.14);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
  }

  .home-menu-add-cart-btn:hover:not(:disabled) {
    transform: translateY(-1px) scale(1.05);
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 55%, var(--accent, #cc2823) 100%);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 6px 14px -4px rgba(236, 97, 0, 0.45);
  }

  .home-menu-add-cart-btn .material-symbols-outlined {
    font-size: 17px;
    line-height: 1;
    transition: transform 0.25s ease;
  }

  .home-menu-add-cart-btn:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 8px 18px -4px rgba(204, 40, 35, 0.45);
  }

  .home-menu-add-cart-btn:active:not(:disabled) {
    transform: translateY(0) scale(0.97);
  }

  .home-menu-add-cart-btn.is-added {
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 55%, var(--accent, #cc2823) 100%);
    animation: homeMenuCartCelebrate 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 0 0 3px rgba(249, 150, 3, 0.28), 0 10px 22px -4px rgba(236, 97, 0, 0.55);
  }

  .home-menu-add-cart-btn.is-added::after {
    content: "";
    position: absolute;
    inset: -3px;
    border-radius: 5px;
    border: 2px solid var(--primary-glow, #f99603);
    opacity: 0;
    pointer-events: none;
    animation: homeMenuRippleRing 0.75s ease-out forwards;
  }

  .home-menu-add-cart-btn.is-added .home-menu-btn-icon {
    animation: homeMenuBagPop 0.55s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  .home-menu-float-badge {
    position: absolute;
    left: 50%;
    top: -6px;
    transform: translateX(-50%);
    background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
    color: var(--accent, #cc2823);
    border: 1px solid rgba(236, 97, 0, 0.35);
    font-size: 11px;
    font-weight: 800;
    padding: 2px 9px;
    border-radius: 5px;
    white-space: nowrap;
    pointer-events: none;
    box-shadow: 0 6px 14px -4px rgba(236, 97, 0, 0.35);
    animation: homeMenuFloatPlusOne 0.95s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    z-index: 5;
  }

  @keyframes homeMenuCartCelebrate {
    0% { transform: scale(1); }
    35% { transform: scale(1.06); }
    65% { transform: scale(0.98); }
    100% { transform: scale(1); }
  }

  @keyframes homeMenuRippleRing {
    0% {
      transform: scale(0.96);
      opacity: 0.85;
    }
    100% {
      transform: scale(1.16, 1.45);
      opacity: 0;
    }
  }

  @keyframes homeMenuBagPop {
    0% { transform: scale(1) rotate(0deg); }
    40% { transform: scale(1.32) rotate(-10deg); }
    75% { transform: scale(0.95) rotate(6deg); }
    100% { transform: scale(1) rotate(0deg); }
  }

  @keyframes homeMenuFloatPlusOne {
    0% {
      opacity: 0;
      transform: translate(-50%, 6px) scale(0.8);
    }
    25% {
      opacity: 1;
      transform: translate(-50%, -12px) scale(1.05);
    }
    100% {
      opacity: 0;
      transform: translate(-50%, -28px) scale(0.95);
    }
  }

  .home-menu-add-cart-btn:disabled {
    opacity: 0.75;
    cursor: wait;
  }

  .home-menu-card:hover .home-menu-price {
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 50%, var(--accent, #cc2823) 100%);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 6px 14px -4px rgba(236, 97, 0, 0.42);
  }

  .home-menu-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 6;
    width: 40px;
    height: 40px;
    border-radius: 5px;
    border: 1px solid rgba(236, 97, 0, 0.25);
    background: #ffffff;
    color: #23140d;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    box-shadow: 0 10px 22px -6px rgba(42, 24, 16, 0.18);
    transition: all 0.25s ease;
  }

  .home-menu-nav-btn .material-symbols-outlined {
    font-size: 24px;
    line-height: 1;
  }

  .home-menu-prev {
    left: 0;
  }

  .home-menu-next {
    right: 0;
  }

  .home-menu-nav-btn:hover {
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 50%, var(--accent, #cc2823) 100%);
    color: #ffffff;
    border-color: transparent;
    transform: translateY(-50%) scale(1.06);
    box-shadow: 0 12px 24px -6px rgba(236, 97, 0, 0.42);
  }

  .home-menu-nav-btn:active {
    transform: translateY(-50%) scale(0.96);
  }

  .home-menu-nav-btn:focus-visible {
    outline: 2px solid var(--primary, #ec6100);
    outline-offset: 2px;
  }

  .home-menu-pagination {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin-top: 10px;
  }

  .home-menu-pagination .swiper-pagination-bullet {
    width: 8px;
    height: 8px;
    border-radius: 5px;
    background: rgba(236, 97, 0, 0.28);
    opacity: 1;
    transition: width 0.25s ease, background 0.25s ease;
    cursor: pointer;
  }

  .home-menu-pagination .swiper-pagination-bullet-active {
    width: 24px;
    background: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100), var(--accent, #cc2823));
  }

  @media (max-width: 1399px) {
    .home-menu-stage {
      padding: 32px 22px 24px;
    }

    .home-menu-carousel-wrap {
      padding: 0 40px;
    }

    .home-menu-img-wrap {
      width: 100px;
      height: 100px;
    }
  }

  @media (max-width: 1199px) {
    .home-menu-stage {
      padding: 28px 18px 22px;
    }

    .home-menu-carousel-wrap {
      padding: 0 36px;
    }

    .home-menu-card {
      padding: 12px 8px 11px;
      border-radius: 5px;
    }

    .home-menu-img-wrap {
      width: 90px;
      height: 90px;
    }

    .home-menu-nav-btn {
      width: 36px;
      height: 36px;
    }

    .home-menu-name {
      font-size: 13px;
    }

    .home-menu-price {
      font-size: 13px;
      padding: 3px 10px;
    }

    .home-menu-price-plate {
      font-size: 11px;
      padding: 2px 7px;
    }
  }

  @media (max-width: 991px) {
    .home-menu-slider-section {
      padding: 22px 0 14px;
    }

    .home-menu-stage {
      padding: 26px 16px 22px;
      /* border-radius: 20px; */
    }

    .home-menu-carousel-wrap {
      padding: 0 38px;
    }

    .home-menu-img-wrap {
      width: 96px;
      height: 96px;
    }

    .home-menu-name {
      font-size: 13.5px;
    }
  }

  @media (max-width: 575px) {
    .home-menu-stage {
      padding: 22px 12px 18px;
      /* border-radius: 18px; */
    }

    .home-menu-header {
      margin-bottom: 16px;
    }

    .home-menu-subtitle {
      font-size: 13px;
    }

    .home-menu-carousel-wrap {
      padding: 0 32px;
    }

    .home-menu-card {
      padding: 12px 8px 12px;
      border-radius: 5px;
    }

    .home-menu-img-wrap {
      width: 108px;
      height: 108px;
    }

    .home-menu-nav-btn {
      width: 32px;
      height: 32px;
    }

    .home-menu-nav-btn .material-symbols-outlined {
      font-size: 20px;
    }

    .home-menu-name {
      font-size: 13px;
    }

    .home-menu-price {
      font-size: 13px;
    }
  }
</style>
@endpush

@push('scripts')
<script>
  (function ($) {
    $(document).ready(function () {
      if (typeof Swiper === 'undefined' || !document.querySelector('.home-menu-swiper')) {
        return;
      }

      new Swiper('.home-menu-swiper', {
        slidesPerView: 2,
        slidesPerGroup: 1,
        spaceBetween: 12,
        speed: 450,
        rewind: true,
        grabCursor: true,
        navigation: {
          nextEl: '.home-menu-next',
          prevEl: '.home-menu-prev',
        },
        pagination: {
          el: '.home-menu-pagination',
          clickable: true,
        },
        breakpoints: {
           320: {
            slidesPerView: 1,
            spaceBetween: 12,
          },
          480: {
            slidesPerView: 2,
            spaceBetween: 12,
          },
          768: {
            slidesPerView: 3,
            spaceBetween: 14,
          },
          992: {
            slidesPerView: 4,
            spaceBetween: 12,
          },
          1200: {
            slidesPerView: 5,
            spaceBetween: 14,
          },
          1400: {
            slidesPerView: 5,
            spaceBetween: 16,
          },
        },
      });

      const homeMenuAddCartUrl = `{{ route('cart.addHomeMenu') }}`;
      const csrfToken = `{{ csrf_token() }}`;

      $(document).on('click', '.home-menu-plate-choice', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const $btn = $(this);
        const $card = $btn.closest('.home-menu-card');
        $card.find('.home-menu-plate-choice').removeClass('is-selected');
        $btn.addClass('is-selected');
        $card.find('.js-home-menu-add-cart').attr('data-selected-plate', $btn.data('plate'));
      });

      $(document).on('click', '.js-home-menu-add-cart', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const $btn = $(this);
        if ($btn.prop('disabled')) return;

        const $wrap = $btn.closest('.home-menu-cart-action-wrap');
        const homeMenuId = $btn.data('home-menu-id');
        const hasPlate = String($btn.attr('data-has-plate')) === '1';
        const plateType = hasPlate ? ($btn.attr('data-selected-plate') || 'half') : '';

        $btn.prop('disabled', true);

        $.ajax({
          url: homeMenuAddCartUrl,
          type: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          data: {
            _token: csrfToken,
            home_menu_id: homeMenuId,
            plate_type: plateType || null,
            quantity: 1
          },
          success: function (data) {
            if (data && data.success) {
              if (data.cart_count > 0) {
                $('.cart-number').removeClass('d-none').text(data.cart_count);
                $('.top-nav-item.cart-icon').removeClass('cart-bump');
                void ($('.top-nav-item.cart-icon')[0] ? $('.top-nav-item.cart-icon')[0].offsetWidth : 0);
                $('.top-nav-item.cart-icon').addClass('cart-bump');
              }

              $btn.removeClass('is-added');
              void $btn[0].offsetWidth;
              $btn.addClass('is-added');
              $btn.find('.home-menu-float-badge').remove();
              $btn.append('<span class="home-menu-float-badge">+1 Added!</span>');
              if (typeof iziNotify === 'function') {
                iziNotify("", data.message || 'Added to cart!', "success");
              }

              setTimeout(function () {
                $wrap.addClass('is-leaving');
                setTimeout(function () {
                  $wrap.addClass('d-none').removeClass('is-leaving');
                  $btn.removeClass('is-added');
                  $btn.find('.home-menu-float-badge').remove();
                }, 260);
              }, 800);
            } else {
              $btn.prop('disabled', false);
              if (typeof iziNotify === 'function') {
                iziNotify("Oops!", (data && data.message) || 'Could not add item to cart.', "error");
              }
            }
          },
          error: function (xhr) {
            $btn.prop('disabled', false);
            const msg = xhr?.responseJSON?.message || 'Something went wrong. Please try again.';
            if (typeof iziNotify === 'function') {
              iziNotify("Error!", msg, "error");
            }
          }
        });
      });
    });
  })(jQuery);
</script>
@endpush
