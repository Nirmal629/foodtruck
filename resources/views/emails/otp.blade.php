@extends('backend.layouts.mail-layout')

@section('content')
<tr>
  <td class="mobile-padding" style="padding: 36px 40px 32px;">
    <!-- Security Badge -->
    <table border="0" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
      <tr>
        <td style="background: #fff3e6; border: 1px solid #fbd5b5; border-radius: 20px; padding: 4px 14px;">
          <span style="font-size: 12px; font-weight: 700; color: #ec6100; text-transform: uppercase; letter-spacing: 0.8px;">
            &#128274; Security Verification
          </span>
        </td>
      </tr>
    </table>

@php
  $customerName = (!empty($name) && strcasecmp(trim($name), 'guest') !== 0) ? $name : 'Valued Customer';
  $brandName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
  $isRegistration = ($purpose ?? '') === 'registration';
  $validMinutes = (int) ($expiryMinutes ?? config('app.otp_expiry', 10));
@endphp

    <!-- Title -->
    <h1 style="margin: 0 0 16px; font-size: 24px; font-weight: 800; color: #23140d; line-height: 1.3; letter-spacing: -0.4px;">
      {{ $isRegistration ? 'Verify Your Email Address' : 'Your One-Time Password' }}
    </h1>

    <!-- Greeting & Message -->
    <p style="margin: 0 0 16px; font-size: 15px; line-height: 24px; color: #3b2418;">
      Hello <strong style="color: #23140d;">{{ $customerName }}</strong>,
    </p>
    <p style="margin: 0 0 28px; font-size: 15px; line-height: 24px; color: #5b4031;">
      @if($isRegistration)
        Thank you for registering with <strong>{{ $brandName }}</strong>! Please enter the 6-digit verification code below to confirm your email and activate your account:
      @else
        We received a request to log into your <strong>{{ $brandName }}</strong> account. Please use the verification code below:
      @endif
    </p>

    <!-- OTP Card Box -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 28px; background: #fffaf4; border: 1.5px solid #f2d6bc; border-radius: 12px; text-align: center;">
      <tr>
        <td style="padding: 28px 20px;">
          <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #8c6852; margin-bottom: 10px;">
            Email Verification Code (OTP)
          </div>
          <div style="font-family: ui-monospace, 'SFMono-Regular', Menlo, Monaco, Consolas, monospace; font-size: 38px; font-weight: 800; letter-spacing: 10px; color: #ec6100; line-height: 1.2;">
            {{ $otp }}
          </div>
          <div style="margin-top: 10px; font-size: 13px; color: #6b4e3d; font-weight: 500;">
            ⏳ Valid for the next <strong>{{ $validMinutes }} minutes</strong>
          </div>
        </td>
      </tr>
    </table>

    <!-- Security Advisory Box -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 28px; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px;">
      <tr>
        <td style="padding: 14px 18px;">
          <p style="margin: 0; font-size: 13px; line-height: 20px; color: #92400e;">
            <strong>Security Notice:</strong> Never share this code with anyone. Our support team will never ask for your verification code or password.
          </p>
        </td>
      </tr>
    </table>

    <!-- Fallback / Assistance -->
    <p style="margin: 0; font-size: 13px; line-height: 20px; color: #7c5c4b;">
      If you did not initiate this attempt, please ignore this email or notify us immediately at 
      <a href="mailto:{{ config('app.support_email') }}" style="color: #ec6100; font-weight: 600; text-decoration: underline;">{{ config('app.support_email') }}</a>.
    </p>
  </td>
</tr>
@endsection
