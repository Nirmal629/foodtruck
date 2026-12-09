@extends('backend.layouts.app')
@section('page-styles')
  <link href="{{ asset('/public/backend/assetss/select2/select2.min.css') }}" rel="stylesheet" />
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.orders'" :addBtnShow="false" :headerFilters="true" :filterModalTarget="'#orderSummaryFilterModal'">
    <livewire:order-manage.orders-table :showInnerToolbar="false" />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
