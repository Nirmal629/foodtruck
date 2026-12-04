@php
  $videoReels = [
    [
      'id'       => 'foodtruck-reel',
      'featured' => true,
      'badge'    => 'Live On Wheels',
      'tag'      => 'Food Truck Vibe',
      'title'    => 'Inside Ting Tong Thela',
      'desc'     => 'Experience the hustle, aroma, and glowing street-side energy of our food truck in action.',
      'video'    => asset('public/frontend/assets/videos/foodtruck-reel.mp4'),
      'poster'   => asset('public/uploads/banners/1796281269_6b1113b54f4f9.png'),
    ],
    [
      'id'       => 'kitchen-action',
      'featured' => false,
      'badge'    => 'Hot Kitchen',
      'tag'      => 'Chef In Motion',
      'title'    => 'Sizzling Kitchen & Grill',
      'desc'     => 'Hygienic live cooking, wok-tossed noodles, and fresh sizzling preparation to order.',
      'video'    => asset('public/frontend/assets/videos/kitchen-action.mp4'),
      'poster'   => asset('public/frontend/assets/img/menu/chowmein.jpg'),
    ],
    [
      'id'       => 'custom-dish',
      'featured' => false,
      'badge'    => 'Sharp Craft',
      'tag'      => 'Custom Dish Prep',
      'title'    => 'Signature Layered Dishes',
      'desc'     => 'Sharp crisp textures, melted cheddar, and handmade street sauces plated to perfection.',
      'video'    => asset('public/frontend/assets/videos/custom-dish.mp4'),
      'poster'   => asset('public/frontend/assets/img/menu/burger.jpg'),
    ],
  ];
@endphp

<section class="home-video-showcase-section" aria-label="Food Truck Video Showcase">
  <div class="container-xxl">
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

    <div class="video-showcase-bento">
      @foreach ($videoReels as $reel)
        <article
          class="video-showcase-card {{ $reel['featured'] ? 'video-showcase-card--featured' : '' }}"
          data-video-src="{{ $reel['video'] }}"
          data-video-poster="{{ $reel['poster'] }}"
          data-video-tag="{{ $reel['tag'] }}"
          data-video-title="{{ $reel['title'] }}"
          data-video-desc="{{ $reel['desc'] }}"
          tabindex="0"
          role="button"
          aria-label="Watch {{ $reel['title'] }}"
        >
          <div class="video-showcase-media">
            <video
              class="video-showcase-player"
              autoplay
              muted
              loop
              playsinline
              preload="metadata"
              poster="{{ $reel['poster'] }}"
            >
              <source src="{{ $reel['video'] }}" type="video/mp4">
            </video>
            <div class="video-showcase-scrim"></div>
          </div>

          <div class="video-showcase-top">
            <span class="video-showcase-badge">
              <span class="video-showcase-dot"></span>
              {{ $reel['badge'] }}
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
            <div>
              <span class="video-showcase-tag">{{ $reel['tag'] }}</span>
              <h3 class="video-showcase-title">{{ $reel['title'] }}</h3>
              <p class="video-showcase-desc">{{ $reel['desc'] }}</p>
            </div>

            <span class="video-expand-pill">
              <span class="material-symbols-outlined">play_circle</span>
              Watch
            </span>
          </div>
        </article>
      @endforeach
    </div>
  </div>

  {{-- Cinema Lightbox Modal --}}
  <div class="video-cinema-modal" id="homeVideoCinemaModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Video Showcase">
    <div class="video-cinema-dialog">
      <div class="video-cinema-bar">
        <button type="button" class="video-cinema-close" id="homeVideoCinemaClose" aria-label="Close video" title="Close (Esc)">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="video-cinema-stage">
        <video id="homeVideoCinemaPlayer" controls playsinline preload="metadata"></video>
      </div>

      <div class="video-cinema-footer">
        <p class="video-cinema-desc" id="homeVideoCinemaDesc"></p>
        <a href="{{ route('category.list') }}" class="video-cinema-cta">
          Explore Menu
          <span class="material-symbols-outlined">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>
</section>

@push('styles')
  <link
    href="{{ asset('public/frontend/assets/dart-scss/home-video-showcase.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/home-video-showcase.css')) }}"
    rel="stylesheet">
@endpush

@push('scripts')
<script>
  (function () {
    document.addEventListener('DOMContentLoaded', function () {
      const cards = document.querySelectorAll('.video-showcase-card');
      const modal = document.getElementById('homeVideoCinemaModal');
      const modalPlayer = document.getElementById('homeVideoCinemaPlayer');
      const modalDesc = document.getElementById('homeVideoCinemaDesc');
      const closeBtn = document.getElementById('homeVideoCinemaClose');

      if (!cards.length || !modal || !modalPlayer) {
        return;
      }

      function pauseInlineVideos(pause) {
        document.querySelectorAll('.video-showcase-player').forEach(function (vid) {
          if (pause) {
            vid.pause();
          } else {
            const p = vid.play();
            if (p && typeof p.catch === 'function') {
              p.catch(function () {});
            }
          }
        });
      }

      function openCinemaModal(card) {
        const src = card.dataset.videoSrc || '';
        const poster = card.dataset.videoPoster || '';
        const desc = card.dataset.videoDesc || '';

        if (modalDesc) {
          modalDesc.textContent = desc;
        }
        modalPlayer.poster = poster;
        modalPlayer.src = src;
        modalPlayer.currentTime = 0;

        pauseInlineVideos(true);

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        const playPromise = modalPlayer.play();
        if (playPromise && typeof playPromise.catch === 'function') {
          playPromise.catch(function () {});
        }
      }

      function closeCinemaModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        modalPlayer.pause();
        modalPlayer.removeAttribute('src');
        modalPlayer.removeAttribute('poster');
        modalPlayer.load();
        document.body.style.overflow = '';
        pauseInlineVideos(false);
      }

      cards.forEach(function (card) {
        const inlineVideo = card.querySelector('.video-showcase-player');
        const muteBtn = card.querySelector('.js-video-mute-toggle');
        const openBtn = card.querySelector('.js-video-open-modal');

        if (muteBtn && inlineVideo) {
          muteBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            inlineVideo.muted = !inlineVideo.muted;
            const icon = muteBtn.querySelector('.material-symbols-outlined');
            if (icon) {
              icon.textContent = inlineVideo.muted ? 'volume_off' : 'volume_up';
            }
          });
        }

        if (openBtn) {
          openBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            openCinemaModal(card);
          });
        }

        card.addEventListener('click', function () {
          openCinemaModal(card);
        });

        card.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            openCinemaModal(card);
          }
        });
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
@endpush
