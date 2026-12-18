@php
  $appName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
  $supportEmail = config('app.support_email', 'support@tingtongthela.com');
  $appUrl = config('app.url', '#');
@endphp

<!-- Footer Row -->
<tr>
  <td style="padding: 26px 40px 34px; background: #ffffff; border-top: 1px solid #f7e6d6;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
      <tr>
        <td style="padding-bottom: 20px;">
          <table border="0" cellpadding="0" cellspacing="0" width="100%">
            <tr>
              <td style="vertical-align: top; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                <p style="margin: 0 0 3px; font-size: 13px; font-weight: 500; color: #7c5c4b;">Warm regards,</p>
                <p style="margin: 0; font-size: 16px; font-weight: 700; color: #23140d;">The {{ $appName }} Team</p>
              </td>
              <td style="vertical-align: top; text-align: right; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                <a href="mailto:{{ $supportEmail }}" style="display: inline-block; font-size: 12.5px; font-weight: 600; color: #cc2823; text-decoration: none; padding: 7px 16px; background: #fff3e6; border: 1px solid #fbd5b5; border-radius: 999px;">
                  Need Help? Contact Support
                </a>
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td style="border-top: 1px dashed #f0d8c4; padding-top: 18px; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
          <p style="margin: 0 0 6px; font-size: 12px; line-height: 18px; color: #8c6852; text-align: center;">
            This is an automated notification regarding your account on <a href="{{ $appUrl }}" target="_blank" style="color: #ec6100; font-weight: 600; text-decoration: underline;">{{ $appName }}</a>.
            Please do not reply directly to this email.
          </p>
          <p style="margin: 0; font-size: 12px; color: #a17f6b; text-align: center;">
            &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.
          </p>
        </td>
      </tr>
    </table>
  </td>
</tr>
