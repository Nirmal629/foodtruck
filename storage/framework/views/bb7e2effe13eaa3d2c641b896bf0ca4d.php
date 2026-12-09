<?php
  $settings = [];
  if (!empty($subscribe) && isset($subscribe->settings)) {
      $settings = is_array($subscribe->settings)
          ? $subscribe->settings
          : json_decode($subscribe->settings, true);
  }
  $hasCustomHeading = !empty($settings['content']) && trim(strip_tags((string) $settings['content'])) !== '';
?>

<section
  class="furniture__subscription_wrap newsletter-section"
  id="newsletterSection"
  aria-label="Newsletter Subscription"
>
  <div class="container-xxl">
    <div class="newsletter-shell">
      <div class="newsletter-grid">
        <div class="newsletter-copy">
          <span class="newsletter-eyebrow">
            <span class="material-symbols-outlined">local_offer</span>
            Thela Club &amp; Exclusive Drops
          </span>

          <h2 class="newsletter-heading">
            <?php if($hasCustomHeading): ?>
              <?php echo $settings['content']; ?>

            <?php else: ?>
              Fresh Deals &amp; <span class="newsletter-accent">Flavor Drops</span>
            <?php endif; ?>
          </h2>

          <p class="newsletter-desc">
            <?php echo e($settings['description'] ?? 'Join our mailing list to get first dibs on new street-food specials, subscriber-only coupons, and hot weekend combos.'); ?>

          </p>

          <div class="newsletter-perks">
            <span class="newsletter-perk-chip">
              <span class="material-symbols-outlined">confirmation_number</span>
              Exclusive Coupons
            </span>
            <span class="newsletter-perk-chip">
              <span class="material-symbols-outlined">restaurant_menu</span>
              New Menu Drops
            </span>
            <span class="newsletter-perk-chip">
              <span class="material-symbols-outlined">verified</span>
              Zero Spam
            </span>
          </div>
        </div>

        <div class="newsletter-form-card">
          <div class="newsletter-form-head">
            <div class="newsletter-icon-badge" aria-hidden="true">
              <span class="material-symbols-outlined">drafts</span>
            </div>
            <div>
              <h3 class="newsletter-form-title">Subscribe to our Newsletter</h3>
              <p class="newsletter-form-caption">Get tasty updates straight to your inbox.</p>
            </div>
          </div>

          <form class="newsletter-form" id="subscribeForm" novalidate>
            <?php echo csrf_field(); ?>
            <div class="newsletter-input-wrap" id="newsletterInputWrap">
              <span class="newsletter-input-icon material-symbols-outlined" aria-hidden="true">mail</span>
              <input
                name="email"
                id="newsletter_email"
                type="email"
                autocomplete="email"
                class="form-control newsletter-email-input"
                placeholder="Enter your email address"
                aria-label="Email address"
              >
            </div>

            <div
              id="newsletter_email-error-container"
              class="newsletter-feedback-error"
              role="alert"
              aria-live="polite"
            ></div>

            <button
              type="submit"
              class="btn custom-subscribe-btn newsletter-submit-btn subscribeEmail"
              id="newsletterSubmitBtn"
              title="Subscribe"
            >
              <span class="newsletter-btn-label">Subscribe</span>
              <span class="material-symbols-outlined newsletter-btn-icon" aria-hidden="true">arrow_forward</span>
            </button>

            <div
              id="newsletterSuccessBanner"
              class="newsletter-success-banner d-none"
              role="status"
              aria-live="polite"
            >
              <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
              <span id="newsletterSuccessText">Thank you for subscribing! Check your inbox for updates.</span>
            </div>

            <p class="newsletter-privacy-note">
              <span class="material-symbols-outlined" aria-hidden="true">lock</span>
              <span>We respect your privacy. Unsubscribe anytime with one click.</span>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php $__env->startPush('styles'); ?>
  <link
    href="<?php echo e(asset('public/frontend/assets/dart-scss/newsletter-section.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/newsletter-section.css'))); ?>"
    rel="stylesheet"
  >
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script>
    $(document).ready(function() {
      const $form = $('#subscribeForm');
      const $input = $('#newsletter_email');
      const $inputWrap = $('#newsletterInputWrap');
      const $errorBox = $('#newsletter_email-error-container');
      const $successBanner = $('#newsletterSuccessBanner');
      const $successText = $('#newsletterSuccessText');
      const $submitBtn = $('#newsletterSubmitBtn');
      const defaultBtnHtml = $submitBtn.html();
      let isSubmitting = false;

      if (!$form.length) {
        return;
      }

      function setSubmittingState(loading) {
        isSubmitting = loading;
        $submitBtn.prop('disabled', loading);
        if (loading) {
          $submitBtn.html('<span class="newsletter-spinner" aria-hidden="true"></span><span>Subscribing...</span>');
        } else {
          $submitBtn.html(defaultBtnHtml);
        }
      }

      function clearCustomFeedback() {
        $inputWrap.removeClass('has-error');
        $errorBox.empty();
      }

      $input.on('input', function() {
        $successBanner.addClass('d-none');
        if (!$input.hasClass('error')) {
          $inputWrap.removeClass('has-error');
        }
      });

      function submitNewsletter() {
        if (isSubmitting) {
          return;
        }

        clearCustomFeedback();
        $successBanner.addClass('d-none');
        setSubmittingState(true);

        $.ajax({
          type: 'POST',
          url: "<?php echo e(route('subscribeEmail')); ?>",
          data: $form.serialize(),
          success: function(response) {
            if (response && response.success) {
              $form.find('.is-valid, .is-invalid, .error').removeClass('is-valid is-invalid error');
              clearCustomFeedback();
              $form[0].reset();

              const successMsg = response.message || 'Thank you for subscribing!';
              $successText.text(successMsg);
              $successBanner.removeClass('d-none');

              if (typeof iziNotify === 'function') {
                iziNotify('Subscribed!', successMsg, 'success');
              }
            } else {
              const failMsg = (response && response.message) ? response.message : 'Unable to subscribe right now.';
              $inputWrap.addClass('has-error');
              $errorBox.html('<div class="error">' + $('<div/>').text(failMsg).html() + '</div>');
              if (typeof iziNotify === 'function') {
                iziNotify('Oops!', failMsg, 'error');
              }
            }
          },
          error: function(xhr) {
            const payload = xhr && xhr.responseJSON ? xhr.responseJSON : {};
            const fieldMsg = payload.errors && payload.errors.email && payload.errors.email[0]
              ? payload.errors.email[0]
              : (payload.message || 'Unable to subscribe right now. Please try again.');

            $inputWrap.addClass('has-error');
            $errorBox.html('<div class="error">' + $('<div/>').text(fieldMsg).html() + '</div>');

            if (typeof iziNotify === 'function') {
              iziNotify('Error!', fieldMsg, 'error');
            }
          },
          complete: function() {
            setSubmittingState(false);
          }
        });
      }

      $form.validate({
        rules: {
          email: {
            required: true,
            email: true,
            maxlength: 100
          }
        },
        messages: {
          email: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Email'])); ?>",
            email: "<?php echo e(__('validation.invalid', ['attribute' => 'Email Format'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Email', 'max' => 100])); ?>"
          }
        },
        errorElement: 'div',
        highlight: function(element) {
          $(element).addClass('error');
          $inputWrap.addClass('has-error');
        },
        unhighlight: function(element) {
          $(element).removeClass('error');
          $inputWrap.removeClass('has-error');
        },
        errorPlacement: function(error, element) {
          const errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            errorContainer.empty().append(error);
          } else {
            error.insertAfter(element);
          }
        },
        submitHandler: function(form, event) {
          if (event) {
            event.preventDefault();
          }
          submitNewsletter();
        }
      });
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/includes/banners/subscribe.blade.php ENDPATH**/ ?>