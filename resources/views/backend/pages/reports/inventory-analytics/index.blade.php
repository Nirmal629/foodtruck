@extends('backend.layouts.app')
@section('page-styles')
  <link rel="stylesheet" href="{{ asset('/public/backend/assetss/daterangepicker.css') }}">
@endsection

@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />

  <div class="row">
    <div class="col-xl-12 col-lg-12">
      @include('backend.includes.inventory-overview', ['width' => 100])
    </div>
  </div>

  <div class="row">
    <div class="col-xl-12 col-lg-12">
      @include('backend.includes.inventory-turnover-rate', ['width' => 100])
    </div>
  </div>

  <x-list-card :cardHeader="''" :baseRoute="'admin.inventory'" :addBtnShow="false" :headerFilters="true">
    <livewire:inventory-manage.inventories-table page="inventory-analytics" :showInnerToolbar="false" />
  </x-list-card>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/moment.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/js/daterangepicker.js') }}"></script>
@endsection
