@extends('emails.frontend.includes.layout')

@section('content')
@php
  $shipping = is_array($order->shipping_address) ? $order->shipping_address : json_decode($order->shipping_address, true);
  $resolvedCustomerName = (!empty($customerName) && strcasecmp(trim($customerName), 'guest') !== 0)
    ? $customerName
    : ((!empty($user->name) && strcasecmp(trim($user->name), 'guest') !== 0)
      ? $user->name
      : ((!empty($user->first_name) && strcasecmp(trim($user->first_name), 'guest') !== 0)
        ? trim($user->first_name . ' ' . ($user->last_name ?? ''))
        : ((!empty($shipping['name']) && strcasecmp(trim($shipping['name']), 'guest') !== 0)
          ? $shipping['name']
          : 'Valued Customer')));
@endphp
<tr>
  <td class="mobile-padding" style="padding: 36px 40px 32px;">
    <!-- Confirmation Badge -->
    <table border="0" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
      <tr>
        <td style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 20px; padding: 4px 14px;">
          <span style="font-size: 12px; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 0.8px;">
            ✓ Order Confirmed
          </span>
        </td>
      </tr>
    </table>

    <!-- Title -->
    <h1 style="margin: 0 0 16px; font-size: 24px; font-weight: 800; color: #23140d; line-height: 1.3; letter-spacing: -0.4px;">
      Thank You for Your Order!
    </h1>

    <!-- Greeting & Message -->
    <p style="margin: 0 0 16px; font-size: 15px; line-height: 24px; color: #3b2418;">
      Hello <strong style="color: #23140d;">{{ $resolvedCustomerName }}</strong>,
    </p>
    <p style="margin: 0 0 28px; font-size: 15px; line-height: 24px; color: #5b4031;">
      Great news! We have received your order and our kitchen team is preparing it fresh with care. You can find your order overview and tracking link below:
    </p>

    <!-- Order Summary Card -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px; background: #fffaf4; border: 1px solid #f2dfd0; border-radius: 10px; overflow: hidden;">
      <tr>
        <td style="padding: 16px 20px; background: #fff3e6; border-bottom: 1px solid #f2dfd0;">
          <table border="0" cellpadding="0" cellspacing="0" width="100%">
            <tr>
              <td>
                <span style="font-size: 12px; font-weight: 700; color: #8c6852; text-transform: uppercase; letter-spacing: 0.5px;">Order Number</span>
                <span style="display: block; font-size: 16px; font-weight: 800; color: #23140d;">#{{ $order->order_number }}</span>
              </td>
              <td align="right">
                <span style="font-size: 12px; font-weight: 700; color: #8c6852; text-transform: uppercase; letter-spacing: 0.5px;">Order Total</span>
                <span style="display: block; font-size: 18px; font-weight: 800; color: #ec6100;">
                  {{ function_exists('displayPrice') ? displayPrice($order->net_total) : ('₹' . number_format($order->net_total, 2)) }}
                </span>
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td style="padding: 14px 20px; border-bottom: 1px solid #f1f5f9;">
          <table border="0" cellpadding="2" cellspacing="0" width="100%">
            <tr>
              <td style="font-size: 13px; color: #64748b; width: 40%;">Order Date:</td>
              <td style="font-size: 13px; font-weight: 600; color: #0f172a;">
                {{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : date('d M Y, h:i A') }}
              </td>
            </tr>
            @php
              $isCod = ($order->payment_method == 0 || strcasecmp((string)$order->payment_method, 'cod') === 0);
              $isPaid = (!$isCod && (int)$order->payment_status === 1);
            @endphp
            <tr>
              <td style="font-size: 13px; color: #64748b;">Payment Method:</td>
              <td style="font-size: 13px; font-weight: 600; color: #0f172a;">
                {{ $isCod ? 'Cash on Delivery' : 'Online Payment' }}
              </td>
            </tr>
            <tr>
              <td style="font-size: 13px; color: #64748b;">Payment Status:</td>
              <td style="font-size: 13px; font-weight: 600; color: {{ $isPaid ? '#059669' : '#d97706' }};">
                {{ $isPaid ? 'Paid' : 'Payment Pending' }}
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <!-- Order Items -->
      @if(!empty($order->orderProducts) && count($order->orderProducts))
      <tr>
        <td style="padding: 16px 20px;">
          <span style="display: block; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
            Purchased Items
          </span>
          <table border="0" cellpadding="6" cellspacing="0" width="100%">
            @foreach($order->orderProducts as $item)
            @php
              $itemName = $item->variant->name ?? ($item->variant->product->name ?? ($item->sku ?? 'Product Item'));
              $unitPrice = $item->sell_price ?? ($item->regular_price ?? 0);
              $lineTotal = $unitPrice * ($item->quantity ?? 1);
            @endphp
            <tr>
              <td style="font-size: 14px; font-weight: 600; color: #1e293b; padding: 6px 0; border-bottom: 1px solid #f1f5f9;">
                {{ $itemName }}
                <span style="font-size: 12px; font-weight: 400; color: #64748b;">&times; {{ $item->quantity ?? 1 }}</span>
              </td>
              <td align="right" style="font-size: 14px; font-weight: 600; color: #1e293b; padding: 6px 0; border-bottom: 1px solid #f1f5f9;">
                {{ function_exists('displayPrice') ? displayPrice($lineTotal) : ('₹' . number_format($lineTotal, 2)) }}
              </td>
            </tr>
            @endforeach
          </table>
        </td>
      </tr>
      @endif

      <!-- Shipping Address Preview -->
      @if(!empty($shipping['address']))
      <tr>
        <td style="padding: 14px 20px; background: #ffffff; border-top: 1px solid #e2e8f0;">
          <span style="display: block; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
            Shipping Address
          </span>
          <p style="margin: 0; font-size: 13px; line-height: 18px; color: #475569;">
            {{ $shipping['name'] ?? $customerName }}<br/>
            {{ $shipping['address'] }}
            @if(!empty($shipping['phone']))<br/>Phone: {{ $shipping['phone'] }}@endif
          </p>
        </td>
      </tr>
      @endif
    </table>

    <!-- Action Button -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 28px; text-align: center;">
      <tr>
        <td align="center">
          <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
            <tr>
              <td align="center" bgcolor="#ec6100" style="background-color: #ec6100; background: linear-gradient(135deg, #f99603 0%, #ec6100 55%, #cc2823 100%); border-radius: 999px; box-shadow: 0 6px 16px rgba(236, 97, 0, 0.28);">
                <a href="{{ route('order.details', ['order_number' => $order->order_number]) }}" target="_blank" style="display: inline-block; padding: 13px 34px; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 14.5px; font-weight: 700; color: #ffffff; text-decoration: none; border-radius: 999px;">
                  View &amp; Track Order Details &rarr;
                </a>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <!-- Order Timeline / Next Steps -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 0 0 24px; background: #fffaf4; border: 1px solid #f2dfd0; border-radius: 10px; padding: 16px;">
      <tr>
        <td>
          <span style="display: block; font-size: 13px; font-weight: 700; color: #23140d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
            What happens next?
          </span>
          <p style="margin: 0 0 6px; font-size: 13px; color: #5b4031;">
            <strong>1. Fresh Preparation:</strong> Our kitchen team is preparing your dishes fresh to order.
          </p>
          <p style="margin: 0 0 6px; font-size: 13px; color: #5b4031;">
            <strong>2. Live Delivery ETA:</strong> Once dispatched, track your live delivery countdown right from your order profile.
          </p>
          <p style="margin: 0; font-size: 13px; color: #5b4031;">
            <strong>3. Enjoy Your Meal:</strong> Receive your hot order at your doorstep and reach out anytime if you need help.
          </p>
        </td>
      </tr>
    </table>

    <!-- Support Help -->
    <p style="margin: 0; font-size: 13px; line-height: 20px; color: #7c5c4b;">
      Need to modify your order or have questions? Contact our support team at 
      <a href="mailto:{{ config('app.support_email', 'support@tingtongthela.com') }}" style="color: #ec6100; font-weight: 600; text-decoration: underline;">{{ config('app.support_email', 'support@tingtongthela.com') }}</a>.
    </p>
  </td>
</tr>
@endsection
