@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.customers'" :addBtnShow="false" :headerFilters="true">
    <livewire:order-manage.customers-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
