@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.food-truck-videos'">
    <livewire:content-manage.food-truck-video-table />
  </x-list-card>
@endsection
@push('component-scripts')
@endpush
