@extends('backend.layouts.app')
@section('page-styles')
  <link href="{{ asset('/public/backend/assetss/select2/select2.min.css') }}" rel="stylesheet" />
@endsection

@section('content')
  @php $filterCountries = \App\Models\Country::select('id', 'name')->get(); @endphp
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[0] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.states'" :headerFilters="true">
    <x-slot:headerFilterSlot>
      <div class="d-flex min-250" wire:ignore>
        <select class="form-select select2" name="country" id="country">
          <option value="">Select Country</option>
          @foreach ($filterCountries as $country)
            <option value="{{ Hashids::encode($country->id) }}">{{ $country->name }}</option>
          @endforeach
        </select>
      </div>
    </x-slot:headerFilterSlot>
    <livewire:system.location-table />
  </x-list-card>
@endsection

@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/select2/select2.min.js') }}"></script>
@endsection
