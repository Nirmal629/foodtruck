@extends('frontend.layouts.app')
@push('styles')
  <link href="{{ asset('public/frontend/assets/dart-scss/account-profile.css') }}?ver={{ filemtime(public_path('frontend/assets/dart-scss/account-profile.css')) }}" rel="stylesheet">
@endpush

@section('title', @$title)

@section('content')

  <!-- <section class="breadcrumb-wrapper py-4 border-top">
    <div class="container-xxl">
      <ul class="breadcrumbs">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('profile') }}">Account</a></li>
        <li>Profile Details</li>
      </ul>
    </div>
  </section> -->
  <section class="furniture_myaccount_wrap account-theme-section profile-details-page pt-3 pb-5">
    <div class="container-xxl">
      <div class="row mb-4">
        <div class="col-lg-12">
          <div class="account-page-header account-hero-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
              <span class="account-hero-eyebrow">
                <span class="material-symbols-outlined">person</span>
                Account Information
              </span>
              <h1 class="fw-bold m-0 font28 text-dark mt-1">Profile Details</h1>
              <p class="text-muted m-0 font14 mt-1">View and manage your personal contact information and account profile.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <a href="{{ route('profile') }}" class="btn account-btn-outline">
                <span class="material-symbols-outlined">arrow_back</span>
                Account Overview
              </a>
              <a href="{{ route('user.profile.edit') }}" class="btn account-btn-primary">
                <span class="material-symbols-outlined">edit</span>
                Edit Details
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
              <div class="profile_details modern_profile_card h-100">
                <div class="heading d-flex justify-content-between align-items-center border-bottom pb-3">
                  <div>
                    <h2 class="font22 fw-bold text-dark m-0">Profile Details</h2>
                    <p class="text-muted font13 mb-0 mt-1">Your registered personal information</p>
                  </div>
                  <a href="{{ route('user.profile.edit') }}" class="btn modern_edit_profile_btn d-inline-flex align-items-center gap-2"
                    title="Edit Details">
                    <span class="material-symbols-outlined font18">edit</span>
                    <span>Edit Details</span>
                  </a>
                </div>
                <div class="info">
                  <div class="modern_profile_grid">
                    <div class="profile_info_box">
                      <div class="info_label">
                        <span class="material-symbols-outlined info_icon">person</span>
                        <span>Full Name</span>
                      </div>
                      <div class="info_value">{{ $user->name ?: 'N/A' }}</div>
                    </div>

                    <div class="profile_info_box">
                      <div class="info_label">
                        <span class="material-symbols-outlined info_icon">phone_iphone</span>
                        <span>Mobile No</span>
                      </div>
                      <div class="info_value">{{ $user->phone ?: 'N/A' }}</div>
                    </div>

                    <div class="profile_info_box">
                      <div class="info_label">
                        <span class="material-symbols-outlined info_icon">mail</span>
                        <span>Email Address</span>
                      </div>
                      <div class="info_value">{{ $user->email ?: 'N/A' }}</div>
                    </div>

                    <div class="profile_info_box">
                      <div class="info_label">
                        <span class="material-symbols-outlined info_icon">wc</span>
                        <span>Gender</span>
                      </div>
                      <div class="info_value">{{ $user->gender_text ?: 'N/A' }}</div>
                    </div>

                    <div class="profile_info_box">
                      <div class="info_label">
                        <span class="material-symbols-outlined info_icon">calendar_month</span>
                        <span>Date of Birth</span>
                      </div>
                      <div class="info_value">{{ $user->dob ? date('d M, Y', strtotime($user->dob)) : 'N/A' }}</div>
                    </div>
                  </div>
                </div>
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
