@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.users'" :headerFilters="true">
    <livewire:admin.admin-user-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
