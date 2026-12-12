<section class="living__home-hero modern-home-hero">
  <div class="living__home-hero--media">
    <div class="swiper swiper__1">
      <div class="swiper-wrapper">

        <?php if($mainSliders->isNotEmpty()): ?>
          <?php $__currentLoopData = $mainSliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $settings = json_decode($slider->settings, true);
              $bannerImage = !empty($settings['image'])
                  ? asset(config('defaults.banner_image_path') . $settings['image'])
                  : asset('public/frontend/assets/img/home/homeslider1.jpg');
              $bannerAlt = $settings['alt_text'] ?? ($slider->alt_text ?? ($slider->title ?? 'Banner'));
              $bannerLink = !empty($settings['hyper_link']) ? $settings['hyper_link'] : route('category.list');
              $bannerBtnText = !empty($settings['btn_text']) ? $settings['btn_text'] : 'Explore Products';
            ?>

            <div class="swiper-slide">
              <figure>
                <img
                  src="<?php echo e($bannerImage); ?>"
                  alt="<?php echo e($bannerAlt); ?>"
                  title="<?php echo e($bannerAlt); ?>"
                  class="imageFit" />
              </figure>

              <!-- <div class="txt-wrp">
                <div class="container">
                  <div class="row">
                    <div class="col-lg-12">
                      <div class="inside"></div>

                      <div class="txt">
                        <a href="<?php echo e($bannerLink); ?>" class="btn modern-hero-cta-btn">
                          <span><?php echo e($bannerBtnText); ?></span>
                          <span class="material-symbols-outlined modern-hero-cta-arrow">arrow_forward</span>
                        </a>
                      </div>

                    </div>
                  </div>
                </div>
              </div> -->

            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
          <!-- Static fallback slide if no slider data found -->
          <div class="swiper-slide">
            <figure>
              <img src="<?php echo e(asset('public/frontend/assets/img/home/homeslider1.jpg')); ?>" alt="Default Banner"
                class="imageFit" />
            </figure>

            <!-- <div class="txt-wrp">
              <div class="container">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="inside"></div>

                    <div class="txt">
                      <a href="<?php echo e(route('category.list')); ?>" class="btn modern-hero-cta-btn">
                        <span>Explore Products</span>
                        <span class="material-symbols-outlined modern-hero-cta-arrow">arrow_forward</span>
                      </a>
                    </div>

                  </div>
                </div>
              </div>
            </div> -->
          </div>

          <div class="swiper-slide">
            <figure>
              <img src="<?php echo e(asset('public/frontend/assets/img/home/homeslider1.jpg')); ?>" alt="Default Banner"
                class="imageFit" />
            </figure>

            <!-- <div class="txt-wrp">
              <div class="container">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="inside"></div>

                    <div class="txt">
                      <a href="<?php echo e(route('category.list')); ?>" class="btn modern-hero-cta-btn">
                        <span>Explore Products</span>
                        <span class="material-symbols-outlined modern-hero-cta-arrow">arrow_forward</span>
                      </a>
                    </div>

                  </div>
                </div>
              </div>
            </div> -->
          </div>
        <?php endif; ?>

      </div>

      <!-- Bottom Progress Bar -->
      <div class="swiper-pagination-progressbar modern-hero-progress">
        <div class="swiper-pagination-progressbar-fill"></div>
      </div>

      <!-- Navigation Buttons & Pagination -->
      <div class="arrow-wrap">
        <div class="container">
          <div class="col-lg-12">
            <div class="inside">
              <div class="others modern-hero-controls">
                <button type="button" class="swipper_button swiper__1--prev d-flex" aria-label="Previous slide">
                  <span class="material-symbols-outlined">arrow_back_ios_new</span>
                </button>
                <div class="swiper-pagination"></div>
                <button type="button" class="swipper_button swiper__1--next d-flex" aria-label="Next slide">
                  <span class="material-symbols-outlined">arrow_forward_ios</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
  /* =========================================================
     MODERN HOME PAGE BANNER SECTION (10px Side Gap, 10px Radius, Zero Outside Border, Uniform Height)
     ========================================================= */
  section.living__home-hero.modern-home-hero {
    padding: 12px 10px 6px 10px !important;
    margin: 0 !important;
    height: auto !important;
    max-height: none !important;
    background: transparent !important;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    position: relative !important;
  }

  section.living__home-hero.modern-home-hero .living__home-hero--media {
    position: relative !important;
    width: 100% !important;
    height: 540px !important;
    min-height: 540px !important;
    max-height: 540px !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    filter: drop-shadow(0 14px 28px rgba(15, 23, 42, 0.14)) !important;
    background: transparent !important;
  }

  .modern-home-hero .swiper__1,
  .modern-home-hero .swiper-wrapper,
  .modern-home-hero .swiper-slide {
    width: 100% !important;
    height: 100% !important;
    min-height: 100% !important;
    max-height: 100% !important;
    border-radius: 10px !important;
    border: none !important;
    outline: none !important;
    background: transparent !important;
  }

  .modern-home-hero .swiper-slide {
    display: block !important;
    position: relative !important;
    overflow: hidden !important;
  }

  .modern-home-hero .swiper-slide figure {
    width: 100% !important;
    height: 100% !important;
    min-height: 100% !important;
    max-height: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    position: relative !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    border: none !important;
    background: transparent !important;
  }

  .modern-home-hero .swiper-slide figure img {
    width: 100% !important;
    height: 100% !important;
    min-height: 100% !important;
    max-height: 100% !important;
    object-fit: cover !important;
    object-position: center top !important;
    display: block !important;
    border-radius: 10px !important;
    border: none !important;
    transform: none !important;
  }

  /* Subtle Scrim Overlay so All Banner Artwork Remains Clear */
  .modern-home-hero .swiper-slide figure::after {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    width: 100% !important;
    height: 100% !important;
    background: linear-gradient(
      95deg,
      rgba(9, 15, 28, 0.42) 0%,
      rgba(9, 15, 28, 0.16) 45%,
      rgba(9, 15, 28, 0.04) 100%
    ) !important;
    z-index: 1 !important;
    pointer-events: none !important;
  }

  .modern-home-hero .swiper-slide .imageFit::after {
    display: none !important;
  }

  /* Banner Content Overlay */
  .modern-home-hero .swiper-slide .txt-wrp {
    position: absolute !important;
    top: 50% !important;
    left: 0 !important;
    right: 0 !important;
    transform: translateY(-50%) !important;
    z-index: 3 !important;
    width: 100% !important;
  }

  .modern-home-hero .swiper-slide .txt-wrp .txt {
    padding: 1.25rem 0 !important;
    max-width: 640px !important;
    border-radius: 0 !important;
    background: transparent !important;
  }

  /* Modern CTA Pill Button (Matches Theme Gradient) */
  main .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn,
  .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    padding: 12px 26px !important;
    border-radius: 9999px !important;
    border: none !important;
    background-color: #ec6100 !important;
    background-image: linear-gradient(135deg, #f99603, #ec6100 45%, #cc2823) !important;
    background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
    background-origin: border-box !important;
    color: #ffffff !important;
    font-family: 'Rubik', system-ui, -apple-system, sans-serif !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    letter-spacing: 0.25px !important;
    text-decoration: none !important;
    box-shadow: 0 8px 24px rgba(236, 97, 0, 0.38) !important;
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1) !important;
    overflow: hidden !important;
    position: relative !important;
  }

  main .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn::before,
  main .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn::after {
    display: none !important;
    content: none !important;
  }

  main .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn:hover,
  .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn:hover {
    transform: translateY(-2px) !important;
    filter: brightness(1.07) saturate(1.06) !important;
    box-shadow: 0 12px 28px rgba(204, 40, 35, 0.45) !important;
    color: #ffffff !important;
  }

  .modern-home-hero .modern-hero-cta-arrow {
    font-size: 19px !important;
    line-height: 1 !important;
    transition: transform 0.25s ease !important;
  }

  .modern-home-hero .modern-hero-cta-btn:hover .modern-hero-cta-arrow {
    transform: translateX(4px) !important;
  }

  /* Glassmorphic Controls & Pill Pagination */
  .modern-home-hero .arrow-wrap {
    position: absolute !important;
    bottom: 22px !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    z-index: 9 !important;
    pointer-events: none !important;
  }

  .modern-home-hero .arrow-wrap .modern-hero-controls {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
    padding: 6px 12px !important;
    border-radius: 9999px !important;
    background: rgba(15, 23, 42, 0.36) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2) !important;
    pointer-events: auto !important;
    margin: 0 auto !important;
  }

  .modern-home-hero .arrow-wrap .inside {
    display: flex !important;
    justify-content: center !important;
  }

  .modern-home-hero .swipper_button {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(255, 255, 255, 0.22) !important;
    background: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    padding: 0 !important;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    outline: none !important;
  }

  .modern-home-hero .swipper_button span {
    font-size: 16px !important;
    line-height: 1 !important;
    color: #ffffff !important;
  }

  .modern-home-hero .swipper_button:hover {
    background-color: #ec6100 !important;
    background-image: linear-gradient(135deg, var(--primary-glow, #f99603), var(--primary, #ec6100) 45%, var(--accent, #cc2823)) !important;
    border-color: transparent !important;
    transform: scale(1.08) !important;
    box-shadow: 0 4px 12px rgba(236, 97, 0, 0.4) !important;
  }

  .modern-home-hero .swiper-pagination {
    position: relative !important;
    width: auto !important;
    bottom: auto !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 0 4px !important;
  }

  .modern-home-hero .swiper-pagination .swiper-pagination-bullet {
    width: 8px !important;
    height: 8px !important;
    border-radius: 999px !important;
    background: rgba(255, 255, 255, 0.45) !important;
    border: none !important;
    opacity: 1 !important;
    margin: 0 !important;
    transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.25s ease !important;
  }

  .modern-home-hero .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active {
    width: 24px !important;
    background: #f99603 !important;
    background: var(--primary-glow, #f99603) !important;
    box-shadow: 0 0 10px rgba(249, 150, 3, 0.6) !important;
  }

  /* Sleek Bottom Autoplay Progress Line */
  .modern-home-hero .modern-hero-progress {
    position: absolute !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100% !important;
    height: 3px !important;
    background: rgba(255, 255, 255, 0.16) !important;
    z-index: 10 !important;
    pointer-events: none !important;
  }

  .modern-home-hero .modern-hero-progress .swiper-pagination-progressbar-fill {
    height: 100% !important;
    width: 0% !important;
    background: linear-gradient(90deg, #f99603, #ec6100, #cc2823) !important;
    background: linear-gradient(90deg, var(--primary-glow, #f99603), var(--primary, #ec6100), var(--accent, #cc2823)) !important;
    display: block !important;
  }

  /* Responsive Rules (Uniform Proper Height Across Every Banner & Screen) */
  @media (max-width: 1399.98px) {
    section.living__home-hero.modern-home-hero .living__home-hero--media {
      height: 480px !important;
      min-height: 480px !important;
      max-height: 480px !important;
    }
  }

  @media (max-width: 1199.98px) {
    section.living__home-hero.modern-home-hero .living__home-hero--media {
      height: 430px !important;
      min-height: 430px !important;
      max-height: 430px !important;
    }
  }

  @media (max-width: 991.98px) {
    section.living__home-hero.modern-home-hero {
      padding: 10px 10px 4px 10px !important;
      height: auto !important;
      max-height: none !important;
    }
    section.living__home-hero.modern-home-hero .living__home-hero--media {
      height: 360px !important;
      min-height: 360px !important;
      max-height: 360px !important;
      border-radius: 10px !important;
      border: none !important;
    }
    section.living__home-hero.modern-home-hero .swiper__1,
    section.living__home-hero.modern-home-hero .swiper-wrapper,
    section.living__home-hero.modern-home-hero .swiper-slide,
    section.living__home-hero.modern-home-hero .swiper-slide figure,
    section.living__home-hero.modern-home-hero .swiper-slide figure img {
      height: 100% !important;
      min-height: 100% !important;
      max-height: 100% !important;
      border-radius: 10px !important;
      border: none !important;
    }
  }

  @media (max-width: 575.98px) {
    section.living__home-hero.modern-home-hero {
      padding: 10px 10px 2px 10px !important;
      height: auto !important;
      max-height: none !important;
    }
    section.living__home-hero.modern-home-hero .living__home-hero--media {
      height: 240px !important;
      min-height: 240px !important;
      max-height: 240px !important;
      border-radius: 10px !important;
      border: none !important;
    }
    section.living__home-hero.modern-home-hero .swiper__1,
    section.living__home-hero.modern-home-hero .swiper-wrapper,
    section.living__home-hero.modern-home-hero .swiper-slide,
    section.living__home-hero.modern-home-hero .swiper-slide figure,
    section.living__home-hero.modern-home-hero .swiper-slide figure img {
      height: 100% !important;
      min-height: 100% !important;
      max-height: 100% !important;
      border-radius: 10px !important;
      border: none !important;
    }
    .modern-home-hero .arrow-wrap {
      bottom: 14px !important;
    }
    .modern-home-hero .arrow-wrap .modern-hero-controls {
      padding: 4px 10px !important;
      gap: 8px !important;
    }
    .modern-home-hero .swipper_button {
      width: 28px !important;
      height: 28px !important;
    }
    .modern-home-hero .swipper_button span {
      font-size: 13px !important;
    }
    main .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn,
    .modern-home-hero .living__home-hero--media .txt-wrp a.btn.modern-hero-cta-btn {
      padding: 9px 18px !important;
      font-size: 13.5px !important;
    }
  }
</style>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/includes/banners/main-slider.blade.php ENDPATH**/ ?>