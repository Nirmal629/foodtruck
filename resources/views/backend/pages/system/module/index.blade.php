@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[0] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.modules'" :headerFilters="true">
    <livewire:system.module-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
