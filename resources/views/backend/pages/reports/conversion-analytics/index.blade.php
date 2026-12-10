@extends('backend.layouts.app')

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('/public/backend/assetss/daterangepicker.css') }}">
@endsection

@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />

  <div class="row">
    <div class="col-xl-12 col-lg-12">
      @include('backend.includes.conversion-status')
    </div>
  </div>

  <div class="row">
    <div class="col-xl-12 col-lg-12">
      @include('backend.includes.cart-order-comparison')
    </div>
  </div>

  <x-list-card :cardHeader="''" :baseRoute="'admin.departments'" :addBtnShow="false" :headerFilters="true">
    <livewire:reports.top-conversion-products-table />
  </x-list-card>
@endsection

@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/moment.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/js/daterangepicker.js') }}"></script>
@endsection
