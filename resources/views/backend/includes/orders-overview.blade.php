<!-- end row -->
@props(['filter' => true])
<div class="row">
  <div class="col-xl-12 col-lg-12">
    <div class="card border-0 dashboard-quicklinks">
      <div class="d-flex card-header justify-content-between align-items-center border-0 pb-0">
        <h4 class="header-title">Orders Overview</h4>
        @if ($filter)
          <div class="d-flex align-items-center ms-1">
            <label class="nowrap me-2">Date Range:</label>

            <div class="input-group input-group-text font-14 bg-white" id="orderOverviewDatePicker" wire:ignore>
              <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
              <span></span>
            </div>

            <!-- Refresh Button -->
            <button type="button" class="btn btn-sm btn-outline-secondary dashboard-refresh-btn ms-2"
              id="refreshOrderDashboard" title="Refresh Orders Overview" aria-label="Refresh Orders Overview">
              <svg class="dashboard-refresh-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                <path d="M3 3v5h5" />
                <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                <path d="M16 16h5v5" />
              </svg>
            </button>

          </div>
        @endif
      </div>
      <div class="card-body pt-1">
        <div class="row">
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.orders') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#8A93A0;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/no_of_order_placed.svg') }}" alt="">
                </div>
                <div class="txt">
                  <p>No. of Orders Placed</p>
                  <h4 class="font-20 fw-medium" data-count="ordersCount">{{ $dashboardData['ordersCount'] ?? 0 }}</h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.orders') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#BB6FC2;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/cancelled_order_placed.svg') }}"
                    alt="">
                </div>
                <div class="txt">
                  <p>Canceled Order Placed</p>
                  <h4 class="font-20 fw-medium" data-count="ordersCancelCount">
                    {{ $dashboardData['ordersCancelCount'] ?? 0 }}</h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.orders') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#6CB6A1;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/inbord_in_transit.svg') }}" alt="">
                </div>
                <div class="txt">
                  <p>Inbound-In-Transit</p>
                  <h4 class="font-20 fw-medium" data-count="ordersConfirmCount">
                    {{ $dashboardData['ordersConfirmCount'] ?? 0 }}</h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.orders') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#498BC8 ;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/outboard_in_transit.svg') }}"
                    alt="">
                </div>
                <div class="txt">
                  <p>Outbound-In-Transit</p>
                  <h4 class="font-20 fw-medium" data-count="ordersShippingCount">
                    {{ $dashboardData['ordersShippingCount'] ?? 0 }}</h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.orders') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#D45693;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/no_of_orders_proceed.svg') }}"
                    alt="">
                </div>
                <div class="txt">
                  <p>No. of Orders Processed</p>
                  <h4 class="font-20 fw-medium" data-count="ordersProceedCount">
                    {{ $dashboardData['ordersProceedCount'] ?? 0 }}</h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.orders') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#CEAB20;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/orders_fulfillmentrate.svg') }}"
                    alt="">
                </div>
                <div class="txt">
                  <p>Orders Fulfillment Rate</p>
                  <h4 class="font-20 fw-medium" data-count="fulfillmentRate">
                    {{ $dashboardData['fulfillmentRate'] ?? 0 }}%</h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.orders') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#E9BA63;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/total_sales_revenue.svg') }}"
                    alt="">
                </div>
                <div class="txt">
                  <p>Total Sale Volume</p>
                  <h4 class="font-20 fw-medium nowrap" data-count="totalSaleVolume">
                    {{ is_numeric($dashboardData['totalSaleVolume'] ?? null) ? displayPrice($dashboardData['totalSaleVolume']) : ($dashboardData['totalSaleVolume'] ?? displayPrice(0)) }}
                  </h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
          {{-- <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="#" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#F38AAB;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/order_demography.svg') }}" alt="">
                </div>
                <div class="txt">
                  <p>Order Demography</p>
                  <h4 class="font-20 fw-medium"></h4>
                </div>
              </div>
            </div>
          </div> --}}
          <div class="col-md-3">
            <div class="dashboardquickbox">
              <a href="{{ route('admin.cart') }}" title="View Details"></a>
              <div class="left">
                <div class="iconbox p-1 d-flex justify-content-center align-items-center"
                  style="background-color:#EDA736;"><img
                    src="{{ asset('public/backend/assetss/images/dashboard/abandoned_cart.svg') }}" alt="">
                </div>
                <div class="txt">
                  <p>Abandoned Cart</p>
                  <h4 class="font-20 fw-medium" data-count="abandonedCartCount">
                    {{ $dashboardData['abandonedCartCount'] ?? 0 }}</h4>
                </div>
              </div>
              {{-- <div class="arrow"><img
                  src="{{ asset('public/backend/assetss/images/dashboard/dashboard_arrow.svg') }}" alt="">
              </div> --}}
            </div>
          </div>
        </div>
      </div> <!-- end card body -->
    </div> <!-- end card -->
  </div> <!-- end col -->
</div>
<!-- end row -->
