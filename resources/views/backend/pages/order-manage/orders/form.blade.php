@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  @php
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
  @endphp

  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="[1]" />

  <div class="order-detail-shell">
    <div class="card card-h-100">
      <div class="card-header order-detail-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="order-detail-header-info">
          <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="order-detail-title mb-0">Order #{{ $order->order_number }}</h4>
            <span class="badge order-status-badge {{ $statusBadgeClass }}">{{ $order->order_status_text }}</span>
          </div>
          <div class="order-detail-meta d-flex align-items-center flex-wrap gap-2 mt-2">
            <span class="order-meta-item">
              <i class="mdi mdi-calendar-clock-outline"></i>
              <span>{{ date('d M Y, h:i A', strtotime($order->created_at)) }}</span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="mdi mdi-credit-card-outline"></i>
              <span>{{ $order->payment_method_display }}</span>
            </span>
            <span class="order-meta-sep" aria-hidden="true">&bull;</span>
            <span class="order-meta-item">
              <i class="mdi mdi-silverware-fork-knife"></i>
              <span>{{ $totalItemsQty }} {{ $totalItemsQty === 1 ? 'Item' : 'Items' }}</span>
            </span>
          </div>
        </div>

        <div class="d-flex align-items-center flex-wrap gap-2 order-header-actions">
          <button type="button"
            onclick="downloadInvoice('{{ $hashedOrderId }}')"
            class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 order-action-btn-secondary">
            <i class="ri-download-2-line font-15"></i>
            <span>Download Invoice</span>
          </button>
          <button type="button"
            onclick="printInvoice('{{ $hashedOrderId }}')"
            class="btn btn-sm btn-dark d-inline-flex align-items-center gap-1 order-action-btn-primary">
            <i class="ri-printer-line font-15"></i>
            <span>Print Invoice</span>
          </button>
        </div>
      </div>

      <div class="card-body p-0">
        {{-- Top Summary Info Grid (Flush 2x2 Proper Cards, No Border Radius) --}}
        <div class="order-info-grid">
          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-user-3-line"></i></span>
              <h6 class="order-info-title mb-0">Customer</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary">{{ $customerName }}</div>
              <div class="order-info-line">
                <i class="ri-mail-line"></i>
                <span class="text-break">{{ $customerEmail }}</span>
              </div>
              <div class="order-info-line">
                <i class="ri-phone-line"></i>
                <span>{{ $customerPhone }}</span>
              </div>
            </div>
          </div>

          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-file-list-3-line"></i></span>
              <h6 class="order-info-title mb-0">Billing Details</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary">{{ $billingAddress?->name ?? 'N/A' }}</div>
              <div class="order-info-line">
                <i class="ri-phone-line"></i>
                <span>{{ $billingAddress?->phone ?? 'N/A' }}</span>
              </div>
              <div class="order-info-line">
                <i class="ri-map-pin-line"></i>
                <span>{{ $billingAddress?->address ?? 'N/A' }}</span>
              </div>
            </div>
          </div>

          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-truck-line"></i></span>
              <h6 class="order-info-title mb-0">Shipping Details</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary">{{ $shippingAddress?->name ?? 'N/A' }}</div>
              <div class="order-info-line">
                <i class="ri-phone-line"></i>
                <span>{{ $shippingAddress?->phone ?? 'N/A' }}</span>
              </div>
              <div class="order-info-line">
                <i class="ri-map-pin-line"></i>
                <span>{{ $shippingAddress?->address ?? 'N/A' }}</span>
              </div>
            </div>
          </div>

          <div class="order-info-card">
            <div class="order-info-card-head">
              <span class="order-info-icon"><i class="ri-bank-card-line"></i></span>
              <h6 class="order-info-title mb-0">Payment Details</h6>
            </div>
            <div class="order-info-body">
              <div class="order-info-primary">{{ $order->payment_method_display }}</div>
              <div class="order-info-line">
                <i class="ri-hashtag"></i>
                <span>Order #{{ $order->order_number }}</span>
              </div>
              <div class="order-info-line">
                <i class="ri-checkbox-circle-line"></i>
                <span>Status: {{ $order->order_status_text }}</span>
              </div>
            </div>
          </div>
        </div>

        {{-- Order Items Table --}}
        <div class="order-items-section">
          <div class="order-items-head d-flex justify-content-between align-items-center">
            <h5 class="order-section-heading mb-0">Order Items</h5>
            <span class="order-section-count">{{ $order->orderProducts->count() }} {{ $order->orderProducts->count() === 1 ? 'Product' : 'Products' }}</span>
          </div>

          <div class="order-summary-table-wrap">
            <div class="table-responsive">
              <table class="table table-centered mb-0">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Dish Name</th>
                    <th>Product Code</th>
                    <th class="text-end">Price</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Tax</th>
                    <th class="text-end">Total</th>
                  </tr>
                </thead>
                <tbody>
                  @if ($order->orderProducts->count() > 0)
                    @foreach ($order->orderProducts as $productVariant)
                      @php
                        $dishName = $productVariant->variant?->product?->name
                          ?? ($productVariant->variant?->name ?? ($productVariant->sku ?? 'N/A'));
                        if (!empty($productVariant->plate_type)) {
                          $dishName .= ' (' . ucfirst($productVariant->plate_type) . ' Plate)';
                        }
                        $defaultImage = $productVariant->variant?->images?->first()?->gallery?->file_name ?? null;
                        $thumbUrl = $defaultImage && file_exists(public_path('uploads/media/products/images/thumbnail/' . $defaultImage))
                          ? asset('public/uploads/media/products/images/thumbnail/' . $defaultImage)
                          : ($defaultImage ? asset('public/uploads/media/products/images/' . $defaultImage) : asset('public/backend/assetss/images/products/product_thumb.jpg'));
                        $totalPrice = ($productVariant->sell_price * $productVariant->quantity) + $productVariant->tax_amount;
                      @endphp
                      <tr>
                        <td>
                          <img src="{{ $thumbUrl }}" alt="{{ $dishName }}" class="order-item-thumb" />
                        </td>
                        <td class="fw-semibold">
                          {{ $dishName }}
                        </td>
                        <td>
                          <code class="order-sku-code">{{ $productVariant->variant?->sku ?? 'N/A' }}</code>
                        </td>
                        <td class="text-end">{{ displayPrice($productVariant->sell_price) }}</td>
                        <td class="text-center">
                          <span class="order-qty-pill">{{ $productVariant->quantity }}</span>
                        </td>
                        <td class="text-end">{{ displayPrice($productVariant->tax_amount) }}</td>
                        <td class="text-end fw-semibold">{{ displayPrice($totalPrice) }}</td>
                      </tr>
                    @endforeach
                  @else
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
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>

        {{-- Right-Aligned Order Totals Summary Card --}}
        <div class="order-totals-wrap">
          <div class="row g-0 justify-content-end">
            <div class="col-md-7 col-lg-5 col-xl-4">
              <div class="order-totals-card">
              <div class="order-totals-head">Order Summary</div>
              <div class="order-totals-rows">
                <div class="order-totals-row">
                  <span>Item Total</span>
                  <span>{{ displayPrice($order->order_total) }}</span>
                </div>
                <div class="order-totals-row">
                  <span>Tax Amount</span>
                  <span>{{ displayPrice($order->total_tax) }}</span>
                </div>
                @if (!empty($otherCharges) && count($otherCharges) > 0)
                  @foreach ($otherCharges as $key => $value)
                    @if ($value > 0)
                      <div class="order-totals-row">
                        <span>{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                        <span>{{ displayPrice($value ?? 0) }}</span>
                      </div>
                    @endif
                  @endforeach
                @endif
                @if ($order->coupon_id != null)
                  <div class="order-totals-row order-totals-discount">
                    <span>Coupon Discount</span>
                    <span>-{{ displayPrice($order->coupon_discount) }}</span>
                  </div>
                @endif
              </div>
              <div class="order-totals-grand">
                <span>Grand Total</span>
                <span>{{ displayPrice($order->net_total) }}</span>
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>

      <div class="card-footer order-detail-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('admin.orders') }}"
          onclick="if (window.history.length > 1) { history.back(); return false; }"
          class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 order-footer-back-btn">
          <i class="ri-arrow-left-line font-15"></i>
          <span>Back</span>
        </a>
      </div>
    </div>
  </div>
@endsection
@section('page-scripts')
  <script>
    const orderInvoiceDownloadTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.order.invoice.download', ':id', false) }}`;
    const orderInvoicePrintTemplate = `{{ rtrim(request()->getBaseUrl(), '/') . route('admin.order.invoice.print', ':id', false) }}`;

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
@endsection
