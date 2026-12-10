@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.pincode'" :headerFilters="true">
    <livewire:order-manage.pincode-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
