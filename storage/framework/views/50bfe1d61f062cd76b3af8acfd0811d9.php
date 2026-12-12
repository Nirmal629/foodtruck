<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Invoice #<?php echo e($order->order_number); ?> | <?php echo e(function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela')); ?></title>
  <style type="text/css">
    @page {
      size: A4 portrait;
      margin: 14mm 13mm 14mm 13mm;
    }
    body {
      font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
      font-size: 10px;
      line-height: 1.45;
      color: #23140d;
      margin: 0;
      padding: 0;
      background-color: #ffffff;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      border-spacing: 0;
    }
    td, th {
      vertical-align: top;
      padding: 0;
    }
    tr {
      page-break-inside: avoid;
    }
    .top-accent-bar {
      height: 5px;
      background-color: #ec6100;
      margin-bottom: 14px;
    }
    .header-table {
      margin-bottom: 16px;
    }
    .header-brand-cell {
      padding-bottom: 12px;
      border-bottom: 2px solid #f2d6bc;
    }
    .header-meta-cell {
      padding-top: 12px;
    }
    .logo-frame {
      width: 58px;
      height: 58px;
      border: 1.5px solid #f2d6bc;
      border-radius: 8px;
      background-color: #fffaf4;
      text-align: center;
      vertical-align: middle;
      padding: 3px;
    }
    .brand-title {
      font-size: 20px;
      font-weight: 800;
      color: #23140d;
      letter-spacing: -0.4px;
      line-height: 1.15;
    }
    .brand-subtitle {
      font-size: 9.5px;
      font-weight: 700;
      color: #ec6100;
      letter-spacing: 1.6px;
      text-transform: uppercase;
      margin-top: 2px;
    }
    .company-meta {
      font-size: 8.8px;
      color: #6b4e3d;
      line-height: 1.45;
      margin-top: 4px;
    }
    .invoice-title {
      font-size: 20px;
      font-weight: 800;
      color: #ec6100;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      text-align: right;
      line-height: 1;
    }
    .invoice-subtitle {
      font-size: 8.5px;
      font-weight: 600;
      color: #8c6852;
      text-transform: uppercase;
      letter-spacing: 0.9px;
      margin-top: 4px;
      text-align: right;
    }
    .meta-box {
      width: 100%;
      background-color: #fffaf4;
      border: 1px solid #f2d6bc;
      border-left: 3.5px solid #ec6100;
      border-radius: 8px;
    }
    .meta-box td {
      padding: 8px 12px;
      border-right: 1px solid #f2e0cf;
      border-bottom: 1px solid #f2e0cf;
      vertical-align: middle;
    }
    .meta-box tr:last-child td {
      border-bottom: none;
    }
    .meta-box td:last-child {
      border-right: none;
    }
    .meta-label {
      display: block;
      font-size: 8px;
      font-weight: 700;
      color: #8c6852;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      margin-bottom: 2px;
    }
    .meta-val {
      display: block;
      font-size: 9.8px;
      color: #23140d;
      font-weight: 700;
    }
    .badge-pending {
      display: inline-block;
      padding: 2px 8px;
      background-color: #fff1db;
      color: #b45309;
      border: 1px solid #fcd34d;
      border-radius: 4px;
      font-size: 8px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }
    .badge-paid {
      display: inline-block;
      padding: 2px 8px;
      background-color: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
      border-radius: 4px;
      font-size: 8px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }
    .addresses-table {
      margin-bottom: 16px;
    }
    .address-card {
      background-color: #fffaf4;
      border: 1px solid #f2d6bc;
      border-top: 3px solid #ec6100;
      border-radius: 8px;
      padding: 10px 14px;
    }
    .address-title {
      font-size: 9px;
      font-weight: 700;
      color: #ec6100;
      text-transform: uppercase;
      letter-spacing: 0.9px;
      margin-bottom: 6px;
      border-bottom: 1px dashed #edd4bc;
      padding-bottom: 4px;
    }
    .address-name {
      font-size: 11px;
      font-weight: 700;
      color: #23140d;
      margin-bottom: 3px;
    }
    .address-text {
      font-size: 9.2px;
      color: #5b4031;
      line-height: 1.48;
    }
    .items-table {
      margin-bottom: 18px;
      border: 1px solid #f2d6bc;
      border-radius: 8px;
      overflow: hidden;
    }
    .items-table th {
      background-color: #23140d;
      color: #ffffff;
      font-size: 8.8px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 9px 10px;
      border-bottom: 2.5px solid #ec6100;
    }
    .items-table td {
      padding: 8px 10px;
      border-bottom: 1px solid #f7e6d6;
      font-size: 9.4px;
      color: #3b2418;
    }
    .items-table tr.even td {
      background-color: #fffaf4;
    }
    .summary-table {
      margin-bottom: 18px;
    }
    .summary-card {
      width: 255px;
      margin-left: auto;
      border: 1px solid #f2d6bc;
      border-radius: 8px;
      overflow: hidden;
      background-color: #ffffff;
    }
    .summary-card td {
      padding: 6px 12px;
      font-size: 9.4px;
      border-bottom: 1px solid #faefe3;
    }
    .summary-card .grand-total-row {
      background-color: #ec6100;
      color: #ffffff;
    }
    .summary-card .grand-total-row td {
      padding: 9px 12px;
      color: #ffffff;
      font-size: 11px;
      font-weight: 800;
      border-bottom: none;
    }
    .notes-box {
      background-color: #fffaf4;
      border: 1px solid #f2d6bc;
      border-left: 3.5px solid #ec6100;
      border-radius: 0 8px 8px 0;
      padding: 10px 14px;
      font-size: 9px;
      color: #5b4031;
      line-height: 1.48;
    }
    .footer-strip {
      border-top: 1.5px solid #f2d6bc;
      padding-top: 10px;
      margin-top: 14px;
      text-align: center;
      font-size: 8.5px;
      color: #8c6852;
    }
  </style>
