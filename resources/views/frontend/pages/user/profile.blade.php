@extends('frontend.layouts.app')
@push('styles')
  <link href="{{ asset('public/frontend/assets/dart-scss/account-profile.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/account-profile.css')) }}" rel="stylesheet">
@endpush

@section('title', @$title)

@section('content')
  @php
    $authUser = auth()->guard('web')->user();
    $displayFirstName = trim((string) ($authUser->first_name ?? ''));
    if ($displayFirstName === '' || strcasecmp($displayFirstName, 'guest') === 0) {
      $displayFirstName = trim((string) ($authUser->name ?? 'Foodie'));
    }
    $totalOrdersCount = \App\Models\Order::where('user_id', $authUser->id)->count();
    $savedAddressCount = \App\Models\Address::where('user_id', $authUser->id)->count();
    $latestOrder = \App\Models\Order::where('user_id', $authUser->id)->latest('id')->first();
  @endphp

  <section class="furniture_myaccount_wrap account-theme-section profile-overview-page pt-3 pb-5">
    <div class="container-xxl">
      <div class="row mb-4">
        <div class="col-lg-12">
          <div class="account-page-header account-hero-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
              <span class="account-hero-eyebrow">
                <span class="material-symbols-outlined">verified_user</span>
                My Account
              </span>
              <h1 class="fw-bold m-0 font28 text-dark mt-1">Welcome back, {{ $displayFirstName }}</h1>
              <p class="text-muted m-0 font14 mt-1">Manage your orders, delivery addresses, profile details, and rewards in one place.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <a href="{{ route('orders') }}" class="btn account-btn-outline">
                <span class="material-symbols-outlined">receipt_long</span>
                Track Orders
              </a>
              <a href="{{ route('category.list') }}" class="btn account-btn-primary">
                <span class="material-symbols-outlined">restaurant_menu</span>
                Order Fresh Food
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-12">
          <div class="my_account_wrap">
            @include('frontend.pages.user.includes.profile-sidebar')
            <div class="right_content">
              <div class="overview modern_overview_grid">
                <div class="overview-card">
                  <a href="{{ route('orders') }}" title="Orders" class="card-link"></a>
                  <div class="overview-card-head">
                    <div class="card-icon-wrap">
                      <span class="material-symbols-outlined">receipt_long</span>
                    </div>

                    <div class="">
                    <h3 class="card-title">Orders</h3>
                     <p class="card-subtitle">Check and track your order history</p>
                     </div>
                  </div>

                  <div class="card-arrow-action">
                    <span class="material-symbols-outlined">arrow_forward</span>
                  </div>
                </div>

                <div class="overview-card">
                  <a href="{{ route('address') }}" title="Address" class="card-link"></a>
                  <div class="overview-card-head">
                    <div class="card-icon-wrap">
                      <span class="material-symbols-outlined">location_on</span>
                    </div>
                    <div>
                    <h3 class="card-title">Address</h3>
                      <p class="card-subtitle">Manage delivery &amp; billing addresses</p>
                     </div>
                  </div>

                  <div class="card-arrow-action">
                    <span class="material-symbols-outlined">arrow_forward</span>
                  </div>
                </div>

                <div class="overview-card">
                  <a href="{{ route('profile-details') }}" title="Profile Details" class="card-link"></a>
                  <div class="overview-card-head">
                    <div class="card-icon-wrap">
                      <span class="material-symbols-outlined">person</span>
                    </div>
                    <div>
                    <h3 class="card-title">Profile Details</h3>
                     <p class="card-subtitle">View and update personal info</p>
                     </div>
                  </div>

                  <div class="card-arrow-action">
                    <span class="material-symbols-outlined">arrow_forward</span>
                  </div>
                </div>

                <div class="overview-card">
                  <a href="{{ route('reward') }}" title="Rewards" class="card-link"></a>
                  <div class="overview-card-head">
                    <div class="card-icon-wrap">
                      <span class="material-symbols-outlined">military_tech</span>
                    </div>
                    <div>
                    <h3 class="card-title">Rewards</h3>
                    <p class="card-subtitle">View earned rewards and points</p>
                       </div>
                  </div>

                  <div class="card-arrow-action">
                    <span class="material-symbols-outlined">arrow_forward</span>
                  </div>
                </div>
              </div>

              {{-- Quick Account Stats --}}
              <div class="account-stats-grid">
                <div class="account-stat-box">
                  <div class="stat-icon">
                    <span class="material-symbols-outlined">shopping_bag</span>
                  </div>
                  <div>
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value">{{ $totalOrdersCount }}</div>
                  </div>
                </div>

                <div class="account-stat-box">
                  <div class="stat-icon">
                    <span class="material-symbols-outlined">home_pin</span>
                  </div>
                  <div>
                    <div class="stat-label">Saved Addresses</div>
                    <div class="stat-value">{{ $savedAddressCount }}</div>
                  </div>
                </div>

                <div class="account-stat-box">
                  <div class="stat-icon">
                    <span class="material-symbols-outlined">mark_email_read</span>
                  </div>
                  <div>
                    <div class="stat-label">Account Status</div>
                    <div class="stat-value stat-value-status">Verified Member</div>
                  </div>
                </div>
              </div>

              {{-- Recent Order Snapshot --}}
              <div class="account-recent-card">
                @if ($latestOrder)
                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                      <span class="recent-eyebrow">Latest Order</span>
                      <h4 class="recent-title mb-1">Order #{{ $latestOrder->order_number }}</h4>
                      <p class="recent-meta mb-0">
                        Placed on {{ \Carbon\Carbon::parse($latestOrder->created_at)->format('d M Y, h:i A') }}
                        &bull; Total: <strong>{{ displayPrice($latestOrder->net_total) }}</strong>
                      </p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <a href="{{ route('order.details', $latestOrder->order_number) }}" class="btn account-btn-primary">
                        View Order Details
                        <span class="material-symbols-outlined">arrow_forward</span>
                      </a>
                    </div>
                  </div>
                @else
                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                      <span class="recent-eyebrow">Get Started</span>
                      <h4 class="recent-title mb-1">No orders placed yet</h4>
                      <p class="recent-meta mb-0">Explore our fresh street-food menu and place your first order today.</p>
                    </div>
                    <a href="{{ route('category.list') }}" class="btn account-btn-primary">
                      Browse Menu
                      <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
@endpush
