<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="format-detection" content="telephone=no, date=no, address=no, email=no" />
  <meta name="color-scheme" content="light" />
  <title>{{ function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela') }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet" />
  <!--[if mso]>
  <style type="text/css">
    body, table, td, p, a, span { font-family: 'Poppins', Arial, Helvetica, sans-serif !important; }
  </style>
  <![endif]-->
  <style type="text/css">
    /* Email Resets */
    body, table, td, p, a, li, blockquote {
      -webkit-text-size-adjust: 100%;
      -ms-text-size-adjust: 100%;
    }
    table, td {
      mso-table-lspace: 0pt;
      mso-table-rspace: 0pt;
    }
    img {
      -ms-interpolation-mode: bicubic;
      border: 0;
      height: auto;
      line-height: 100%;
      outline: none;
      text-decoration: none;
    }
    body {
      margin: 0 !important;
      padding: 0 !important;
      width: 100% !important;
      background-color: #fff7ed;
      color: #3b2418;
      font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      line-height: 1.6;
    }
    @media only screen and (max-width: 640px) {
      .email-container {
        width: 100% !important;
        max-width: 100% !important;
        border-radius: 0 !important;
      }
      .mobile-padding {
        padding-left: 20px !important;
        padding-right: 20px !important;
      }
      .mobile-stack {
        display: block !important;
        width: 100% !important;
        text-align: center !important;
      }
      .mobile-hide {
        display: none !important;
      }
    }
  </style>
</head>
<body style="margin: 0; padding: 0; background-color: #fff7ed; -webkit-font-smoothing: antialiased;">
  @php
    $siteLogoUrl = function_exists('siteLogo') ? siteLogo() : null;
    $appName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
    $supportEmail = config('app.support_email', 'support@tingtongthela.com');
    $appUrl = config('app.url', '#');
  @endphp

  <!-- Full Background Wrapper -->
  <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fff7ed; table-layout: fixed;">
    <tr>
      <td align="center" style="padding: 32px 16px 40px;">
        <!--[if (gte mso 9)|(IE)]>
        <table align="center" border="0" cellspacing="0" cellpadding="0" width="600">
        <tr>
        <td align="center" valign="top" width="600">
        <![endif]-->

        <!-- Main Email Container -->
        <table class="email-container" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 12px 32px rgba(173, 74, 14, 0.10); border: 1px solid #f2dfd0; margin: 0 auto;">
          <!-- Header with Warm Food-Truck Theme Gradient & Centered Brand Card -->
          <tr>
            <td align="center" bgcolor="#ec6100" style="padding: 28px 20px; text-align: center; background-color: #ec6100; background: linear-gradient(135deg, #f99603 0%, #ec6100 52%, #cc2823 100%); border-top-left-radius: 14px; border-top-right-radius: 14px; border-bottom: 3px solid #b91c1c;">
              <table align="center" border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto; text-align: center;">
                <tr>
                  <td align="center" style="text-align: center;">
                    <a href="{{ $appUrl }}" target="_blank" style="text-decoration: none; display: inline-block;">
                      <table align="center" border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto; background-color: #ffffff; border-radius: 10px; box-shadow: 0 6px 18px rgba(35, 20, 13, 0.18); border: 1px solid rgba(255, 255, 255, 0.7);">
                        <tr>
                          <td style="padding: 9px 20px; vertical-align: middle;">
                            <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                              <tr>
                                @if(!empty($siteLogoUrl) && !str_contains($siteLogoUrl, '.svg'))
                                  <td style="vertical-align: middle; padding-right: 12px;">
                                    <img src="{{ $siteLogoUrl }}" alt="{{ $appName }}" height="44" style="height: 44px; max-height: 44px; max-width: 130px; width: auto; display: block; border: 0; outline: none; text-decoration: none; border-radius: 6px; object-fit: contain;" />
                                  </td>
                                @else
                                  <td style="vertical-align: middle; padding-right: 12px;">
                                    <table border="0" cellpadding="0" cellspacing="0">
                                      <tr>
                                        <td style="background-color: #ec6100; width: 38px; height: 38px; border-radius: 8px; text-align: center; vertical-align: middle; color: #ffffff; font-size: 20px; font-weight: 800; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, Arial, sans-serif;">
                                          {{ strtoupper(substr($appName, 0, 1)) }}
                                        </td>
                                      </tr>
                                    </table>
                                  </td>
                                @endif
                                <td style="vertical-align: middle; text-align: left;">
                                  <span style="font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 19px; font-weight: 800; color: #23140d; letter-spacing: -0.4px; line-height: 1.15; display: block; margin: 0;">
                                    {{ $appName }}
                                  </span>
                                  <span style="font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 10px; font-weight: 700; color: #ec6100; letter-spacing: 1.3px; text-transform: uppercase; display: block; margin-top: 2px;">
                                    Fresh Street Food &bull; Crafted Daily
                                  </span>
                                </td>
                              </tr>
                            </table>
                          </td>
                        </tr>
                      </table>
                    </a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Dynamic Body Content -->
          @yield('content')

          <!-- Value / Trust Badges Strip -->
          <tr>
            <td style="padding: 18px 24px; background: #fffaf4; border-top: 1px solid #f7e6d6; border-bottom: 1px solid #f7e6d6;">
              <table border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td align="center" style="font-size: 12px; font-weight: 600; color: #7c4a2d; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                    <span style="display: inline-block; margin: 4px 10px;">&#128293; Freshly Prepared</span>
                    <span style="display: inline-block; margin: 4px 10px;">&#128666; Fast Delivery</span>
                    <span style="display: inline-block; margin: 4px 10px;">&#128274; 100% Secure</span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="padding: 28px 40px 34px; background: #ffffff;">
              <table border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td style="padding-bottom: 20px;">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr>
                        <td class="mobile-stack" style="vertical-align: top; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                          <p style="margin: 0 0 3px; font-size: 13px; font-weight: 500; color: #7c5c4b;">Warm regards,</p>
                          <p style="margin: 0; font-size: 16px; font-weight: 700; color: #23140d;">The {{ $appName }} Team</p>
                        </td>
                        <td class="mobile-stack" style="vertical-align: top; text-align: right; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; padding-top: 6px;">
                          <a href="mailto:{{ $supportEmail }}" style="display: inline-block; font-size: 12.5px; font-weight: 600; color: #cc2823; text-decoration: none; padding: 7px 16px; background: #fff3e6; border: 1px solid #fbd5b5; border-radius: 999px;">
                            Contact Support
                          </a>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td style="border-top: 1px dashed #f0d8c4; padding-top: 18px; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                    <p style="margin: 0 0 6px; font-size: 12px; line-height: 18px; color: #8c6852; text-align: center;">
                      You received this email because of activity associated with your account on 
                      <a href="{{ $appUrl }}" target="_blank" style="color: #ec6100; font-weight: 600; text-decoration: underline;">{{ $appName }}</a>.
                    </p>
                    <p style="margin: 0; font-size: 12px; color: #a17f6b; text-align: center;">
                      &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>

        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
  </table>
</body>
</html>
