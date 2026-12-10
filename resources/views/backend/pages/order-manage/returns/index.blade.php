@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.return-requests'" :addBtnShow="false" :headerFilters="true">
    <livewire:order-manage.return-request-table />
  </x-list-card>
@endsection
@section('page-scripts')
@endsection
