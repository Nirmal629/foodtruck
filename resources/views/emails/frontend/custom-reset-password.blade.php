@extends('emails.frontend.includes.layout')

@section('content')
@php
  $resetUrl = url('/reset-password/' . $token) . '?email=' . urlencode($user->email);
@endphp

<tr>
  <td class="mobile-padding" style="padding: 36px 40px 32px;">
    <!-- Security Badge -->
    <table border="0" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
      <tr>
        <td style="background: #fff3e6; border: 1px solid #fbd5b5; border-radius: 20px; padding: 4px 14px;">
          <span style="font-size: 12px; font-weight: 700; color: #ec6100; text-transform: uppercase; letter-spacing: 0.8px;">
            &#128273; Password Assistance
          </span>
        </td>
      </tr>
    </table>

    <!-- Title -->
    <h1 style="margin: 0 0 16px; font-size: 24px; font-weight: 800; color: #23140d; line-height: 1.3; letter-spacing: -0.4px;">
      Reset Your Password
    </h1>

@php
  $brandName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
  $customerName = (!empty($user->name) && strcasecmp(trim($user->name), 'guest') !== 0)
    ? $user->name
    : ((!empty($user->first_name) && strcasecmp(trim($user->first_name), 'guest') !== 0)
      ? trim($user->first_name . ' ' . ($user->last_name ?? ''))
      : 'Valued Customer');
@endphp

    <!-- Greeting & Message -->
    <p style="margin: 0 0 16px; font-size: 15px; line-height: 24px; color: #3b2418;">
      Hello <strong style="color: #23140d;">{{ $customerName }}</strong>,
    </p>
    <p style="margin: 0 0 28px; font-size: 15px; line-height: 24px; color: #5b4031;">
      We received a request to reset the password for your account on <strong>{{ $brandName }}</strong>. Click the button below to choose your new password:
    </p>

    <!-- Action Button -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 28px; text-align: center;">
      <tr>
        <td align="center">
          <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
            <tr>
              <td align="center" bgcolor="#ec6100" style="background-color: #ec6100; background: linear-gradient(135deg, #f99603 0%, #ec6100 55%, #cc2823 100%); border-radius: 999px; box-shadow: 0 6px 16px rgba(236, 97, 0, 0.28);">
                <a href="{{ $resetUrl }}" target="_blank" style="display: inline-block; padding: 13px 34px; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 14.5px; font-weight: 700; color: #ffffff; text-decoration: none; border-radius: 999px;">
                  Reset Password &rarr;
                </a>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <!-- Expiry Box -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px;">
      <tr>
        <td style="padding: 14px 18px;">
          <p style="margin: 0; font-size: 13px; line-height: 20px; color: #92400e;">
            ⏳ <strong>Notice:</strong> This password reset link is strictly confidential and will expire in <strong>60 minutes</strong>.
          </p>
        </td>
      </tr>
    </table>

    <!-- Direct URL fallback -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px;">
      <tr>
        <td style="border-top: 1px solid #f1f5f9; padding-top: 18px;">
          <p style="margin: 0 0 6px; font-size: 12px; color: #94a3b8;">
            Button not working? Copy and paste the link below directly into your web browser:
          </p>
          <p style="margin: 0; font-size: 12px; word-break: break-all; color: #ec6100; font-family: monospace;">
            <a href="{{ $resetUrl }}" style="color: #ec6100; text-decoration: underline;">{{ $resetUrl }}</a>
          </p>
        </td>
      </tr>
    </table>

    <!-- Security Info -->
    <p style="margin: 0; font-size: 13px; line-height: 20px; color: #64748b;">
      If you did not request this password reset, no action is required and your account remains secure. If you have concerns, please contact us at 
      <a href="mailto:{{ config('app.support_email') }}" style="color: #2563eb; text-decoration: underline;">{{ config('app.support_email') }}</a>.
    </p>
  </td>
</tr>
@endsection
