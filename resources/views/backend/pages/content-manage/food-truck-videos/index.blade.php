@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.food-truck-videos'" :headerFilters="true">
    <livewire:content-manage.food-truck-video-table />
  </x-list-card>
@endsection
@push('component-scripts')
@endpush
