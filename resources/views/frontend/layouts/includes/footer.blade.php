<!-- Footer Start -->
<footer class="furniture_footer footer_sec modern-theme-footer fullBG mt-0">
  <div class="container-xxl">
    <div class="row gy-4 justify-content-between">
      <div class="col-lg-4 col-md-6 col-12">
        <div class="footermenu_box footer-logo-wrap">
          <a href="{{ route('home') }}" title="{{ $siteSettings['sitename'] ?? siteName() }}" class="footer-brand-logo">
            <img src="{{ siteLogo() }}" alt="{{ $siteSettings['sitename'] ?? siteName() }}" title="{{ $siteSettings['sitename'] ?? siteName() }}" />
          </a>

          <!-- <p class="cdc_text">
            Every product. Every promise. Every time — held to the highest standard.
          </p> -->

           <p class="cdc_text">
           Desi Khana Ghar Tak
          </p>

          <div class="footer-trust-pills">
            <span class="footer-trust-pill">
              <span class="material-symbols-outlined">local_fire_department</span>
              Freshly Made
            </span>
            <span class="footer-trust-pill">
              <span class="material-symbols-outlined">verified</span>
              100% Hygienic
            </span>
            <span class="footer-trust-pill">
              <span class="material-symbols-outlined">delivery_dining</span>
              Hot &amp; Fast
            </span>
          </div>

          <div class="follow d-flex align-items-center justify-content-start gap-2 mt-3">
            <ul class="fsicons_all">
              {{-- Social links managed from site settings when enabled --}}
            </ul>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 col-12">
        <div class="footermenu_box">
          <h2 class="head">Quick Links</h2>
          <ul class="menu footer-menu">
            <li>
              <a href="{{ route('home') }}" class="footer-nav-link">
                <span class="material-symbols-outlined">chevron_right</span>
                <span>Home</span>
              </a>
            </li>
            @foreach ($pages as $slug => $page)
              <li>
                <a href="{{ url($slug) }}" class="footer-nav-link" title="{{ $page->title }}">
                  <span class="material-symbols-outlined">chevron_right</span>
                  <span>{{ $page->title }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>

      <div class="col-lg-4 col-md-12 col-12">
        <div class="footermenu_box">
          <h2 class="head">Contact Us</h2>
          @php
            $footerPhone = $siteSettings['site_primary_phone'] ?? ($siteSettings['phone'] ?? '+91 91 730 69721');
            $footerEmail = $siteSettings['site_email'] ?? ($siteSettings['email'] ?? 'fortiercustomersupport@gmail.com');
            $footerAddr1 = !empty($siteSettings['address1']) ? $siteSettings['address1'] : ($siteSettings['address'] ?? 'Rajkot, Gujarat, India');
            $footerAddr2 = !empty($siteSettings['address2']) ? $siteSettings['address2'] : ($siteSettings['sector'] ?? '');
          @endphp
          <ul class="fcontact_details footer_details">
            <li>
              <span class="footer-contact-icon">
                <span class="material-symbols-outlined">call</span>
              </span>
              <a href="tel:{{ preg_replace('/[^+\d]/', '', $footerPhone) }}" class="footer-contact-link">
                {{ $footerPhone }}
              </a>
            </li>
            <li>
              <span class="footer-contact-icon">
                <span class="material-symbols-outlined">mail</span>
              </span>
              <a href="mailto:{{ $footerEmail }}" class="footer-contact-link">
                {{ $footerEmail }}
              </a>
            </li>
            <li>
              <span class="footer-contact-icon">
                <span class="material-symbols-outlined">location_on</span>
              </span>
              <span class="text">
                {{ $footerAddr1 }}@if(!empty($footerAddr2))<br>{{ $footerAddr2 }}@endif
              </span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Bottom Footer -->
<section class="bottom_footer modern-end-footer">
  <div class="container-xxl">
    <div class="wrap w-100">
      <p class="text mb-0">
        Copyright &copy; {{ date('Y') }} All Rights Reserved by {{ $siteSettings['sitename'] ?? siteName() }}
      </p>
      <span class="end-footer-tagline">
        <span class="material-symbols-outlined">restaurant</span>
        Desi Khana Ghar Tak
      </span>
    </div>
  </div>
  <a href="javascript:void(0)" class="back-to-top" id="backtotop" title="Back to top">
    <span class="material-symbols-outlined">north</span>
  </a>
</section>
<!-- Footer End -->
