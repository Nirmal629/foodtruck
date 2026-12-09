<?php $__env->startSection('title', @$title ?: 'News & Blogs'); ?>

<?php $__env->startPush('styles'); ?>
  <link
    href="<?php echo e(asset('public/frontend/assets/dart-scss/blog-page.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/blog-page.css'))); ?>"
    rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <?php
    $settings = json_decode($page->settings ?? '{}', true) ?: [];
    $configuredImage = $settings['image'] ?? null;
    $configuredRelativePath = $configuredImage
      ? config('defaults.banner_image_path') . $configuredImage
      : null;
    $bannerRelativeFs = $configuredRelativePath
      ? preg_replace('/^public\//', '', $configuredRelativePath)
      : null;
    $heroImageUrl = ($bannerRelativeFs && file_exists(public_path($bannerRelativeFs)))
      ? asset($configuredRelativePath)
      : asset('public/uploads/banners/1796281269_6b1113b54f4f9.png');

    $rawTitle = trim((string) ($page->title ?? ''));
    $showCustomTitle = $rawTitle !== '' && strcasecmp($rawTitle, 'Blogs') !== 0;
    $rawContentText = trim(strip_tags((string) ($settings['content'] ?? '')));
    $heroDesc = ($rawContentText !== '' && strcasecmp($rawContentText, 'test') !== 0)
      ? $rawContentText
      : 'Behind-the-scenes stories, chef recipes, seasonal street specials, and live updates straight from our rolling kitchen.';

    $hasActiveFilter = request('search') || request('from_date') || request('to_date');
  ?>

  <main class="blog-theme-page">
    
    <section class="blog-hero-section" aria-label="Blog Showcase Hero">
      <div class="blog-hero-shell">
        <img
          class="blog-hero-bg-img"
          src="<?php echo e($heroImageUrl); ?>"
          alt="<?php echo e($rawTitle ?: 'Food Truck News & Blogs'); ?>"
          decoding="async"
          fetchpriority="high"
        >
        <div class="blog-hero-overlay" aria-hidden="true"></div>

        <div class="container-xxl blog-hero-inner">
          <div class="blog-hero-content">
            <span class="blog-hero-eyebrow">
              <span class="material-symbols-outlined">newspaper</span>
              Kitchen Journal &amp; Stories
            </span>

            <h1 class="blog-hero-title">
              <?php if($showCustomTitle): ?>
                <?php echo e($rawTitle); ?>

              <?php else: ?>
                Food Truck <span class="blog-hero-accent">News &amp; Blogs</span>
              <?php endif; ?>
            </h1>

            <p class="blog-hero-desc"><?php echo e($heroDesc); ?></p>

            <div class="blog-hero-highlights">
              <span class="blog-hero-chip">
                <span class="material-symbols-outlined">local_fire_department</span>
                Street Stories
              </span>
              <span class="blog-hero-chip">
                <span class="material-symbols-outlined">restaurant</span>
                Chef Specials
              </span>
              <span class="blog-hero-chip">
                <span class="material-symbols-outlined">campaign</span>
                Truck Updates
              </span>
            </div>

            <a href="#blog-toolbar-section" class="blog-hero-cta">
              Browse Articles
              <span class="material-symbols-outlined">arrow_downward</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <div class="container-xxl" id="blog-toolbar-section">
      
      <div class="blog-toolbar-card">
        <form id="blog-filter-form" action="<?php echo e(route('blogs')); ?>" method="GET">
          <div class="blog-filter-grid">
            <div class="blog-search-col">
              <label for="blog_search_input" class="blog-filter-label">Search Articles</label>
              <div class="blog-search-box">
                <input
                  type="text"
                  id="blog_search_input"
                  name="search"
                  class="blog-filter-input"
                  placeholder="Search by article title..."
                  value="<?php echo e(request('search')); ?>"
                >
                <div class="blog-search-submit" type="submit" aria-label="Search blogs" title="Search">
                  <span class="material-symbols-outlined">search</span>
                </div>
              </div>
            </div>

            <div>
              <label for="from_date" class="blog-filter-label">From Date</label>
              <input
                type="date"
                name="from_date"
                id="from_date"
                class="blog-filter-input js-blog-date-input"
                value="<?php echo e(request('from_date')); ?>"
              >
            </div>

            <div>
              <label for="to_date" class="blog-filter-label">To Date</label>
              <input
                type="date"
                name="to_date"
                id="to_date"
                class="blog-filter-input js-blog-date-input"
                value="<?php echo e(request('to_date')); ?>"
              >
            </div>

            <div class="blog-filter-actions">
              <button
                type="button"
                id="reset-btn"
                class="blog-btn-reset <?php echo e($hasActiveFilter ? '' : 'd-none'); ?>"
                onclick="resetFilters()"
              >
                <span class="material-symbols-outlined">close</span>
                Reset
              </button>
            </div>
          </div>
        </form>
      </div>

      <div id="blog-list-container">
        <?php echo $__env->make('frontend.pages.blog.blog-list', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
    </div>
  </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  (function () {
    const form = document.getElementById('blog-filter-form');
    const container = document.getElementById('blog-list-container');
    const resetBtn = document.getElementById('reset-btn');
    const fromInput = document.getElementById('from_date');
    const toInput = document.getElementById('to_date');
    const searchInput = document.getElementById('blog_search_input');

    if (!form || !container) {
      return;
    }

    let activeController = null;

    function toggleResetVisibility() {
      if (!resetBtn) {
        return;
      }
      const hasFilter = Boolean(
        (searchInput && searchInput.value.trim()) ||
        (fromInput && fromInput.value) ||
        (toInput && toInput.value)
      );
      resetBtn.classList.toggle('d-none', !hasFilter);
    }

    function loadBlogs(targetUrl = null, pushState = true) {
      if (activeController) {
        activeController.abort();
      }
      activeController = new AbortController();

      const params = new URLSearchParams(new FormData(form));
      for (const [k, v] of [...params.entries()]) {
        if (!v || !v.trim()) {
          params.delete(k);
        }
      }

      let requestUrl;
      if (targetUrl) {
        requestUrl = new URL(targetUrl, window.location.origin);
      } else {
        requestUrl = new URL(form.getAttribute('action') || window.location.pathname, window.location.origin);
        requestUrl.search = params.toString();
      }

      container.classList.add('is-loading');

      fetch(requestUrl.toString(), {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        signal: activeController.signal
      })
        .then(function (response) {
          if (!response.ok) {
            throw new Error('Request failed');
          }
          return response.json();
        })
        .then(function (data) {
          if (typeof data.html === 'string') {
            container.innerHTML = data.html;
          }
          if (pushState && window.history && window.history.replaceState) {
            window.history.replaceState({}, '', requestUrl.toString());
          }
          toggleResetVisibility();
        })
        .catch(function (err) {
          if (err && err.name === 'AbortError') {
            return;
          }
          if (typeof iziNotify === 'function') {
            iziNotify('Oops!', 'Failed to load blogs. Please try again.', 'error');
          }
        })
        .finally(function () {
          container.classList.remove('is-loading');
        });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      loadBlogs();
    });

    [fromInput, toInput].forEach(function (input) {
      if (input) {
        input.addEventListener('change', function () {
          loadBlogs();
        });
      }
    });

    /* Single delegated listener handles both initial & AJAX-refreshed pagination links */
    container.addEventListener('click', function (e) {
      const link = e.target.closest('nav a');
      if (!link) {
        return;
      }
      const href = link.getAttribute('href');
      if (href && href !== '#') {
        e.preventDefault();
        loadBlogs(href);
        container.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });

    window.resetFilters = function () {
      if (fromInput) fromInput.value = '';
      if (toInput) toInput.value = '';
      if (searchInput) searchInput.value = '';
      loadBlogs('<?php echo e(route('blogs')); ?>');
    };

    window.addEventListener('popstate', function () {
      loadBlogs(window.location.href, false);
    });
  })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/pages/blog/index.blade.php ENDPATH**/ ?>