@extends('emails.frontend.includes.layout')

@section('content')
@php
  $brandName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
  $customerName = (!empty($user->name) && strcasecmp(trim($user->name), 'guest') !== 0)
    ? $user->name
    : ((!empty($user->first_name) && strcasecmp(trim($user->first_name), 'guest') !== 0)
      ? trim($user->first_name . ' ' . ($user->last_name ?? ''))
      : 'Valued Customer');
@endphp
<tr>
  <td class="mobile-padding" style="padding: 36px 40px 32px;">
    <!-- Welcome Badge -->
    <table border="0" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
      <tr>
        <td style="background: #fff3e6; border: 1px solid #fbd5b5; border-radius: 20px; padding: 4px 14px;">
          <span style="font-size: 12px; font-weight: 700; color: #ec6100; text-transform: uppercase; letter-spacing: 0.8px;">
            &#127881; Welcome Aboard
          </span>
        </td>
      </tr>
    </table>

    <!-- Title -->
    <h1 style="margin: 0 0 16px; font-size: 24px; font-weight: 800; color: #23140d; line-height: 1.3; letter-spacing: -0.4px;">
      Welcome to {{ $brandName }}!
    </h1>

    <!-- Greeting & Message -->
    <p style="margin: 0 0 16px; font-size: 15px; line-height: 24px; color: #3b2418;">
      Hello <strong style="color: #23140d;">{{ $customerName }}</strong>,
    </p>
    <p style="margin: 0 0 20px; font-size: 15px; line-height: 24px; color: #5b4031;">
      Thank you for joining {{ $brandName }}! Your account is now verified and active — get ready to enjoy hot, freshly prepared street-food favorites delivered straight to you.
    </p>

    <!-- Account Details Box -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px; background: #fffaf4; border: 1px solid #f2dfd0; border-radius: 10px;">
      <tr>
        <td style="padding: 16px 20px;">
          <span style="display: block; font-size: 12px; font-weight: 700; color: #8c6852; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 8px;">
            Your Registered Account Details
          </span>
          <p style="margin: 0 0 4px; font-size: 14px; color: #3b2418;">
            <strong>Email:</strong> {{ $user->email }}
          </p>
          @if(!empty($user->phone))
          <p style="margin: 0; font-size: 14px; color: #3b2418;">
            <strong>Phone:</strong> {{ $user->phone }}
          </p>
          @endif
        </td>
      </tr>
    </table>

    <!-- Value Highlights Box -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 28px; background: #fffaf4; border: 1px solid #f2dfd0; border-radius: 10px;">
      <tr>
        <td style="padding: 20px;">
          <span style="display: block; font-size: 13px; font-weight: 700; color: #23140d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">
            What you can enjoy with your account:
          </span>
          <table border="0" cellpadding="4" cellspacing="0" width="100%">
            <tr>
              <td style="font-size: 14px; color: #3b2418; vertical-align: top; width: 28px;">&#127828;</td>
              <td style="font-size: 14px; color: #3b2418;"><strong>Fresh Menu:</strong> Explore our signature dishes, half/full plates, and daily specials.</td>
            </tr>
            <tr>
              <td style="font-size: 14px; color: #3b2418; vertical-align: top;">&#128666;</td>
              <td style="font-size: 14px; color: #3b2418;"><strong>Live Order Countdown:</strong> Track your order preparation and estimated delivery time live.</td>
            </tr>
            <tr>
              <td style="font-size: 14px; color: #3b2418; vertical-align: top;">&#127873;</td>
              <td style="font-size: 14px; color: #3b2418;"><strong>Exclusive Rewards:</strong> Earn rewards and redeem special promotional discounts.</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <!-- Action Button -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 28px; text-align: center;">
      <tr>
        <td align="center">
          <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
            <tr>
              <td align="center" bgcolor="#ec6100" style="background-color: #ec6100; background: linear-gradient(135deg, #f99603 0%, #ec6100 55%, #cc2823 100%); border-radius: 999px; box-shadow: 0 6px 16px rgba(236, 97, 0, 0.28);">
                <a href="{{ route('signuplogin') }}" target="_blank" style="display: inline-block; padding: 13px 34px; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 14.5px; font-weight: 700; color: #ffffff; text-decoration: none; border-radius: 999px;">
                  Sign In &amp; Order Fresh &rarr;
                </a>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <!-- Support Help -->
    <p style="margin: 0; font-size: 13px; line-height: 20px; color: #7c5c4b;">
      Have questions or need help getting started? Reach out to our {{ $brandName }} support team at 
      <a href="mailto:{{ config('app.support_email', 'support@tingtongthela.com') }}" style="color: #ec6100; font-weight: 600; text-decoration: underline;">{{ config('app.support_email', 'support@tingtongthela.com') }}</a>.
    </p>
  </td>
</tr>
@endsection
