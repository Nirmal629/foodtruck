@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.home-menus'" :headerFilters="true">
    <livewire:content-manage.home-menu-table />
  </x-list-card>
@endsection
@push('component-scripts')
@endpush
