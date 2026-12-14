@extends('frontend.layouts.app')

@section('title', @$title ?? 'Verify Your Email')

@push('styles')
  @include('frontend.pages.user.auth.includes.auth-styles')
  <style>
    .verify-email-section {
      min-height: 70vh;
      padding: 48px 16px 72px;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #fff8f0;
      background-image:
        radial-gradient(circle at 12% 16%, rgba(249, 150, 3, 0.14) 0%, transparent 42%),
        radial-gradient(circle at 88% 84%, rgba(204, 40, 35, 0.1) 0%, transparent 44%),
        linear-gradient(180deg, #fffaf4 0%, #fff3e4 55%, #fff8f0 100%);
    }

    .verify-email-card {
      width: 100%;
      max-width: 490px;
      margin: 0 auto;
      background: #ffffff;
      border: 1px solid rgba(236, 97, 0, 0.18);
      border-radius: 22px;
      padding: 38px 34px 32px;
      position: relative;
      overflow: hidden;
      box-shadow:
        0 24px 54px -22px rgba(45, 22, 9, 0.2),
        0 4px 14px rgba(236, 97, 0, 0.06);
      text-align: center;
    }

    .verify-email-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 52%, var(--accent, #cc2823) 100%);
    }

    .verify-email-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 14px;
      border-radius: 999px;
      background: rgba(236, 97, 0, 0.1);
      border: 1px solid rgba(236, 97, 0, 0.24);
      color: var(--primary, #ec6100);
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 16px;
    }

    .verify-email-icon-box {
      width: 64px;
      height: 64px;
      margin: 0 auto 16px;
      border-radius: 18px;
      background: linear-gradient(135deg, #fff5e6 0%, #ffe6c4 100%);
      border: 1.5px solid rgba(236, 97, 0, 0.22);
      color: var(--primary, #ec6100);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 10px 22px -10px rgba(236, 97, 0, 0.34);
    }

    .verify-email-icon-box .material-symbols-outlined {
      font-size: 32px;
      line-height: 1;
    }

    .verify-email-title {
      font-size: clamp(23px, 2.8vw, 28px);
      font-weight: 800;
      color: #23140d;
      letter-spacing: -0.025em;
      margin: 0 0 8px;
    }

    .verify-email-subtitle {
      font-size: 14px;
      line-height: 1.6;
      color: #6b4e3d;
      margin: 0 0 22px;
    }

    .verify-email-target-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 999px;
      background: #fffaf4;
      border: 1px solid rgba(236, 97, 0, 0.22);
      color: #23140d;
      font-size: 13.5px;
      font-weight: 700;
      margin-top: 6px;
      word-break: break-all;
    }

    .verify-otp-grid {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin: 6px 0 14px;
    }

    .verify-otp-input {
      width: 50px;
      height: 54px;
      border-radius: 12px;
      border: 1.5px solid #e7d4c1;
      background: #fffaf4;
      color: #23140d;
      font-size: 22px;
      font-weight: 800;
      text-align: center;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .verify-otp-input:focus {
      background: #ffffff;
      border-color: var(--primary, #ec6100);
      box-shadow: 0 0 0 4px rgba(236, 97, 0, 0.14);
    }

    .verify-otp-input.is-invalid {
      border-color: #dc3545;
      box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.12);
    }

    .verify-submit-btn {
      width: 100%;
      padding: 13px 24px !important;
      border-radius: 999px !important;
      border: none !important;
      background-color: #ec6100 !important;
      background-image: linear-gradient(135deg, var(--primary-glow, #f99603) 0%, var(--primary, #ec6100) 48%, var(--accent, #cc2823) 100%) !important;
      color: #ffffff !important;
      font-size: 15px !important;
      font-weight: 700 !important;
      box-shadow: 0 10px 24px -8px rgba(236, 97, 0, 0.45) !important;
      transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease !important;
    }

    .verify-submit-btn:hover:not(:disabled) {
      transform: translateY(-1px);
      filter: brightness(1.06);
      color: #ffffff !important;
    }

    .verify-submit-btn:disabled {
      opacity: 0.72;
      cursor: wait;
    }

    .verify-footer-links {
      margin-top: 20px;
      padding-top: 16px;
      border-top: 1px dashed rgba(236, 97, 0, 0.2);
      display: flex;
      flex-direction: column;
      gap: 8px;
      font-size: 13.5px;
      color: #6b4e3d;
    }

    @media (max-width: 575.98px) {
      .verify-email-card {
        padding: 28px 18px 24px;
        border-radius: 18px;
      }

      .verify-otp-grid {
        gap: 6px;
      }

      .verify-otp-input {
        width: 42px;
        height: 48px;
        font-size: 18px;
      }
    }
  </style>
@endpush

@section('content')
  <section class="verify-email-section">
    <div class="verify-email-card">
      <div class="verify-email-badge">
        <span class="material-symbols-outlined" style="font-size: 15px;">verified_user</span>
        <span>Email Verification</span>
      </div>

      <div class="verify-email-icon-box" aria-hidden="true">
        <span class="material-symbols-outlined">mark_email_unread</span>
      </div>

      <h1 class="verify-email-title">Verify Your Email</h1>
      <p class="verify-email-subtitle">
        Enter the 6-digit verification code we sent to:<br>
        <span class="verify-email-target-pill">
          <span class="material-symbols-outlined" style="font-size: 16px; color: #ec6100;">mail</span>
          <span id="otpSentTo">{{ $pendingEmail }}</span>
        </span>
      </p>

      <form id="verifyEmailOtpForm" method="POST" action="{{ route('verifyotp') }}" autocomplete="off">
        @csrf
        <div class="verify-otp-grid">
          @for ($i = 1; $i <= 6; $i++)
            <input
              type="text"
              id="otp{{ $i }}"
              inputmode="numeric"
              maxlength="1"
              pattern="[0-9]*"
              class="verify-otp-input only-integers"
              aria-label="OTP digit {{ $i }}"
              {{ $i === 1 ? 'autofocus' : '' }}
            />
          @endfor
        </div>

        <div id="otp-error" class="text-danger small fw-semibold mb-3" style="min-height: 20px;" role="alert"></div>

        <button type="submit" id="verifyOtpBtn" class="btn verify-submit-btn">
          Verify &amp; Activate Account
        </button>
      </form>

      <div class="verify-footer-links">
        <div>
          Didn't receive the code?
          <a href="javascript:void(0);" id="resendOtpBtn" class="fw-bold text-decoration-underline" style="color: #ec6100;">Resend Code</a>
          <span id="resendCountdown" class="text-muted small ms-1" style="display: none;"></span>
        </div>
        <div>
          Entered the wrong email?
          <a href="{{ route('register') }}" class="fw-semibold text-decoration-underline" style="color: #23140d;">Register again</a>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    $(document).ready(function() {
      const $otpInputs = $('.verify-otp-input');
      const $form = $('#verifyEmailOtpForm');
      const $errorBox = $('#otp-error');
      const $submitBtn = $('#verifyOtpBtn');
      let resendInterval = null;

      function startResendTimer(seconds) {
        clearInterval(resendInterval);
        let remaining = seconds;
        const $resendBtn = $('#resendOtpBtn');
        const $countdown = $('#resendCountdown');
        $resendBtn.css({ 'pointer-events': 'none', opacity: '0.45' });
        $countdown.text(`(${remaining}s)`).show();

        resendInterval = setInterval(function() {
          remaining--;
          if (remaining <= 0) {
            clearInterval(resendInterval);
            $countdown.hide().text('');
            $resendBtn.css({ 'pointer-events': 'auto', opacity: '1' });
          } else {
            $countdown.text(`(${remaining}s)`);
          }
        }, 1000);
      }

      startResendTimer(60);

      $otpInputs.on('input', function() {
        const cleaned = this.value.replace(/\D/g, '');
        this.value = cleaned.slice(0, 1);
        $errorBox.text('');
        $otpInputs.removeClass('is-invalid');
        if (this.value && $(this).next('.verify-otp-input').length) {
          $(this).next('.verify-otp-input').focus();
        }
      });

      $otpInputs.on('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && $(this).prev('.verify-otp-input').length) {
          $(this).prev('.verify-otp-input').focus();
        }
      });

      $otpInputs.on('paste', function(e) {
        const pasted = (e.originalEvent.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
        if (!pasted) return;
        e.preventDefault();
        $otpInputs.each(function(idx) {
          $(this).val(pasted[idx] || '').removeClass('is-invalid');
        });
        const focusIdx = Math.min(pasted.length, 6) - 1;
        if (focusIdx >= 0) $otpInputs.eq(focusIdx).focus();
      });

      $form.on('submit', function(e) {
        e.preventDefault();
        let otpCode = '';
        $otpInputs.each(function() {
          otpCode += $(this).val().trim();
        });

        if (!/^\d{6}$/.test(otpCode)) {
          $errorBox.text('Please enter the complete 6-digit verification code.');
          $otpInputs.addClass('is-invalid');
          return;
        }

        $.ajax({
          url: "{{ route('verifyotp') }}",
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            otp: otpCode
          },
          beforeSend: function() {
            $submitBtn.prop('disabled', true).text('Verifying...');
            $errorBox.text('');
            $otpInputs.removeClass('is-invalid');
          },
          success: function(res) {
            if (res && res.success) {
              iziNotify("Verified!", res.message || 'Email verified successfully!', "success");
              setTimeout(() => {
                window.location.href = res.redirect || "{{ route('category.list') }}";
              }, 800);
            } else {
              $submitBtn.prop('disabled', false).text('Verify & Activate Account');
              $errorBox.text((res && res.message) ? res.message : 'Invalid verification code.');
              $otpInputs.addClass('is-invalid');
            }
          },
          error: function(xhr) {
            const msg = xhr.responseJSON?.message || 'Verification failed. Please check the code and try again.';
            $submitBtn.prop('disabled', false).text('Verify & Activate Account');
            $errorBox.text(msg);
            $otpInputs.addClass('is-invalid');
            iziNotify("Oops!", msg, "error");
          }
        });
      });

      $('#resendOtpBtn').on('click', function() {
        const email = $('#otpSentTo').text().trim();
        $.ajax({
          url: "{{ route('resendotp') }}",
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            email: email
          },
          success: function(res) {
            if (res && res.success) {
              startResendTimer(60);
              iziNotify("Code Resent!", res.message || 'A new OTP has been sent to your email.', "success");
            } else {
              iziNotify("Oops!", res?.message || 'Unable to resend OTP.', "error");
            }
          },
          error: function(xhr) {
            iziNotify("Oops!", xhr.responseJSON?.message || 'Too many requests. Please wait a moment.', "error");
          }
        });
      });
    });
  </script>
@endpush
