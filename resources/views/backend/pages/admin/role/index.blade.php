@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.roles'" :headerFilters="true">
    <livewire:admin.roles-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
