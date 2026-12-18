@php
    $aboutBanner = \App\Models\CustomBanner::where('position', 'About_banners')->where('status', 1)->first();
    $aboutBannerSettings = $aboutBanner ? json_decode($aboutBanner->settings, true) : null;
@endphp

<section class="furniture__disclaimer fullBG bg-- mt-0 aboutus_sec py-4 py-lg-5">
  <div class="container-xxl">
    <h4 class="sub_heading">About Us</h4>
    <h2 class="heading">{!! !empty($aboutBanner->title) ? $aboutBanner->title : 'Welcome to <span>' . (function_exists('siteName') ? siteName() : 'TingTong Thela') . '</span>' !!}</h2>
    <div class="row align-items-start gy-4 gy-lg-0">
      <div class="col-lg-7 col-md-12 col-12 flow-rootX2">
        @if(!empty(strip_tags(trim($aboutBannerSettings['content'] ?? ''))))
            <div class="desc">
                {!! $aboutBannerSettings['content'] !!}
            </div>
        @else
            <p class="desc">{{ function_exists('siteName') ? siteName() : 'TingTong Thela' }} brings bold, freshly prepared street-food favorites straight from our rolling kitchen to your plate. Every dish is crafted to order using quality ingredients, authentic spices, and fast, hygienic service.</p>
            <h6 class="miniheading">Our commitment</h6>
            <p class="desc">At {{ function_exists('siteName') ? siteName() : 'TingTong Thela' }}, our commitment is rooted in great taste, fresh preparation, and warm hospitality. From sizzling snacks to hearty meals, every order is prepared fresh and delivered hot so you can enjoy authentic street flavor with complete peace of mind.</p>
        @endif
        <div class="about-btn-wrap d-flex flex-wrap gap-3 mt-3">
          <a href="{{ route('cms.page', 'contact-us') }}" class="btn btn-light learnmore_btn">Get In Touch</a>
          <a href="{{ route('cms.page', 'about-us') }}" class="btn btn-dark learnmore_btn">View More</a>
        </div>
      </div>
      <div class="col-lg-5 col-md-12 col-12">
        <div class="aboutimg_wrap">
             <img
      src="{{ !empty($aboutBannerSettings['image']) ? asset('public/uploads/banners/' . $aboutBannerSettings['image']) : asset('public/frontend/assets/img/about/about.jpg') }}"
      alt="{{ !empty($aboutBanner->title) ? $aboutBanner->title : 'About Us' }}" title="{{ !empty($aboutBanner->title) ? $aboutBanner->title : 'About Us' }}" class="img-fluid rounded-4 shadow-sm w-100 object-fit-cover imageFit" />
        </div>
      </div>
    </div>
  </div>
</section>
