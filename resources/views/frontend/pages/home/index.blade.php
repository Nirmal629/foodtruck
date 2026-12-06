@extends('frontend.layouts.app')

@section('title', @$title)

@section('content')
<div class="modern-home-page">
  @include('frontend.includes.banners.offer-slider')
  <div class="modern-home-sections">
    @include('frontend.includes.banners.main-slider')
    @include('frontend.includes.home-menu-slider')
    {{-- @if ($showDisclaimer ?? true)
      @include('frontend.includes.disclaimer')
    @endif --}}
   {{--@include('frontend.includes.banners.furniture-category')--}}
     {{--@include('frontend.includes.banners.block-wrap')--}}
     {{--@include('frontend.includes.banners.brand-slider')--}}
    {{-- @include('frontend.includes.banners.brand-slider') // Remove for Grocery --}}
    {{-- @include('frontend.includes.banners.furniture-contemporary')--}}
    {{-- @include('frontend.includes.banners.furniture-sale-block')--}}

   {{-- @include('frontend.includes.slider', [
        'heading' => 'Todays Deals',
        'slug' => '',
        'collections' => $productCategories,
        'defaultCategory' => $productCategories->first()->slug ?? '',
        'slugRoute' => 'category.slug',
        'listRoute' => 'category.list',
        'options' => true,
    ])--}}

    {{-- <section class="furniture__book_collection_wrp">
      <div class="container-xxl">
        <div class="row">
          <div class="col-lg-12 flow-rootX3">
            <div class="header">
              <h3 class="font45 fw-normal"><a href="javascript:void();" title="Book From this Collections">Book From this
                  Collections</a></h3>
              <h4 class="font35 fw-normal">Your Mayuri Room, Reimagined with Sophistication</h4>
            </div>
            <div class="imagewrp">
              <figure><img src="{{ asset('public/frontend/assets/img/home/book_collection.jpg') }}" alt="Mayuri"
                  title="Mayuri" class="imageFit" />
              </figure>
              <div class="iconswrp one">
                <a href="javascript:void();" title="Table">
                  <div class="point"></div>
                </a>
                <div class="info flow-rootX">
                  <a href="javascript:void();" title=""></a>
                  <h5 class="font20 m-0">Green Elegant Table</h5>
                  <div class="price c--primary font20">$1500 <span
                      class="material-symbols-outlined">arrow_forward_ios</span></div>
                </div>
              </div>
              <div class="iconswrp two">
                <a href="javascript:void();" title="Sofa">
                  <div class="point"></div>
                </a>
                <div class="info flow-rootx">
                  <a href="javascript:void();" title=""></a>
                  <h5 class="font20 m-0">Green Elegant Sofa</h5>
                  <div class="price c--primary font20">$3000 <span
                      class="material-symbols-outlined">arrow_forward_ios</span></div>
                </div>
              </div>
              <div class="iconswrp three">
                <a href="javascript:void();" title="Chair">
                  <div class="point"></div>
                </a>
                <div class="info flow-rootx">
                  <a href="javascript:void();" title=""></a>
                  <h5 class="font20 m-0">Cream Elegant Chair</h5>
                  <div class="price c--primary font20">$2000 <span
                      class="material-symbols-outlined">arrow_forward_ios</span></div>
                </div>
              </div>
              <div class="iconswrp four">
                <a href="javascript:void();" title="Lamp">
                  <div class="point"></div>
                </a>
                <div class="info flow-rootx">
                  <a href="javascript:void();" title=""></a>
                  <h5 class="font20 m-0">Black Side Lamp Shade</h5>
                  <div class="price c--primary font20">$1000 <span
                      class="material-symbols-outlined">arrow_forward_ios</span></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section> --}}


     {{--@if ($recentlyViewedPrtoducts->count() > 0)
      @include('frontend.pages.home.recently-viewed-products')
    @endif--}}


     {{--@include('frontend.includes.banners.keep-flowing')--}}

    @include('frontend.includes.featured-category-slider', ['category' => $featuredCategory ?? null])

    @include('frontend.includes.home-video-showcase', ['foodTruckVideos' => $foodTruckVideos ?? collect()])

    {{-- @include('frontend.includes.get-in-touch') --}}

    {{-- @include('frontend.includes.banners.subscribe') --}}
    {{-- @include('frontend.includes.banners.showrooms') --}}
  </div>
</div>
@endsection

@push('styles')
<style>
  /* =========================================================
     MODERN THEME BACKGROUND & SECTION HARMONY (HOME PAGE ONLY)
     ========================================================= */
  :root {
    --primary-glow: #f99603;
    --primary: #ec6100;
    --accent: #cc2823;
  }

  @supports (color: oklch(76% .17 65)) {
    :root {
      --primary-glow: oklch(76% .17 65);
      --primary: oklch(66% .19 45);
      --accent: oklch(55% .2 28);
    }
  }

  /* Full Home Page Warm Ambient Theme Canvas */
  body:has(.modern-home-page),
  .modern-home-page {
    background-color: #fff8f0 !important;
    background-image:
      radial-gradient(circle at 8% 12%, rgba(249, 150, 3, 0.13) 0%, transparent 40%),
      radial-gradient(circle at 92% 28%, rgba(236, 97, 0, 0.10) 0%, transparent 42%),
      radial-gradient(circle at 14% 68%, rgba(204, 40, 35, 0.08) 0%, transparent 42%),
      radial-gradient(circle at 86% 88%, rgba(249, 150, 3, 0.11) 0%, transparent 44%),
      linear-gradient(180deg, #fffaf4 0%, #fff4e6 38%, #fef0e6 72%, #fff8f0 100%) !important;
    background-attachment: scroll !important;
  }

  .modern-home-page {
    --home-section-gap: 52px;
    width: 100%;
    padding-bottom: var(--home-section-gap) !important;
    overflow-x: hidden;
  }

  /* Uniform Section-to-Section Gap Across Home Page */
  .modern-home-sections {
    display: flex;
    flex-direction: column;
    gap: var(--home-section-gap);
  }

  .modern-home-sections > section {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
  }

  .modern-home-sections > section.living__home-hero.modern-home-hero {
    padding: 12px 10px 0 10px !important;
  }

  .modern-home-sections .home-menu-stage {
    padding: 0 !important;
  }

  .modern-home-sections .home-menu-swiper {
    padding-bottom: 8px !important;
  }

  @media (max-width: 991px) {
    .modern-home-page {
      --home-section-gap: 38px;
    }
  }

  /* Top Offer Marquee Bar (if active) */
  .modern-home-page .furniture__top_scroller {
    background-color: #ec6100 !important;
    background-image: linear-gradient(135deg, #f99603, #ec6100 45%, #cc2823) !important;
    background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
    color: #ffffff !important;
  }

  .modern-home-page .furniture__top_scroller a {
    color: #ffffff !important;
    font-weight: 500;
  }

  /* About Us Section - Seamless Blend on Theme Background */
  .modern-home-page .furniture__disclaimer.aboutus_sec {
    background: transparent !important;
  }

  .modern-home-page .furniture__disclaimer.aboutus_sec .sub_heading {
    color: #ec6100 !important;
    color: var(--primary, #ec6100) !important;
  }

  .modern-home-page .furniture__disclaimer.aboutus_sec .heading span,
  .modern-home-page .furniture__disclaimer.aboutus_sec .heading strong {
    color: #ec6100 !important;
    color: var(--primary, #ec6100) !important;
  }

  .modern-home-page .furniture__disclaimer.aboutus_sec .aboutimg_wrap img {
    box-shadow: 0 20px 45px -15px rgba(236, 97, 0, 0.22), 0 6px 18px rgba(15, 23, 42, 0.08) !important;
    border: 1px solid rgba(236, 97, 0, 0.14);
  }

  /* Featured Collections - Warm Frosted Card Container */
  .modern-home-page .featured-category-section {
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 247, 237, 0.85) 100%) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(236, 97, 0, 0.14) !important;
    box-shadow: 0 18px 42px -14px rgba(236, 97, 0, 0.12), 0 4px 14px rgba(15, 23, 42, 0.04) !important;
    margin-left: 10px !important;
    margin-right: 10px !important;
    border-radius: 16px !important;
  }

  .modern-home-page .featured-category-section .custom-arrow:hover {
    background-color: #ec6100 !important;
    background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
    border-color: transparent !important;
    color: #ffffff !important;
  }

  /* Get In Touch Section - Warm Ember Dark Contrast Panel */
  .modern-home-page .custom-get-in-touch {
    background: linear-gradient(135deg, #1b120e 0%, #2a1810 48%, #211011 100%) !important;
    border: 1px solid rgba(249, 150, 3, 0.24) !important;
    border-radius: 16px !important;
    margin-left: 10px !important;
    margin-right: 10px !important;
    box-shadow: 0 22px 48px -12px rgba(27, 18, 14, 0.45) !important;
  }

  .modern-home-page .custom-get-in-touch::before {
    background: radial-gradient(circle, rgba(249, 150, 3, 0.18) 0%, rgba(249, 150, 3, 0) 70%) !important;
  }

  .modern-home-page .custom-get-in-touch::after {
    background: radial-gradient(circle, rgba(204, 40, 35, 0.14) 0%, rgba(204, 40, 35, 0) 70%) !important;
  }

  .modern-home-page .custom-get-in-touch .form-heading span {
    color: #f99603 !important;
    color: var(--primary-glow, #f99603) !important;
  }

  /* Subscribe Section - Warm Theme Tinted Surface */
  .modern-home-page .furniture__subscription_wrap {
    background: linear-gradient(135deg, #fff5e8 0%, #ffe9d6 52%, #fde4df 100%) !important;
    border: 1px solid rgba(236, 97, 0, 0.16) !important;
    box-shadow: 0 18px 42px -14px rgba(236, 97, 0, 0.14), 0 4px 14px rgba(15, 23, 42, 0.04) !important;
    margin-left: 10px !important;
    margin-right: 10px !important;
    border-radius: 16px !important;
  }

  .modern-home-page .furniture__subscription_wrap .rounded-circle {
    background: rgba(236, 97, 0, 0.1) !important;
  }

  .modern-home-page .furniture__subscription_wrap .rounded-circle .material-symbols-outlined {
    color: #ec6100 !important;
    color: var(--primary, #ec6100) !important;
  }

  /* Home Page Theme Buttons */
  .modern-home-page .btn.learnmore_btn,
  .modern-home-page .custom-submit-btn,
  .modern-home-page .custom-subscribe-btn,
  main .modern-home-page .btn.learnmore_btn,
  main .modern-home-page .custom-submit-btn,
  main .modern-home-page .custom-subscribe-btn {
    background-color: #ec6100 !important;
    background-image: linear-gradient(135deg, #f99603, #ec6100 45%, #cc2823) !important;
    background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
    background-origin: border-box !important;
    color: #ffffff !important;
    position: relative;
    border: 1px solid transparent !important;
    border-radius: 9999px !important;
    box-shadow: 0 6px 18px rgba(236, 97, 0, 0.3) !important;
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1) !important;
    z-index: 1;
    overflow: hidden;
    padding: 11px 46px 11px 22px !important;
  }

  .modern-home-page .btn.learnmore_btn::before,
  .modern-home-page .custom-submit-btn::before,
  .modern-home-page .custom-subscribe-btn::before {
    display: none !important;
    content: none !important;
  }

  .modern-home-page .btn.learnmore_btn:hover,
  .modern-home-page .custom-submit-btn:hover,
  .modern-home-page .custom-subscribe-btn:hover,
  main .modern-home-page .btn.learnmore_btn:hover,
  main .modern-home-page .custom-submit-btn:hover,
  main .modern-home-page .custom-subscribe-btn:hover {
    color: #ffffff !important;
    border-color: transparent !important;
    transform: translateY(-2px) !important;
    filter: brightness(1.06) saturate(1.06) !important;
    box-shadow: 0 10px 24px rgba(204, 40, 35, 0.38) !important;
  }

  .modern-home-page .custom-subscribe-btn,
  main .modern-home-page .custom-subscribe-btn {
    padding: 10px 26px !important;
    border-radius: 50rem !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .modern-home-page .custom-subscribe-btn::after,
  main .modern-home-page .custom-subscribe-btn::after {
    display: none !important;
  }
</style>
@endpush

@push('scripts')
  <script>
    $(document).ready(function() {
      const speed = $('.marquee').data('speed') || 30000; // fallback to 30 seconds

      $('.marquee').marquee({
        direction: 'left',
        duration: speed,
        gap: 0,
        delayBeforeStart: 0,
        duplicated: true,
        pauseOnHover: true
      });
    });
  </script>
@endpush
