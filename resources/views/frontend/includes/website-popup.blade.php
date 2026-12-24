@php
  $isHomeRoute = request()->routeIs('home');
  $activeWebsitePopups = $isHomeRoute ? \App\Models\WebsitePopup::getActivePopupsForFrontend() : ['web' => null, 'app' => null];
  $hasAnyPopup = $isHomeRoute && (!empty($activeWebsitePopups['web']) || !empty($activeWebsitePopups['app']));
@endphp

@if ($hasAnyPopup)
  <div id="ttWebsitePopupOverlay" class="tt-popup-overlay" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Promotional Announcement">
    <div class="tt-popup-dialog">
      <button type="button" class="tt-popup-close" id="ttPopupCloseBtn" aria-label="Close popup" title="Close">
        <span class="material-symbols-outlined">close</span>
      </button>

      <div class="tt-popup-media d-none" id="ttPopupMedia">
        <img id="ttPopupImage" src="" alt="Special Announcement">
      </div>

      <div class="tt-popup-body d-none" id="ttPopupBody">
        <span class="tt-popup-brand">{{ function_exists('siteName') ? siteName() : 'TingTong Thela' }}</span>
        <h3 class="tt-popup-title" id="ttPopupTitle"></h3>
        <p class="tt-popup-desc d-none" id="ttPopupDesc"></p>

        <div class="tt-popup-actions d-none" id="ttPopupActions">
          <a href="#" id="ttPopupCtaBtn" class="tt-popup-cta"></a>
        </div>
      </div>
    </div>
  </div>

  <style>
    .tt-popup-overlay {
      position: fixed;
      inset: 0;
      z-index: 99999;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background-color: #000000bd;
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      opacity: 0;
      transition: opacity 0.28s ease;
    }

    .tt-popup-overlay.is-open {
      display: flex;
      opacity: 1;
    }

    .tt-popup-dialog {
      position: relative;
      width: 100%;
      max-width: min(760px, 92vw);
      max-height: 88vh;
      background: #ffffff;
      border-radius: 5px;
      border: 1px solid rgba(255, 255, 255, 0.22);
      box-shadow: 0 28px 60px -12px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(236, 97, 0, 0.2);
      overflow: hidden;
      animation: ttPopupPopIn 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes ttPopupPopIn {
      from {
        transform: scale(0.93) translateY(10px);
        opacity: 0;
      }
      to {
        transform: scale(1) translateY(0);
        opacity: 1;
      }
    }

    .tt-popup-close {
      position: absolute;
      top: 12px;
      right: 12px;
      z-index: 10;
      width: 25px;
      height: 25px;
      min-heigtht:25px;
      border-radius: 5px;
      border: 1px solid rgba(255, 255, 255, 0.35);
      background: rgba(24, 16, 12, 0.78);
      backdrop-filter: blur(4px);
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.28);
      transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .tt-popup-close:hover {
      background: #cc2823;
      transform: scale(1.05);
    }

    .tt-popup-close .material-symbols-outlined {
      font-size: 20px;
      line-height: 1;
    }

    .tt-popup-media {
      width: 100%;
      max-height: 86vh;
      overflow: hidden;
      background: #140c08;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .tt-popup-media img {
      width: 100%;
      height: auto;
      max-height: 86vh;
      object-fit: contain;
      display: block;
    }

    .tt-popup-body {
      padding: 24px 26px 26px;
      text-align: center;
      background: linear-gradient(180deg, #ffffff 0%, #fffaf4 100%);
    }

    .tt-popup-brand {
      display: inline-block;
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--primary, #ec6100);
      margin-bottom: 6px;
    }

    .tt-popup-title {
      margin: 0 0 8px;
      font-size: 22px;
      font-weight: 800;
      color: #23140d;
      line-height: 1.3;
    }

    .tt-popup-desc {
      margin: 0 0 18px;
      font-size: 14px;
      line-height: 1.6;
      color: #5b4031;
    }

    .tt-popup-cta {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 11px 26px;
      border-radius: 5px;
      background: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 55%, var(--accent, #cc2823) 100%);
      color: #ffffff !important;
      font-size: 14px;
      font-weight: 700;
      text-decoration: none !important;
      box-shadow: 0 6px 14px -6px rgba(236, 97, 0, 0.45);
      transition: filter 0.2s ease, transform 0.2s ease;
    }

    .tt-popup-cta:hover {
      filter: brightness(1.06);
      transform: translateY(-1px);
    }

    @media (max-width: 767.98px) {
      .tt-popup-overlay {
        padding: 58px 16px 20px;
      }

      .tt-popup-dialog {
        width: fit-content;
        max-width: 92vw;
        max-height: 80vh;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        overflow: visible;
      }

      .tt-popup-close {
        top: 0px;
        right: 0;
        width: 25px;
        height: 25px;
        min-height:25px;
        border-radius: 5px;
        border: 1px solid rgba(255, 255, 255, 0.38);
        background: rgba(24, 16, 12, 0.85);
      }

      .tt-popup-media {
        width: auto;
        max-width: 100%;
        max-height: 78vh;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        overflow: visible;
      }

      .tt-popup-media img {
        width: auto;
        max-width: 100%;
        height: auto;
        max-height: 78vh;
        border-radius: 5px;
      }

      .tt-popup-body {
        width: min(360px, 90vw);
        border-radius: 5px;
        box-shadow: 0 22px 48px -12px rgba(0, 0, 0, 0.65);
      }
    }
  </style>

  <script>
    (function () {
      const popups = @json($activeWebsitePopups);
      const isAppScreen = window.matchMedia('(max-width: 767.98px)').matches;
      const activePopup = isAppScreen ? popups.app : popups.web;

      if (!activePopup) return;

      const storageKey = 'tt_website_popup_seen_' + activePopup.id + '_' + activePopup.version;
      try {
        if (sessionStorage.getItem(storageKey) === '1') {
          return;
        }
      } catch (e) {}

      const overlay = document.getElementById('ttWebsitePopupOverlay');
      const closeBtn = document.getElementById('ttPopupCloseBtn');
      const mediaWrap = document.getElementById('ttPopupMedia');
      const bodyEl = document.getElementById('ttPopupBody');
      const imgEl = document.getElementById('ttPopupImage');
      const titleEl = document.getElementById('ttPopupTitle');
      const descEl = document.getElementById('ttPopupDesc');
      const actionsEl = document.getElementById('ttPopupActions');
      const ctaEl = document.getElementById('ttPopupCtaBtn');

      if (!overlay) return;

      if (activePopup.image_url) {
        imgEl.src = activePopup.image_url;
        imgEl.alt = activePopup.title || 'Promotional Banner';
        mediaWrap.classList.remove('d-none');
      } else {
        titleEl.textContent = activePopup.title || '';
        if (activePopup.description) {
          descEl.textContent = activePopup.description;
          descEl.classList.remove('d-none');
        }
        if (activePopup.button_text) {
          ctaEl.textContent = activePopup.button_text;
          ctaEl.href = activePopup.button_url || '#';
          actionsEl.classList.remove('d-none');
        }
        bodyEl.classList.remove('d-none');
      }

      const totalSeconds = Math.max(1, Number(activePopup.duration_seconds || 30));
      let autoCloseTimer = null;
      let previousBodyOverflow = '';

      function closePopup() {
        if (autoCloseTimer) {
          clearTimeout(autoCloseTimer);
          autoCloseTimer = null;
        }
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = previousBodyOverflow;
      }

      function openPopup() {
        try {
          sessionStorage.setItem(storageKey, '1');
        } catch (e) {}
        previousBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        autoCloseTimer = setTimeout(closePopup, totalSeconds * 1000);
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', openPopup);
      } else {
        openPopup();
      }

      closeBtn?.addEventListener('click', closePopup);
      overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closePopup();
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
          closePopup();
        }
      });
    })();
  </script>
@endif
