<?php if(!auth()->guard('web')->check()): ?>
  <?php
    $settings = [];
    if (!empty($categoryBanner) && isset($categoryBanner->settings)) {
      $settings = json_decode($categoryBanner->settings, true) ?: [];
    }

    $configuredImage = $settings['image'] ?? null;
    $configuredRelativePath = $configuredImage
      ? config('defaults.banner_image_path') . $configuredImage
      : null;

    $bannerRelativeFs = $configuredRelativePath
      ? preg_replace('/^public\//', '', $configuredRelativePath)
      : null;

    $resolvedBannerImg = ($bannerRelativeFs && file_exists(public_path($bannerRelativeFs)))
      ? asset($configuredRelativePath)
      : asset('public/uploads/banners/1796281269_6b1113b54f4f9.png');

    $rawBannerTitle = trim((string) ($categoryBanner->title ?? ''));
    $showCustomTitle = $rawBannerTitle !== '' && strcasecmp($rawBannerTitle, 'Category') !== 0;

    $rawContentText = trim(strip_tags((string) ($settings['content'] ?? '')));
    $bannerDesc = ($rawContentText !== '' && strcasecmp($rawContentText, 'test') !== 0)
      ? $rawContentText
      : 'From sizzling burgers and golden fries to wok-tossed chowmein and steamed momos — prepared fresh to order on wheels.';
  ?>

  <section class="furniture__home_content_blockwrp category_hero menu-page-hero-section mt-0" aria-label="Menu Banner">
    <div class="menu-page-hero-shell">
      <div class="container-xxl">
        <div class="menu-hero-grid">
          <div class="menu-hero-content">
            <h1 class="menu-hero-title">
              <?php if($showCustomTitle): ?>
                <?php echo e($rawBannerTitle); ?>

              <?php else: ?>
                Explore Our <span class="menu-hero-accent">Street Menu</span>
              <?php endif; ?>
            </h1>

            <p class="menu-hero-desc"><?php echo e($bannerDesc); ?></p>

            <div class="menu-hero-highlights">
              <span class="menu-hero-chip">
                <span class="material-symbols-outlined">lunch_dining</span>
                Burgers &amp; Rolls
              </span>
              <span class="menu-hero-chip">
                <span class="material-symbols-outlined">ramen_dining</span>
                Wok Noodles
              </span>
              <span class="menu-hero-chip">
                <span class="material-symbols-outlined">local_fire_department</span>
                Hot Momos
              </span>
              <span class="menu-hero-chip">
                <span class="material-symbols-outlined">verified</span>
                100% Hygienic
              </span>
            </div>

            <a
              href="javascript:void(0)"
              class="menu-hero-cta"
              onclick="var target = document.querySelector('.featured-category-section, .furniture__product_listingwrp'); if (target) { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }"
            >
              <span>Browse All Dishes</span>
              <span class="material-symbols-outlined">arrow_downward</span>
            </a>
          </div>

          <div class="menu-hero-visual">
            <div class="menu-hero-image-card">
              <img
                src="<?php echo e($resolvedBannerImg); ?>"
                alt="<?php echo e($settings['alt_text'] ?? ($showCustomTitle ? $rawBannerTitle : 'Ting Tong Thela Street Menu')); ?>"
                title="<?php echo e($showCustomTitle ? $rawBannerTitle : 'Ting Tong Thela Street Menu'); ?>"
              />
              <div class="menu-hero-floating-badge">
                <span class="material-symbols-outlined">schedule</span>
                <span>Prepared Fresh Daily</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php $__env->startPush('styles'); ?>
    <link
      href="<?php echo e(asset('public/frontend/assets/dart-scss/menu-banner.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/menu-banner.css'))); ?>"
      rel="stylesheet">
  <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/includes/banners/category-banner.blade.php ENDPATH**/ ?>