</head>
<body>

<?php
  $brandName = function_exists('siteName') ? siteName() : config('app.name', 'TingTong Thela');
  $invoiceSiteSettings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
  $supportEmail = $invoiceSiteSettings['site_email'] ?? config('app.support_email', 'support@tingtongthela.in');
  $supportPhone = $invoiceSiteSettings['site_primary_phone'] ?? '';
  $companyAddress = trim(implode(', ', array_filter([
      $invoiceSiteSettings['address1'] ?? null,
      $invoiceSiteSettings['address2'] ?? null,
  ])));
  $siteWeb = $invoiceSiteSettings['siteurl'] ?? config('app.url', '');

  // Safe decoding of address and charges
  $shippingAddress = is_array($order->shipping_address ?? null)
    ? (object)$order->shipping_address
    : (is_string($order->shipping_address ?? null) ? json_decode($order->shipping_address) : null);

  $billingAddress = is_array($order->billing_address ?? null)
    ? (object)$order->billing_address
    : (is_string($order->billing_address ?? null) ? json_decode($order->billing_address) : null);

  $otherCharges = is_array($order->other_charges ?? null)
    ? $order->other_charges
    : (is_string($order->other_charges ?? null) ? json_decode($order->other_charges, true) : []);

  // Base64 encode dynamic site logo from disk for reliable rendering in DomPDF
  $logoBase64 = null;
  $siteLogoFile = $invoiceSiteSettings['site_logo'] ?? null;
  $logoCandidates = array_filter([
      $siteLogoFile ? public_path('uploads/site/logo/' . $siteLogoFile) : null,
      public_path('frontend/assets/img/New_World.png'),
  ]);
  foreach ($logoCandidates as $candidatePath) {
      if ($candidatePath && file_exists($candidatePath)) {
          try {
              $gdImg = @imagecreatefromstring(file_get_contents($candidatePath));
              if ($gdImg) {
                  ob_start();
                  imagepng($gdImg);
                  $pngContent = ob_get_clean();
                  imagedestroy($gdImg);
                  if ($pngContent) {
                      $logoBase64 = 'data:image/png;base64,' . base64_encode($pngContent);
                      break;
                  }
              }
          } catch (\Throwable $e) {}
      }
  }

  // Payment method & status logic
  $isCod = ($order->payment_method === 0 || $order->payment_method === '0' || strcasecmp((string)$order->payment_method, 'cod') === 0);
  $isPaid = (!$isCod && (int)($order->payment_status ?? 0) === 1);
  $paymentMethodText = $isCod ? 'Cash on Delivery (COD)' : ($order->payment_method_display ?? 'Online Payment');
  $paymentStatusText = $isPaid ? 'Paid' : 'Payment Pending';
