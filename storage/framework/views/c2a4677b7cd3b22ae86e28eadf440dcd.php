<?php
  if (isset($videoReels)) {
    $videoReels = collect($videoReels)->values()->all();
  } elseif (isset($foodTruckVideos)) {
    $videoReels = collect($foodTruckVideos)
      ->map(static fn($item) => method_exists($item, 'toFrontendArray') ? $item->toFrontendArray() : (array) $item)
      ->filter(static fn($item) => !empty($item['video']))
      ->values()
      ->all();
  } else {
    $videoReels = \App\Models\FoodTruckVideo::getActiveForHome()
      ->map(static fn($item) => $item->toFrontendArray())
      ->filter(static fn($item) => !empty($item['video']))
      ->values()
      ->all();
  }

  $totalVideoReels = count($videoReels);
  $hasDesktopSlider = $totalVideoReels > 3;
?>

<?php if($totalVideoReels > 0): ?>
<section
  class="home-video-showcase-section <?php echo e($hasDesktopSlider ? 'has-desktop-slider' : 'is-three-up-grid'); ?>"
  id="homeVideoShowcaseSection"
  data-video-count="<?php echo e($totalVideoReels); ?>"
  aria-label="Food Truck Video Showcase"
>
  <div class="container-xxl">
    <div class="video-showcase-toprow">
      <div class="video-showcase-header">
        <span class="video-showcase-eyebrow">
          <span class="material-symbols-outlined">videocam</span>
          Watch Us In Action
        </span>
        <h2 class="video-showcase-heading">
          Inside Our <span class="video-showcase-accent">Food Truck</span>
        </h2>
        <p class="video-showcase-subtitle">
          Real moments from our food truck, sizzling open kitchen, and sharp handcrafted custom dishes
        </p>
      </div>

      <?php if($totalVideoReels > 1): ?>
        <div class="video-slider-controls <?php echo e($hasDesktopSlider ? 'is-always-visible' : 'is-responsive-only'); ?>" aria-label="Video slider controls">
          <button
            type="button"
            class="video-slider-nav-btn video-slider-prev"
            id="homeVideoSliderPrev"
            aria-label="Previous videos"
            title="Previous"
          >
            <span class="material-symbols-outlined">chevron_left</span>
          </button>
          <button
            type="button"
            class="video-slider-nav-btn video-slider-next"
            id="homeVideoSliderNext"
            aria-label="Next videos"
            title="Next"
          >
            <span class="material-symbols-outlined">chevron_right</span>
          </button>
        </div>
      <?php endif; ?>
    </div>

    <div class="video-showcase-slider-shell">
      <div class="swiper video-showcase-swiper" id="homeVideoShowcaseSwiper">
        <div class="swiper-wrapper">
          <?php $__currentLoopData = $videoReels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $reel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="swiper-slide video-showcase-slide" data-slide-index="<?php echo e($index); ?>">
              <article
                class="video-showcase-card"
                data-video-src="<?php echo e($reel['video']); ?>"
                data-video-poster="<?php echo e($reel['poster']); ?>"
                data-video-tag="<?php echo e($reel['tag']); ?>"
                data-video-title="<?php echo e($reel['title']); ?>"
                data-video-desc="<?php echo e($reel['desc']); ?>"
                tabindex="0"
                role="button"
                aria-label="Watch <?php echo e($reel['title']); ?>"
              >
                <div class="video-showcase-media">
                  <img
                    class="video-showcase-poster"
                    src="<?php echo e($reel['poster']); ?>"
                    alt="<?php echo e($reel['title']); ?>"
                    loading="lazy"
                    decoding="async"
                    fetchpriority="low"
                  >
                  <video
                    class="video-showcase-player"
                    muted
                    loop
                    playsinline
                    preload="none"
                    data-src="<?php echo e($reel['video']); ?>"
                  ></video>
                  <div class="video-showcase-scrim"></div>
                </div>

                <div class="video-showcase-top">
                  <span class="video-showcase-badge">
                    <span class="video-showcase-dot"></span>
                    <?php echo e($reel['badge']); ?>

                  </span>

                  <div class="video-showcase-actions">
                    <button
                      type="button"
                      class="video-action-btn js-video-mute-toggle"
                      aria-label="Toggle sound"
                      title="Mute / Unmute"
                    >
                      <span class="material-symbols-outlined">volume_off</span>
                    </button>
                    <button
                      type="button"
                      class="video-action-btn js-video-open-modal"
                      aria-label="Expand video"
                      title="Watch Full Video"
                    >
                      <span class="material-symbols-outlined">open_in_full</span>
                    </button>
                  </div>
                </div>

                <div class="video-center-play" aria-hidden="true">
                  <span class="material-symbols-outlined">play_arrow</span>
                </div>

                <div class="video-showcase-bottom">
                  <div class="video-showcase-copy">
                    <span class="video-showcase-tag"><?php echo e($reel['tag']); ?></span>
                    <h3 class="video-showcase-title"><?php echo e($reel['title']); ?></h3>
                    <p class="video-showcase-desc"><?php echo e($reel['desc']); ?></p>
                  </div>

                  <span class="video-expand-pill">
                    <span class="material-symbols-outlined">play_circle</span>
                    Watch
                  </span>
                </div>
              </article>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <?php if($totalVideoReels > 1): ?>
        <div
          class="video-slider-pagination swiper-pagination <?php echo e($hasDesktopSlider ? 'is-always-visible' : 'is-responsive-only'); ?>"
          id="homeVideoSliderPagination"
        ></div>
      <?php endif; ?>
    </div>
  </div>

  
  <div class="video-cinema-modal" id="homeVideoCinemaModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Video Showcase">
    <div class="video-cinema-dialog">
      <div class="video-cinema-bar">
        <button type="button" class="video-cinema-close" id="homeVideoCinemaClose" aria-label="Close video" title="Close (Esc)">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="video-cinema-stage">
        <video id="homeVideoCinemaPlayer" controls playsinline preload="none"></video>
      </div>

      <div class="video-cinema-footer">
        <p class="video-cinema-desc" id="homeVideoCinemaDesc"></p>
        <a href="<?php echo e(route('category.list')); ?>" class="video-cinema-cta">
          Explore Menu
          <span class="material-symbols-outlined">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php $__env->startPush('styles'); ?>
  <link
    href="<?php echo e(asset('public/frontend/assets/dart-scss/home-video-showcase.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/home-video-showcase.css'))); ?>"
    rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  (function () {
    document.addEventListener('DOMContentLoaded', function () {
      var section = document.getElementById('homeVideoShowcaseSection');
      var swiperEl = document.getElementById('homeVideoShowcaseSwiper');
      var modal = document.getElementById('homeVideoCinemaModal');
      var modalPlayer = document.getElementById('homeVideoCinemaPlayer');
      var modalDesc = document.getElementById('homeVideoCinemaDesc');
      var closeBtn = document.getElementById('homeVideoCinemaClose');

      if (!section || !swiperEl || !modal || !modalPlayer) {
        return;
      }

      var totalCount = parseInt(section.getAttribute('data-video-count') || '0', 10);
      var slides = swiperEl.querySelectorAll('.video-showcase-slide');
      if (!slides.length) {
        return;
      }

      var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
      var saveData = Boolean(connection && connection.saveData);
      var allowAutoPreview = !prefersReducedMotion && !saveData;
      var sectionInView = false;
      var modalOpen = false;
      var showcaseSwiper = null;

      function getCurrentPerView() {
        var width = window.innerWidth || document.documentElement.clientWidth || 1200;
        if (width >= 992) {
          return 3;
        }
        if (width >= 768) {
          return 2;
        }
        return 1;
      }

      function hydrateAndPlayVideo(video) {
        if (!video) {
          return;
        }
        var dataSrc = video.getAttribute('data-src');
        if (!video.getAttribute('src') && dataSrc) {
          video.preload = 'metadata';
          video.src = dataSrc;
          video.addEventListener('playing', function () {
            video.classList.add('is-ready');
          }, { once: true });
          video.addEventListener('canplay', function () {
            video.classList.add('is-ready');
          }, { once: true });
        }

        if (!modalOpen && !document.hidden) {
          var playPromise = video.play();
          if (playPromise && typeof playPromise.catch === 'function') {
            playPromise.catch(function () {});
          }
        }
      }

      function pauseAllInlineVideos() {
        var players = swiperEl.querySelectorAll('.video-showcase-player');
        for (var i = 0; i < players.length; i++) {
          if (!players[i].paused) {
            players[i].pause();
          }
        }
      }

      function syncVisibleSlideVideos() {
        if (!sectionInView || modalOpen || document.hidden) {
          pauseAllInlineVideos();
          return;
        }

        var perView = getCurrentPerView();
        var activeIdx = showcaseSwiper ? showcaseSwiper.activeIndex : 0;
        var maxIdx = activeIdx + perView - 1;

        for (var i = 0; i < slides.length; i++) {
          var slide = slides[i];
          var video = slide.querySelector('.video-showcase-player');
          if (!video) {
            continue;
          }

          var isVisible = i >= activeIdx && i <= maxIdx;
          if (isVisible && allowAutoPreview) {
            hydrateAndPlayVideo(video);
          } else if (!video.paused) {
            video.pause();
          }
        }
      }

      if (typeof Swiper !== 'undefined') {
        showcaseSwiper = new Swiper('#homeVideoShowcaseSwiper', {
          slidesPerView: 1,
          slidesPerGroup: 1,
          spaceBetween: 14,
          speed: 520,
          grabCursor: totalCount > 1,
          centerInsufficientSlides: true,
          watchOverflow: true,
          watchSlidesProgress: true,
          observer: true,
          observeParents: true,
          keyboard: {
            enabled: true,
            onlyInViewport: true
          },
          navigation: {
            prevEl: '#homeVideoSliderPrev',
            nextEl: '#homeVideoSliderNext'
          },
          pagination: {
            el: '#homeVideoSliderPagination',
            clickable: true
          },
          breakpoints: {
            768: {
              slidesPerView: 2,
              spaceBetween: 18
            },
            992: {
              slidesPerView: 3,
              spaceBetween: 22,
              allowTouchMove: totalCount > 3
            }
          },
          on: {
            slideChangeTransitionStart: function () {
              syncVisibleSlideVideos();
            },
            resize: function () {
              syncVisibleSlideVideos();
            }
          }
        });
      }

      if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
          for (var i = 0; i < entries.length; i++) {
            if (entries[i].target === section) {
              sectionInView = entries[i].isIntersecting;
              syncVisibleSlideVideos();
            }
          }
        }, {
          rootMargin: '120px 0px',
          threshold: 0.12
        });
        observer.observe(section);
      } else {
        sectionInView = true;
        syncVisibleSlideVideos();
      }

      document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
          pauseAllInlineVideos();
        } else {
          syncVisibleSlideVideos();
        }
      });

      function openCinemaModal(card) {
        var src = card.dataset.videoSrc || '';
        var poster = card.dataset.videoPoster || '';
        var desc = card.dataset.videoDesc || '';

        if (!src) {
          return;
        }

        modalOpen = true;
        pauseAllInlineVideos();

        if (modalDesc) {
          modalDesc.textContent = desc;
        }
        modalPlayer.poster = poster;
        modalPlayer.preload = 'auto';
        modalPlayer.src = src;
        modalPlayer.currentTime = 0;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        var playPromise = modalPlayer.play();
        if (playPromise && typeof playPromise.catch === 'function') {
          playPromise.catch(function () {});
        }
      }

      function closeCinemaModal() {
        modalOpen = false;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        modalPlayer.pause();
        modalPlayer.removeAttribute('src');
        modalPlayer.removeAttribute('poster');
        modalPlayer.load();
        document.body.style.overflow = '';
        syncVisibleSlideVideos();
      }

      /* Event delegation on slider container for speed & slider clone safety */
      swiperEl.addEventListener('pointerenter', function (e) {
        var card = e.target.closest('.video-showcase-card');
        if (!card) {
          return;
        }
        var inlineVideo = card.querySelector('.video-showcase-player');
        if (inlineVideo && !inlineVideo.getAttribute('src')) {
          hydrateAndPlayVideo(inlineVideo);
        }
      }, true);

      swiperEl.addEventListener('click', function (e) {
        var muteBtn = e.target.closest('.js-video-mute-toggle');
        if (muteBtn) {
          e.stopPropagation();
          var cardForMute = muteBtn.closest('.video-showcase-card');
          var inlineVideo = cardForMute ? cardForMute.querySelector('.video-showcase-player') : null;
          if (inlineVideo) {
            if (!inlineVideo.getAttribute('src')) {
              hydrateAndPlayVideo(inlineVideo);
            }
            inlineVideo.muted = !inlineVideo.muted;
            var icon = muteBtn.querySelector('.material-symbols-outlined');
            if (icon) {
              icon.textContent = inlineVideo.muted ? 'volume_off' : 'volume_up';
            }
          }
          return;
        }

        var openBtn = e.target.closest('.js-video-open-modal');
        if (openBtn) {
          e.stopPropagation();
          var cardForOpen = openBtn.closest('.video-showcase-card');
          if (cardForOpen) {
            openCinemaModal(cardForOpen);
          }
          return;
        }

        var card = e.target.closest('.video-showcase-card');
        if (card) {
          openCinemaModal(card);
        }
      });

      swiperEl.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ') {
          return;
        }
        var card = e.target.closest('.video-showcase-card');
        if (card && e.target === card) {
          e.preventDefault();
          openCinemaModal(card);
        }
      });

      if (closeBtn) {
        closeBtn.addEventListener('click', closeCinemaModal);
      }

      modal.addEventListener('click', function (e) {
        if (e.target === modal) {
          closeCinemaModal();
        }
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
          closeCinemaModal();
        }
      });
    });
  })();
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/includes/home-video-showcase.blade.php ENDPATH**/ ?>