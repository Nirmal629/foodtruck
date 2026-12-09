@extends('backend.layouts.app')
@section('page-styles')
  <style>
    .disabled-link {
      pointer-events: none;
      opacity: 0.5;
      cursor: not-allowed;
    }
  </style>
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.shipment-management'" :addBtnShow="false" :headerFilters="true">
    <livewire:order-manage.shipping-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
