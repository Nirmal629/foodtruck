@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  @php $filterProducts = \App\Models\Product::where('status', 1)->get(['id', 'name']); @endphp
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <x-list-card :cardHeader="''" :baseRoute="'admin.product-variations'" :addBtnShow="false" :headerFilters="true">
    <x-slot:headerFilterSlot>
      <div class="d-flex min-250" wire:ignore>
        <select class="form-select select2" name="product_list" id="product_list">
          <option value="">Select Product</option>
          @foreach ($filterProducts as $filterProduct)
            <option value="{{ Hashids::encode($filterProduct->id) }}">{{ $filterProduct->name }}</option>
          @endforeach
        </select>
      </div>
    </x-slot:headerFilterSlot>
    @include('backend.pages.product-manage.products.partials.variant-price-image', ['filter' => false])
  </x-list-card>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
@endsection
