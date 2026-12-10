@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.posts'" :headerFilters="true">
    <livewire:blog-manage.post-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
