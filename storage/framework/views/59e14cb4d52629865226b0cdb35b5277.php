<?php
  $menuFallbackImg = asset('public/frontend/assets/img/default_thumb.jpg');
  $menuItems = $homeMenus ?? \App\Models\HomeMenu::getActiveForHome();
  $currencyMeta = $menuCurrency ?? ['symbol' => '₹', 'position' => 'left'];
?>

<?php if($menuItems->isNotEmpty()): ?>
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
            <?php $__currentLoopData = $menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                [$line1, $line2] = $menuItem->twoLineParts();
              ?>
              <div class="swiper-slide">
                <article class="home-menu-card">
                  <div class="home-menu-img-ring">
                    <div class="home-menu-img-wrap">
                      <img
                        src="<?php echo e($menuItem->image_url); ?>"
                        alt="<?php echo e($menuItem->name); ?>"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='<?php echo e($menuFallbackImg); ?>';"
                      />
                    </div>
                  </div>
                  <div class="home-menu-info">
                    <h3 class="home-menu-name" title="<?php echo e($menuItem->name); ?>">
                      <span><?php echo e($line1); ?></span>
                      <span><?php echo e($line2 !== '' ? $line2 : "\u{00A0}"); ?></span>
                    </h3>
                    <div class="home-menu-price">
                      <?php echo e($menuItem->formatPrice($currencyMeta['symbol'], $currencyMeta['position'])); ?>

                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php endif; ?>

<?php $__env->startPush('styles'); ?>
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
    border-radius: 50%;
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
    border-radius: 50%;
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
    border-radius: 999px;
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
    padding: 12px 4px 16px;
  }

  .home-menu-card {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 16px 10px 16px;
    border-radius: 22px;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(236, 97, 0, 0.11);
    box-shadow: 0 8px 20px -10px rgba(42, 24, 16, 0.1);
    cursor: pointer;
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.28s ease,
                border-color 0.28s ease,
                background-color 0.28s ease;
  }

  .home-menu-card:hover {
    transform: translateY(-6px);
    background: #ffffff;
    border-color: rgba(236, 97, 0, 0.34);
    box-shadow:
      0 18px 34px -14px rgba(236, 97, 0, 0.26),
      0 6px 14px -6px rgba(42, 24, 16, 0.08);
  }

  .home-menu-img-ring {
    padding: 3px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(249, 150, 3, 0.45), rgba(236, 97, 0, 0.45), rgba(204, 40, 35, 0.45));
    box-shadow: 0 10px 22px -8px rgba(138, 63, 25, 0.2);
    transition: background 0.28s ease, box-shadow 0.28s ease, transform 0.28s ease;
  }

  .home-menu-card:hover .home-menu-img-ring {
    background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 50%, var(--accent, #cc2823) 100%);
    box-shadow: 0 14px 28px -8px rgba(236, 97, 0, 0.34);
  }

  .home-menu-img-wrap {
    width: 146px;
    height: 146px;
    aspect-ratio: 1 / 1;
    border-radius: 50%;
    padding: 4px;
    background: #ffffff;
    overflow: hidden;
    flex-shrink: 0;
  }

  .home-menu-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    display: block;
    background: #fff8f0;
    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .home-menu-card:hover .home-menu-img-wrap img {
    transform: scale(1.08);
  }

  .home-menu-info {
    margin-top: 13px;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-grow: 1;
    justify-content: space-between;
  }

  .home-menu-name {
    margin: 0 0 10px;
    font-size: 14.5px;
    font-weight: 600;
    color: #23140d;
    line-height: 1.34;
    min-height: 2.68em;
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
    font-size: 14.5px;
    font-weight: 700;
    letter-spacing: 0.2px;
    color: var(--accent, #cc2823);
    background: linear-gradient(135deg, rgba(249, 150, 3, 0.14), rgba(204, 40, 35, 0.12));
    border: 1px solid rgba(236, 97, 0, 0.22);
    padding: 4px 16px;
    border-radius: 999px;
    transition: all 0.28s ease;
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
    border-radius: 50%;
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
    border-radius: 999px;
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
      width: 128px;
      height: 128px;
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
      padding: 13px 8px 14px;
      border-radius: 18px;
    }

    .home-menu-img-wrap {
      width: 106px;
      height: 106px;
    }

    .home-menu-nav-btn {
      width: 36px;
      height: 36px;
    }

    .home-menu-name {
      font-size: 13.5px;
    }

    .home-menu-price {
      font-size: 13.5px;
      padding: 3px 12px;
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
      width: 124px;
      height: 124px;
    }

    .home-menu-name {
      font-size: 14px;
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
      padding: 12px 8px 13px;
      border-radius: 16px;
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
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
          480: {
            slidesPerView: 3,
            spaceBetween: 12,
          },
          768: {
            slidesPerView: 4,
            spaceBetween: 14,
          },
          992: {
            slidesPerView: 6,
            spaceBetween: 12,
          },
          1200: {
            slidesPerView: 6,
            spaceBetween: 14,
          },
          1400: {
            slidesPerView: 6,
            spaceBetween: 16,
          },
        },
      });
    });
  })(jQuery);
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/includes/home-menu-slider.blade.php ENDPATH**/ ?>