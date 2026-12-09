<?php $__env->startSection('page-styles'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php
    $hashedOrderId = Hashids::encode($order->id);
    $orderUser = $order->user;
    $shippingAddress = is_string($order->shipping_address) ? json_decode($order->shipping_address) : (is_array($order->shipping_address) ? (object) $order->shipping_address : null);
    $billingAddress = is_string($order->billing_address) ? json_decode($order->billing_address) : (is_array($order->billing_address) ? (object) $order->billing_address : null);
    $otherCharges = is_string($order->other_charges) ? json_decode($order->other_charges, true) : (is_array($order->other_charges) ? $order->other_charges : []);

    $customerName = $orderUser
      ? trim(($orderUser->first_name ?? '') . ' ' . ($orderUser->middle_name ?? '') . ' ' . ($orderUser->last_name ?? ''))
      : '';
    if ($customerName === '') {
      $customerName = $shippingAddress?->name ?? $billingAddress?->name ?? 'N/A';
    }
    $customerEmail = $orderUser?->email ?? $billingAddress?->email ?? $shippingAddress?->email ?? 'N/A';
    $customerPhone = $orderUser?->phone ?? $shippingAddress?->phone ?? $billingAddress?->phone ?? 'N/A';

    $statusBadgeClass = match ((int) $order->order_status) {
      1, 4, 5 => 'badge-success-lighten',
      2, 6 => 'badge-warning-lighten',
      7 => 'badge-info-lighten',
      default => 'badge-danger-lighten',
    };

    $totalItemsQty = $order->orderProducts->sum('quantity');
  ?>

  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => [1]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Breadcrumb::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $attributes = $__attributesOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__attributesOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $component = $__componentOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__componentOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>

  <div class="order-detail-shell">
    <div class="card card-h-100">
      <div class="card-header order-detail-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="order-detail-header-info">
          <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="order-detail-title mb-0">Order #<?php echo e($order->order_number); ?></h4>
            <span class="badge order-status-badge <?php echo e($statusBadgeClass); ?>"><?php echo e($order->order_status_text); ?></span>
          </div>
          <div class="order-detail-meta d-flex align-items-center flex-wrap gap-2 mt-2">
            <span class="order-meta-item">
              <i class="mdi mdi-calendar-clock-outline"></i>
              <span><?php echo e(date('d M Y, h:i A', strtotime($order->created_at))); ?></span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="mdi mdi-credit-card-outline"></i>
              <span><?php echo e($order->payment_method_display); ?></span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="mdi mdi-silverware-fork-knife"></i>
              <span><?php echo e($totalItemsQty); ?> <?php echo e($totalItemsQty === 1 ? 'Item' : 'Items'); ?></span>
            </span>
          </div>
        </div>

        <div class="d-flex align-items-center flex-wrap gap-2 order-header-actions">
          <button type="button"
            onclick="downloadInvoice('<?php echo e($hashedOrderId); ?>')"
            class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 order-action-btn-secondary">
            <i class="ri-download-2-line font-15"></i>
            <span>Download Invoice</span>
          </button>
          <button type="button"
            onclick="printInvoice('<?php echo e($hashedOrderId); ?>')"
            class="btn btn-sm btn-dark d-inline-flex align-items-center gap-1 order-action-btn-primary">
            <i class="ri-printer-line font-15"></i>
            <span>Print Invoice</span>
          </button>
        </div>
      </div>

      <div class="card-body p-0">
        
        <div class="order-info-grid">
          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-user-3-line"></i></span>
              <h6 class="order-info-title mb-0">Customer</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary"><?php echo e($customerName); ?></div>
              <div class="order-info-line">
                <i class="ri-mail-line"></i>
                <span class="text-break"><?php echo e($customerEmail); ?></span>
              </div>
              <div class="order-info-line">
                <i class="ri-phone-line"></i>
                <span><?php echo e($customerPhone); ?></span>
              </div>
            </div>
          </div>

          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-file-list-3-line"></i></span>
              <h6 class="order-info-title mb-0">Billing Details</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary"><?php echo e($billingAddress?->name ?? 'N/A'); ?></div>
              <div class="order-info-line">
                <i class="ri-phone-line"></i>
                <span><?php echo e($billingAddress?->phone ?? 'N/A'); ?></span>
              </div>
              <div class="order-info-line">
                <i class="ri-map-pin-line"></i>
                <span><?php echo e($billingAddress?->address ?? 'N/A'); ?></span>
              </div>
            </div>
          </div>

          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-truck-line"></i></span>
              <h6 class="order-info-title mb-0">Shipping Details</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary"><?php echo e($shippingAddress?->name ?? 'N/A'); ?></div>
              <div class="order-info-line">
                <i class="ri-phone-line"></i>
                <span><?php echo e($shippingAddress?->phone ?? 'N/A'); ?></span>
              </div>
              <div class="order-info-line">
                <i class="ri-map-pin-line"></i>
                <span><?php echo e($shippingAddress?->address ?? 'N/A'); ?></span>
              </div>
            </div>
          </div>

          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-bank-card-line"></i></span>
              <h6 class="order-info-title mb-0">Payment Details</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary"><?php echo e($order->payment_method_display); ?></div>
              <div class="order-info-line">
                <i class="ri-hashtag"></i>
                <span>Order #<?php echo e($order->order_number); ?></span>
              </div>
              <div class="order-info-line">
                <i class="ri-checkbox-circle-line"></i>
                <span>Status: <?php echo e($order->order_status_text); ?></span>
              </div>
            </div>
          </div>
        </div>

        
        <div class="order-items-section">
          <div class="order-items-head d-flex justify-content-between align-items-center">
            <h5 class="order-section-heading mb-0">Order Items</h5>
            <span class="order-section-count"><?php echo e($order->orderProducts->count()); ?> <?php echo e($order->orderProducts->count() === 1 ? 'Product' : 'Products'); ?></span>
          </div>

          <div class="order-summary-table-wrap">
            <div class="table-responsive">
              <table class="table table-centered mb-0">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Item</th>
                    <th>Product Code</th>
                    <th class="text-end">Price</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Tax</th>
                    <th class="text-end">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if($order->orderProducts->count() > 0): ?>
                    <?php $__currentLoopData = $order->orderProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $productVariant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php
                        $defaultImage = $productVariant->variant?->images?->first()?->gallery?->file_name ?? null;
                        $thumbUrl = $defaultImage && file_exists(public_path('uploads/media/products/images/thumbnail/' . $defaultImage))
                          ? asset('public/uploads/media/products/images/thumbnail/' . $defaultImage)
                          : ($defaultImage ? asset('public/uploads/media/products/images/' . $defaultImage) : asset('public/backend/assetss/images/products/product_thumb.jpg'));
                        $totalPrice = ($productVariant->sell_price * $productVariant->quantity) + $productVariant->tax_amount;
                      ?>
                      <tr>
                        <td>
                          <img src="<?php echo e($thumbUrl); ?>" alt="<?php echo e($productVariant->variant?->name ?? 'Dish'); ?>" class="order-item-thumb" />
                        </td>
                        <td class="fw-semibold">
                          <?php echo e($productVariant->variant?->name ?? 'N/A'); ?>

                        </td>
                        <td>
                          <code class="order-sku-code"><?php echo e($productVariant->variant?->sku ?? 'N/A'); ?></code>
                        </td>
                        <td class="text-end"><?php echo e(displayPrice($productVariant->sell_price)); ?></td>
                        <td class="text-center">
                          <span class="order-qty-pill"><?php echo e($productVariant->quantity); ?></span>
                        </td>
                        <td class="text-end"><?php echo e(displayPrice($productVariant->tax_amount)); ?></td>
                        <td class="text-end fw-semibold"><?php echo e(displayPrice($totalPrice)); ?></td>
                      </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="7" class="table-empty-cell">
                        <div class="table-empty-card">
                          <div class="table-empty-icon">
                            <i class="mdi mdi-cart-outline"></i>
                          </div>
                          <h6 class="table-empty-title">No Order Items Found</h6>
                          <p class="table-empty-desc">There are no line items recorded for this order.</p>
                        </div>
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        
        <div class="order-totals-wrap">
          <div class="row g-0 justify-content-end">
            <div class="col-md-7 col-lg-5 col-xl-4">
              <div class="order-totals-card">
              <div class="order-totals-head">Order Summary</div>
              <div class="order-totals-rows">
                <div class="order-totals-row">
                  <span>Item Total</span>
                  <span><?php echo e(displayPrice($order->order_total)); ?></span>
                </div>
                <div class="order-totals-row">
                  <span>Tax Amount</span>
                  <span><?php echo e(displayPrice($order->total_tax)); ?></span>
                </div>
                <?php if(!empty($otherCharges) && count($otherCharges) > 0): ?>
                  <?php $__currentLoopData = $otherCharges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($value > 0): ?>
                      <div class="order-totals-row">
                        <span><?php echo e(ucwords(str_replace('_', ' ', $key))); ?></span>
                        <span><?php echo e(displayPrice($value ?? 0)); ?></span>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <?php if($order->coupon_id != null): ?>
                  <div class="order-totals-row order-totals-discount">
                    <span>Coupon Discount</span>
                    <span>-<?php echo e(displayPrice($order->coupon_discount)); ?></span>
                  </div>
                <?php endif; ?>
              </div>
              <div class="order-totals-grand">
                <span>Grand Total</span>
                <span><?php echo e(displayPrice($order->net_total)); ?></span>
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>

      <div class="card-footer order-detail-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?php echo e(route('admin.orders')); ?>"
          onclick="if (window.history.length > 1) { history.back(); return false; }"
          class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 order-footer-back-btn">
          <i class="ri-arrow-left-line font-15"></i>
          <span>Back</span>
        </a>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-scripts'); ?>
  <script>
    const orderInvoiceDownloadTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.order.invoice.download', ':id', false)); ?>`;
    const orderInvoicePrintTemplate = `<?php echo e(rtrim(request()->getBaseUrl(), '/') . route('admin.order.invoice.print', ':id', false)); ?>`;

    function downloadInvoice(orderId) {
      location.href = orderInvoiceDownloadTemplate.replace(':id', orderId);
    }

    function printInvoice(orderId) {
      const printWindow = window.open(orderInvoicePrintTemplate.replace(':id', orderId), '_blank');
      if (printWindow) {
        printWindow.focus();
        printWindow.onload = function() {
          printWindow.print();
        };
      }
    }
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\foodtruck\resources\views/backend/pages/order-manage/orders/form.blade.php ENDPATH**/ ?>