<?php $__env->startPush('styles'); ?>
  <link
    href="<?php echo e(asset('public/frontend/assets/dart-scss/cart-page.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/cart-page.css'))); ?>"
    rel="stylesheet">
  <link
    href="<?php echo e(asset('public/frontend/assets/dart-scss/order-confirmation.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/order-confirmation.css'))); ?>"
    rel="stylesheet">
  <style>
    .tooltip-inner {
      background-color: #23140d;
      color: #fff;
      font-size: 14px;
      padding: 8px 12px;
      border-radius: 6px;
    }

    .tooltip.bs-tooltip-top .tooltip-arrow::before {
      border-top-color: #23140d;
    }

    #scratchCard {
      cursor: pointer;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('title', @$title); ?>
<?php $__env->startSection('content'); ?>
  <section class="breadcrumb-wrapper order-confirm-breadcrumb py-3">
    <div class="container-xxl">
      <ul class="breadcrumbs">
        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
        <li>Order Confirmation</li>
      </ul>
    </div>
  </section>

  <section class="furniture_order_confirmation_wrap order-confirm-section">
    <div class="container-xxl">
      <div class="cart_stepper_wrap mb-4">
        <div class="cart_stepper_item">
          <span class="step_num">1</span>
          <span class="step_text">Shopping Cart</span>
        </div>
        <div class="cart_stepper_divider"></div>
        <div class="cart_stepper_item">
          <span class="step_num">2</span>
          <span class="step_text">Checkout &amp; Address</span>
        </div>
        <div class="cart_stepper_divider"></div>
        <div class="cart_stepper_item active">
          <span class="step_num">3</span>
          <span class="step_text">Confirmation</span>
        </div>
      </div>

      <div class="order-confirm-card">
        <span class="order-confirm-eyebrow">
          <span class="material-symbols-outlined">check_circle</span>
          Order Confirmed
        </span>

        <div class="order-confirm-icon-wrap">
          <img src="<?php echo e(asset('public/frontend/assets/img/success-tick.gif')); ?>" alt="Success" title="Success" />
        </div>

        <h1 class="order-confirm-title">
          Your Order Has Been <span class="order-confirm-accent">Received!</span>
        </h1>

        <p class="order-confirm-desc">
          Thank you for ordering from <?php echo e(function_exists('siteName') ? siteName() : 'TingTong Thela'); ?>! Your order
          <span class="order-id-highlight">#<?php echo e($order->order_number); ?></span>
          is confirmed. We'll update you shortly with preparation and delivery details.
        </p>

        <div class="order-confirm-meta-grid">
          <div class="order-confirm-meta-item">
            <div class="order-confirm-meta-label">
              <span class="material-symbols-outlined">tag</span>
              Order Number
            </div>
            <div class="order-confirm-meta-value">#<?php echo e($order->order_number); ?></div>
          </div>

          <div class="order-confirm-meta-item">
            <div class="order-confirm-meta-label">
              <span class="material-symbols-outlined">verified</span>
              Order Status
            </div>
            <div class="order-confirm-meta-value"><?php echo e(ucfirst($order->status ?? 'Confirmed')); ?></div>
          </div>
        </div>

        <div class="order-confirm-actions">
          <a href="<?php echo e(route('orders')); ?>" class="btn order-confirm-btn-primary">
            <span class="material-symbols-outlined">receipt_long</span>
            <span>View All Orders</span>
          </a>
          <a href="<?php echo e(route('home')); ?>" class="btn order-confirm-btn-secondary">
            <span class="material-symbols-outlined">storefront</span>
            <span>Continue Shopping</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Scratch Card Modal -->
  <div class="modal fade scratch-theme-modal" id="scratchCardModal" tabindex="-1" aria-labelledby="scratchCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="scratchCardModalLabel">Scratch to Reveal Your Reward!</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
          <div style="position: relative; display: inline-block; width: 300px; height: 150px;">
            <!-- Reward code text (HTML) -->
            <div id="rewardText"
              style="width: 300px; height: 150px;
                            display: flex; align-items: center; justify-content: center;
                            background: #fffaf4; border: 1.5px dashed rgba(236, 97, 0, 0.35); border-radius: 12px;
                            color: #23140d; font-size: 24px; font-weight: bold; cursor: pointer;
                            position: absolute; top: 0; left: 0; z-index: 1;">
            </div>

            <!-- Scratch canvas -->
            <canvas id="scratchCard" width="300" height="150"
              style="border: 1.5px solid rgba(236, 97, 0, 0.28); border-radius: 12px; position: relative; z-index: 2;">
            </canvas>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn scratch-close-btn" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function() {
      // Check if redirected from confirmation and not already shown
      const urlParams = new URLSearchParams(window.location.search);
      const fromConfirmation = urlParams.get('from') === 'confirmation';
      const orderNumber = '<?php echo e($order->order_number); ?>';
      const storageKey = 'rewardChecked_' + orderNumber;

      if (fromConfirmation && !sessionStorage.getItem(storageKey)) {
        $.ajax({
          url: '<?php echo e(route('order.getReward', ['order_number' => $order->order_number])); ?>',
          method: 'GET',
          dataType: 'json',
          success: function(response) {
            if (response.success && response.reward) {
              initScratchCard(response.reward);
              $('#scratchCardModal').modal('show');
            }
            sessionStorage.setItem(storageKey, 'true');
          },
          error: function(xhr) {
            iziNotify("Error!", 'Failed to load reward.', "error");
            sessionStorage.setItem(storageKey, 'true');
          }
        });
      }

      function initScratchCard(reward) {
        const rewardDiv = document.getElementById('rewardText');
        const scratchCanvas = document.getElementById('scratchCard');
        const scratchCtx = scratchCanvas.getContext('2d');

        // Figure out reward text
        let rewardText = '';
        if (reward.type === 'coupon' && reward.coupon_code) {
          rewardText = reward.coupon_code;
        } else if (reward.type === 'fixed') {
          rewardText = `$${reward.value} off!`;
        } else if (reward.type === 'percentage') {
          rewardText = `${reward.value}% off!`;
        } else {
          rewardText = 'No reward';
        }

        // Set reward text in the div
        rewardDiv.textContent = rewardText;
        // Add visual feedback for clickability
        rewardDiv.style.cursor = rewardText !== 'No reward' ? 'pointer' : 'default';
        rewardDiv.setAttribute('data-bs-toggle', 'tooltip');
        rewardDiv.setAttribute('data-bs-placement', 'top');
        rewardDiv.setAttribute('title', rewardText !== 'No reward' ? 'Click to copy!' : '');

        // Initialize Bootstrap tooltip
        const tooltip = new bootstrap.Tooltip(rewardDiv);

        // Draw scratchable layer on top canvas
        scratchCtx.fillStyle = '#ccc';
        scratchCtx.fillRect(0, 0, 300, 150);

        let isScratching = false;
        let isFullyScratched = false;

        const scratch = (x, y) => {
          scratchCtx.globalCompositeOperation = 'destination-out';
          scratchCtx.beginPath();
          scratchCtx.arc(x, y, 25, 0, Math.PI * 2);
          scratchCtx.fill();
        };

        const getCoords = (e, isTouch = false) => {
          const rect = scratchCanvas.getBoundingClientRect();
          return isTouch ? {
            x: e.touches[0].clientX - rect.left,
            y: e.touches[0].clientY - rect.top
          } : {
            x: e.clientX - rect.left,
            y: e.clientY - rect.top
          };
        };

        const handleMove = (e, isTouch = false) => {
          if (!isScratching || isFullyScratched) return;
          if (isTouch) e.preventDefault();
          const {
            x,
            y
          } = getCoords(e, isTouch);
          scratch(x, y);
          checkScratchProgress();
        };

        scratchCanvas.addEventListener('mousedown', () => isScratching = true);
        scratchCanvas.addEventListener('mouseup', () => isScratching = false);
        scratchCanvas.addEventListener('mousemove', (e) => handleMove(e, false));

        scratchCanvas.addEventListener('touchstart', () => isScratching = true);
        scratchCanvas.addEventListener('touchend', () => isScratching = false);
        scratchCanvas.addEventListener('touchmove', (e) => handleMove(e, true));

        function checkScratchProgress() {
          if (isFullyScratched) return;
          const imageData = scratchCtx.getImageData(0, 0, scratchCanvas.width, scratchCanvas.height).data;
          let transparentPixels = 0;
          let totalPixels = scratchCanvas.width * scratchCanvas.height;
          for (let i = 3; i < imageData.length; i += 4) {
            if (imageData[i] === 0) transparentPixels++;
          }
          const percentage = (transparentPixels / totalPixels) * 100;

          if (percentage > 50) {
            // Reveal completely and disable canvas
            scratchCtx.clearRect(0, 0, scratchCanvas.width, scratchCanvas.height);
            scratchCanvas.style.pointerEvents = 'none'; // Disable canvas interactions
            isFullyScratched = true;
          }
        }

        // Click-to-copy functionality
        rewardDiv.addEventListener('click', () => {
          if (!isFullyScratched || !rewardText || rewardText === 'No reward') {
            if (!isFullyScratched) {
              iziNotify("Error!", 'Please scratch to reveal the reward first.', "error");
            }
            return;
          }
          navigator.clipboard.writeText(rewardText).then(() => {
            iziNotify("", 'Coupon code copied to clipboard!', "success");

          }).catch(err => {
            iziNotify("Error!", 'Failed to copy coupon code. Please try again.', "error");
          });
        });
      }
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/pages/checkout/order_confirmation.blade.php ENDPATH**/ ?>