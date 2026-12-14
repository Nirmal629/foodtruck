<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop Receipt #{{ $order->order_number }} | {{ function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela') }}</title>
  @php
    $brandName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
    $faviconUrl = (function_exists('siteLogo') && siteLogo()) ? siteLogo() : asset('public/favicon.ico');
    $siteSettingsMap = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
    $supportPhone = $siteSettingsMap['site_primary_phone'] ?? '';

    $shippingAddress = is_array($order->shipping_address ?? null)
      ? (object) $order->shipping_address
      : (is_string($order->shipping_address ?? null) ? json_decode($order->shipping_address) : null);

    $billingAddress = is_array($order->billing_address ?? null)
      ? (object) $order->billing_address
      : (is_string($order->billing_address ?? null) ? json_decode($order->billing_address) : null);

    $otherCharges = is_array($order->other_charges ?? null)
      ? $order->other_charges
      : (is_string($order->other_charges ?? null) ? json_decode($order->other_charges, true) : []);

    $otherChargesTotal = 0;
    if (is_array($otherCharges)) {
      foreach ($otherCharges as $val) {
        if ((float) $val > 0) {
          $otherChargesTotal += (float) $val;
        }
      }
    }

    $customerName = $shippingAddress->name ?? ($billingAddress->name ?? ($order->user?->name ?? 'Walk-in Customer'));
    $customerPhone = $shippingAddress->phone ?? ($billingAddress->phone ?? ($order->user?->phone ?? ''));
    $deliveryAddress = $shippingAddress->address ?? ($billingAddress->address ?? '');

    $isCod = ($order->payment_method === 0 || $order->payment_method === '0' || strcasecmp((string) $order->payment_method, 'cod') === 0);
    $isPaid = (!$isCod && (int) ($order->payment_status ?? 0) === 1);
    $paymentModeLabel = $isCod ? 'COD' : ($order->payment_method_display ?? 'Online');
    $paymentBadgeText = $isPaid ? 'PAID' : ($isCod ? 'COLLECT CASH' : 'UNPAID');

    $totalQty = 0;
    if (!empty($order->orderProducts)) {
      foreach ($order->orderProducts as $op) {
        $totalQty += (int) ($op->quantity ?? 1);
      }
    }

    $formatMoney = static function ($amount) {
      return function_exists('displayPrice')
        ? displayPrice($amount)
        : ('₹' . number_format((float) $amount, 2));
    };
  @endphp
  <link rel="icon" href="{{ $faviconUrl }}">
  <style>
    @page {
      size: 80mm auto;
      margin: 4mm;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 20px 12px 36px;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
      font-size: 12px;
      line-height: 1.4;
      color: #23140d;
      background: #fff8f0;
    }

    .print-toolbar {
      max-width: 340px;
      margin: 0 auto 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }

    .toolbar-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 8px 14px;
      border-radius: 999px;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      border: 1px solid transparent;
      text-decoration: none;
      transition: filter 0.15s ease, transform 0.15s ease;
    }

    .toolbar-btn-print {
      flex: 1;
      background: linear-gradient(135deg, #f99603 0%, #ec6100 50%, #cc2823 100%);
      color: #ffffff;
      box-shadow: 0 6px 16px -6px rgba(236, 97, 0, 0.45);
    }

    .toolbar-btn-print:hover {
      filter: brightness(1.06);
    }

    .toolbar-btn-close {
      background: #ffffff;
      border-color: #ebd5c0;
      color: #5b4031;
    }

    .receipt-sheet {
      width: 100%;
      max-width: 340px;
      margin: 0 auto;
      background: #ffffff;
      border: 1px solid #eed6c0;
      border-top: 4px solid #ec6100;
      border-radius: 10px;
      padding: 16px 15px 14px;
      box-shadow: 0 14px 32px -18px rgba(35, 20, 13, 0.25);
    }

    .receipt-header {
      text-align: center;
      padding-bottom: 10px;
      border-bottom: 1.5px dashed #e6cbb2;
    }

    .receipt-logo-box {
      display: inline-block;
      padding: 3px;
      border: 1px solid #f2d6bc;
      border-radius: 8px;
      background: #fffaf4;
      margin-bottom: 6px;
    }

    .receipt-logo-box img {
      display: block;
      height: 40px;
      width: auto;
      max-width: 120px;
      object-fit: contain;
    }

    .receipt-brand {
      margin: 0;
      font-size: 16px;
      font-weight: 800;
      color: #23140d;
      letter-spacing: -0.2px;
    }

    .receipt-phone {
      margin: 2px 0 6px;
      font-size: 11px;
      color: #6b4e3d;
    }

    .shop-copy-badge {
      display: inline-block;
      padding: 2px 10px;
      border-radius: 999px;
      background: #fff1e2;
      border: 1px solid #f5cba3;
      color: #c2410c;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.8px;
      text-transform: uppercase;
    }

    .receipt-meta {
      padding: 9px 0;
      border-bottom: 1.5px dashed #e6cbb2;
    }

    .meta-grid {
      width: 100%;
      border-collapse: collapse;
    }

    .meta-grid td {
      padding: 2px 0;
      font-size: 11.5px;
      vertical-align: middle;
    }

    .meta-grid td.label {
      color: #6b4e3d;
      text-align: left;
    }

    .meta-grid td.val {
      color: #23140d;
      font-weight: 700;
      text-align: right;
    }

    .pay-badge {
      display: inline-block;
      padding: 1px 7px;
      border-radius: 4px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.3px;
    }

    .pay-badge-paid {
      background: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }

    .pay-badge-due {
      background: #fff1db;
      color: #b45309;
      border: 1px solid #fcd34d;
    }

    .customer-block {
      padding: 9px 0;
      border-bottom: 1.5px dashed #e6cbb2;
      font-size: 11.5px;
    }

    .section-kicker {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      color: #ec6100;
      margin-bottom: 3px;
    }

    .customer-name {
      font-weight: 700;
      color: #23140d;
      font-size: 12px;
    }

    .customer-detail {
      color: #5b4031;
      font-size: 11px;
      margin-top: 2px;
      word-break: break-word;
    }

    .items-block {
      padding: 8px 0;
      border-bottom: 1.5px dashed #e6cbb2;
    }

    .items-table {
      width: 100%;
      border-collapse: collapse;
    }

    .items-table th {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      color: #6b4e3d;
      padding: 0 0 6px;
      border-bottom: 1px solid #f0decb;
    }

    .items-table td {
      padding: 6px 0;
      font-size: 11.5px;
      vertical-align: top;
      border-bottom: 1px dotted #f3e4d5;
    }

    .items-table tr:last-child td {
      border-bottom: none;
    }

    .item-name {
      font-weight: 600;
      color: #23140d;
      padding-right: 6px;
    }

    .item-qty {
      text-align: center;
      font-weight: 700;
      color: #23140d;
      white-space: nowrap;
      width: 36px;
    }

    .item-amt {
      text-align: right;
      font-weight: 700;
      color: #23140d;
      white-space: nowrap;
      width: 72px;
    }

    .totals-block {
      padding: 8px 0 0;
    }

    .totals-table {
      width: 100%;
      border-collapse: collapse;
    }

    .totals-table td {
      padding: 2.5px 0;
      font-size: 11.5px;
    }

    .totals-table td.label {
      color: #6b4e3d;
    }

    .totals-table td.val {
      text-align: right;
      font-weight: 600;
      color: #23140d;
    }

    .grand-total-bar {
      margin-top: 8px;
      padding: 8px 10px;
      border-radius: 6px;
      background: #23140d;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 13px;
      font-weight: 800;
    }

    .grand-total-bar .amount {
      color: #ffb84d;
    }

    .receipt-footer {
      margin-top: 10px;
      padding-top: 8px;
      border-top: 1px dashed #e6cbb2;
      text-align: center;
      font-size: 10px;
      color: #8c6852;
    }

    @media print {
      body {
        background: #ffffff !important;
        padding: 0 !important;
      }

      .print-toolbar {
        display: none !important;
      }

      .receipt-sheet {
        max-width: none;
        width: 100%;
        border: none;
        border-top: 3px solid #ec6100;
        border-radius: 0;
        box-shadow: none;
        padding: 4px 0 0;
      }

      .grand-total-bar {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>
  <div class="print-toolbar">
    <button type="button" class="toolbar-btn toolbar-btn-print" onclick="window.print()">
      Print Receipt
    </button>
    <button type="button" class="toolbar-btn toolbar-btn-close" onclick="window.close()">
      Close
    </button>
  </div>

  <div class="receipt-sheet">
    <div class="receipt-header">
      @if(!empty($faviconUrl))
        <div class="receipt-logo-box">
          <img src="{{ $faviconUrl }}" alt="{{ $brandName }}">
        </div>
      @endif
      <h1 class="receipt-brand">{{ $brandName }}</h1>
      @if(!empty($supportPhone))
        <div class="receipt-phone">Ph: {{ $supportPhone }}</div>
      @endif
      <span class="shop-copy-badge">Shop Owner Slip</span>
    </div>

    <div class="receipt-meta">
      <table class="meta-grid">
        <tr>
          <td class="label">Order No:</td>
          <td class="val">#{{ $order->order_number }}</td>
        </tr>
        <tr>
          <td class="label">Date:</td>
          <td class="val">{{ optional($order->created_at)->format('d M Y, h:i A') }}</td>
        </tr>
        <tr>
          <td class="label">Status:</td>
          <td class="val">{{ $order->order_status_text ?? 'Confirmed' }}</td>
        </tr>
        <tr>
          <td class="label">Payment:</td>
          <td class="val">
            {{ $paymentModeLabel }}
            <span class="pay-badge {{ $isPaid ? 'pay-badge-paid' : 'pay-badge-due' }}">
              {{ $paymentBadgeText }}
            </span>
          </td>
        </tr>
      </table>
    </div>

    <div class="customer-block">
      <div class="section-kicker">Customer &amp; Delivery</div>
      <div class="customer-name">
        {{ $customerName }}@if(!empty($customerPhone)) &bull; {{ $customerPhone }}@endif
      </div>
      @if(!empty($deliveryAddress))
        <div class="customer-detail">{{ $deliveryAddress }}</div>
      @endif
    </div>

    <div class="items-block">
      <table class="items-table">
        <thead>
          <tr>
            <th style="text-align: left;">Dish Name</th>
            <th style="text-align: center;">Qty</th>
            <th style="text-align: right;">Total</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($order->orderProducts ?? [] as $productVariant)
            @php
              $lineTotal = ($productVariant->sell_price * $productVariant->quantity) + $productVariant->tax_amount;
              $itemTitle = $productVariant->variant?->product?->name ?? ($productVariant->variant?->name ?? ($productVariant->sku ?? 'Dish Item'));
              if (!empty($productVariant->plate_type)) {
                $itemTitle .= ' (' . ucfirst($productVariant->plate_type) . ' Plate)';
              }
            @endphp
            <tr>
              <td class="item-name">{{ $itemTitle }}</td>
              <td class="item-qty">x{{ $productVariant->quantity }}</td>
              <td class="item-amt">{{ $formatMoney($lineTotal) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="3" style="text-align: center; color: #8c6852;">No items recorded.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="totals-block">
      <table class="totals-table">
        <tr>
          <td class="label">Items ({{ $totalQty }}) Subtotal:</td>
          <td class="val">{{ $formatMoney($order->order_total) }}</td>
        </tr>
        @if((float) ($order->total_tax ?? 0) > 0)
        <tr>
          <td class="label">Tax (GST):</td>
          <td class="val">{{ $formatMoney($order->total_tax) }}</td>
        </tr>
        @endif
        @if($otherChargesTotal > 0)
        <tr>
          <td class="label">Other Charges:</td>
          <td class="val">{{ $formatMoney($otherChargesTotal) }}</td>
        </tr>
        @endif
        @if((float) ($order->coupon_discount ?? 0) > 0)
        <tr>
          <td class="label">Discount:</td>
          <td class="val" style="color: #cc2823;">-{{ $formatMoney($order->coupon_discount) }}</td>
        </tr>
        @endif
      </table>

      <div class="grand-total-bar">
        <span>{{ $isCod && !$isPaid ? 'Collect Total' : 'Grand Total' }}</span>
        <span class="amount">{{ $formatMoney($order->net_total) }}</span>
      </div>
    </div>

    <div class="receipt-footer">
      {{ $brandName }} &bull; Printed {{ now()->format('d M Y, h:i A') }}
    </div>
  </div>
</body>
</html>