?>

  <div class="top-accent-bar"></div>

  <!-- Header Section: Row 1 Full-Width Brand Info, Row 2 Full-Width Tax Invoice Details -->
  <table class="header-table">
    <tr>
      <td class="header-brand-cell">
        <table>
          <tr>
            <?php if(!empty($logoBase64)): ?>
              <td style="width: 66px; vertical-align: middle; padding-right: 12px;">
                <table style="width: 60px;">
                  <tr>
                    <td class="logo-frame">
                      <img src="<?php echo e($logoBase64); ?>" style="height: 48px; max-width: 52px; object-fit: contain; display: block; margin: 0 auto;" alt="<?php echo e($brandName); ?>">
                    </td>
                  </tr>
                </table>
              </td>
            <?php endif; ?>
            <td style="vertical-align: middle;">
              <div class="brand-title"><?php echo e($brandName); ?></div>
              <!-- <div class="brand-subtitle">Fresh Street Food &amp; Kitchen</div> -->
              <div class="company-meta">
                <?php if(!empty($companyAddress)): ?>
                  <?php echo e($companyAddress); ?><br>
                <?php endif; ?>
                <?php if(!empty($supportPhone)): ?>
                  Phone: <?php echo e($supportPhone); ?> &bull;
                <?php endif; ?>
                Email: <?php echo e($supportEmail); ?>

              </div>
            </td>
            <td style="width: 170px; vertical-align: middle; text-align: right;">
              <div class="invoice-title">Tax Invoice</div>
              <div class="invoice-subtitle">Official Order Receipt</div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td class="header-meta-cell">
        <table class="meta-box">
          <tr>
            <td style="width: 34%;">
              <span class="meta-label">Invoice No</span>
              <span class="meta-val">#<?php echo e($order->order_number); ?></span>
            </td>
            <td style="width: 33%;">
              <span class="meta-label">Invoice Date</span>
              <span class="meta-val"><?php echo e(date('d M Y', strtotime($order->created_at))); ?></span>
            </td>
            <td style="width: 33%;">
              <span class="meta-label">Order Status</span>
              <span class="meta-val"><?php echo e($order->order_status_text ?? 'Confirmed'); ?></span>
            </td>
          </tr>
          <tr>
            <td>
              <span class="meta-label">Payment Mode</span>
              <span class="meta-val"><?php echo e($paymentMethodText); ?></span>
            </td>
            <td>
              <span class="meta-label">Payment Status</span>
              <span class="<?php echo e($isPaid ? 'badge-paid' : 'badge-pending'); ?>">
                <?php echo e($paymentStatusText); ?>

              </span>
            </td>
            <td>
              <?php if(!empty($order->transaction_id)): ?>
                <span class="meta-label">Txn Ref</span>
                <span class="meta-val" style="font-family: monospace; font-size: 8.5px;"><?php echo e($order->transaction_id); ?></span>
              <?php else: ?>
                <span class="meta-label">Order Amount</span>
                <span class="meta-val"><?php echo e(function_exists('displayPrice') ? displayPrice($order->net_total) : ('₹' . number_format($order->net_total, 2))); ?></span>
              <?php endif; ?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <!-- Billing & Shipping Information -->
  <table class="addresses-table">
    <tr>
      <td style="width: 48%; vertical-align: top;">
        <div class="address-card">
          <div class="address-title">Billed To</div>
          <div class="address-name"><?php echo e($billingAddress->name ?? ($order->user?->name ?? 'Valued Customer')); ?></div>
          <div class="address-text">
            <?php if(!empty($billingAddress->phone)): ?>
              <strong>Phone:</strong> <?php echo e($billingAddress->phone); ?><br>
            <?php endif; ?>
            <?php if(!empty($billingAddress->address)): ?>
              <?php echo e($billingAddress->address); ?>

            <?php elseif(!empty($order->user?->email)): ?>
              <strong>Email:</strong> <?php echo e($order->user?->email); ?>

            <?php endif; ?>
          </div>
        </div>
      </td>
      <td style="width: 4%;"></td>
      <td style="width: 48%; vertical-align: top;">
        <div class="address-card">
          <div class="address-title">Delivered / Shipped To</div>
          <div class="address-name"><?php echo e($shippingAddress->name ?? ($billingAddress->name ?? ($order->user?->name ?? 'Valued Customer'))); ?></div>
          <div class="address-text">
            <?php if(!empty($shippingAddress->phone)): ?>
              <strong>Phone:</strong> <?php echo e($shippingAddress->phone); ?><br>
            <?php elseif(!empty($billingAddress->phone)): ?>
              <strong>Phone:</strong> <?php echo e($billingAddress->phone); ?><br>
            <?php endif; ?>
            <?php echo e($shippingAddress->address ?? ($billingAddress->address ?? 'Standard Delivery Destination')); ?>

          </div>
        </div>
      </td>
    </tr>
  </table>

  <!-- Ordered Dishes / Products Table -->
  <table class="items-table">
    <thead>
      <tr>
        <th style="width: 5%; text-align: center;">#</th>
        <th style="width: 43%; text-align: left;">Dish / Item</th>
        <th style="width: 14%; text-align: left;">SKU</th>
        <th style="width: 12%; text-align: right;">Unit Price</th>
        <th style="width: 8%; text-align: center;">Qty</th>
        <th style="width: 8%; text-align: right;">Tax</th>
        <th style="width: 10%; text-align: right;">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($order->orderProducts) && count($order->orderProducts)): ?>
        <?php $__currentLoopData = $order->orderProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $productVariant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $itemTotal = ($productVariant->sell_price * $productVariant->quantity) + $productVariant->tax_amount;
            $defaultImage = $productVariant->variant->images[0]->gallery->file_name ?? null;
            $itemImgSrc = null;
            if (!empty($defaultImage)) {
              $imgCheck = public_path('uploads/media/products/images/' . $defaultImage);
              if (file_exists($imgCheck)) {
                $itemImgSrc = $imgCheck;
              }
            }
          ?>
          <tr class="<?php echo e($index % 2 === 1 ? 'even' : ''); ?>">
            <td style="text-align: center; color: #8c6852; font-weight: 600;"><?php echo e($index + 1); ?></td>
            <td>
              <table>
                <tr>
                  <?php if(!empty($itemImgSrc)): ?>
                    <td style="width: 34px; padding-right: 8px; vertical-align: middle;">
                      <img src="<?php echo e($itemImgSrc); ?>" style="width: 28px; height: 28px; object-fit: cover; border-radius: 4px; border: 1px solid #f2d6bc;">
                    </td>
                  <?php endif; ?>
                  <td style="vertical-align: middle;">
                    <div style="font-weight: 700; color: #23140d;">
                      <?php echo e($productVariant->variant->name ?? ($productVariant->variant->product->name ?? 'Dish Item')); ?>

                    </div>
                  </td>
                </tr>
              </table>
            </td>
            <td style="color: #6b4e3d; font-size: 8.8px;"><?php echo e($productVariant->variant->sku ?? '-'); ?></td>
            <td style="text-align: right;">
              <?php echo e(function_exists('displayPrice') ? displayPrice($productVariant->sell_price) : ('₹' . number_format($productVariant->sell_price, 2))); ?>

            </td>
            <td style="text-align: center; font-weight: 700; color: #23140d;"><?php echo e($productVariant->quantity); ?></td>
            <td style="text-align: right; color: #6b4e3d;">
              <?php echo e(function_exists('displayPrice') ? displayPrice($productVariant->tax_amount) : ('₹' . number_format($productVariant->tax_amount, 2))); ?>

            </td>
            <td style="text-align: right; font-weight: 700; color: #23140d;">
              <?php echo e(function_exists('displayPrice') ? displayPrice($itemTotal) : ('₹' . number_format($itemTotal, 2))); ?>

            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php else: ?>
        <tr>
          <td colspan="7" style="text-align: center; padding: 18px; color: #8c6852;">
            No items recorded for this order.
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Order Financial Summary & Notes -->
  <table class="summary-table">
    <tr>
      <td style="width: 52%; vertical-align: top; padding-right: 15px;">
        <div class="notes-box">
          <strong style="color: #23140d; text-transform: uppercase; font-size: 9px; letter-spacing: 0.6px; display: block; margin-bottom: 4px;">
            Order &amp; Payment Details
          </strong>
          <?php if($isCod): ?>
            This order was booked under <strong>Cash on Delivery (COD)</strong>. Please collect the exact payable amount of <strong><?php echo e(function_exists('displayPrice') ? displayPrice($order->net_total) : ('₹' . number_format($order->net_total, 2))); ?></strong> upon delivery.
          <?php else: ?>
            <?php if($isPaid): ?>
              Payment received successfully via <strong><?php echo e($paymentMethodText); ?></strong>. Thank you for ordering with us!
            <?php else: ?>
              Payment is currently <strong>Pending</strong> for this order.
            <?php endif; ?>
          <?php endif; ?>
          <div style="margin-top: 8px; font-size: 8.2px; color: #6b4e3d; border-top: 1px dashed #edd4bc; padding-top: 6px;">
            This is a computer-generated invoice. No signature is required.<br>
            Need help? Contact <strong><?php echo e($supportEmail); ?></strong><?php if(!empty($supportPhone)): ?> or call <strong><?php echo e($supportPhone); ?></strong><?php endif; ?>.
          </div>
        </div>
      </td>
      <td style="width: 48%; vertical-align: top;">
        <table class="summary-card">
          <tr>
            <td style="color: #6b4e3d;">Subtotal (Items):</td>
            <td style="text-align: right; font-weight: 600; color: #23140d;">
              <?php echo e(function_exists('displayPrice') ? displayPrice($order->order_total) : ('₹' . number_format($order->order_total, 2))); ?>

            </td>
          </tr>
          <tr>
            <td style="color: #6b4e3d;">Total Tax (GST):</td>
            <td style="text-align: right; font-weight: 600; color: #23140d;">
              <?php echo e(function_exists('displayPrice') ? displayPrice($order->total_tax) : ('₹' . number_format($order->total_tax, 2))); ?>

            </td>
          </tr>
          <?php if(!empty($order->coupon_discount) && $order->coupon_discount > 0): ?>
          <tr>
            <td style="color: #6b4e3d;">Coupon Discount:</td>
            <td style="text-align: right; font-weight: 600; color: #cc2823;">
              -<?php echo e(function_exists('displayPrice') ? displayPrice($order->coupon_discount) : ('₹' . number_format($order->coupon_discount, 2))); ?>

            </td>
          </tr>
          <?php endif; ?>
          <?php if(!empty($otherCharges) && count($otherCharges) > 0): ?>
            <?php $__currentLoopData = $otherCharges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php if($value > 0): ?>
              <tr>
                <td style="color: #6b4e3d;"><?php echo e(ucwords(str_replace('_', ' ', $key))); ?>:</td>
                <td style="text-align: right; font-weight: 600; color: #23140d;">
                  <?php echo e(function_exists('displayPrice') ? displayPrice($value) : ('₹' . number_format($value, 2))); ?>

                </td>
              </tr>
              <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php endif; ?>
          <tr class="grand-total-row">
            <td>Grand Total:</td>
            <td style="text-align: right;">
              <?php echo e(function_exists('displayPrice') ? displayPrice($order->net_total) : ('₹' . number_format($order->net_total, 2))); ?>

            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <!-- Footer Branding Strip -->
  <div class="footer-strip">
    Thank you for choosing <strong><?php echo e($brandName); ?></strong><?php if(!empty($siteWeb)): ?> &bull; <?php echo e($siteWeb); ?><?php endif; ?>
  </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/order-manage/orders/invoice-order.blade.php ENDPATH**/ ?>