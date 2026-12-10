@extends('backend.layouts.app')

@section('page-styles')
  {{-- Add custom styles here if needed --}}
@endsection

@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="[]" />

  <x-list-card :cardHeader="''" :baseRoute="'admin.coupons'" :headerFilters="true">
    <livewire:promotions.coupon-table />
  </x-list-card>
@endsection

@section('page-scripts')
  {{-- Add page-specific scripts here if needed --}}
@endsection
