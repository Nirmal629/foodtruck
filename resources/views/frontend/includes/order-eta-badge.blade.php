@php
  $etaStatusCode = (int) ($status ?? 0);
  $isActiveDeliveryState = !in_array($etaStatusCode, [3, 5, 6, 7], true);
  $etaIso = !empty($estimatedDeliveryAt) ? \Carbon\Carbon::parse($estimatedDeliveryAt)->toIso8601String() : null;
@endphp

@if ($isActiveDeliveryState)
  @if ($etaIso)
    <div class="order-eta-pill order-eta-pill--active mt-2 d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill"
      style="background: rgba(25, 135, 84, 0.1); border: 1px solid rgba(25, 135, 84, 0.28); color: #146c43; font-size: 13px;">
      <span class="material-symbols-outlined" style="font-size: 17px;">timer</span>
      <span>Estimated delivery: <strong class="js-order-eta-countdown" data-eta="{{ $etaIso }}">--:--</strong></span>
    </div>
  @else
    <div class="order-eta-pill order-eta-pill--processing mt-2 d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill"
      style="background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.32); color: #92400e; font-size: 13px;">
      <span class="material-symbols-outlined" style="font-size: 17px;">hourglass_top</span>
      <span class="fw-medium">Your order is processing</span>
    </div>
  @endif
@endif
