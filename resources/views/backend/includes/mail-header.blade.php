@php
  $siteLogoUrl = function_exists('siteLogo') ? siteLogo() : null;
  $appName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
  $appUrl = config('app.url', '#');
@endphp

<!-- Header Row with Warm Food-Truck Theme Gradient & Centered Brand Card -->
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
