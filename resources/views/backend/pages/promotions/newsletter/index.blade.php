@extends('backend.layouts.app')

@section('page-styles')
@endsection

@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="[]" />

  <x-list-card :cardHeader="''" :baseRoute="'admin.newsletter'" :addBtnShow="false" :headerFilters="true">
    <livewire:promotions.newsletter-table />
  </x-list-card>
@endsection

@section('page-scripts')
@endsection
