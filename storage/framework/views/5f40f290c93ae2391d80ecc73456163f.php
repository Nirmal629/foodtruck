<?php
  $featureImg = !empty($page->feature_image) && file_exists(public_path('uploads/cms_pages/' . $page->feature_image))
      ? asset('public/uploads/cms_pages/' . $page->feature_image)
      : asset('public/uploads/banners/1796281269_6b1113b54f4f9.png');

  $contactPhone = $siteSettings['site_primary_phone'] ?? ($siteSettings['phone'] ?? '+91 91 730 69721');
  $contactEmail = $siteSettings['site_email'] ?? ($siteSettings['email'] ?? 'fortiercustomersupport@gmail.com');
  $contactAddress = !empty($siteSettings['address1'])
      ? $siteSettings['address1']
      : ($siteSettings['address'] ?? 'Rajkot, Gujarat, India');
  $brandName = $siteSettings['sitename'] ?? 'Ting Tong Thela';
?>

<main class="pg_contact contact-theme-page">
  <section class="getIntouch contact-showcase-section" aria-label="Contact Us">
    <div class="container-xxl">
      <div class="contact-page-intro">
        <span class="contact-intro-pill">
          <span class="material-symbols-outlined">restaurant_menu</span>
          Fresh Kitchen Support
        </span>
        <h1 class="contact-intro-title">
          Get In <span class="contact-intro-accent">Touch</span>
        </h1>
        <p class="contact-intro-desc">
          Craving hot street bites, planning a party catering order, or have feedback on your meal? Send us a quick message and our team will get back to you soon.
        </p>
      </div>

      <div class="contact-showcase-card">
        <div class="row g-0 align-items-stretch">
          
          <div class="col-lg-5 col-md-12">
            <div class="contact-left-panel">
              <figure class="contact-visual-box m-0">
                <img
                  src="<?php echo e($featureImg); ?>"
                  alt="<?php echo e($page->title ?? $brandName); ?>"
                  title="<?php echo e($page->title ?? $brandName); ?>"
                />
                <span class="contact-visual-pill">
                  <span class="material-symbols-outlined">verified</span>
                  <span><?php echo e($brandName); ?> Kitchen</span>
                </span>
              </figure>

              <div class="contact-info-stack">
                <div class="contact-info-tile">
                  <span class="contact-info-icon">
                    <span class="material-symbols-outlined">call</span>
                  </span>
                  <div class="contact-info-meta">
                    <span class="contact-info-label">Direct Call</span>
                    <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $contactPhone)); ?>" class="contact-info-val">
                      <?php echo e($contactPhone); ?>

                    </a>
                  </div>
                </div>

                <div class="contact-info-tile">
                  <span class="contact-info-icon">
                    <span class="material-symbols-outlined">mail</span>
                  </span>
                  <div class="contact-info-meta">
                    <span class="contact-info-label">Email Us</span>
                    <a href="mailto:<?php echo e($contactEmail); ?>" class="contact-info-val">
                      <?php echo e($contactEmail); ?>

                    </a>
                  </div>
                </div>

                <div class="contact-info-tile">
                  <span class="contact-info-icon">
                    <span class="material-symbols-outlined">location_on</span>
                  </span>
                  <div class="contact-info-meta">
                    <span class="contact-info-label">Our Location</span>
                    <span class="contact-info-val"><?php echo e($contactAddress); ?></span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          
          <div class="col-lg-7 col-md-12">
            <div class="contact-right-panel">
              <h2 class="contact-form-heading">Send Us a Message</h2>
              <p class="contact-form-sub">
                Fill out the form below for orders, catering inquiries, or feedback.
              </p>

              <form class="allForm" id="contactForm">
                <div class="row">
                  <div class="col-md-6 form-group mb-3">
                    <label class="form-label" for="first_name">First Name <em>*</em></label>
                    <div class="contact-input-wrap">
                      <span class="contact-input-icon material-symbols-outlined">person</span>
                      <input name="first_name" id="first_name" type="text" class="form-control custom-input" placeholder="Enter first name">
                    </div>
                    <div id="first_name-error-container" class="git-error-container"></div>
                  </div>

                  <div class="col-md-6 form-group mb-3">
                    <label class="form-label" for="last_name">Last Name</label>
                    <div class="contact-input-wrap">
                      <span class="contact-input-icon material-symbols-outlined">badge</span>
                      <input name="last_name" id="last_name" type="text" class="form-control custom-input" placeholder="Enter last name">
                    </div>
                    <div id="last_name-error-container" class="git-error-container"></div>
                  </div>
                </div>

                <div class="form-group mb-3">
                  <label class="form-label" for="email">Email Address <em>*</em></label>
                  <div class="contact-input-wrap">
                    <span class="contact-input-icon material-symbols-outlined">mail</span>
                    <input name="email" id="email" type="email" class="form-control custom-input" placeholder="Enter your email address">
                  </div>
                  <div id="email-error-container" class="git-error-container"></div>
                </div>

                <div class="form-group mb-3">
                  <label class="form-label" for="message">Your Message <em>*</em></label>
                  <div class="contact-input-wrap contact-textarea-wrap">
                    <span class="contact-input-icon material-symbols-outlined">chat</span>
                    <textarea class="form-control custom-input" name="message" id="message" rows="4" placeholder="Tell us about your order, event catering, or question..."></textarea>
                  </div>
                  <div id="message-error-container" class="git-error-container"></div>
                </div>

                <div class="form-group mb-4">
                  <label class="form-label" for="captcha">Security Verification <em>*</em></label>
                  <div class="contact-captcha-row">
                    <div class="contact-captcha-preview">
                      <img src="<?php echo e(captcha_src('flat')); ?>" alt="Captcha" id="captcha-image">
                      <button
                        type="button"
                        class="contact-captcha-refresh"
                        onclick="refreshCaptcha()"
                        title="Refresh CAPTCHA"
                        aria-label="Refresh Captcha"
                      >
                        <span class="material-symbols-outlined">refresh</span>
                      </button>
                    </div>
                    <div class="contact-input-wrap contact-captcha-input-wrap">
                      <span class="contact-input-icon material-symbols-outlined">verified_user</span>
                      <input type="text" name="captcha" id="captcha" class="form-control custom-input" placeholder="Enter CAPTCHA text">
                    </div>
                  </div>
                  <div id="captcha-error-container" class="git-error-container"></div>
                </div>

                <div class="action mt-2">
                  <button type="submit" class="btn contact-submit-btn" id="sendMessageBtn">
                    <span>Send Message</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php $__env->startPush('scripts'); ?>
  <script>
    $(document).ready(function() {
      const defaultSubmitHtml = '<span>Send Message</span><span class="material-symbols-outlined">arrow_forward</span>';

      $("#contactForm").validate({
        rules: {
          first_name: {
            required: true,
            minlength: 2
          },
          last_name: {
            minlength: 2
          },
          email: {
            required: true,
            email: true
          },
          message: {
            required: true,
            minlength: 10
          },
          captcha: {
            required: true,
          }
        },
        messages: {
          first_name: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'First Name'])); ?>",
            minlength: "<?php echo e(__('validation.minlength', ['attribute' => 'First Name', 'min' => 2])); ?>"
          },
          last_name: {
            minlength: "<?php echo e(__('validation.minlength', ['attribute' => 'Last Name', 'min' => 2])); ?>"
          },
          email: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Email'])); ?>",
            email: "<?php echo e(__('validation.email', ['attribute' => 'Email'])); ?>"
          },
          message: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Message'])); ?>",
            minlength: "<?php echo e(__('validation.minlength', ['attribute' => 'Message', 'min' => 10])); ?>"
          },
          captcha: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Captcha'])); ?>"
          }
        },
        errorElement: "span",
        errorPlacement: function(error, element) {
          let errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            error.appendTo(errorContainer);
          } else {
            error.insertAfter(element);
          }
        },
        submitHandler: function(form) {
          $('#sendMessageBtn').prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending...'
          );
          let formData = new FormData(form);
          $.ajax({
            url: `<?php echo e(route('contact-us.store')); ?>`,
            type: "POST",
            headers: {
              'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
              if (response.success) {
                iziNotify("", response.message, "success");
                form.reset();
                refreshCaptcha();
              } else {
                iziNotify("Oops!", response.message, "error");
              }
              $('#sendMessageBtn').prop('disabled', false).html(defaultSubmitHtml);
            },
            error: function(error) {
              const errMsg = error?.responseJSON?.message || 'Unable to send message right now.';
              iziNotify("Oops!", errMsg, "error");
              $('#captcha').val('');
              refreshCaptcha();
              $('#sendMessageBtn').prop('disabled', false).html(defaultSubmitHtml);
            }
          });
        }
      });

      function refreshCaptcha() {
        const captchaImage = document.getElementById('captcha-image');
        if (captchaImage) {
          captchaImage.src = '<?php echo e(captcha_src('flat')); ?>?' + new Date().getTime();
        }
      }
      window.refreshCaptcha = refreshCaptcha;
    });
  </script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
  <link
    href="<?php echo e(asset('public/frontend/assets/dart-scss/contact-page.css')); ?>?ver=<?php echo e(filemtime(public_path('frontend/assets/dart-scss/contact-page.css'))); ?>"
    rel="stylesheet">
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/frontend/pages/cms/contact-us.blade.php ENDPATH**/ ?>